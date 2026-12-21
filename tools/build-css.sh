#!/bin/sh
# Developer tool only (the live website does NOT need Node.js).
# Rebuilds site/assets/css/site.css from the Tailwind classes used in the PHP templates.
set -e
cd "$(dirname "$0")"
[ -d node_modules ] || npm install --no-audit --no-fund
npx @tailwindcss/cli -i input.css -o ../site/assets/css/site.css --minify
