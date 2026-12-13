# Reference

The console command and the Fluid ViewHelper.

## `avatar:clear`

Deletes all generated letter avatars from the configured [`imagePath`](configuration.md#code-configuration). They are generated again the next time they are shown.

```bash
vendor/bin/typo3 avatar:clear [--dry-run]
```

| Option | Default | Meaning |
| --- | --- | --- |
| `--dry-run` | off | Count the avatars that would be deleted, delete nothing |

Only `.png`, `.jpg` and `.jpeg` files directly in that directory are deleted. The command refuses to run and fails when the path does not exist or resolves to the public web root.

```bash
vendor/bin/typo3 avatar:clear --dry-run
```

<details>
<summary>Example output with and without --dry-run</summary>

```text
$ vendor/bin/typo3 avatar:clear --dry-run
🧽 - Clearing all generated letter avatars in /var/www/html/.Build/13/public/typo3temp/assets/avatars/
ℹ️ - 3 letter avatars would be cleared (dry-run).

$ vendor/bin/typo3 avatar:clear
🧽 - Clearing all generated letter avatars in /var/www/html/.Build/13/public/typo3temp/assets/avatars/
✅  - 3 letter avatars have been cleared.
```

</details>

## `letter:avatar`

Generates an avatar image on first use and returns its web path. Namespace: `http://typo3.org/ns/KonradMichalik/Typo3LetterAvatar/ViewHelpers`.

```html
<img src="{letter:avatar(name: 'Jane Doe', shape: 'square', size: 80)}" alt="Avatar of Jane Doe" />
```

`name` or `initials` is required. Every other argument falls back to the [configuration](configuration.md); `foregroundColor` and `backgroundColor` only apply with `mode: 'custom'`.

| Argument | Type | Values |
| --- | --- | --- |
| `name` | string | Name the initials are taken from |
| `initials` | string | Initials to use instead of a name |
| `size` | integer | Image size in pixels |
| `fontSize` | float | Font size relative to the image size, e.g. `0.5` |
| `fontPath` | string | Font file, e.g. `EXT:my_site/Resources/Public/Fonts/Inter.ttf` |
| `foregroundColor` | string | Text color, e.g. `#FFFFFF` |
| `backgroundColor` | string | Background color, e.g. `#205EB5` |
| `mode` | string | [Color mode](configuration.md#colormode): `stringify`, `random`, `theme`, `backend_theme`, `pairs`, `custom` |
| `theme` | string | [Theme](configuration.md#theme) name |
| `imageFormat` | string | `png` or `jpeg` |
| `transform` | string | `none`, `uppercase` or `lowercase` |
| `shape` | string | `circle` or `square` |

An unknown value for `mode`, `imageFormat`, `transform` or `shape` throws an exception.
