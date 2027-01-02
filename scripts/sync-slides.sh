#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
REPOS_DIR="$(dirname "$ROOT_DIR")"
PROJECTS_CONTENT_DIR="$ROOT_DIR/storage/content/3_projects"

# <file in the sibling repo> <project slug>/<file name in its content folder>
SLIDES=(
  "toon/docs/public/og_v4.png toon/toon-social-card.png"
  "toon/social/dist/comparison.png toon/toon-json-comparison.png"
  "kirby.tools/slides/logo.png pro-kirby-plugins/kirby-tools-logo.png"
  "kirby.tools/slides/content-translator.png pro-kirby-plugins/kirby-content-translator-dialog.png"
  "kirby.tools/slides/copilot.png pro-kirby-plugins/kirby-copilot-prompt.png"
  "kirby.tools/slides/seo-audit.png pro-kirby-plugins/kirby-seo-audit-report.png"
  "wantalon-app/store-screenshots/raw/de/trail.png wantalon/wantalon-capture-trail.png"
  "wantalon-app/store-screenshots/raw/de/home.png wantalon/wantalon-capture-home.png"
  "wantalon-app/store-screenshots/raw/de/station.png wantalon/wantalon-capture-station.png"
  "wantalon-app/store-screenshots/raw/de/unlock.png wantalon/wantalon-capture-unlock.png"
  "wantalon-app/store-screenshots/raw/de/postcards.png wantalon/wantalon-capture-postcards.png"
  "wantalon-app/store-screenshots/website/cover.png wantalon/wantalon-cover.png"
  "wantalon-app/store-screenshots/website/map.png wantalon/wantalon-map.png"
  "rendering/renders/paar.png volkmar-kuehn/bildbaende-arbeitsbesuch-einbaende.jpg"
  "rendering/renders/stapel.png volkmar-kuehn/bildbaende-arbeitsbesuch-stapel.jpg"
  "rendering/renders/vk-seite.png volkmar-kuehn/bildband-volkmar-kuehn-seite.jpg"
  "rendering/renders/mk-seite.png volkmar-kuehn/bildband-marita-kuehn-leihbecher-seite.jpg"
  "nuxt-kql/docs/public/og.jpg nuxt-plugins/nuxt-kirby.jpg"
  "nuxt-api-party/docs/public/og.jpg nuxt-plugins/nuxt-api-party.jpg"
  "nuxt-prepare/docs/public/og.jpg nuxt-plugins/nuxt-prepare.jpg"
  "nuxt-gtag/.github/og.jpg nuxt-plugins/nuxt-gtag.jpg"
  "nuxt-vitalizer/.github/og.jpg nuxt-plugins/nuxt-vitalizer.jpg"
)

usage() {
  echo "Usage: $0 [--apply]" >&2
  exit 1
}

fail() {
  echo "$1" >&2
  exit 1
}

resolve_target_path() {
  local slug="${1%%/*}"
  local project_dir

  # A listed project carries its sort number in the folder name.
  project_dir="$(find "$PROJECTS_CONTENT_DIR" -maxdepth 1 -type d \( -name "*_$slug" -o -name "$slug" \) | head -n 1)"
  [[ -n "$project_dir" ]] || fail "No project folder for: $slug"

  echo "$project_dir/${1#*/}"
}

APPLY=false
for arg in "$@"; do
  case "$arg" in
    --apply) APPLY=true ;;
    *) echo "Unknown argument: $arg" >&2; usage ;;
  esac
done

# Nothing is copied while one source or folder is missing.
for slide in "${SLIDES[@]}"; do
  read -r source target <<<"$slide"
  [[ -f "$REPOS_DIR/$source" ]] || fail "Missing source: $REPOS_DIR/$source"
  resolve_target_path "$target" >/dev/null
done

$APPLY || echo "DRY-RUN (no changes). Re-run with --apply to copy."

for slide in "${SLIDES[@]}"; do
  read -r source target <<<"$slide"
  source_path="$REPOS_DIR/$source"
  target_path="$(resolve_target_path "$target")"

  [[ -f "$target_path.en.txt" ]] || echo "Write $(basename "$target_path").en.txt by hand, with Template: image, a Uuid, and the English Alt." >&2
  [[ -f "$target_path.de.txt" ]] || echo "Write $(basename "$target_path").de.txt by hand, with the German Alt." >&2

  # A copy carries the time of its source. A target with another time is overwritten, one replaced in the Panel too.
  [[ -f "$target_path" && ! "$source_path" -nt "$target_path" && ! "$source_path" -ot "$target_path" ]] && continue

  if [[ -f "$target_path" ]]; then
    source_width="$(magick identify -format '%w' "$source_path")"
    target_width="$(magick identify -format '%w' "$target_path")"

    if ((source_width < target_width)); then
      echo "Skipped, narrower than the file it replaces: $source. Render the final file, or delete the target if the smaller size is intended." >&2
      continue
    fi
  fi

  echo "$source → ${target_path#"$ROOT_DIR/"}"
  $APPLY || continue

  if [[ "$source_path" == *.png && "$target_path" == *.jpg ]]; then
    magick "$source_path" -quality 92 "$target_path"
    touch -r "$source_path" "$target_path"
  else
    cp -p "$source_path" "$target_path"
  fi
done

echo "Done."
