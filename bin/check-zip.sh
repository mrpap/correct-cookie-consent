#!/usr/bin/env bash
# Verify a release zip contains only runtime files.
set -euo pipefail

ZIP="${1:-build/correct-cookie-consent.zip}"
[ -f "$ZIP" ] || { echo "Zip not found: $ZIP" >&2; exit 1; }

LIST="$(unzip -Z1 "$ZIP")"
fail=0

bad="$(grep -E '(^|/)(docs|tests|node_modules|\.github|planning|\.claude|\.git)(/|$)|\.md$|composer\.json|phpunit|CLAUDE|(^|/)\.DS_Store$|(^|/)phpcs\.xml|(^|/)package\.json$' <<<"$LIST" || true)"
if [ -n "$bad" ]; then
	echo "Forbidden entries in zip:" >&2
	printf '%s\n' "$bad" >&2
	fail=1
fi

for need in \
	'correct-cookie-consent/correct-cookie-consent.php' \
	'correct-cookie-consent/readme.txt' \
	'correct-cookie-consent/vendor/yahnis-elsts/' \
	'correct-cookie-consent/languages/correct-cookie-consent-sv_SE.mo'; do
	if ! grep -qF -- "$need" <<<"$LIST"; then
		echo "Missing required entry: $need" >&2
		fail=1
	fi
done

[ "$fail" -eq 0 ] || exit 1
echo "zip OK"
