#!/bin/sh
# Builds dist/iaca-website-cpanel.zip: the contents of site/, ready to upload to public_html.
set -e
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/iaca-website-cpanel.zip
cd site
zip -rq ../dist/iaca-website-cpanel.zip . -x "app/data/*.sqlite" "app/data/sessions/*" "uploads/publications/*/*" "uploads/people/*.jpg" "uploads/people/*.png" "uploads/people/*.webp"
echo "Built dist/iaca-website-cpanel.zip"
