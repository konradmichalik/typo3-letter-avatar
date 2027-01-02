<div align="center">

![Extension icon](Resources/Public/Icons/Extension.png)

# TYPO3 extension `typo3_letter_avatar`

[![Latest Stable Version](https://typo3-badges.dev/badge/typo3_letter_avatar/version/shields.svg)](https://extensions.typo3.org/extension/typo3_letter_avatar)
![TYPO3](https://img.shields.io/badge/TYPO3-13.4%20%7C%2014.0-orange.svg)
[![Supported PHP Versions](https://img.shields.io/packagist/dependency-v/konradmichalik/typo3-letter-avatar/php?logo=php)](https://packagist.org/packages/konradmichalik/typo3-letter-avatar)
![Stability](https://typo3-badges.dev/badge/typo3_letter_avatar/stability/shields.svg)
[![Coverage](https://coveralls.io/repos/github/konradmichalik/typo3-letter-avatar/badge.svg?branch=main)](https://coveralls.io/github/konradmichalik/typo3-letter-avatar)
[![CGL](https://img.shields.io/github/actions/workflow/status/konradmichalik/typo3-letter-avatar/cgl.yml?label=cgl&logo=github)](https://github.com/konradmichalik/typo3-letter-avatar/actions/workflows/cgl.yml)
[![Tests](https://img.shields.io/github/actions/workflow/status/konradmichalik/typo3-letter-avatar/tests.yml?label=tests&logo=github)](https://github.com/konradmichalik/typo3-letter-avatar/actions/workflows/tests.yml)
[![License](https://poser.pugx.org/konradmichalik/typo3-letter-avatar/license)](LICENSE.md)
</div>

This TYPO3 extension generates colorful backend user avatars using name initials letter.

![user-list.jpg](docs/images/user-list.jpg)

> [!NOTE]
> TYPO3's default backend shows the same silhouette for every user without an uploaded avatar, which makes large user lists hard to scan. This extension generates a colored letter avatar per user automatically: no uploads, no external services, by default the same background color for the same initials.

## ✨ Features

- [Letter avatars for backend users](docs/usage.md#give-backend-users-an-avatar), generated automatically
- [Color modes and themes](docs/configuration.md#colormode), including avatars that follow the [backend theme](docs/configuration.md#backend-theme-color-mode) in TYPO3 v14
- [Fluid ViewHelper](docs/usage.md#show-an-avatar-in-a-fluid-template) for frontend user avatars
- [PSR-14 event](docs/extending.md) to change avatars per backend user

## 🔥 Installation

### Requirements

- TYPO3 13.4 LTS or 14.x
- PHP 8.3, 8.4, 8.5, or 8.6

### Compatibility

| Version | TYPO3                        | PHP                     | Status                      |
|---------|------------------------------|-------------------------|-----------------------------|
| 3.x     | 13.4 LTS, 14.x               | 8.3, 8.4, 8.5, 8.6      | active                      |
| 2.x     | 13.4 LTS, 14.x               | 8.2, 8.3, 8.4, 8.5, 8.6 | maintenance (security only) |
| 1.x     | 11.5 LTS, 12.4 LTS, 13.4 LTS | 8.1, 8.2, 8.3, 8.4      | maintenance (security only) |

### Composer

[![Packagist](https://img.shields.io/packagist/v/konradmichalik/typo3-letter-avatar?label=version&logo=packagist)](https://packagist.org/packages/konradmichalik/typo3-letter-avatar)
[![Packagist Downloads](https://img.shields.io/packagist/dt/konradmichalik/typo3-letter-avatar?color=brightgreen)](https://packagist.org/packages/konradmichalik/typo3-letter-avatar)

``` bash
composer require konradmichalik/typo3-letter-avatar:^2.0
```

### TER

[![TER version](https://typo3-badges.dev/badge/typo3_letter_avatar/version/shields.svg)](https://extensions.typo3.org/extension/typo3_letter_avatar)
[![TER downloads](https://typo3-badges.dev/badge/typo3_letter_avatar/downloads/shields.svg)](https://extensions.typo3.org/extension/typo3_letter_avatar)

Download the zip file from [TYPO3 extension repository (TER)](https://extensions.typo3.org/extension/typo3_letter_avatar).

### Setup

Set up the extension after the installation:

``` bash
vendor/bin/typo3 extension:setup --extension=typo3_letter_avatar
```

Every backend user without an uploaded image then shows a letter avatar, generated the first time it is shown.

## 📚 Documentation

| Chapter | What's inside |
| --- | --- |
| [Usage](docs/usage.md) | Avatars for backend users, in PHP and in Fluid, removing generated avatars |
| [Configuration](docs/configuration.md) | Color mode, theme, font and the settings in code |
| [Reference](docs/reference.md) | The `avatar:clear` command and the `letter:avatar` ViewHelper |
| [Extending](docs/extending.md) | Change the avatar of a backend user through the PSR-14 event |
| [Migration](docs/migration.md) | Upgrade from v1 to v2 |

## 🧑‍💻 Contributing

Please have a look at [`CONTRIBUTING.md`](CONTRIBUTING.md).

## 💎 Credits

This project is highly inspired by similar open source projects like [avatar](https://github.com/laravolt/avatar) and [letter-avatar](https://github.com/yohangdev/letter-avatar).

The fonts used in the extension are licensed under [SIL Open Font License](https://openfontlicense.org/) and [Apache License, Version 2.0](https://www.apache.org/licenses/LICENSE-2.0).

## ⭐ License

This project is licensed under [GNU General Public License 2.0 (or later)](LICENSE.md).
