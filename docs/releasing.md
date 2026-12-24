# Releasing and tag protection

Release tags are created by CI, never by hand.

## The gate

- `.github/workflows/ci.yml` runs Pint (`vendor/bin/pint --test`) and PHPUnit (`vendor/bin/phpunit`)
  on every push to `develop`/`main`, every pull request and on demand.
- `.github/workflows/release.yml` is the only path that creates a `v*` tag: run it with
  `workflow_dispatch` and the `version` input (e.g. `0.2.0`). It installs dependencies, runs the same
  Pint and PHPUnit gates, aborts if the tag already exists, and only then creates and pushes
  `v<version>` on the commit that passed.
- `.github/workflows/ci.yml` also runs on tag pushes (`tags: ['v*']` is not needed: the release
  workflow already ran the gates before tagging).

## Locking tag creation

Apply the ruleset once per repository (needs admin):

```sh
gh api --method POST repos/HomeSideApp/nativephp-ui/rulesets --input scripts/tag-ruleset.json
```

It restricts tag creation on `refs/tags/v*` to the GitHub Actions integration, so a direct
`git push origin v0.2.0` from a person is rejected. Humans cut releases through the `Release`
workflow, which cannot tag a red commit.

Check the active rulesets with:

```sh
gh api repos/HomeSideApp/nativephp-ui/rulesets
```

## Cutting a release

1. Merge to `develop` and confirm the `CI` run is green.
2. Actions → `Release` → Run workflow → `version` = next SemVer (no `v`).
3. Verify the tag and its commit: `gh api repos/HomeSideApp/nativephp-ui/git/ref/tags/v<version>`.
