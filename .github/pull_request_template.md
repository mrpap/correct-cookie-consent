<!-- Merging into main publishes a release: a GitHub release and, when configured, WordPress.org. For other branches, delete this checklist. -->

## Release checklist (dev → main)

- [ ] Version raised in `correct-cookie-consent.php` (the `Version:` header and `CORRECT_COOKIE_CONSENT_VERSION`)
- [ ] `readme.txt`: `Stable tag` updated and a changelog entry for the new version
- [ ] `readme.txt`: `Tested up to` is the latest WordPress version
- [ ] Tests pass locally: `composer lint`, `composer test`, `npm test`, `npm run e2e`
- [ ] Both builds pass: `bash bin/build-zip.sh && bash bin/check-zip.sh build/correct-cookie-consent.zip github` and `bash bin/build-zip.sh wporg && bash bin/check-zip.sh build/correct-cookie-consent-wporg.zip wporg`
- [ ] Translations updated if texts changed

The "Version check" job fails when the version is not raised or the four places disagree. `bash bin/check-version.sh origin/main` runs the same check locally.
