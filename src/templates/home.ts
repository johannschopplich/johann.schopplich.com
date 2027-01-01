import { prefersReducedMotion } from '../components/_shared'

/**
 * The frames of `johann.svg` sit side by side: at rest, turned to the reader,
 * then smiling with the hand up, out, and down.
 */
const WAVE_FRAMES = [1, 2, 3, 2, 3, 2, 4]

/** A slower pace than the beat in `brand-icon.css`. */
const WAVE_FRAME_DURATION_MS = 160

const INTRO_DELAY_MS = 720

export default function () {
  for (const figure of document.querySelectorAll<HTMLElement>('[data-wave]')) {
    const sprite = figure.querySelector<SVGGElement>('svg g')
    if (!sprite) continue

    wave(sprite, INTRO_DELAY_MS)
    figure.addEventListener('pointerenter', () => wave(sprite))
  }
}

function wave(sprite: SVGGElement, delay = 0) {
  // An animation that still waits out its delay counts as running.
  if (prefersReducedMotion.matches || sprite.getAnimations().length > 0) return

  const transforms = WAVE_FRAMES.map((frame) => `translateX(${-frame * 100}%)`)

  sprite.animate(
    { transform: [...transforms, 'none'], easing: 'step-end' },
    { duration: WAVE_FRAMES.length * WAVE_FRAME_DURATION_MS, delay },
  )
}
