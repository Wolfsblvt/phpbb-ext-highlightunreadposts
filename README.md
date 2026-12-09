# Highlight Unread Posts for phpBB

[![License: GPL-2.0-only](https://img.shields.io/badge/license-GPL--2.0--only-blue)](license.txt)
![phpBB 3.3](https://img.shields.io/badge/phpBB-3.3-0b5c8e)
![PHP 7.1.3 or newer](https://img.shields.io/badge/PHP-%E2%89%A5%207.1.3-777bb4)

Marks the unread posts inside a topic with a coloured edge, so you see at a glance where you stopped reading.

![Two posts in a topic: the read one looks as usual, the unread one below it has a green edge](docs/assets/readme/unread-post-highlight.png)

Unread posts get an edge on the left and right, and the first of them also on top. Which posts count as unread comes from phpBB's own read tracking. English and German are included.

**Not released yet.** The version is `2.0.0-dev`, installed from source.

## Requirements

phpBB 3.3 and PHP 7.1.3 or newer. Tested on phpBB 3.3.19 with PHP 8.3 and the prosilver style; other versions and styles are untested.

**Coming from the phpBB 3.1 version:** there is no upgrade path. Disable the old extension and delete its data in **Customise → Manage extensions** before you install this one.

## Install

1. From your board's root folder:

   ```sh
   git clone https://github.com/Wolfsblvt/phpbb-ext-highlightunreadposts.git ext/wolfsblvt/highlightunreadposts
   ```

   Or download the source and copy its contents into `ext/wolfsblvt/highlightunreadposts`.
2. In the administration panel open **Customise → Manage extensions** and enable **Highlight Unread Posts**.

Open a topic with posts you have not read yet: they now have a green edge.

## Change the colour

In the administration panel open **General → Post settings** and pick **Unread post highlight color** with your browser's colour picker. The default is `#669933`.

Only a six-digit HTML colour is saved; anything else is refused with an error. If the stored value is not such a colour (for example after a direct database edit), the extension ignores it and shows the default green.

## More

- [Vision and origin](docs/VISION.md), [decisions](docs/DECISIONS.md) and [project map](docs/PROJECT-MAP.md)
- Bugs and ideas: [open an issue](https://github.com/Wolfsblvt/phpbb-ext-highlightunreadposts/issues). Security problems: [report them privately](SECURITY.md).
- Pull requests go against `main`. Keep the English and German language files complete, and check that the extension still enables on a phpBB 3.3 board.

## License

Licensed under [GPL-2.0-only](license.txt), the same licence as phpBB, so you may use, change and share it as long as what you distribute stays under those terms.
