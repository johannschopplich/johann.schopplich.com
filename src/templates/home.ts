import type { ScrambleText } from '../components/scramble-text'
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
const STAGGER_MS = 200

const sleep = (ms: number) => new Promise<void>((r) => setTimeout(r, ms))

export default async function () {
  if (prefersReducedMotion.matches) return

  const nodes = document.querySelectorAll<ScrambleText>('h1.headline scramble-text')
  if (nodes.length === 0) return

  await sleep(INTRO_DELAY_MS)

  await Promise.all([...nodes].map((el, i) => sleep(i * STAGGER_MS).then(() => el.play())))

  const figure = document.querySelector<SVGGElement>('h1.headline a svg g')
  if (figure) wave(figure)
}

function wave(figure: SVGGElement) {
  const duration = WAVE_FRAMES.reduce((sum, [, durationMs]) => sum + durationMs, 0)
  let elapsed = 0

  const keyframes = WAVE_FRAMES.map(([frame, durationMs]): Keyframe => {
    const offset = elapsed / duration
    elapsed += durationMs
    return { transform: `translateX(${-frame * 100}%)`, offset, easing: 'step-end' }
  })

  figure.animate([...keyframes, { transform: 'none' }], { duration })
}
