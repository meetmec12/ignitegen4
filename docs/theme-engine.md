# Theme Engine

## Overview

IgniteGen 4 uses Bootstrap 5 and SCSS for theming. Each theme is a folder under `resources/scss/themes/` containing two files:

| File | Purpose |
|---|---|
| `_variables.scss` | Override Bootstrap 5 Sass variables before compilation |
| `_overrides.scss` | Add custom CSS after Bootstrap is compiled |

## Switching Themes

There are two places a theme is selected, and they serve different layers:

1. **Generated pages.** The theme chosen in the IgniteGen UI (stored in `writable/ignitegen_config.json`) is emitted by the generator as a `data-theme="<theme>"` attribute on the `<html>` tag of `app/Views/layouts/main.php`. Regenerating after changing the theme updates that attribute; custom blocks in the layout are preserved as usual.
2. **SCSS build.** The SCSS entry `resources/scss/app.scss` still imports the theme folder explicitly. To compile a different Bootstrap 5 variant, edit the import path and rebuild:

```scss
// Default theme
@import './themes/default/variables';
@import '~bootstrap/scss/bootstrap';
@import './themes/default/overrides';

// Dark theme
@import './themes/dark/variables';
@import '~bootstrap/scss/bootstrap';
```

Then rebuild assets:

```bash
npm run build
```

What the theme setting currently does, precisely:

- It is stored per project and applied on every generation run.
- It writes the `data-theme` attribute into the generated layout, which stylesheets and JavaScript can target.
- It does **not** rewrite `resources/scss/app.scss` or trigger a build; the SCSS import switch is manual, as shown above.

## Adding a New Theme

1. Create a folder: `resources/scss/themes/mytheme/`
2. Add `_variables.scss` and `_overrides.scss`.
3. Register it in `ignitegen/Config/IgniteGen.php` under `$themes`.
4. Select it in the IgniteGen UI under **Theme**.

## Bundled Themes

| Folder | Description |
|---|---|
| `default` | Standard Bootstrap 5 with minor tweaks |
| `dark` | Dark background with accessible contrast |
| `minimal` | No border radius, compact fonts |
