import { adoptStyles } from './_shared'

let sharedSheet: CSSStyleSheet | HTMLStyleElement | undefined

export class MasonryGrid extends HTMLElement {
  #gap = 16
  #width = 0
  #itemHeights = new WeakMap<HTMLElement, number>()
  #resizeObserver = new ResizeObserver(() => this.#layout())

  #css = `
:host {
  display: grid;
  grid-template-columns: repeat(
    auto-fit,
    minmax(min(var(--masonry-column-max-width, 25rem), 100%), 1fr)
  );
  justify-content: center;
}

::slotted(*) {
  align-self: flex-start;
}
`

  connectedCallback() {
    if (!this.shadowRoot) {
      this.attachShadow({ mode: 'open' })
      sharedSheet = adoptStyles(this.shadowRoot!, this.#css, sharedSheet)
      this.shadowRoot!.append(document.createElement('slot'))
    }

    this.#gap = Number.parseFloat(getComputedStyle(this).rowGap)
    this.#resizeObserver.observe(this)

    for (const child of [...this.children]) {
      this.#resizeObserver.observe(child)
    }

    this.#layout()
  }

  disconnectedCallback() {
    this.#resizeObserver.disconnect()
  }

  /**
   * Packs items into columns by LPT (Longest Processing Time) bin packing:
   * sorts them by descending height, then greedily assigns each to the
   * shortest column. This is mathematically proven to produce the best
   * greedy approximation for multi-way number partitioning and ensures tall
   * items (e.g. portrait images) are spread evenly across columns before
   * shorter items fill gaps.
   *
   * Within each column, items are re-sorted by their original DOM index to
   * preserve the intended visual ordering. Columns can differ in item count, so
   * every item is pinned to its column instead of relying on auto-placement.
   */
  #balanceColumns(items: HTMLElement[], columns: number): void {
    if (columns <= 1 || items.length <= columns) {
      for (const item of items) item.style.removeProperty('grid-area')
      return
    }

    const indexedItems = items.map((item, i) => ({
      index: i,
      height: this.#itemHeights.get(item) ?? item.getBoundingClientRect().height,
    }))
    indexedItems.sort((a, b) => b.height - a.height)

    const columnHeights = Array.from<number>({ length: columns }).fill(0)
    const columnItems: number[][] = Array.from({ length: columns }, () => [])

    for (const { index, height } of indexedItems) {
      const minCol = columnHeights.indexOf(Math.min(...columnHeights))
      columnItems[minCol]!.push(index)
      columnHeights[minCol]! += height + this.#gap
    }

    // Preserve relative DOM order within each column.
    for (const column of columnItems) {
      column.sort((a, b) => a - b)
    }

    for (const [columnIndex, column] of columnItems.entries()) {
      for (const [row, itemIndex] of column.entries()) {
        items[itemIndex]!.style.gridArea = `${row + 1} / ${columnIndex + 1}`
      }
    }
  }

  #layout() {
    const items = [...this.children] as HTMLElement[]
    const hasWidthChanged = this.#width !== this.clientWidth
    this.#width = this.clientWidth

    // Pinned items would hold on to columns the new width has no room for.
    if (hasWidthChanged) {
      for (const item of items) item.style.removeProperty('grid-area')
    }

    const columns = getComputedStyle(this).gridTemplateColumns.split(' ').length

    let hasHeightChanges = false

    for (const item of items) {
      const height = Math.round(item.getBoundingClientRect().height)
      const previousHeight = this.#itemHeights.get(item)

      if (previousHeight === undefined || previousHeight !== height) {
        hasHeightChanges = true
        this.#itemHeights.set(item, height)
      }
    }

    if (!hasWidthChanged && !hasHeightChanges) {
      return
    }

    this.#balanceColumns(items, columns)

    // Use nested rAF to ensure margin reset is applied before recalculating.
    requestAnimationFrame(() => {
      for (const item of items) {
        item.style.removeProperty('margin-top')
      }

      if (columns > 1) {
        requestAnimationFrame(() => {
          this.#applyMasonryMargins(items)
          this.dispatchEvent(new Event('masonry:settled'))
        })
      } else {
        this.dispatchEvent(new Event('masonry:settled'))
      }
    })
  }

  #applyMasonryMargins(items: HTMLElement[]): void {
    // A margin changes the height of its row, so the rows are settled from top to bottom.
    const itemsByRow = items
      .filter((item) => item.style.gridArea)
      .sort((a, b) => Number(a.style.gridRowStart) - Number(b.style.gridRowStart))
    const lastInColumn = new Map<string, HTMLElement>()

    for (const item of itemsByRow) {
      const column = item.style.gridColumnStart
      const itemAbove = lastInColumn.get(column)
      lastInColumn.set(column, item)
      if (!itemAbove) continue

      const prevBottom = itemAbove.getBoundingClientRect().bottom
      const currentTop = item.getBoundingClientRect().top

      item.style.marginTop = `${prevBottom + this.#gap - currentTop}px`
    }
  }
}

export function setup() {
  customElements.define('masonry-grid', MasonryGrid)
}
