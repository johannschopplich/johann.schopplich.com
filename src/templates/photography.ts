/** Share of the screen's height at which a year's first photo makes that year the current one. */
const READING_LINE = 0.4

export default function () {
  const grid = document.querySelector<HTMLElement>('masonry-grid')
  const links = [...document.querySelectorAll<HTMLAnchorElement>('[data-year-bar] a')]
  if (!grid || links.length === 0) return

  const years = links.map((link) => link.hash.slice(1))
  const [navigation] = performance.getEntriesByType('navigation') as PerformanceNavigationTiming[]

  // The year jumped to stays current until the next scroll by hand, since the last years fit on one screen.
  // On a reload or in the history, the browser restores the scroll position instead.
  let targetYear =
    navigation?.type === 'navigate'
      ? years.find((year) => year === location.hash.slice(1))
      : undefined

  const markCurrentYear = () => {
    const line = innerHeight * READING_LINE
    const [startedYear] = years
      .map((year) => ({ year, top: document.getElementById(year)!.getBoundingClientRect().top }))
      .filter(({ top }) => top < line)
      .sort((a, b) => b.top - a.top)
    const currentYear = targetYear ?? startedYear?.year ?? years[0]

    for (const [index, link] of links.entries()) {
      if (years[index] === currentYear) link.setAttribute('aria-current', 'true')
      else link.removeAttribute('aria-current')
    }
  }

  const scrollToTarget = () => {
    if (targetYear) document.getElementById(targetYear)!.scrollIntoView()
    markCurrentYear()
  }

  for (const [index, link] of links.entries()) {
    link.addEventListener('click', () => {
      targetYear = years[index]
      markCurrentYear()
    })
  }

  for (const type of ['wheel', 'touchmove', 'pointerdown', 'keydown'] as const) {
    addEventListener(type, () => (targetYear = undefined), { passive: true })
  }

  addEventListener('scroll', () => requestAnimationFrame(markCurrentYear), { passive: true })
  grid.addEventListener('masonry:settled', scrollToTarget)
  scrollToTarget()
}
