# Configuration

Every setting of the extension: three extension settings in the backend, everything else in PHP.

| Setting | Where | Default |
| --- | --- | --- |
| [`colorMode`](#colormode) | Extension configuration | `stringify` |
| [`theme`](#theme) | Extension configuration | `colorful` |
| [`fontPath`](#fontpath) | Extension configuration | OpenSans Bold |
| [Size, shape, format and more](#code-configuration) | `$GLOBALS['TYPO3_CONF_VARS']` | See the table there |

The extension settings live in Admin Tools › Settings › Extension Configuration › `typo3_letter_avatar`. A value set in [code](#code-configuration) overrides the extension setting with the same name.

## `colorMode`

How the avatar colors are chosen.

| Value | Colors |
| --- | --- |
| `stringify` | Background derived from the initials, so the same initials always get the same background; text color picked at random from a list |
| `random` | Picked at random from a predefined list |
| `theme` | Picked from the [`theme`](#theme) |
| `backend_theme` | Follow the backend theme of the logged-in user, TYPO3 v14 and later. See [Backend theme color mode](#backend-theme-color-mode) |
| `pairs` | Picked at random from predefined foreground and background pairs |
| `custom` | Fixed colors from `foregroundColor` and `backgroundColor`. Only with `Avatar::create()`, the ViewHelper or an [event listener](extending.md); as a global setting it breaks backend avatars, because the colors are no configuration keys |

## `theme`

The color collection used by `colorMode = theme`: `grayscale-light`, `grayscale-dark`, `colorful`, `pastel` or `typo3`. Themes are defined in [`ext_localconf.php`](../ext_localconf.php); add your own [in code](#add-a-theme).

## `fontPath`

The font the initials are drawn with, chosen from the bundled fonts: Chewy, Courier Prime, JosefinSans, Norwester, NotoSans, OpenSans, RobotoSlab and SpaceMono.

> [!NOTE]
> Display fonts (`Norwester`, `Chewy`) only cover Basic Latin: names with characters such as `É`, `Ł`, `Ä`, `Ø` or `Č` render with empty letters. For backends with international users, prefer `OpenSans-Bold.ttf` or `NotoSans-Bold.ttf`, which cover most European Latin diacritics.

## Code configuration

All other settings live in `$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['typo3_letter_avatar']['configuration']`. Set them in the `ext_localconf.php` of your site package:

```php
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['typo3_letter_avatar']['configuration']['shape']
    = \KonradMichalik\Typo3LetterAvatar\Enum\Shape::SQUARE;
```

| Key | Default | Meaning |
| --- | --- | --- |
| `size` | `50` | Image size in pixels |
| `fontSize` | `0.5` | Font size relative to the image size |
| `transform` | `Transform::NONE` | Case of the initials: `NONE`, `UPPERCASE`, `LOWERCASE` |
| `prioritizeRealName` | `true` | Take the initials of backend users from the real name, falling back to the username |
| `imagePath` | `/typo3temp/assets/avatars/` | Directory for generated images |
| `imageFormat` | `ImageFormat::PNG` | `PNG` or `JPEG` |
| `shape` | `Shape::CIRCLE` | `CIRCLE` or `SQUARE` |
| `colorMode`, `fontPath`, `theme` | not set | Override the extension settings of the same name |
| `random`, `pairs`, `themes`, `backendThemes` | see [`ext_localconf.php`](../ext_localconf.php) | Color lists for the color modes |

### Add a theme

```php
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['typo3_letter_avatar']['configuration']['themes']['customTheme'] = [
    'foregrounds' => ['#FFFFFF', '#000000', '#333333', '#FFFAFA', '#F5F5F5'],
    'backgrounds' => ['#1E90FF', '#32CD32', '#FF4500', '#FFD700', '#8A2BE2'],
];

$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['typo3_letter_avatar']['configuration']['theme'] = 'customTheme';
```

## Backend theme color mode

With `colorMode = backend_theme`, every avatar in the backend follows the theme the logged-in user picked under User Settings › Backend appearance. New in version 2.1, requires TYPO3 v14.

![Avatar colors switching with the backend user's theme selection](images/backend-theme.gif)

| Backend theme | Avatar background |
| --- | --- |
| `modern` (default) | TYPO3 blue (`#205eb5`) |
| `fresh` | Purple (`#5033c7`) |
| `classic` | Orange (`#ff8700`) |

The mapping from backend theme to palette is the `backendThemes` key. Only backend user avatars follow the backend theme; the ViewHelper uses its own `theme` argument and falls back to the global [`theme`](#theme). On TYPO3 v13 every backend avatar falls back to the `modern` palette.
