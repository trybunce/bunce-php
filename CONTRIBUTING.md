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
- `composer lint` runs `pint --test` and fails when a file does not match the code style. It changes nothing.
- `composer lint:fix` runs `pint` and fixes style problems in place.

Run `composer test` and `composer lint` before you push. CI runs the tests on PHP 8.2 and 8.3 with both the lowest and the latest stable dependencies, and runs `composer lint` on PHP 8.3.

Unit tests must not use the network.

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
