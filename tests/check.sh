#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
git check-ignore -q inc/settings.inc.php
if git ls-files --error-unmatch inc/settings.inc.php >/dev/null 2>&1; then
  echo "Lokale Konfiguration im Git-Index" >&2
  exit 1
fi
git ls-files -z '*.php' | xargs -0 -n1 php -l
for script in assets/*.js; do node --check "$script"; done
python3 tests/pages.py
