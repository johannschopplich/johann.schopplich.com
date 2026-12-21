export function install() {
  const header = document.querySelector('header')
  if (!header) return

  const observer = new IntersectionObserver(
    ([entry]) => entry!.target.classList.toggle('is-pinned', entry!.intersectionRatio < 1),
    { threshold: [1] },
  )

  observer.observe(header)

  // Sticky content pins itself below the header at `--un-header-height`.
  new ResizeObserver(([entry]) => {
    document.documentElement.style.setProperty(
      '--un-header-height',
      `${entry!.borderBoxSize[0]!.blockSize}px`,
    )
  }).observe(header)
}
