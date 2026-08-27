#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

python3 scripts/validate.py
find themes plugins tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
find themes plugins tests scripts -type f -name '*.js' -print0 | xargs -0 -n1 node --check

echo "Core dependency-free checks passed."
if command -v composer >/dev/null 2>&1 && [[ -d vendor ]]; then
  composer test
else
  echo "Composer dependencies are not installed; PHPCS/PHPUnit were not executed."
fi
if [[ -d node_modules ]]; then
  npm run lint
else
  echo "Node dependencies are not installed; ESLint/Stylelint were not executed."
fi
