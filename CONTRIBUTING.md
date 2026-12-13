# Contributing

Thank you for considering contributing to this project! Every contribution is welcome and helps improve the quality of the project. To ensure a smooth process and maintain high code quality, please follow the steps below.

## Requirements

- [DDEV](https://ddev.readthedocs.io/en/stable/)

## Preparation

```bash
# Clone repository
git clone https://github.com/konradmichalik/typo3-letter-avatar.git
cd typo3-letter-avatar

# Start the project with DDEV
ddev start

# Install dependencies
ddev composer install
```

## Run linters

All code quality tooling lives in the nested Composer project `Tests/CGL/`. The root alias `cgl` runs its scripts.

```bash
# All linters
ddev composer cgl lint

# Specific linters
ddev composer cgl lint:composer
ddev composer cgl lint:editorconfig
ddev composer cgl lint:php

# Fix all CGL issues
ddev composer cgl fix

# Fix specific CGL issues
ddev composer cgl fix:composer
ddev composer cgl fix:editorconfig
ddev composer cgl fix:php
```

## Run static code analysis

```bash
# PHPStan
ddev composer cgl sca

# Rector, applies migrations to the files
ddev composer cgl migration

# composer-dependency-analyser
ddev composer cgl analyze
```

`composer-require-checker` runs in CI only.

## Run tests

```bash
# All tests
ddev composer test

# All tests with code coverage
ddev composer test:coverage
```

## TYPO3 Setup

For testing the extension, you need to set up the TYPO3 instances.

```bash
# Install all TYPO3 versions, which are supported by the extension
ddev install all

# Or install specific TYPO3 versions
ddev install 13
ddev install 14

# Open the overview page
ddev launch

# Run TYPO3 specific commands
ddev 14 typo3 cache:flush
ddev 13 composer install
ddev all typo3 database:updateschema
```

The versions are set in `TYPO3_VERSIONS` in `.ddev/docker-compose.typo3-setup.yaml`. Fixtures under `Tests/Acceptance/Fixtures/` are imported on `ddev install <version>`.

## Submit a pull request

After completing your work, **open a pull request** and provide a description of your changes. Update the matching page in [docs/](docs/README.md) when a change affects what users see or configure. Ideally, your PR should reference an issue that explains the problem you are addressing.

All mentioned code quality tools will run automatically on every pull request. For more details, see the relevant [workflows][1].

[1]: .github/workflows
