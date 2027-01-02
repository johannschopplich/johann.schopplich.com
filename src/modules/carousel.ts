import { prefersReducedMotion } from '../components/_shared'

// Touch stays on native scroll-snap, since a carousel moved by transforms
// drops frames there. Blossom keeps its drag engine off wherever `ontouchmove`
// exists, so a touchscreen laptop would download it for nothing.
const shouldLoadBlossom =
  matchMedia('(hover: hover) and (pointer: fine)').matches && !('ontouchmove' in window)

export async function install() {
  const scrollers = [...document.querySelectorAll<HTMLElement>('[data-carousel-scroller]')]
  if (scrollers.length === 0) return

  for (const scroller of scrollers) {
    syncCounter(scroller)
    centerCutOffSlideOnClick(scroller)
  }

  if (!shouldLoadBlossom) return

  // A failed chunk load, like a stale page after a deploy, leaves native
  // scrolling in place.
  const blossomModule = await import('@blossom-carousel/core').catch((error) => {
    console.warn(error)
  })
  if (!blossomModule) return

  for (const scroller of scrollers) {
    blossomModule.Blossom(scroller).init()
  }
}

function syncCounter(scroller: HTMLElement) {
  const counterCurrent = scroller
    .closest('[data-carousel]')
    ?.querySelector<HTMLElement>('[data-carousel-current]')
  if (!counterCurrent) return

  const slides = [...scroller.querySelectorAll<HTMLElement>(':scope > [role="group"]')]
  let pendingFrame = 0

  const updateCounter = () => {
    pendingFrame = 0
    const maxScrollLeft = scroller.scrollWidth - scroller.clientWidth
    // The first and last slides may miss the center, so the scroll edges
    // select them.
    const index =
      scroller.scrollLeft <= 1
        ? 0
        : scroller.scrollLeft >= maxScrollLeft - 1
          ? slides.length - 1
          : findCenteredSlideIndex(scroller, slides)
    counterCurrent.textContent = String(index + 1)
  }

  scroller.addEventListener(
    'scroll',
    () => {
      pendingFrame ||= requestAnimationFrame(updateCounter)
    },
    { passive: true },
  )
}

function centerCutOffSlideOnClick(scroller: HTMLElement) {
  scroller.addEventListener('click', (event) => {
    const slide = (event.target as Element).closest<HTMLElement>('[role="group"]')
    if (!slide) return

    const slideRect = slide.getBoundingClientRect()
    const scrollerRect = scroller.getBoundingClientRect()
    // Slides sit on fractional pixels.
    const isCutOff =
      slideRect.left < scrollerRect.left - 1 || slideRect.right > scrollerRect.right + 1
    if (!isCutOff) return

    // Blossom restores the scroll styles just before the click, and Safari
    // scrolls back unless they render first.
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        scroller.scrollBy({
          left: getOffsetFromCenter(scroller, slide),
          behavior: prefersReducedMotion.matches ? 'instant' : 'smooth',
        })
      })
    })
  })
}

function findCenteredSlideIndex(scroller: HTMLElement, slides: HTMLElement[]) {
  let closestIndex = 0
  let closestDistance = Infinity

  for (const [index, slide] of slides.entries()) {
    const distance = Math.abs(getOffsetFromCenter(scroller, slide))
    if (distance < closestDistance) {
      closestIndex = index
      closestDistance = distance
    }
  }

  return closestIndex
}

function getOffsetFromCenter(scroller: HTMLElement, slide: HTMLElement) {
  return slide.offsetLeft + slide.offsetWidth / 2 - (scroller.scrollLeft + scroller.clientWidth / 2)
}
