#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
ref=${1:-HEAD}
commit=$(git rev-parse --verify --end-of-options "$ref^{commit}")
archive="ghostex-${commit:0:12}.zip"
if git ls-tree -r --name-only "$commit" inc | grep -Ei '(^|/)\.?settings\.inc\.php' >/dev/null; then
  echo 'Serverkonfiguration im Commit entdeckt. Abbruch.' >&2
  exit 1
fi
git archive --format=zip --output="$archive" "$commit" -- \
  .htaccess index.php impressum.php datenschutz.php inc assets robots.txt sitemap.xml LICENSE README.md CHANGELOG.md SECURITY.md
sha256sum "$archive" | tee "$archive.sha256"
