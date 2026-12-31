# Theme Engine

## Overview

IgniteGen 4 uses Bootstrap 5 and SCSS for theming. Each theme is a folder under `resources/scss/themes/` containing two files:

| File | Purpose |
|---|---|
| `_variables.scss` | Override Bootstrap 5 Sass variables before compilation |
| `_overrides.scss` | Add custom CSS after Bootstrap is compiled |

## Switching Themes

Edit `resources/scss/app.scss` and change the import path:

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
