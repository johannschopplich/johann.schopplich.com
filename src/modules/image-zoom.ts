import { prefersReducedMotion } from '../components/_shared'
import { isBelow } from '../utils/breakpoints'

// Slack for the end of a scroll that ran while the image opened.
const SCROLL_THRESHOLD = 40

export function install() {
  const images = document.querySelectorAll<HTMLImageElement>('[data-zoomable]')
  if (isBelow('md') || images.length === 0) return

  const { labelZoom = '', labelClose = '' } =
    images[0]!.closest<HTMLElement>('[data-label-zoom]')!.dataset

  const dialog = document.createElement('dialog')
  dialog.className = 'image-zoom'
  dialog.tabIndex = -1

  const zoomedImage = document.createElement('img')

  const closeButton = document.createElement('button')
  closeButton.type = 'button'
  closeButton.ariaLabel = labelClose
  closeButton.innerHTML = '<span class="i-tabler-x" aria-hidden="true"></span>'

  dialog.append(zoomedImage, closeButton)
  document.body.append(dialog)

  let activeImage: HTMLImageElement | undefined
  let openedScrollY = 0

  function animate(keyframes: PropertyIndexedKeyframes) {
    return zoomedImage.animate(keyframes, {
      duration: prefersReducedMotion.matches ? 0 : 300,
      easing: 'ease',
      fill: 'forwards',
    })
  }

  function getPageTransform(image: HTMLImageElement) {
    const imageRect = image.getBoundingClientRect()
    // The dialog centers the zoomed image.
    const dialogRect = dialog.getBoundingClientRect()
    const x = imageRect.left + imageRect.width / 2 - (dialogRect.left + dialogRect.width / 2)
    const y = imageRect.top + imageRect.height / 2 - (dialogRect.top + dialogRect.height / 2)
    return `translate(${x}px, ${y}px) scale(${imageRect.width / zoomedImage.offsetWidth})`
  }

  async function open(image: HTMLImageElement) {
    if (activeImage) return
    activeImage = image

    dialog.ariaLabel = image.alt || labelZoom
    dialog.style.setProperty('--_width', image.getAttribute('width'))
    dialog.style.setProperty('--_height', image.getAttribute('height'))

    // The source on the page is cached, so the zoomed image can take its place at once.
    zoomedImage.src = image.currentSrc || image.src
    zoomedImage.alt = image.alt
    await zoomedImage.decode().catch(() => {})

    dialog.showModal()
    // On the close button, Safari would draw a focus ring after a tap.
    dialog.focus()
    image.style.opacity = '0'
    await animate({ transform: [getPageTransform(image), 'none'] }).finished.catch(() => {})
    if (activeImage !== image || 'closing' in dialog.dataset) return

    zoomedImage.sizes = `${zoomedImage.offsetWidth}px`
    zoomedImage.srcset = image.dataset.srcset || image.srcset

    openedScrollY = scrollY
    window.addEventListener('scroll', closeOnScroll, { passive: true })
  }

  async function close(keyframes: PropertyIndexedKeyframes) {
    dialog.dataset.closing = ''
    animate(keyframes)
    await Promise.allSettled(
      dialog.getAnimations({ subtree: true }).map((animation) => animation.finished),
    )
    // Safari and Firefox paint a frame before the `close` event.
    if (activeImage) activeImage.style.opacity = ''
    dialog.close()
  }

  function closeToPage() {
    if (!activeImage || 'closing' in dialog.dataset) return
    // Closing can interrupt the opening animation.
    const { transform } = getComputedStyle(zoomedImage)
    close({ transform: [transform, getPageTransform(activeImage)] })
  }

  function closeOnScroll() {
    if (!activeImage || 'closing' in dialog.dataset) return
    if (Math.abs(scrollY - openedScrollY) < SCROLL_THRESHOLD) return
    // The page keeps scrolling, so the zoomed image fades out instead.
    activeImage.style.opacity = ''
    close({ opacity: [1, 0] })
  }

  dialog.addEventListener('click', closeToPage)
  dialog.addEventListener('cancel', (event) => {
    event.preventDefault()
    closeToPage()
  })

  // Runs for every way to close, also when the browser skips `cancel`.
  dialog.addEventListener('close', () => {
    window.removeEventListener('scroll', closeOnScroll)
    if (activeImage) activeImage.style.opacity = ''
    activeImage = undefined
    delete dialog.dataset.closing
    for (const animation of zoomedImage.getAnimations()) animation.cancel()
    zoomedImage.removeAttribute('srcset')
    zoomedImage.removeAttribute('sizes')
  })

  for (const image of images) {
    const trigger = document.createElement('button')
    trigger.type = 'button'
    trigger.className = 'block w-full cursor-zoom-in'
    trigger.ariaHasPopup = 'dialog'
    trigger.ariaLabel = [labelZoom, image.alt].filter(Boolean).join(': ')
    trigger.addEventListener('click', () => open(image))
    image.replaceWith(trigger)
    trigger.append(image)
  }
}
