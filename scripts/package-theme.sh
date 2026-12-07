#!/bin/sh
set -eu

root=$(git -C "$(dirname "$0")" rev-parse --show-toplevel)
theme=mvvtheme2
output=${1:-"$root/dist/$theme.zip"}
ref=${2:-HEAD}

git -C "$root" cat-file -e "$ref:$theme/style.css"
git -C "$root" cat-file -e "$ref:$theme/index.php"
mkdir -p "$(dirname "$output")"
git -C "$root" archive --format=zip --prefix="$theme/" "$ref:$theme" > "$output"
