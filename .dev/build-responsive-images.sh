#!/bin/sh
# Regenerate the bundled 4:3 photo sizes with libwebp's cwebp.
set -eu
cd "$(dirname "$0")/../assets/images/showcase"
mkdir -p sizes
for original in ./*.webp; do
	for width in 480 800; do
		cwebp -quiet -q 80 -m 6 -resize "$width" 0 "$original" -o "sizes/$(basename "$original" .webp)-$width.webp"
	done
done
