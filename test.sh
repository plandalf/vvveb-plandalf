#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")"
for file in *.php admin/controller/*.php tests/*.php; do php84 -l "$file"; done
node tests/editor.cjs | php84 tests/run.php
