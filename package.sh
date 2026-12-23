#!/bin/bash
set -eu
cd "$(dirname "$0")"
mkdir -p dist
out="$PWD/dist/plandalf-1.0.0.zip"
stage=$(mktemp -d)
trap 'rm -rf "$stage"' EXIT
mkdir "$stage/plandalf"
cp -R admin public plugin.php Markup.php README.md CHANGELOG.md LICENSE "$stage/plandalf/"
cd "$stage"
rm -f "$out"
COPYFILE_DISABLE=1 zip -qXr "$out" plandalf -x '*/.DS_Store'
