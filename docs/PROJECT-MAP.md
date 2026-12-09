# Project map

## Meaning

Where things live in this phpBB extension and where to start reading. The repository root is the extension folder itself (`ext/wolfsblvt/highlightunreadposts` on a board), so phpBB's conventions fix most of the layout.

## Layout

| Path | Holds | Why it is there |
| --- | --- | --- |
| `composer.json` | Name, version, requirements | phpBB reads it to list the extension |
| `ext.php` | The extension class, with no custom behaviour | phpBB convention |
| `config/services.yml` | Registers the event listener | Loaded by phpBB's service container |
| `event/listener.php` | Adds the colour picker to the post settings page, refuses anything but a six-digit HTML colour on save, passes the stored colour to templates only if it is still valid, loads the language file | All the PHP behaviour |
| `migrations/` | Creates the colour setting with its default, `#669933` | phpBB applies it on enable |
| `language/en`, `language/de` | Label, explanation and error message of the setting | phpBB's language lookup |
| `styles/prosilver/template/event/` | Links the stylesheet and, when a valid colour is set, prints it into the page head | Hooks into prosilver without editing it |
| `styles/prosilver/theme/` | The shape of the highlight | Static CSS; the template event overrides only the colour |
| `docs/` | Vision, decisions, this map, README image | Not read by phpBB |

## How the highlight works

phpBB's prosilver style already gives each unread post the class `unreadpost` and puts an `unread` anchor before the first one. The extension only styles those; it does not work out what is unread.

## Entry points

- **Start reading:** `event/listener.php`, then the template event and the stylesheet.
- **Check it:** the commands in [AGENTS.md](../AGENTS.md#commands).
