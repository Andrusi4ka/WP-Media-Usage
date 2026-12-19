<img src="docs/icon.svg" width="96" alt="" align="right">

# WP Media Usage

A WordPress plugin that shows, in the Media Library itself, which files are used nowhere on the site and which were uploaded more than once. It only marks: nothing is deleted or replaced by itself.

![The Media Library with Mark unused files on: a red Unused label on every file found nowhere on the site](docs/screenshot-unused.png)

- **Mark unused files:** a checkbox at the top of the Media Library. Tick it and the whole site is checked; every file found nowhere gets a red **Unused** label. Untick it and the labels are gone.
- **Used in:** a file's details link to the pages, products and settings that use it.
- **Ignore** a file that is used outside the site, in a newsletter for example.
- **Mark duplicate files:** exact copies, whatever their names, get a **Duplicate** label.
- **Show duplicates:** a window with each group of copies, where every copy is used, and *Delete permanently* under it.
- **Filters** for unused, ignored and duplicate files, in the grid and in the list.

## Install

Download `wp-media-usage.zip` from the [latest release](https://github.com/Andrusi4ka/WP-Media-Usage/releases/latest) and upload it under **Plugins > Add New > Upload Plugin**. Newer releases then show up under **Plugins** like any other update. Requires WordPress 6.0+ and PHP 7.4+.

## Use

1. **Media > Library**: tick **Mark unused files** (administrators). The check runs at once, with its progress beside the checkbox.
2. Pick **Unused (not found on the site)** in the media type filter, look through the files, then delete them with WordPress's own **Bulk select**, or press **Ignore selected**.
3. For a fresh check, untick the box and tick it again. There are no automatic checks; saving a page only takes the Unused label off the files it uses.

The same with **Mark duplicate files**: every exact copy gets a Duplicate label, and **Show duplicates** opens the window with the groups.

![Mark duplicate files on: a Duplicate label on every file uploaded more than once](docs/screenshot-duplicates.png)

![The Duplicates window: each group of copies, whether each copy is used, and Delete permanently](docs/screenshot-window.png)

It looks in the content and settings of every post type, featured images, WooCommerce galleries and category images, WPBakery elements, widgets, menus, theme and plugin settings, and the active theme's files. It cannot see files used outside the site or written into code it does not read, so look at a file before deleting it.

Deleting the plugin removes its marks and settings. Media files are never touched.

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).

## Development

Tests, without WordPress: `php tests/run.php`. GitHub runs them on every push and before a release. Guidelines for AI assistants are in `CLAUDE.md`.

To publish a version: raise `Version` and `WMU_VERSION` in `wp-media-usage.php`, `Stable tag` and the changelog in `readme.txt`, commit, then push a tag `vX.Y.Z`. The release workflow builds `wp-media-usage.zip` and `update.json` (`.github/update-json.php`) and publishes both. Sites read `update.json`, not GitHub's API, which allows only 60 requests an hour from one server. A git working copy is never offered updates.

Bundles [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (MIT).
