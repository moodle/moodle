# theme_boost Upgrade notes

## 6.0dev

### Added

- The completion marks of the course index are drawn from the new `$courseindex-completion-glyph-check` and `$courseindex-completion-glyph-xmark` SCSS variables. Themes can override them with an SVG `url()` whose glyph is centred in a 12x12 box. The image is used as a mask, so the glyph takes the text colour.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)
- The contents of the top navbar are now capped at `$navbar-content-maxwidth` (1440px by default) and centred, while the navbar background and bottom border still span the full window. The cap applies to the new `.navbar-content` class on the navbar's inner container in the `theme_boost/navbar` and `theme_boost/navbar-secure` templates. Child themes can set `$navbar-content-maxwidth: none` to restore the full-width layout.

  For more information see [MDL-89293](https://tracker.moodle.org/browse/MDL-89293)
- The course index drawer can now be resized by dragging or keyboard between 285px and 640px, with the chosen width stored in the drawer-index-width user preference. The effective width is exposed as the --drawer-index-width-effective CSS custom property: themes overriding $drawer-left-width keep working (it remains the default), but styles hardcoding the 285px drawer width should switch to var(--drawer-index-width-effective). The theme_boost/drawer template gained an optional drawerextracontent block.

  For more information see [MDL-89342](https://tracker.moodle.org/browse/MDL-89342)
- Styles previously referring to the `$primary-light-background` variable should now instead use `var(--#{$prefix}primary-light-bg)`, ensuring the layout is responsive to the current page colour mode (e.g. dark mode)

  For more information see [MDL-90665](https://tracker.moodle.org/browse/MDL-90665)

### Changed

- The active item of the course index is now a light row instead of a row filled with the primary colour. The defaults of `$courseindex-item-page-bg` and `$courseindex-link-color-selected` changed (the second is now `null`, which keeps the normal text colour). Themes that set them keep their values.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)
- The "Collapse all" button of the course index drawer now uses the design system ghost button classes (`mds-btn btn btn-ghost mds-btn--size-md`).

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)
- The `$courseindex-link-color` and `$courseindex-link-hover-color` only affect the course index drawer heading. `$courseindex-item-current` and `$courseindex-item-page-bg` now default to CSS custom properties, so Sass colour functions such as `darken()` cannot be applied to them.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)
- The activity card grid areas were rearranged so the icon, the group mode, the completion and the actions share the first row, and the name moves to its own row. The new `$activity-controls-height` SCSS variable sets the height of those controls to 28px, down from 32px.

  For more information see [MDL-87840](https://tracker.moodle.org/browse/MDL-87840)
- The top navbar is now 64px tall instead of 60px. The `$navbar-height` SCSS variable and the `--navbar-height` custom property reflect the new value, so anything positioned from them follows automatically. Themes or plugins that hardcode the old 60px offset need updating.

  For more information see [MDL-89293](https://tracker.moodle.org/browse/MDL-89293)
- The course index drawer heading in `theme_boost/courseindexdrawerheading` is now rendered as an `<h2 id="courseindexdrawerheading">` element instead of a `<div>`. Themes or custom styles targeting `div#courseindexdrawerheading` should be updated to `#courseindexdrawerheading`.

  For more information see [MDL-89762](https://tracker.moodle.org/browse/MDL-89762)
- The focus rings built from Bootstrap's focus variables now follow the colour mode. To do that, `scss/bootstrap.scss` sets `$input-btn-focus-color` to `var(--#{$prefix}focus-ring-color)` and builds `$focus-ring-box-shadow` from the same custom property, for every preset. `$input-btn-focus-color` is therefore no longer a Sass colour. Themes and presets that pass it to a colour function such as `mix()`, `tint-color()` or `lighten()` will fail to compile, and those that pass it to `rgba()` will compile to a value browsers ignore, so their focus ring disappears. Use `$focus-ring-color`, which is still a colour, in those places instead.

  For more information see [MDL-89920](https://tracker.moodle.org/browse/MDL-89920)
- Open course index and block drawers on the course page (the limited-width layout) now keep `$drawer-edge-gap` (the same 1.25rem as the navbar side padding) from the screen edge and `$drawer-content-gap` (20px) from the course content in every drawer state. The page reserves room beside each open drawer to match, so the course content narrows when the screen is too narrow instead of a drawer touching the screen edge. Themes that override the drawer anchors or the page padding for this layout need to be checked.

  For more information see [MDL-90206](https://tracker.moodle.org/browse/MDL-90206)

### Deprecated

- `.accesshide` has now been deprecated. Please use Bootstrap's `.visually-hidden` class instead.

  For more information see [MDL-87345](https://tracker.moodle.org/browse/MDL-87345)
- The `$courseindex-item-radius` no longer changes the course index rows. The `$courseindex-item-padding-y` and `$courseindex-item-padding-x` SCSS variables are deprecated. The course index no longer uses them. They are kept in `deprecated.scss` so that themes that read them still compile, and will be removed in a future version.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)

### Removed

- The following SCSS variables have been removed from theme_boost: `$drawer-anchor-left-open`, `$drawer-right-anchor-left-open`, `$drawer-anchor-right-open`, `$drawer-right-anchor-right-open`, `$drawer-both-offset`, `$drawer-both-left-anchor`, `$drawer-both-right-anchor`, `$drawer-anchor-both-left`, `$drawer-anchor-both-right`, `$drawer-anchor-xxl-left-open`, `$drawer-anchor-xxl-right-open`, `$drawer-anchor-solo-left-open` and `$drawer-anchor-solo-right-open`. The `drawer-left-anchor()` and `drawer-right-anchor()` SCSS functions replace them. Themes that reference these variables need to be updated.

  For more information see [MDL-90206](https://tracker.moodle.org/browse/MDL-90206)

## 5.3

### Added

- Boost supports a light and a dark colour mode, built on the Bootstrap 5.3 colour modes API. The mode in use is written to the data-bs-theme attribute of the html tag, and theme_boost\colour_mode is the entry point for reading or rendering it. The feature is experimental, so it is off until a site turns on enablecolourmodes on the new Experimental tab of the Boost settings, which is also where the default mode is chosen.
  Themes inheriting from Boost need to be aware of three changes. Boost's stylesheets now refer to the greyscale and the body colours through var(--#{$prefix}gray-*), var(--#{$prefix}white), var(--#{$prefix}black), var(--#{$prefix}body-bg) and var(--#{$prefix}body-color) instead of the matching SCSS variables, so that they follow the mode; the light mode values are unchanged. $card-bg, $card-border-color and the $state-*-bg and $state-*-border variables now default to custom properties rather than literal colours, so a preset overriding them should set a colour that the dark mode can re-point, or override the custom property directly. The dark palette lives in scss/moodle/dark.scss, which is emitted through Bootstrap's color-mode mixin and must stay the last import so that it can override what comes before it.
  A child theme which renders its own navbar should output theme_boost\colour_mode::render_menu() to give its users the switcher.
  The chosen mode is stored as a user preference, and mirrored into a theme_boost_colourmode cookie so that a page which nobody is logged in to, the login page above all, can be rendered in it rather than reverting to the site default. The cookie holds one of light, dark or auto, is written by the browser with the site's own cookie path, domain and secure settings, and is only read when there is no preference to read. Sites which document the cookies they set should add it to their list. No cookie is set until a site turns colour modes on.

  For more information see [MDL-68037](https://tracker.moodle.org/browse/MDL-68037)
- The Noto Sans variable font's cyrillic and cyrillic-ext subsets (normal and italic styles, weights 100-900) are now included in `theme/boost/fonts/noto-sans/`. As a result, sites using cyrillic text will now render in Noto Sans.

  For more information see [MDL-89024](https://tracker.moodle.org/browse/MDL-89024)
- The Noto Sans JP variable font (weights 100-900) has been added to `theme/boost/fonts/noto-sans-jp/`. Noto Sans JP is scoped to `:lang(ja)` so that it is only served when the content language is Japanese, rather than being loaded as part of the global font stack. For sites using Japanese (`ja`, `ja_kids`, or `ja_wp`), the `<html>` element will have `lang="ja"` set. As a result, Japanese content on these sites will be rendered using Noto Sans JP. If the content language is not Japanese and Japanese text is not explicitly marked with `lang="ja"`, Noto Sans JP will not be served and the system font will be used instead.

  For more information see [MDL-89024](https://tracker.moodle.org/browse/MDL-89024)

### Changed

- The default UI typeface for Boost has changed from the system-ui font stack to Noto Sans. Noto Sans is now self-hosted under `theme/boost/fonts/` and declared via `@font-face` in `theme/boost/scss/moodle/fonts.scss`. The latin and latin-ext subsets are included (normal and italic, weight 100-900). The `$font-family-sans-serif` Bootstrap variable is now set from the `$mds-font-family-base` MDS token. Child themes that override `$font-family-sans-serif` are unaffected. Child themes that rely on the system-ui fallback behaviour will now render Noto Sans instead.

  For more information see [MDL-88412](https://tracker.moodle.org/browse/MDL-88412)
- The course index drawer now shows a single collapse/expand all toggle button instead of a dropdown menu. The `drawerheadercontent` block in `theme_boost/drawer` has been removed and replaced with a new `drawercontrols` block.

  For more information see [MDL-89050](https://tracker.moodle.org/browse/MDL-89050)
- The `core/loginform` template from the Boost theme has been moved to core.

  The previously used core version has not been used in core for some
  time, and was not tested or validated.

  For more information see [MDL-89196](https://tracker.moodle.org/browse/MDL-89196)
- The YUI dialogue variables in `theme_boost` now default to the design system's custom properties rather than literal colours, so that the dialogue chrome follows the colour mode:
  * `$dialogue-base-bg` * `$dialogue-base-border-color` * `$dialogue-base-hd-border-color` * `$dialogue-exception-label-bg` * `$dialogue-exception-label-border-color` * `$dialogue-exception-pre-bg` * `$dialogue-exception-pre-border-color` * `$dialogue-exception-file-color` * `$dialogue-exception-call-color` * `$dialogue-exception-call-border-color` * `$dialogue-lightbox-bg`
  A preset overriding any of these should set a colour which the dark mode can re-point, or override the custom property directly.
  A new `$dialogue-exception-line-color` has been added for the stack trace line numbers, which previously took the warning theme colour directly. Light mode values are unchanged apart from those line numbers,  which were too pale to meet contrast on the dialogue surface.

  For more information see [MDL-89735](https://tracker.moodle.org/browse/MDL-89735)

### Deprecated

- AMD modules **must not** depend upon core Bootstrap modules from
  `theme_boost/bootstrap/*`. Direct loading of Bootstrap submodules
  is not supported by the Bootstrap project.

  Instead of:
  ```js
  import Tooltip from 'theme_boost/bootstrap/tooltip';
  ```

  You can use either of the following approaches:

  ### For Moodle 5.2 and earlier

  ```js
  // For Moodle 5.2 and earlier:
  // This option will be supported until Moodle 7.0 when it will be removed.
  // You are encouraged to switch to the new approach as soon as possible to
  // avoid last-minute issues when upgrading to Moodle 7.0.
  import {Tooltip} from 'theme_boost/index';

  // For Moodle 5.3 and later
  import {Tooltip} from 'bootstrap';
  ```

  ### Important note

  The `util` and `dom` helper directories **must** still directly load modules.
  These modules are _not_ a part of the public Bootstrap API.
  Use of these modules is at your own risk.

  To use these modules you can use:

  ```js
  // Moodle 5.2 and earlier:
  import EventHandler from 'theme_boost/bootstrap/dom/event-handler';

  // Moodle 5.3 and later:
  import EventHandler from 'bootstrap/dom/event-handler';
  ```

  For more information see [MDL-88766](https://tracker.moodle.org/browse/MDL-88766)

## 5.2

### Removed

- - The `public/theme/boost/templates/flat_navigation.mustache` file has been removed.
  - The `public/theme/boost/templates/nav-drawer.mustache` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

## 5.1

### Added

- Theme can now inherit from their grand-parent and parents.  So if a child theme inherit from a parent theme that declares a new layout, the child theme can use it without redeclaring it. Also inheritance for layout uses the expected grandparent > parent > child with precedence to the child theme.

  For more information see [MDL-79319](https://tracker.moodle.org/browse/MDL-79319)
- Tables affected by unwanted styling (e.g., borders) from the reset of Bootstrap _reboot.scss styles can now opt out and preserve the original behavior by adding the styleless .table-reboot class.

  For more information see [MDL-86548](https://tracker.moodle.org/browse/MDL-86548)

### Deprecated

- The `core:e/text_highlight` and `core:e/text_highlight_picker` icons are deprecated and will be removed in Moodle 6.0. The UX team recommended this change to reduce visual clutter and improve readability. The icons were removed because they didn't indicate status changes, were repetitive across all notifications, and took up space that could be used for more content.

  For more information see [MDL-85146](https://tracker.moodle.org/browse/MDL-85146)

## 5.0

### Changed

- From now on, themes can customise the activity icon colours using simple CSS variables. The new variables are $activity-icon-administration-bg, $activity-icon-assessment-bg, $activity-icon-collaboration-bg, $activity-icon-communication-bg, $activity-icon-content-bg, $activity-icon-interactivecontent-bg. All previous `$activity-icon-*-filter` elements can be removed, as they are no longer in use.

  For more information see [MDL-83725](https://tracker.moodle.org/browse/MDL-83725)

### Deprecated

- Added new bs4-compat SCSS file (initially deprecated) to help third-party plugins the migration process from BS4 to BS5

  For more information see [MDL-80519](https://tracker.moodle.org/browse/MDL-80519)
- New `theme_boost/bs4-compat` JS module added (directly deprecated) to allow third-party-plugins to directly convert old Bootstrap 4 data attribute syntax to the new Bootstrap 5

  For more information see [MDL-84450](https://tracker.moodle.org/browse/MDL-84450)

### Removed

- Remove SCSS deprecated in 4.4

  For more information see [MDL-80156](https://tracker.moodle.org/browse/MDL-80156)
- Remove chat and survey styles. Important note: the styles have been moved to the plugins as CSS files (and not SCSS) so themes might now need to override the mod_chat and mod_survey styles specifically as css does not have any definition for primary, gray and other colors accessible in the original scss version.

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)

## 4.5

### Added

- Bridged `theme-color-level` using a new `shift-color` function to prepare for its deprecation in Boostrap 5.

  For more information see [MDL-81816](https://tracker.moodle.org/browse/MDL-81816)
- Upon upgrading Font Awesome from version 4 to 6, the solid family was selected by default.

  Support for the `regular`, and `brands` families of icons has now been added, allowing icons defined with `\core\outut\icon_system::FONTAWESOME` to use them.

  Icons can select the FontAwesome family (`fa-regular`, `fa-brands`, `fa-solid`) by using the relevant class name when display the icon.

  For more information see [MDL-82210](https://tracker.moodle.org/browse/MDL-82210)

### Changed

- The Bootstrap `.no-gutters` class is no longer used, use `.g-0`  instead.

  For more information see [MDL-81818](https://tracker.moodle.org/browse/MDL-81818)
- The `.page-header-headings` CSS class now has a background colour applied to the maintenance and secure layouts.
  You may need to override this class in your maintenance and secure layouts if both of the following are true:
  - Your theme plugin inherits from `theme_boost` and uses this CSS class
  - Your theme plugin applies a different styling for the page header for the maintenance and secure layouts.

  For more information see [MDL-83047](https://tracker.moodle.org/browse/MDL-83047)
