#!/usr/bin/env bash
# Builds the static demo of the site into ./demo for Netlify.
# Needs the local site running at http://dea.test (Herd).
set -euo pipefail
cd "$(dirname "$0")/../.."

# Export in production mode (no dev-only scripts), then put .env back.
cp .env .env.demo-backup
restore() { mv .env.demo-backup .env; wp acorn view:clear >/dev/null 2>&1 || true; }
trap restore EXIT
sed -i '' "s/^WP_ENV=.*/WP_ENV='staging'/" .env
wp acorn view:clear >/dev/null 2>&1 || true

(cd web/app/themes/dea && npm run build >/dev/null)
wp eval-file bin/demo/search-index.php > bin/demo/search-index.json
node bin/demo/export.mjs
rm -f bin/demo/search-index.json
echo "Demo ready in ./demo"
