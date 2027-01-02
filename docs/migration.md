# Migration

Upgrade from one major version to the next.

## v2 to v3

### Dropped support

- **PHP 8.2**: upgrade your PHP runtime to 8.3 or later, or stay on `konradmichalik/typo3-letter-avatar:^2.0`

## v1 to v2

### Dropped support

- **TYPO3 v11.5**: upgrade your TYPO3 instance to v13 LTS (recommended) or v14, or stay on `konradmichalik/typo3-letter-avatar:^1.0`
- **TYPO3 v12.4**: same upgrade path
- **PHP 8.1**: upgrade your PHP runtime to 8.2 or later
- **Symfony Console v5 / v6**: typically transparent; no action required if you don't directly depend on these
- **Fluid v2.7**: only relevant if you've embedded letter-avatar's Fluid templates outside TYPO3

### Added

- **TYPO3 v14** support
- **PHP 8.5** support
- **Symfony 8** support
- **Fluid 5** support

### Upgrade path

Standard composer upgrade:

```bash
composer require konradmichalik/typo3-letter-avatar:^2.0
```

Then flush all caches in Admin Tools › Maintenance.

### API compatibility

The user-facing API is unchanged. All existing extension configuration values, event listeners (`BackendUserAvatarConfigurationEvent`), and ViewHelper usage ([`letter:avatar`](reference.md#letteravatar)) continue to work as in v1.x. No template, TypoScript, or PHP migration is required for projects that use only the documented API.

If your project subclasses or references internal classes under `KonradMichalik\Typo3LetterAvatar\`, review them against the v2 source: TYPO3 v14 API changes may affect them.

### Maintenance window for v1.x

The `1.x` branch receives security fixes only.
