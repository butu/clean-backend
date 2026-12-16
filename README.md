# Clean Backend

A calm, modern backend theme for TYPO3, built for editors. It makes the backend easier to scan without removing
features or rebuilding modules. The extension is almost entirely CSS and fits into any TYPO3 project.

The theme changes how the backend looks and how much of it competes for attention at once. Workflows,
permissions and data structures stay as they are. A user who switches to another theme in the user settings gets
the standard backend back.

## Screenshots

_Screenshots follow with the first release._

| Page module | Edit form | Login |
| --- | --- | --- |
| _(placeholder)_ | _(placeholder)_ | _(placeholder)_ |

## Two variants

The user settings offer two new entries under "Theme".

"Clean" is meant for admins and integrators. The look changes, every tool stays visible.

"Clean (focus)" is the variant for editors. It looks the same and also hides what only technical maintenance
needs: the TYPO3 version number, the buttons to clear the cache, reload and share, the record ID, and the info and
arrow buttons on nested records. In the record list, the column picker, download and multi-selection recede and
only appear once the pointer or keyboard reaches them.

Users who have not picked a theme get "Clean".

## What changes

### Frame and navigation

The top bar and the module menu form one dark frame. The work area sits on it like a sheet with a rounded corner.
Module icons are monochrome instead of colourful tiles; active and hovered entries get a soft fill instead of a
border. The project logo in the top bar is at most 26 px high.

In the page tree, the selected page gets a tinted background instead of a solid bar. The page type bar above the
tree wraps instead of hiding part of it behind a toggle.

### Page module

Every content element is a row of equal height: thumbnail, type, title, a short text excerpt and the most
important settings. A column reads like a list. Elements that contain other elements stay stacked cards.

Each column is a tinted tray with the elements as white cards on top, so page, column and element read as three
levels. The insert button shows as a dot between two cards; the blue insertion line appears only when the button
itself is targeted. Empty columns show a dashed placeholder. Hidden elements have a hatched edge and lie in the
tray without a shadow.

What the row shows depends on the element's backend preview. See [Custom content elements](#custom-content-elements).

### Forms

The edit form is one readable column of at most 60 rem in which all text fields have the same width. Fields and
buttons are 40 px high, small variants 32 px. Text fields have a light border like the rich text editor;
checkboxes and switches a stronger one. Switches are larger than in core.

Tabs are a segmented control instead of underlined text. Group titles are small uppercase labels, and only groups
with a title get a divider. Nested records (images, for example) are grey areas without a border. Allowed file
extensions appear as subtle chips. The character counter sits in grey on the right of the label line unless it
shows a warning or an error. The record type no longer appears a second time under the title.

The edit drawer in the page module is as wide as the form. The switch to the full-screen view is gone from the
drawer; editing happens there.

### Lists, dialogs and messages

Tables have no zebra stripes, only fine row lines and a muted header. The action icons per row are faded and
reach full strength on hover or keyboard focus. Untranslated records get an edge marker instead of a yellow row.

Dialogs, the context menu and dropdowns are white floating surfaces with a shadow instead of a border. The new
content wizard opens in medium size. Messages have no border and use body-size text.

Dropdowns, notifications and tab switches fade in briefly. Users who enabled "reduce motion" in their operating
system don't see these animations.

### Dashboard and login

Dashboard widgets are white cards on a tinted background. The login page uses the same card, fields and blue
primary button as the backend.

### Light, dark and accessibility

The theme follows the backend's light and dark mode. The frame stays dark in both. Colours for text, control
borders and focus rings are designed for the WCAG contrast ratios (4.5:1 for text, 3:1 for controls). Keyboard
focus is a 2 px ring everywhere. In Windows high contrast mode, system colours replace fills and shadows so
selection and the insertion line stay visible.

## Installation

```bash
composer require butu/clean-backend
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

Extension key `clean_backend`. The theme is active right away for every user who has not chosen a theme of their
own. Successor of `butu/cleanbackend` (`bu2media/clean-backend`).

## Configuration

### Editor preset

There is a ready-made preset for editor groups. It fixes the theme to "Clean (focus)", opens the page module as
start module, hides technical fields of pages and content elements and shortens the context menu. Add this to the
TSconfig of the backend group:

```
@import 'EXT:clean_backend/Configuration/TsConfig/User/Editor.tsconfig'
```

### Site Set

Add `butu/clean-backend` to the site's dependencies. The set ships page TSconfig that removes page types most
content sites do not use from the page type field: backend user section (6), mount point (7) and menu separator
(199). The theme itself and the page tree's "new page" bar (types 1, 3, 4, 254, user TSconfig) work without the
set because the backend is not bound to a site.

### Extension configuration

Admin Tools → Settings → Extension Configuration → `clean_backend`:

| Option | Default | Meaning |
|---|---|---|
| `primaryColor` | `#202226` | Top bar and module menu. The text on it stays light, so the colour has to be dark. |
| `secondaryColor` | `#1f5dc1` | Buttons, links, focus and selection. |
| `loginLogo` | empty | Logo on the login page, e.g. `EXT:sitepackage/Resources/Public/Images/logo.svg`. |
| `loginLogoAlt` | empty | Alternative text of the login logo. |
| `loginFootnote` | empty | Footnote below the login form. |

All shades for hover, active states and tints are derived from the two colours. Hex values and colour functions
such as `rgb()`, `hsl()` or `oklch()` are accepted; anything else is ignored. The colours apply to the whole
backend and the login page, so they are the login colour as well.

The login options are copied onto the core options of the same name (`EXTENSIONS/backend/…`) when they are filled.
Empty values keep whatever the core configuration says.

### Permissions

None needed. The extension adds no modules, tables or fields that need backend permissions.

## Custom content elements

The uniform row in the page module comes from fixed CSS classes in the backend preview. An element without these
classes shows its regular preview, cut to two lines.

```html
<div class="clean-preview__row">
    <img class="clean-preview__thumb" src="…" alt="">
    <div class="clean-preview__body">
        <p class="clean-preview__title">Title</p>
        <p class="clean-preview__excerpt">Short text excerpt</p>
    </div>
    <ul class="clean-preview__meta">
        <li>Image left</li>
    </ul>
</div>
```

Without an image, the thumbnail element carries the classes `clean-preview__thumb clean-preview__thumb--icon` and
contains the icon of the content type. Title and excerpt are cut to one line; the entries in `clean-preview__meta`
appear next to the type, separated by dots.

## Compatibility

| Clean Backend | TYPO3 | PHP |
| --- | --- | --- |
| 0.1 | 14.3 | 8.5 |

Support for TYPO3 13 LTS is planned.

The extension overrides core styles without replacing templates. If a TYPO3 update changes class names or
variables, individual styling can fall away; the backend stays usable.

## Contributing

Issues and pull requests are welcome on [GitHub](https://github.com/butu/clean-backend). The repository ships a
DDEV setup for development:

```bash
ddev start
ddev composer install
ddev composer qa      # PHP-CS-Fixer, PHPStan, Rector, Fractor (read-only)
ddev composer qa:fix  # apply fixes
ddev composer test    # unit tests
```

The design rules (colours, sizes, how to add styling) are in [DESIGN.md](DESIGN.md). Notable changes go into
[CHANGELOG.md](CHANGELOG.md), the workflow for pull requests in
[CONTRIBUTING.md](CONTRIBUTING.md).

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).
