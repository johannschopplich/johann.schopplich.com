import type { Drauu, DrawingMode } from 'drauu'
import { downloadFile, isBelow, useAlpine } from '../utils'

const DRAW_COLOR = '#fff'
const EXPORT_COLOR = '#000'

const KEYBOARD_MODES: Record<string, DrawingMode> = {
  KeyL: 'line',
  KeyD: 'draw',
  KeyS: 'stylus',
  KeyR: 'rectangle',
  KeyE: 'ellipse',
}

const BRUSH_SIZE_STEPS: Record<string, number> = { Equal: 1, Minus: -1 }

export default function () {
  if (isBelow('md')) return

  const alpine = useAlpine()

  alpine.data('drauuControls', () => ({
    drauu: null as Drauu | null,
    mode: 'stylus' as DrawingMode,
    brushSize: 3,

    async init() {
      const { createDrauu } = await import('drauu')
      this.drauu = createDrauu({
        el: '#drauu-canvas',
        brush: {
          mode: 'stylus',
          color: DRAW_COLOR,
          size: this.brushSize,
        },
      })

      this.registerKeyboardShortcuts()
    },

    setMode(newMode: DrawingMode) {
      this.mode = newMode
      if (this.drauu) {
        this.drauu.mode = newMode as Drauu['mode']
      }
    },

    updateBrushSize() {
      if (this.drauu) {
        this.drauu.brush.size = this.brushSize
      }
    },

    clear() {
      this.drauu?.clear()
    },

    download() {
      if (!this.drauu?.el) return

      const clone = this.drauu.el.cloneNode(true) as SVGElement

      for (const el of clone.querySelectorAll(`[fill="${DRAW_COLOR}"]`)) {
        el.setAttribute('fill', EXPORT_COLOR)
      }

      const rect = this.drauu.el.getBoundingClientRect()
      const width = Math.round(rect.width)
      const height = Math.round(rect.height)

      // Set proper SVG attributes for export.
      clone.setAttribute('xmlns', 'http://www.w3.org/2000/svg')
      clone.setAttribute('viewBox', `0 0 ${width} ${height}`)
      clone.setAttribute('width', String(width))
      clone.setAttribute('height', String(height))

      clone.removeAttribute('id')
      clone.removeAttribute('class')

      const data = clone.outerHTML
      const filename = `johann-${new Date().toJSON().slice(0, 10)}.svg`
      downloadFile(data, filename, 'image/svg+xml')
    },

    registerKeyboardShortcuts() {
      const drawingArea = this.$root.parentElement!

      window.addEventListener('keydown', (event) => {
        if (!this.drauu) return

        // Elsewhere on the page, the keys belong to the browser and to assistive tools.
        if (!drawingArea.matches(':hover, :focus-within')) return

        if (event.code === 'KeyZ' && (event.ctrlKey || event.metaKey)) {
          if (event.shiftKey) {
            this.drauu.redo()
          } else {
            this.drauu.undo()
          }
          return
        }

        if (event.shiftKey || event.ctrlKey || event.metaKey || event.altKey) return

        const mode = KEYBOARD_MODES[event.code]
        if (mode) this.setMode(mode)

        const step = BRUSH_SIZE_STEPS[event.code]
        if (step) {
          this.brushSize = Math.min(Math.max(this.brushSize + step, 1), 9)
          this.updateBrushSize()
        }

        if (event.code === 'KeyC') this.clear()
      })
    },
  }))
}
