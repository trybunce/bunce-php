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
