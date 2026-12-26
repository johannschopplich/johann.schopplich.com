import { prefersReducedMotion } from '../components/_shared'

/**
 * The frames of `johann.svg` sit side by side: at rest, turned to the reader,
 * then smiling with the hand up, out, and down.
 */
const WAVE_FRAMES: [frame: number, durationMs: number][] = [
  [1, 140],
  [2, 160],
  [3, 150],
  [2, 160],
  [3, 150],
  [2, 160],
  [4, 160],
]

const INTRO_DELAY_MS = 750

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

  const duration = WAVE_FRAMES.reduce((sum, [, durationMs]) => sum + durationMs, 0)
  let elapsed = 0

  const keyframes = WAVE_FRAMES.map(([frame, durationMs]): Keyframe => {
    const offset = elapsed / duration
    elapsed += durationMs
    return { transform: `translateX(${-frame * 100}%)`, offset, easing: 'step-end' }
  })

  sprite.animate([...keyframes, { transform: 'none' }], { duration, delay })
}
