# Contributing

Thanks for helping improve the Bunce PHP SDK. This guide covers local setup, the checks every change must pass, and how to submit a change.

Please follow the [Code of Conduct](CODE_OF_CONDUCT.md) in every project space.

## Setup

You need PHP 8.2 or 8.3 and Composer.

Fork and clone [trybunce/bunce-php](https://github.com/trybunce/bunce-php), then install the dependencies:

```bash
composer install
```

## Composer scripts

- `composer test` runs PHPUnit. Tests in the `live` group are excluded by default.
- `composer test:live` runs only the `live` group: read-only smoke tests against the real Bunce API. See [Live tests](#live-tests).
- `composer lint` runs `pint --test` and fails when a file does not match the code style. It changes nothing.
- `composer lint:fix` runs `pint` and fixes style problems in place.

Run `composer test` and `composer lint` before you push. CI runs the tests on PHP 8.2 and 8.3 with both the lowest and the latest stable dependencies, and runs `composer lint` on PHP 8.3.

Unit tests must not use the network.

## Live tests

The live tests in `tests/Live` call the real Bunce API with read-only requests (list and get). They never create, change, delete or send anything. Each test checks the shape of the response, not the data, and a get test skips when the account has nothing to read.

They skip unless `BUNCE_SECRET_KEY` is set, so `composer test:live` without a key passes with every test skipped. `composer test` never runs them.

```bash
BUNCE_SECRET_KEY=your_secret_key composer test:live
```

- `BUNCE_SECRET_KEY` is the secret key of the account to test against. Use a key for an account you can read from, and never commit it.
- `BUNCE_BASE_URL` is optional and replaces the default `https://api.bunce.so/v1`.

Maintainers can also run the **Live Tests** workflow from the Actions tab. It reads the `BUNCE_SECRET_KEY` secret and the optional `BUNCE_BASE_URL` secret.

Give every new live test class `#[Group('live')]` and extend `LiveTestCase`, which handles the skip.

## Commit messages

Write each commit subject as `type(scope): imperative summary`.

- Allowed types: `feat`, `fix`, `test`, `docs`, `chore`, `ci`, `refactor`.
- Use lowercase after the colon and keep the subject to 72 characters or fewer.
- Make one behavior change per commit, and keep every commit green.

Examples: `feat(customers): add get()`, `test(customers): assert get() return value`, `ci: add pint job`.

## Pull requests

- Use one feature branch per pull request, branched from `main`.
- Keep the pull request to one change and fill in the pull request template.
- Pull requests are merged with merge commits only. Do not squash or rebase when merging.

## Releasing

Only maintainers release. A release is a manual run of the **Release** workflow, and it releases the tip of `main`.

1. Merge everything that belongs in the release into `main`.
2. Set `Bunce::VERSION` in `src/Bunce.php` to the new version, for example `0.1.0`, and merge that change.
3. In `CHANGELOG.md`, replace `Unreleased` in the heading of the new version with the release date, and move any new entries under it. Merge that change too.
4. Open **Actions**, choose **Release**, select **Run workflow**, and enter the version without a `v` prefix (`0.1.0`, not `v0.1.0`).

The workflow stops at the first failing step. It has two jobs.

The `verify` job has a read-only token, and the checkout does not keep it. In order, it:

1. Checks that the input looks like `1.2.3`.
2. Checks out `main` and records the commit it tests.
3. Installs the dependencies, then fails when `Bunce::VERSION` differs from the input.
4. Runs `composer test`, `composer analyse` and `composer lint`.

The `release` job starts only when `verify` passes. It has the write token and never runs Composer. In order, it:

1. Checks out the commit that `verify` tested, with its full history, and fails when that commit is no longer on `main`.
2. Generates the release notes from the commit subjects since the previous `v*` tag, grouped by type (`feat`, `fix`, `docs`, `chore`, `ci`, `test`, and other). A `(#123)` in a subject becomes a link to the pull request. Run `node .github/scripts/generate-release-notes.js 1.2.3` to preview the notes locally, and `node .github/scripts/generate-release-notes.js --self-check` to run the script's own checks.
3. Creates and pushes the annotated tag `v<version>` on that commit. It fails when the tag already exists.
4. Creates the GitHub release with those notes.
5. Tells Packagist to update the package.

Versions follow [Semantic Versioning](https://semver.org/). The first release is `0.1.0`.

The workflow needs the repository secrets `PACKAGIST_USERNAME` and `PACKAGIST_TOKEN`. The Packagist package `trybunce/bunce-php` must already be submitted, with the repository `https://github.com/trybunce/bunce-php`.

If the workflow fails after the tag is pushed, do not rerun it with the same version. Fix the problem, then either finish the remaining steps by hand (the GitHub release, the Packagist update) or delete the tag and release and run the workflow again.
