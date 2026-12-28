import type { Drauu, DrawingMode } from 'drauu'
import { downloadFile, isBelow, useAlpine } from '../utils'

const DRAW_COLOR = '#fff'
const EXPORT_QUALITY = 0.92

const BRUSH_SIZE_STEPS: Record<string, number> = { '+': 1, '=': 1, '-': -1 }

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

    async download() {
      if (!this.drauu?.el) return

      const pageImage = this.$root.parentElement!.querySelector('img')!
      const { width, height } = pageImage.getBoundingClientRect()

      const canvas = document.createElement('canvas')
      canvas.width = Number(pageImage.getAttribute('width'))
      canvas.height = Number(pageImage.getAttribute('height'))

      // The page shows a smaller source than the photo has pixels.
      const photo = new Image()
      photo.sizes = `${canvas.width}px`
      photo.srcset = pageImage.srcset

      const drawingSvg = this.drauu.el.cloneNode(true) as SVGElement
      drawingSvg.setAttribute('viewBox', `0 0 ${width} ${height}`)
      // On a canvas, Firefox distorts an SVG that has only a `viewBox`.
      drawingSvg.setAttribute('width', String(canvas.width))
      drawingSvg.setAttribute('height', String(canvas.height))

      const drawing = new Image()
      const drawingMarkup = new XMLSerializer().serializeToString(drawingSvg)
      drawing.src = `data:image/svg+xml,${encodeURIComponent(drawingMarkup)}`

      const [photoSource] = await Promise.all([
        photo.decode().then(
          () => photo,
          () => pageImage,
        ),
        drawing.decode(),
      ])

      const context = canvas.getContext('2d')!
      context.drawImage(photoSource, 0, 0, canvas.width, canvas.height)
      context.drawImage(drawing, 0, 0, canvas.width, canvas.height)

      canvas.toBlob(
        (blob) => {
          if (blob) downloadFile(blob, `johann-${new Date().toJSON().slice(0, 10)}.jpg`)
        },
        'image/jpeg',
        EXPORT_QUALITY,
      )
    },

    registerKeyboardShortcuts() {
      const drawingArea = this.$root.parentElement!
      const shortcutButtons = [
        ...this.$root.querySelectorAll<HTMLButtonElement>('button[aria-keyshortcuts]'),
      ]

      window.addEventListener('keydown', (event) => {
        if (!this.drauu) return

        // Elsewhere on the page, the keys belong to the browser and to assistive tools.
        if (!drawingArea.matches(':hover, :focus-within')) return

        const key = event.key.toLowerCase()

        if (key === 'z' && (event.ctrlKey || event.metaKey)) {
          if (event.shiftKey) {
            this.drauu.redo()
          } else {
            this.drauu.undo()
          }
          return
        }

        if (event.ctrlKey || event.metaKey || event.altKey) return

        const step = BRUSH_SIZE_STEPS[key]
        if (step) {
          this.brushSize = Math.min(Math.max(this.brushSize + step, 1), 9)
          this.updateBrushSize()
          return
        }

        // On some layouts, `+` itself needs Shift.
        if (event.shiftKey) return

        shortcutButtons
          .find((button) => button.getAttribute('aria-keyshortcuts')!.toLowerCase() === key)
          ?.click()
      })
    },
  }))
}
