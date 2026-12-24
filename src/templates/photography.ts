/** Share of the screen's height at which a year's first photo makes that year the current one. */
const READING_LINE = 0.4

export default function () {
  const grid = document.querySelector<HTMLElement>('masonry-grid')
  const links = [...document.querySelectorAll<HTMLAnchorElement>('[data-year-bar] a')]
  if (!grid || links.length === 0) return

  // Newest first.
  const years = links.map((link) => link.hash.slice(1))
  const getHashYear = () => years.find((year) => year === location.hash.slice(1))
  const [navigation] = performance.getEntriesByType('navigation') as PerformanceNavigationTiming[]

  // The year jumped to stays current until the next scroll by hand, since the last years fit on one screen.
  // On a reload or back/forward navigation, the browser restores the scroll position.
  let jumpedYear = navigation?.type === 'navigate' ? getHashYear() : undefined

  // Going back or opening a year in a new tab leaves the hash on another year.
  const getTargetYear = () => (jumpedYear === getHashYear() ? jumpedYear : undefined)

  const scrollToTarget = () => {
    const targetYear = getTargetYear()
    if (targetYear) document.getElementById(targetYear)!.scrollIntoView()
  }

  const markCurrentYear = () => {
    const line = innerHeight * READING_LINE
    const startedYear = years.findLast(
      (year) => document.getElementById(year)!.getBoundingClientRect().top < line,
    )
    const currentYear = getTargetYear() ?? startedYear ?? years[0]

    for (const [index, link] of links.entries()) {
      if (years[index] === currentYear) link.setAttribute('aria-current', 'true')
      else link.removeAttribute('aria-current')
    }
  }

  for (const [index, link] of links.entries()) {
    link.addEventListener('click', () => {
      jumpedYear = years[index]
      markCurrentYear()
    })
  }

  for (const type of ['wheel', 'touchmove', 'pointerdown', 'keydown'] as const) {
    addEventListener(type, () => (jumpedYear = undefined), { passive: true })
  }

  addEventListener('scroll', () => requestAnimationFrame(markCurrentYear), { passive: true })
  addEventListener('hashchange', markCurrentYear)
  grid.addEventListener('masonry:settled', () => {
    scrollToTarget()
    markCurrentYear()
  })

  scrollToTarget()
  markCurrentYear()
}
