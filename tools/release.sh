#!/bin/sh
# Packs the plugin into dist/ and writes the manifest the sites read for updates.
set -eu
cd "$(dirname "$0")/.."
version=$(sed -n "s/^ \* Version: //p" moblshoo-core.php)
tmp=$(mktemp -d)
mkdir -p "$tmp/moblshoo-core" dist
cp -r moblshoo-core.php assets includes "$tmp/moblshoo-core/"
rm -f dist/moblshoo-core.zip
(cd "$tmp" && zip -qrX - moblshoo-core) > dist/moblshoo-core.zip
rm -rf "$tmp"
cat > dist/update.json <<J
{"version":"$version","package":"https://raw.githubusercontent.com/imiladco/moblsho/claude/gracious-planck-swatmr/dist/moblshoo-core.zip"}
J
echo "packed $version"
