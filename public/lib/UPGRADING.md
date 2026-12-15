# core (subsystem) Upgrade notes

## 6.0dev

### Added

- A new Behat step `I drop file "<path>" on "<element>" "<selectortype>"` has been added to `behat_general`. It dispatches a real HTML5 `DragEvent` sequence with a populated `DataTransfer`, allowing scenarios to exercise drop zones backed by `dndupload.js` and similar HTML5 file-drop code paths. The legacy `behat_general::i_drag_and_i_drop_it_in` simulates pointer events via jQuery-UI and cannot trigger HTML5 file drops.

  For more information see [MDL-76512](https://tracker.moodle.org/browse/MDL-76512)
- Add support for deprecation of API routes

  For more information see [MDL-82652](https://tracker.moodle.org/browse/MDL-82652)
- Two new Behat steps simulate fullscreen: `"<element>" "<selector>" is shown in fullscreen` and `I leave fullscreen`. WebDriver cannot request real fullscreen without a user gesture, so these steps make the page report an element as fullscreen, and fire the events the Fullscreen API fires on entry and exit.

  For more information see [MDL-85151](https://tracker.moodle.org/browse/MDL-85151)
- The behat steps `following "..." should download a file that:` and `following "..." in the "..." "..." should download a file that:` now accept an optional selector type, so a download can be triggered from any element, not just a link. For example: `following "Export as Moodle XML" "button" in the "#bulkactionsui-container" "css_element" should download a file that:`. Anything that submits a form is supported, and the form data is sent with the request as the browser would send it.

  For more information see [MDL-86636](https://tracker.moodle.org/browse/MDL-86636)
- The `core/inplace_editable` trigger can now also be activated with the Space key, and moving the focus away from the editor (for example with Tab) no longer returns the focus to the trigger.

  For more information see [MDL-87832](https://tracker.moodle.org/browse/MDL-87832)
- A new `\core\hook\output\before_help_icon_rendered` hook is dispatched when a help icon is rendered. Callbacks can modify the template context (e.g. the popover `text`), add HTML before or after the icon using `add_before_icon()` and `add_after_icon()`, or replace the whole help icon output using `set_replacement()`.

  For more information see [MDL-88319](https://tracker.moodle.org/browse/MDL-88319)
- Added `theme_build_editor_css_for_themes()` to `lib/outputlib.php` to build and cache the editor content CSS for themes without changing the theme revisions. The editor content CSS is now cached in the `core/postprocessedcss` cache, using the new `theme_config::get_editor_css_cache_key()`, `theme_config::get_editor_css_cached_content()` and `theme_config::set_editor_css_content_cache()` methods.

  For more information see [MDL-90110](https://tracker.moodle.org/browse/MDL-90110)
- A new \core\debug class lets code decide during the request whether debugging may be displayed, instead of defining NO_DEBUG_DISPLAY before config.php. Call \core\debug::set_display_debugging(false) to send debugging and PHP errors to the error log. This is a request-level display veto, not a replacement for the site's debugging configuration. Passing true clears the veto but does not enable diagnostics or restore PHP error settings.

  For more information see [MDL-90166](https://tracker.moodle.org/browse/MDL-90166)
- Routes can now opt in to standard pagination which meets the requirements of the REST API Style Guide by using the new `\core\router\schema\collection` attribute.
  Routes which declare the collection attribute automatically have the `page`, `pageSize` and `sort` query parameters added to their route descriptions and processing.
  Such routes should return a valid collection response which includes `items` and `pagination` envelope using `\core\router\schema\response\collection_response`.

  For more information see [MDL-90234](https://tracker.moodle.org/browse/MDL-90234)
- Routes can now opt in to support conditional requests using the new `\core\router\schema\etag` attribute and the new `\core\router\conditional_request` response helper.
  When a Route adds the `#[etag]` attribute along side the `#[route]` attribute, support for the `ETag`, `If-None-Match` (304 Not Modified) and `If-Match` (412 Precondition Failed) headers is automatically documented in the OpenAPI specification.
  The `\core\router\conditional_request` helper can be used to generate and check ETags in order to return the appropriate 304 Not Modified response if no change is detected in the response.

  For more information see [MDL-90234](https://tracker.moodle.org/browse/MDL-90234)
- Moodle now supports fetching the currently logged in user from Dependency Injection using the `\core\current_user` object.

  This class can be used to access the current user object from its `get_user_object(): \stdClass` method.

  It also provides accessors for fetching the id.

  For more information see [MDL-90234](https://tracker.moodle.org/browse/MDL-90234)
- Moodle now supports fetching the Moodle Database object using a `\core\dml\database_proxy` object.

  This provides full compatibility with the `\moodle_database` object and is injectable at any point in the Moodle instantiation.

  For more information see [MDL-90234](https://tracker.moodle.org/browse/MDL-90234)
- REST API 422 and 409 problem responses can now report field-level errors. Throw `\core\exception\unprocessable_entity_exception` or `\core\exception\conflict_exception` with entries built by `\core\exception\field_errors_exception::error()`, and each entry is returned in the `errors` member with a JSON Pointer to the field.

  For more information see [MDL-90240](https://tracker.moodle.org/browse/MDL-90240)
- A REST API `\core\router\schema\objects\scalar_type` now accepts an `enum` of allowed values, and a `nullable` option which sets whether null is valid. When `nullable` is not set, a value which is not required is nullable. A `schema_object` lists its required scalar properties in the OpenAPI description.

  For more information see [MDL-90240](https://tracker.moodle.org/browse/MDL-90240)

### Changed

- Help buttons are no longer matched by the `icon` Behat named selector, because the icon no longer carries a `title` attribute, nor by the `button` selector, because a help button is named after the thing it offers help for and would otherwise answer to that thing's name. A new `help_icon` named selector locates them by their accessible name, for example `I click on "Help with Choose licence" "help_icon"`. Behat tests that locate a help button with the `icon` or `button` selector must use the `help_icon` selector instead.

  For more information see [MDL-63567](https://tracker.moodle.org/browse/MDL-63567)
- The `core/help_icon` template now renders a `<button>` element instead of an `<a role="button">`, and the help button is named by an `aria-label` carrying the specific "Help with <name>" text rather than a generic "Help". Callers that build the template context by hand rather than through `help_icon::export_for_template()` should supply an `alt` value so that the name says what the help is for; those that do not fall back to a generic name. The icon inside it no longer carries `alt` or `title` attributes, so it is not announced separately and no longer shows a hover tooltip. Code that targets the help button as a link, such as `querySelector('a')` over rendered help icon markup, or CSS matching `a.help-icon`, must target the `.help-icon` element itself instead.

  For more information see [MDL-63567](https://tracker.moodle.org/browse/MDL-63567)
- The `core/chart` template now renders the "Show chart data" toggle as a `<button>` instead of a link with `role="button"`. Its `aria-expanded` attribute moved from `.chart-table-data` to the button, and `.chart-table-data` no longer has `role="complementary"`. When a chart has a data table, `.chart-image` now has `aria-hidden="true"` instead of `role="presentation"` and `aria-describedby`. Update Behat steps that use `"Show chart data" "link"`, CSS or JavaScript that targets `.chart-table-expand a`, and theme overrides of `core/chart`.

  For more information see [MDL-66352](https://tracker.moodle.org/browse/MDL-66352)
- Admin settings now dispatch the `core\hook\admin_setting_notification` hook when rendering each setting row. Plugins can implement a listener for this hook to add custom `\core\output\notification` messages (info, warning, success, or error).

  For more information see [MDL-87756](https://tracker.moodle.org/browse/MDL-87756)
- The following core icons are now mapped to `fa-pencil` instead of `fa-pen` in `\core\output\icon_system_fontawesome`: `core:b/document-edit`, `core:b/edit-copy`, `core:i/bulk_edit`, `core:i/edit`, `core:t/edit`, `core:t/editinline`, `core:t/editstring` and `core:t/passwordunmask-edit`. Themes or plugins that override these icons, or that target the `fa-pen` class in their styles or tests, should be updated accordingly.

  For more information see [MDL-87832](https://tracker.moodle.org/browse/MDL-87832)
- TypeScript sources under js/esm/src are now linted with XO. The linter runs before the bundles are built, so grunt esm and grunt js fail when it reports a problem in a plugin's TypeScript. Run grunt xo to lint on its own, or grunt xo --fix to apply the fixes XO can make automatically. Rules live in xo.config.mjs. JavaScript is unaffected and stays on ESLint.
  For the rules and Moodle's overrides, see https://moodledev.io/general/development/policies/codingstyle/typescript

  For more information see [MDL-87988](https://tracker.moodle.org/browse/MDL-87988)
- The `core/Storage` ESM module has been renamed to `core/storage` to follow the ESM naming conventions. ESM code importing `@moodle/lms/core/Storage` must import `@moodle/lms/core/storage` instead. AMD code using `core/localstorage`, `core/sessionstorage` or `core/storagewrapper` is not affected.

  For more information see [MDL-89230](https://tracker.moodle.org/browse/MDL-89230)
- The core/fetch module now rejects failed requests with the Response object instead of its status text. This is a breaking change for code which uses the rejection reason as a string.
  For more information, including how to support both forms, see https://moodledev.io/docs/6.0/devupdate#fetch-requests-reject-with-the-response

  For more information see [MDL-89243](https://tracker.moodle.org/browse/MDL-89243)
- The eye icons now use the solid Font Awesome style site-wide. This affects the `core:i/hide`, `core:i/show`, `core:t/hide` and `core:t/show` mappings, and the `mod_scorm:browsed` mapping. The corresponding SVG fallbacks have also been updated. Themes and plugins using these icons inherit the new appearance unless they override them. Theme and plugin developers should review any icon overrides to keep them consistent with the solid style.

  For more information see [MDL-89320](https://tracker.moodle.org/browse/MDL-89320)
- The group mode icons now have a Font Awesome mapping. The `core:i/groupn`, `core:i/groups` and `core:i/groupv` icons were previously unmapped and rendered as their pix images, and now render as `fa-users-slash`, `fa-users-between-lines` and `fa-users`. The `i/groups` SVG fallback has been updated to match its new glyph.

  For more information see [MDL-89321](https://tracker.moodle.org/browse/MDL-89321)
- PHPUnit teardown now restores the plugin manager's initial cache baseline using `\core\plugin_manager::phpunit_restore()`.

  Calls to `\core\plugin_manager::reset_caches()` continue to fully invalidate plugin manager caches.

  Installed and enabled plugins are loaded lazily from the current configuration, rather than restored from the baseline. Tests that change plugin configuration or discovery state after loading plugin caches should invalidate those caches with `\core\plugin_manager::phpunit_reset()` or `\core\plugin_manager::reset_caches()`.

  Note: This is already performed when calling `\advanced_testcase::add_mocked_plugintype()` and `\advanced_testcase::add_mocked_plugin()`.

  For more information see [MDL-90264](https://tracker.moodle.org/browse/MDL-90264)
- Cookie-authenticated REST API POST, PUT, PATCH and DELETE requests must include the current session key in the X-Moodle-Sesskey header. Missing or invalid keys receive HTTP 403. Each state-changing subrequest in a batch must include its own header. The @moodle/lms/core/fetch module supplies this header automatically. API key and OAuth2 authentication do not require it. Anonymous requests without a session cookie do not require a session key.

  For more information see [MDL-90728](https://tracker.moodle.org/browse/MDL-90728)
- Chart data tables built by `core/chart_output_htmltable` now put the header row in a `<thead>` and the data rows in a `<tbody>`. The first header cell, which was an empty `<td>`, is now a `<th scope="col">` naming the label column. Update CSS or JavaScript that relies on the old structure, such as `.chart-output-htmltable tr:first-child td`.

  For more information see [MDL-90835](https://tracker.moodle.org/browse/MDL-90835)

### Deprecated

- The `deletecheckfull` language string has been deprecated and should no longer be used. It has been replaced by the `deleteuserdatawarning` language string.

  For more information see [MDL-62843](https://tracker.moodle.org/browse/MDL-62843)
- The `override` and `warning` context variables of the `core_admin/setting` template are deprecated and are no longer rendered by core. Use the new `notifications` context variable instead. Theme and plugin overrides of this template should be updated; the old variables are still provided until their final deprecation.

  For more information see [MDL-87756](https://tracker.moodle.org/browse/MDL-87756)
- The fields used in the response for a REST exception have been changed to support the RFC-9457 standard. As part of this the following fields have been deprecated:

  - `message` - replaced by the new `detail` field; and
  - `errorcode` - no replacement. See the HTTP status code for the equivalent information.

  For more information see [MDL-89850](https://tracker.moodle.org/browse/MDL-89850)
- The `\core\router\response\exception_response::get_payload_data()` method has been deprecated and replaced with a new `get_response_payload()` method which has strictly typed properties.

  For more information see [MDL-89850](https://tracker.moodle.org/browse/MDL-89850)
- The following methods in the `\core\oauth2\server\repository\scope_repository` class have been deprecated and replaced:

  | Method name | Replacement |
  | ----------- | ----------- |
  | `get_scope_map` | `\core\router\scope\util::get_scope_map()` |
  | `get_all_scopes` | `\core\router\scope\util::get_all_scopes()` |

  For more information see [MDL-90494](https://tracker.moodle.org/browse/MDL-90494)

### Removed

- Remove the polyfills in `lib/polyfills`. These were primarily for IE support and can now go, as all browsers now support the features each of the polyfills provided.

  For more information see [MDL-76512](https://tracker.moodle.org/browse/MDL-76512)
- The grunt eslint:react task has been removed. Use grunt xo instead.
  For full documentation, see https://moodledev.io/general/development/policies/codingstyle/typescript

  For more information see [MDL-87988](https://tracker.moodle.org/browse/MDL-87988)
- The long-deprecated `$CFG->httpswwwroot` has been removed. It has been an alias for `$CFG->wwwroot` since Moodle 3.4, and any remaining usage in third-party code should be replaced with `$CFG->wwwroot`

  For more information see [MDL-89722](https://tracker.moodle.org/browse/MDL-89722)

### Fixed

- A `\core\exception\required_capability_exception` thrown by a REST API route now returns a 403 problem response instead of a 500.

  For more information see [MDL-90873](https://tracker.moodle.org/browse/MDL-90873)

## 5.3

### Added

- Boost now has a dark colour mode, which a site turns on with the experimental theme_boost | enablecolourmodes setting, so a plugin's styles.css can no longer assume the page is light. Styles work in both modes if they take their colours from the Bootstrap custom properties (--bs-body-bg, --bs-body-color, --bs-secondary-bg, --bs-tertiary-bg, --bs-border-color, --bs-emphasis-color, --bs-link-color) or the design system tokens (--mds-bg-surface-*, --mds-text-*, --mds-border-*), all of which change with the mode. The equivalent utility classes (bg-body, bg-body-secondary, bg-body-tertiary, text-body, text-body-secondary, text-bg-*, border) do the same, and are safer than bg-white or text-dark. Where a colour genuinely has to differ between the modes, scope it with the [data-bs-theme="dark"] attribute selector, which is the Bootstrap standard rather than anything Boost-specific.
  Two things to watch for. A literal colour is a problem when it is only half of a pair: a fixed light background behind text that follows the mode, or fixed dark text on a surface that follows the mode, will lose its contrast. Where a colour carries meaning and has to stay, such as a status tint, fix the other half of the pair alongside it rather than letting it follow the mode. And an SVG rendered through an <img> tag paints with the fill baked into the file, so icons should go through the icon API in order to inherit currentColor.

  For more information see [MDL-68037](https://tracker.moodle.org/browse/MDL-68037)
- `email_to_user()` now emits a hook `before_email_to_user`. This hook allows any subscriber to modify the email contents, add additional headers, or add reasons to block the email. If any block reasons are added, the email is stopped from being sent and the reasons are output.

  For more information see [MDL-69724](https://tracker.moodle.org/browse/MDL-69724)
- A new Behat step `I set the focus on the "<element>" "<selector>"` has been added to move keyboard focus onto an element without activating it.

  For more information see [MDL-84065](https://tracker.moodle.org/browse/MDL-84065)
- Token endpoint security improvements: earlier service validation, GET parameter sanitization. The 'appsitecheck' parameter has been removed from the token endpoint.

  For more information see [MDL-87010](https://tracker.moodle.org/browse/MDL-87010)
- New methods have been added to `\core\session\manager` to replace the `NO_MOODLE_COOKIES` constant.

  The constant is still respected if defined before the inclusion of `config.php`,
  but instead of being the final truth, it is used as the initial value for the
  session manager.

  Instead of checking the value of `NO_MOODLE_COOKIES`, you can check whether cookies are currently supported using:

  ```php
  \core\session\manager::supports_cookies();
  ```

  To update the value and start a new session you can use:

  ```php
  \core\session\manager::set_cookies_supported(true);
  \core\session\manager::start();
  ```
  For routed controllers, you can set the `cookies` option to `true` or `false` to control whether cookies are supported for that route. This will call the above methods as needed to update the value and start a session if cookies are enabled.

  ```php
  #[\core\router\attributes\route(
      // ...
      cookies: false,
  )]
  ```

  Note: disabling cookie support after it has been enabled is not recommended. If doing so you will need to determine whether to terminate the current session, or close it.

  For more information see [MDL-87174](https://tracker.moodle.org/browse/MDL-87174)
- The `moodle_page` class now includes `set_has_sticky_footer()` and `has_sticky_footer()` to track sticky footer presence and prevent redundant renders.

  For more information see [MDL-87302](https://tracker.moodle.org/browse/MDL-87302)
- Added `moodle_page::set_show_navigation_footer(bool $show)` to control whether the sticky navigation footer is rendered. Use $PAGE->set_show_navigation_footer(false); to suppress the footer on pages where it is not required.

  For more information see [MDL-87575](https://tracker.moodle.org/browse/MDL-87575)
- A new `\core\api\token_manager` class mints personal access tokens for the REST API, applying the secret format and maximum lifetime that the `\core\api\repository` classes deliberately leave to policy. Users manage their own tokens at `/user/personalaccesstokens.php`, gated by the new `moodle/api:createtoken` capability.

  For more information see [MDL-87706](https://tracker.moodle.org/browse/MDL-87706)
- Added new 'url' optional parameter to `core\output\action_menu\subpanel` so subpanel menu elements can have their own link.

  For more information see [MDL-88312](https://tracker.moodle.org/browse/MDL-88312)
- Added new `core\output\submenu` renderable, that can be added to a `core\output\action_menu\subpanel` to create menu sub-levels.

  For more information see [MDL-88312](https://tracker.moodle.org/browse/MDL-88312)
- Two new AMD modules are now available. `core/import` lets AMD code do a native ESM dynamic import without Babel rewriting it. `core/component` provides `appendToDom` and `prependToDom` to mount React components into the DOM, which are then picked up automatically by `react_autoinit`.

  For more information see [MDL-88505](https://tracker.moodle.org/browse/MDL-88505)
- A new `swizzle` command has been added to launch an interactive CLI wizard for ejecting or wrapping a React component into your theme:

  ```bash
  ./scripts/swizzle.mjs
  ```

  Plugin developers can run `./scripts/swizzle.mjs manifest generate` to generate an initial component manifest, and `./scripts/swizzle.mjs manifest set` to set the safety level for each component.

  For more information see [MDL-88509](https://tracker.moodle.org/browse/MDL-88509)
- The `moodle_exception` class now accepts a `$previous` Throwable.

  For more information see [MDL-88579](https://tracker.moodle.org/browse/MDL-88579)
- The internal password management functions and authentication plugin registry functions now delegate to new DI-resolvable classes `\core\authentication\password` and `\core\authentication` respectively. The global functions remain available as backward-compatible wrappers.

  | Global function | New method |
  |---|---|
  | `validate_internal_user_password()` | `\core\authentication\password::validate()` |
  | `hash_internal_user_password()` | `\core\authentication\password::hash()` |
  | `update_internal_user_password()` | `\core\authentication\password::update()` |
  | `password_is_legacy_hash()` | `\core\authentication\password::is_legacy_hash()` |
  | `get_password_peppers()` | `\core\authentication\password::get_peppers()` |
  | `exceeds_password_length()` | `\core\authentication\password::exceeds_max_length()` |
  | `exists_auth_plugin()` | `\core\authentication::plugin_exists()` |
  | `is_enabled_auth()` | `\core\authentication::is_enabled()` |
  | `get_auth_plugin()` | `\core\authentication::get_plugin()` |
  | `get_enabled_auth_plugins()` | `\core\authentication::get_enabled_plugins()` |
  | `is_internal_auth()` | `\core\authentication::is_internal()` |
  | `is_restored_user()` | `\core\authentication::is_restored_user()` |

  For more information see [MDL-88580](https://tracker.moodle.org/browse/MDL-88580)
- The `moodle_page` class now includes `set_supplementary_content()` and `get_supplementary_content()` methods to inject and retrieve secondary content within the sticky footer.

  For more information see [MDL-88601](https://tracker.moodle.org/browse/MDL-88601)
- A new `\core\oauth2\server\client_manager` class manages the lifecycle of OAuth2 server clients, their secrets and their redirect URIs.

  For more information see [MDL-89181](https://tracker.moodle.org/browse/MDL-89181)
- A new `core/imagedetails/modal` JavaScript module presents an image-details dialogue for an image the user is about to embed, collecting alternative text, a decorative flag and a display size. Any component that embeds an author-supplied image can use it to collect an accessible description before the image is stored.

  For more information see [MDL-89214](https://tracker.moodle.org/browse/MDL-89214)
- A new `\core\output\html_writer::react_component()` method has been added to assist with rendering a react component.

  This should be used instead of manually writing the div.

  Parameters should not be json-serialized before being passed into the method.

  For more information see [MDL-89296](https://tracker.moodle.org/browse/MDL-89296)
- A new `\core\output\react_component_renderable` interface has been created to
  support rendering a renderable using React.

  ```php
  final class my_renderable implements \core\output\react_component_renderable {
      #[\Override]
      public function get_react_component_name(): string {
          return 'block_timeline/Timeline';
      }

      #[\Override]
      public function get_react_component_props(
          \core\output\renderer_base $renderer,
      ): \stdClass {
          return (object) [
              // ...
          ];
      }
  }

  // Create and prepare the renderable for React rendering.
  $renderable = new my_renderable(...);
  echo $OUTPUT->render($renderable);
  ```

  For more information see [MDL-89296](https://tracker.moodle.org/browse/MDL-89296)
- New `flexible_table::set_columnheadersattributes(...)` method for tables to define additional attributes ('class', 'data-X', etc.) for column headers

  For more information see [MDL-89384](https://tracker.moodle.org/browse/MDL-89384)
- Closes an operational-visibility gap: available-updates check requests could not previously be attributed to a specific registered site, which limited abuse detection and support diagnostics on the hub side. \core\update\checker now sends two optional parameters with the available updates check: siteidentifier, the md5() of the site's registration secret, sent only when the site is registered with the sites directory, and countrycode, the configured $CFG->country, sent whenever it is set. Either parameter is omitted when it cannot be determined and the update check is never blocked by them.

  For more information see [MDL-89513](https://tracker.moodle.org/browse/MDL-89513)
- Support for Attribute-based Dependency Injection has been added:

  ```php
  class example_class {
      #[\DI\Attribute\Inject]
      private \core\formatting $formatter;
  }
  // Fetch the example class using the `get` method for entries // stored in the container. $example1 = di::get(\core\tests\di\example_class::class); // Fetch the example class using the `make` method for entries // built on each call. $example2 = di::make(\core\tests\di\example_class::class);
  ```

  Attribute-based Dependency Injection is the best practice and recommended approach for use in controllers.

  This also makes it easier to support the use of Dependency Injection in other areas of the codebase, such as legacy code, and factories using the `make` method.

  For more information see [MDL-89528](https://tracker.moodle.org/browse/MDL-89528)

### Changed

- The title of a modal dialogue rendered by the `core/modal` template is now an `<h2>` element instead of an `<h5>`, so that dialogue titles no longer break the page's heading hierarchy for assistive technology users.

  The element carries the Bootstrap `fs-5` font size utility class, so the title's appearance is unchanged.

  If your plugin renders headings inside modal dialogue content, set their levels relative to this `<h2>` (i.e. start at `<h3>`) so that the heading structure remains correctly nested. Headings that were previously nested beneath the old `<h5>` will now skip levels. If your plugin renders its own modal header markup, or overrides the `header` block of the `core/modal` template, apply the same `<h2 class="modal-title fs-5">` pattern.

  For more information see [MDL-75699](https://tracker.moodle.org/browse/MDL-75699)
- - The `get_users_search_sql` method now includes two new  parameters, `allowcustom` and `custommappings`
    The parameter `allowcustom` specifies whether we include the custom field in search query
    The parameter `custommappings` is an array with custom field that has been mapped with table prefix.

  For more information see [MDL-81096](https://tracker.moodle.org/browse/MDL-81096)
- The secondary navigation bar (and, via `core/nav/PrimaryNav`, the primary navigation) is now rendered by the `core/nav/Nav` React component, using `@moodlehq/design-system`'s `NavPill` instead of legacy Bootstrap `.nav-link`/`.moremenu` markup.
  Plugins or themes that targeted the old markup, classes, or IDs directly for the secondary/primary navigation bar should verify their CSS/JS still applies, as the DOM structure has changed (e.g. `.mds-nav-pill` instead of `.nav-link`).
  Keyboard support (arrow keys, Home/End, and a single roving Tab stop per bar) is unchanged and continues to be driven by `core/menu_navigation`.

  For more information see [MDL-87830](https://tracker.moodle.org/browse/MDL-87830)
- The core/notification_base Mustache template now accepts an optional integer headinglevel context value to control the heading level used for the notification title. If not specified, the title continues to be rendered using the previous default heading level.

  For more information see [MDL-88458](https://tracker.moodle.org/browse/MDL-88458)
- The `search` landmark role in the `core/search_input_auto` template is enclosed within a `searchrole` Mustache block so that templates that use this template can override and remove the `search` landmark role when deemed unnecessary.

  For more information see [MDL-88833](https://tracker.moodle.org/browse/MDL-88833)
- The `\core\task\manager::set_scheduled_task_nextruntime()` method now returns a boolean indicating whether the next run time was updated. It returns `false` when the scheduled task is already running.

  For more information see [MDL-89200](https://tracker.moodle.org/browse/MDL-89200)
- Uninstalling a block plugin no longer deletes its instances synchronously. \core\plugininfo\block::uninstall_cleanup() now queues the new \core\task\delete_block_instances_task ad-hoc task, which deletes the instances and their related data (contexts, positions, user preferences and search index entries) in batches. This makes block removal upgrade steps and plugin uninstallation effectively instant on large sites. Remaining instances are not displayed anywhere once the block record has been deleted.

  For more information see [MDL-89289](https://tracker.moodle.org/browse/MDL-89289)
- The primary navigation in the Boost navbar is now rendered by the `core/nav/PrimaryNav` React component via the new `core/primarymoremenu` template, replacing `core/moremenu`. With JavaScript enabled the markup no longer includes the `.moremenu` wrapper, and navigation items are rendered as `a.mds-nav-pill` (selected items carry `.mds-nav-pill--selected` and `aria-current="page"`) instead of `a.nav-link.active`. Themes and plugins that style or script `.primary-navigation .moremenu` or `.primary-navigation .nav-link` need updating. A server-rendered `core/moremenu_children` fallback is still emitted inside the mount point for non-JavaScript clients.

  For more information see [MDL-89294](https://tracker.moodle.org/browse/MDL-89294)
- The Edit mode switch in the navbar now renders using the design system Switch component instead of a hand-rolled Bootstrap .form-switch, to meet WCAG SC 1.4.11 contrast requirements. Theme developers overriding the edit switch markup (core/editswitch template, primarynavigation.scss) should review their overrides against the new DOM structure and CSS classes.

  For more information see [MDL-89814](https://tracker.moodle.org/browse/MDL-89814)

### Deprecated

- The following functions from `user/lib.php` have been deprecated and moved to the `\core\user` class as static methods. Existing calls continue to work but will emit a `DEBUG_DEVELOPER` notice. Update your code to use the new class methods:

   | Old function name                            | New method name                                          |
   | ---                                          | ---                                                       |
   | `user_create_user()`                         | `\core\user::create_user()`                               |
   | `user_update_user()`                         | `\core\user::update_user()`                               |
   | `user_delete_user()`                         | `\core\user::delete_user()`                               |
   | `user_get_users_by_id()`                     | `\core\user::get_users_by_id()`                            |
   | `user_get_default_fields()`                  | `\core\user::get_default_fields()`                         |
   | `user_get_user_details()`                    | `\core\user::get_user_details()`                           |
   | `user_get_user_details_courses()`            | `\core\user::get_user_details_courses()`                   |
   | `can_view_user_details_cap()`                | `\core\user::can_view_user_details_cap()`                  |
   | `user_count_login_failures()`                | `\core\user::count_login_failures()`                       |
   | `user_convert_text_to_menu_items()`          | `\core\user::convert_text_to_menu_items()`                 |
   | `user_get_default_homepage_options()`        | `\core\user::get_default_homepage_options()`               |
   | `user_get_user_navigation_info()`             | `\core\user::get_user_navigation_info()`                   |
   | `user_add_password_history()`                | `\core\user::add_password_history()`                       |
   | `user_is_previously_used_password()`         | `\core\user::is_previously_used_password()`                |
   | `user_remove_user_device()`                  | `\core\user::remove_user_device()`                         |
   | `user_list_view()`                           | `\core\user::list_view()`                                  |
   | `user_mygrades_url()`                        | `\core\user::mygrades_url()`                               |
   | `user_can_view_profile()`                    | `\core\user::can_view_profile()`                           |
   | `user_process_profile_callbacks()`           | `\core\user::process_profile_callbacks()`                  |
   | `user_get_tagged_users()`                    | `\core\user::get_tagged_users()`                           |
   | `user_get_course_lastaccess_sql()`           | `\core\user::get_course_lastaccess_sql()`                  |
   | `user_get_user_lastaccess_sql()`             | `\core\user::get_user_lastaccess_sql()`                    |
   | `user_get_lastaccess_sql()`                  | `\core\user::get_lastaccess_sql()`                         |
   | `user_edit_map_field_purpose()`              | `\core\user::edit_map_field_purpose()`                     |
   | `user_update_device_public_key()`            | `\core_user\devicekey::update_device_public_key()`         |

  For more information see [MDL-82650](https://tracker.moodle.org/browse/MDL-82650)
- The `FEATURE_GROUPMEMBERSONLY` constant has been deprecated and is no longer supported. It should be removed from any plugin code.

  For more information see [MDL-83231](https://tracker.moodle.org/browse/MDL-83231)
- `get_dataroot_size` in `\core\hub\registration` has been deprecated in favour of `get_filepool_usage`, which approximates disk usage from the database rather than scanning the dataroot directory, making it significantly more performant on large sites.

  For more information see [MDL-88805](https://tracker.moodle.org/browse/MDL-88805)
- The `core/external_content_banner` template has been deprecated. It was only used by the admin notifications page banners, which have been replaced by the `core_admin/notification_ctas` template. Final deprecation is planned for Moodle 6.0.

  For more information see [MDL-89290](https://tracker.moodle.org/browse/MDL-89290)

### Fixed

- The `core_course` scope classes for course content and course structure now resolve their summary and description language strings. The string identifiers in `lang/en/course.php` were missing the leading `course_` identifier segment, so `\core\router\scope\abstract_scope::get_summary()` failed for six scopes.

  For more information see [MDL-87706](https://tracker.moodle.org/browse/MDL-87706)
- Fixes an operational-visibility gap: a registered site whose reporting to the hub silently stopped previously gave administrators no indication of the failure. This is now surfaced to administrators. A new scheduled task core\task\registration_reporting_check_task runs daily and sends a notification through the new registrationreportingpaused message provider when reporting pauses, either because new registration fields await confirmation or because the Site registration scheduled task is disabled. \core\hub\registration gains get_reporting_paused_reason(), get_registration_page_notification() and check_reporting_paused_notification(); registration_reminder() is now also called from /my/index.php and /my/courses.php; and core_admin_renderer::registration_warning() renders a warning for a registered site whose reporting is paused because the task is disabled.

  For more information see [MDL-89463](https://tracker.moodle.org/browse/MDL-89463)

## 5.2

### Added

- Appending an exclamation mark to template names ignores theme overrides

  For more information see [MDL-77894](https://tracker.moodle.org/browse/MDL-77894)
- Several core web services now include a new initials field in user data
  structures. This change is backward-compatible and only adds an optional
  field; no existing fields or field semantics have been changed.
  Client applications should ensure they can handle the additional initials
  field in web service responses, but clients that ignore unknown fields can
  continue working without changes. The affected web services are:
  - core_enrol_get_enrolled_users
  - core_enrol_get_enrolled_users_with_capability
  - core_enrol_get_potential_users
  - core_enrol_search_users
  - core_user_get_users_by_field
  - core_user_get_users
  - core_user_get_course_user_profiles
  - core_grades_get_enrolled_users_for_selector
  - core_grades_get_gradable_users
  - gradereport_grader_get_users_in_report
  - core_message_get_contact_requests
  - core_message_get_conversation_members
  - core_message_message_search_users
  - core_message_get_user_contacts
  - core_message_get_member_info
  - core_message_get_conversation_messages
  - mod_assign_list_participants
  - mod_assign_get_participant
  - mod_forum_get_forum_discussions

  For more information see [MDL-84960](https://tracker.moodle.org/browse/MDL-84960)
- Redis connection timeout settings for cachestores and sessions have been split into connection timeout and read timeout to allow for finer control. These settings now also accept floats.

  For more information see [MDL-85336](https://tracker.moodle.org/browse/MDL-85336)
- "grunt watch" now accepts a force flag. Run "grunt watch -f" or "grunt watch --force" to prevent grunt from cancelling builds when errors occur. This is especially useful during development, because js build files will be built even if, for example, jslint errors are still present in the files.

  For more information see [MDL-86839](https://tracker.moodle.org/browse/MDL-86839)
- The namespace for the `\core_shutdown_manager` has been moved to `\core\shutdown_manager`. The legacy namespace will continue to work for the moment.

  For more information see [MDL-87046](https://tracker.moodle.org/browse/MDL-87046)
- Added clean_string() that prevents double escaping in Mustache templates

  For more information see [MDL-87066](https://tracker.moodle.org/browse/MDL-87066)
- When creating upgrade notes, the issue number will be inferred from the current Git branch name by default

  For more information see [MDL-87100](https://tracker.moodle.org/browse/MDL-87100)
- The `upgrade_ensure_not_running()` function has been deprecated and replaced
  with:

  - `\core\setup::warn_if_upgrade_is_running()`;
  - `\core\setup::ensure_upgrade_is_not_running()`; and
  - `\core\setup::is_upgrade_running()`.

  For more information see [MDL-87107](https://tracker.moodle.org/browse/MDL-87107)
- The CLI script used to terminate user sessions (kill_all_sessions.php) has been improved to make it safer and more flexible.  A new '--run' parameter has been introduced. Without '--run', the script performs a dry run making no changes. The script now supports targeted session termination using '--for-users' parameter.

  For more information see [MDL-87173](https://tracker.moodle.org/browse/MDL-87173)
- Added new `core\router\parameter\query_course` and `core\router\parameter\query_coursemodule` parameter types, to allow course IDs and course module IDs to be accepted as query string parameters for routes, and automatically converted into the corresponding objects and contexts.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)
- The __construct() method of the confirm_action class now accepts two optional new parameters: `$title` (string) to set the dialogue's heading, and `$dialogtype` (string) to specify the visual style of the action ('delete' for displaying the danger button).

  For more information see [MDL-87281](https://tracker.moodle.org/browse/MDL-87281)
- A new path_module parameter type for routing has been created

  For more information see [MDL-87283](https://tracker.moodle.org/browse/MDL-87283)
- Public require_login() function in moodlelib.php has been change to redirect users to a restricted page when the activity restrictions are visible.

  For more information see [MDL-87283](https://tracker.moodle.org/browse/MDL-87283)
- There is a new Behat `toast_message` named selector to more easily assert the presence of Toast messages on the page

  For more information see [MDL-87443](https://tracker.moodle.org/browse/MDL-87443)
- Added new `options` parameter to loadingicon.js functions for displaying the icon as `overlay`.

  For more information see [MDL-87517](https://tracker.moodle.org/browse/MDL-87517)
- The Checks API now supports multiple results being returned for a single instance of `\core\check\check`.

  To support this a new `get_results(): array;` method has been created which returns an array of `\core\check\result` objects.

  For more information see [MDL-87648](https://tracker.moodle.org/browse/MDL-87648)
- A new path_section parameter type for routing has been created

  For more information see [MDL-87671](https://tracker.moodle.org/browse/MDL-87671)
- Nodes from sections with visible restrictions have been added to the navigation tree

  For more information see [MDL-87671](https://tracker.moodle.org/browse/MDL-87671)
- New `\core\attribute\description` attribute, previously `\core_sms\description`, for representing a language string in code attributes

  For more information see [MDL-87799](https://tracker.moodle.org/browse/MDL-87799)
- A new JS module has been added to assist with deprecations.

  This has similar behaviour to the `\core\attribute\deprecated` attribute in PHP and respects the `developerdebug` setting for displaying deprecation warnings.

  To use:

  ```js
  import emitDeprecation from 'core/deprecated';

  const deprecatedMethod = () => {
      emitDeprecation('core/example::deprecatedMethod', {
          mdl: 'MDL-12345',
          since: '5.0',
          replacement: 'myNewMethod',
          reason: 'To support some new technology',
      });
  }
  ```

  When the item is _finally_ deprecated, meaning it has passed through the entire deprecation period and should now cause errors, passing the `final: true` option will cause this to Error instead of warning in the console.

  ```js
  import emitDeprecation from 'core/deprecated';

  const deprecatedMethod = () => {
      emitDeprecation('core/example::deprecatedMethod', {
          mdl: 'MDL-12345',
          since: '5.0',
          replacement: 'myNewMethod',
          reason: 'To support some new technology',
          final: true,
      });
  }
  ```

  A `emit` option may also be passed and allows the UI message to be suppressed for non-final deprecations.
  Items may be ignored by adding them to the `jsdeprecationignorelist` config setting, which is an array of strings matching the first argument passed to `emitDeprecation`.

  For more information see [MDL-87867](https://tracker.moodle.org/browse/MDL-87867)
- Added new metadata field to the page class for header-level information. Use this field to pass extra strings (like the activity dates) that need to be rendered adjacent to the activity header.

  For more information see [MDL-87931](https://tracker.moodle.org/browse/MDL-87931)
- The `core/toast` JS module now accepts a `visuallyHidden` configuration parameter to render visually hidden toast messages for screen reader users.

  For more information see [MDL-87993](https://tracker.moodle.org/browse/MDL-87993)

### Changed

- The `arg_separator.output` has been changed from a default of `amp;` to a default of `&` in line with PHP defaults.

  If you were previously relying on the legacy default when using
  `http_build_query()` then you should _actively_ specify the value as the third
  parameter, for example:

  ```
  http_build_query($formdata, '', '&amp;');
  ```

  For more information see [MDL-71368](https://tracker.moodle.org/browse/MDL-71368)
- The `\core\persistent::get_records(...)` class method now returns instances keyed by record ID

  For more information see [MDL-79574](https://tracker.moodle.org/browse/MDL-79574)
- The `core/drag_handle` template has been modified to use a native HTML button for a more accessible experience and a consistent look with other buttons on the page.

  For more information see [MDL-86846](https://tracker.moodle.org/browse/MDL-86846)
- The Hook Manager now uses localcache instead of caching via MUC.

  For more information see [MDL-87107](https://tracker.moodle.org/browse/MDL-87107)
- `\core\output\core_renderer::confirm()`'s `$displayoptions` parameter now also accepts a `headinglevel` option that developers can use to specify the heading level of the confirmation's heading. If not specified, the confirmation heading will be rendered in an `h4` tag.

  For more information see [MDL-87694](https://tracker.moodle.org/browse/MDL-87694)
- The following classes have been renamed and now support autoloading.

  The old names will be maintained without debugging until Moodle 6.0.

   | Old class name            | New class name                      |
   | ---                       | ---                                 |
   | `\phpunit_coverage_info`  | `\core\test\phpunit\coverage_info`  |
   | `\phpunit_event_mock`     | `\core\test\phpunit\event_mock`     |
   | `\phpunit_event_sink`     | `\core\test\phpunit\event_sink`     |
   | `\phpunit_message_sink`   | `\core\test\phpunit\message_sink`   |
   | `\phpunit_phpmailer_sink` | `\core\test\phpunit\phpmailer_sink` |
   | `\phpunit_util`           | `\core\test\phpunit\phpunit_util`   |
   | `\testing_util`           | `\core\test\testing_util`           |

  For more information see [MDL-87716](https://tracker.moodle.org/browse/MDL-87716)

### Deprecated

- The get_moodlenet_info() method has been deprecated and will be removed in a future release (See MDL-87934 for the final deprecation). There is no replacement for this method.

  For more information see [MDL-87350](https://tracker.moodle.org/browse/MDL-87350)

### Removed

- Removed `qtype_random` from core. `core\component::is_valid_plugin_name` has an additional check to ensure no-one can create a new plugin called qtype_random, as this would conflict with the support for restoring old backups.

  For more information see [MDL-73602](https://tracker.moodle.org/browse/MDL-73602)
- The following AMD modules have been removed following the final deprecation process. It is no longer possible or necessary to manually register modal types. See MDL-78324 for further details.

  - `core/modal_registry`
  - `core/modal_factory`

  For more information see [MDL-79182](https://tracker.moodle.org/browse/MDL-79182)
- The `moodle-core-notification-confirm` YUI module has been removed after an extensive deprecation period. Please use the AMD `core/modal` module as a replacement.

  For more information see [MDL-81962](https://tracker.moodle.org/browse/MDL-81962)
- The following feaetures of the `moodle-core-notification` YUI module have been removed after an extensive deprecation process.:

   - method: `keyDelegation`
   - property: `lightbox`

  There is no direct replacement for these features, but they were not widely used and their removal should not cause significant issues. If you were using these features, you will need to implement your own solutions for key delegation and lightbox functionality.

  For more information see [MDL-81962](https://tracker.moodle.org/browse/MDL-81962)
- Legacy constructors have been removed. These relate to PHP 4 and earlier.

  For more information see [MDL-82284](https://tracker.moodle.org/browse/MDL-82284)
- Removed $CFG->wwwrootendsinpublic flag to force users to configure their server accordingly.

  For more information see [MDL-87072](https://tracker.moodle.org/browse/MDL-87072)
- MoodleNet outbound sharing functionality has been removed. All classes, functions, web services, and entry files related to outbound sharing have been removed. The OAuth2 service type 'moodlenet' has also been removed. There is no replacement for this functionality as MoodleNet outbound sharing was an experimental feature that is being discontinued.

  For more information see [MDL-87350](https://tracker.moodle.org/browse/MDL-87350)
- The MoodleNet integration plugin (tool_moodlenet) has been removed from Moodle core. The public MoodleNet service (moodle.net) is being retired in April 2026. Sites using self-hosted MoodleNet instances can install the plugin from the Moodle HQ GitHub repository.

  For more information see [MDL-87351](https://tracker.moodle.org/browse/MDL-87351)
- The following functions have been removed from `public/lib/deprecatedlib.php` as part of the depreciation process:
  - `print_course_request_buttons()`
  - `cron_run()`
  - `cron_run_scheduled_tasks()`
  - `cron_run_adhoc_tasks()`
  - `cron_run_inner_scheduled_task()`
  - `cron_run_inner_adhoc_task()`
  - `cron_set_process_title()`
  - `cron_trace_time_and_memory()`
  - `cron_prepare_core_renderer()`
  - `cron_setup_user()`
  - `badges_get_oauth2_service_options()`
  - `theme_is_device_locked()`
  - `theme_get_locked_theme_for_device()`
  - `random_bytes_emulate()`
  - `plagiarism_get_file_results()`
  - `plagiarism_update_status()`
  - `calendar_top_controls()`
  - `calendar_get_link_previous()`
  - `calendar_get_link_next()`

  For more information see [MDL-87423](https://tracker.moodle.org/browse/MDL-87423)
- The `MOD_PURPOSE_INTERFACE` constant has been removed from `public/lib/moodlelib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)
- The `public/lib/classes/navigation/flat_navigation_node.php` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)
- The `public/question/qengine.js` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)
- - The `public/lib/amd/src/addblockmodal.js` file has been removed.
  - The `request()` has been removed from `public/lib/amd/src/pending.js`.
  - The `triggerSelector()` has been removed from `public/lib/amd/src/comboboxsearch/search_combobox.js`.
  - The `public/lib/classes/navigation/flat_navigation.php` file has been removed.
  - The following methods have been removed from `public/lib/classes/output/action_menu.php`:
    - `\core\output\action_menu::set_alignment()`
    - `\core\output\action_menu::set_constraint()`
  - The following methods have been removed from `public/lib/classes/output/core_renderer.php`:
    - `\core\output\core_renderer::activity_information()`
    - `\core\output\core_renderer::htmllize_file_tree()`
  - The `\core\output\action_menu\link::instance` property has been removed from `public/lib/classes/output/action_menu/link.php`.
  - The `\core\output\renderer_base::should_display_main_logo()` has been removed from `public/lib/classes/output/renderer_base.php`.
  - The `\core\task\manager::ensure_adhoc_task_qos()` has been removed from `public/lib/classes/task/manager.php`.
  - The following methods have been removed from `public/lib/classes/task/task_base.php`:
    - `\core\task\task_base::set_blocking()`
    - `\core\task\task_base::is_blocking()`
  - The `\core\moodlenet\activity_sender::share_activity()` has been removed from `public/lib/classes/moodlenet/activity_sender.php`.
  - The `\core\encryption::is_sodium_installed()` has been removed from `public/lib/classes/encryption.php`.
  - The `\core\hook\manager::is_deprecated_plugin_callback()` has been removed from `public/lib/classes/hook/manager.php`.
  - The `\core\report_helper::save_selected_report()` has been removed from `public/lib/classes/report_helper.php`.
  - The `\core_text::reset_caches()` has been removed from `public/lib/classes/text.php`.
  - The following methods have been removed from `public/lib/classes/useragent.php`:
    - `\core_useragent::get_device_type_list()`
    - `\core_useragent::get_device_type_theme()`
    - `\core_useragent::get_device_type_cfg_var_name()`
  - The `M.util.set_user_preference()` has been removed from `public/lib/javascript-static.js`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)
- - The `\core\output\action_menu::do_not_enhance()` has been removed from `public/lib/classes/output/action_menu.php`.
  - The following functions have been removed from `public/lib/javascript-static.js`:
    - `M.util.init_toggle_class_on_click()`
    - `M.util.focus_login_form()`
    - `M.util.focus_login_error()`
    - `checkall()`
    - `checknone()`
    - `select_all_in_element_with_id()`
    - `select_all_in()`
    - `deselect_all_in()`
    - `confirm_if()`
    - `findParentNode()`
    - `filterByParent()`
    - `fix_column_widths()`
    - `fix_column_width()`
    - `stripHTML()`
    - `M.form.init_smartselect()`

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)
- The `\admin_setting_configselect::output_select_html()` has been removed from `public/lib/adminlib.php`.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)
- The `relateduserid` key inside the `other` array has been removed.

  For more information see [MDL-87427](https://tracker.moodle.org/browse/MDL-87427)
- - The following files have been removed:
    - `public/lib/classes/event/content_viewed.php`
    - `public/lib/classes/exception/webservice_parameter_exception.php`
  - The `lightbox` attribute has been removed from `public/lib/yui/src/notification/js/dialogue.js`. - The following functions have been removed from `public/lib/deprecatedlib.php`:
    - `get_context_instance()`
    - `can_use_rotated_text()`
    - `get_system_context()`
    - `print_arrow()`

  For more information see [MDL-87427](https://tracker.moodle.org/browse/MDL-87427)

### Fixed

- `restore_qtype_plugin::unset_excluded_fields` now returns the modified questiondata structure,
  in order to support structures that contain arrays.
  If your qtype plugin overrides `restore_qtype_plugin::remove_excluded_question_data` without
  calling the parent method, you may need to modify your overridden method to use the returned
  value.

  For more information see [MDL-85975](https://tracker.moodle.org/browse/MDL-85975)
- When responding to pcntl signals, call existing signal handlers.

  For more information see [MDL-87079](https://tracker.moodle.org/browse/MDL-87079)

## 5.1

### Added

- The following classes have been renamed and now support autoloading.
  Existing classes are currently unaffected.

  | Old class name                  | New class name                                  |
  | ---                             | ---                                             |
  | `\breadcrumb_navigation_node`   | `\core\navigation\breadcrumb_navigation_node`   |
  | `\flat_navigation_node`         | `\core\navigation\flat_navigation_node`         |
  | `\flat_navigation`              | `\core\navigation\flat_navigation_node`         |
  | `\global_navigation_for_ajax`   | `\core\navigation\global_navigation_for_ajax`   |
  | `\global_navigation`            | `\core\navigation\global_navigation`            |
  | `\navbar`                       | `\core\navigation\navbar`                       |
  | `\navigation_cache`             | `\core\navigation\navigation_cache`             |
  | `\navigation_json`              | `\core\navigation\navigation_json`              |
  | `\navigation_node_collection`   | `\core\navigation\navigation_node_collection`   |
  | `\navigation_node`              | `\core\navigation\navigation_node`              |
  | `\settings_navigation_for_ajax` | `\core\navigation\settings_navigation_for_ajax` |
  | `\settings_navigation`          | `\core\navigation\settings_navigation`          |

  For more information see [MDL-82159](https://tracker.moodle.org/browse/MDL-82159)
- - Added is_site_registered_in_hub method in lib/classes/hub/api.php to
    check if the site is registered or not.
  - Added get_secret method in lib/classes/hub/registration.php to get site's secret.

  For more information see [MDL-83448](https://tracker.moodle.org/browse/MDL-83448)
- Added a new optional param to adhoc_task_failed and scheduled_task_failed to allow skipping log finalisation when called from a separate task.

  For more information see [MDL-84442](https://tracker.moodle.org/browse/MDL-84442)
- Add a new method has_valid_group in \core\report_helper that will return true or false depending if the user has a valid group. This is mainly false in case the user is not in any group in SEPARATEGROUPS. Used in report_log and report_loglive

  For more information see [MDL-84464](https://tracker.moodle.org/browse/MDL-84464)
- There is a new `core/page_title` Javascript module for manipulating the current page title

  For more information see [MDL-84804](https://tracker.moodle.org/browse/MDL-84804)
- Added support for configurable `aspectRatio` in charts rendered using Chart.js. This enables developers to control chart sizing more precisely via the `chart_base` API and the frontend renderer.

  For more information see [MDL-85158](https://tracker.moodle.org/browse/MDL-85158)
- Output classes can now implement the core\output\externable interface. This allows these classes to define methods for exporting their data in a format suitable for use in web services.

  For more information see [MDL-85509](https://tracker.moodle.org/browse/MDL-85509)
- The following functions have been replaced with class methods.

   | Old function name               | New method name                       |
   | ---                             | ---                                   |
   | `\ajax_capture_output()`        | `\core\ajax::capture_output()`        |
   | `\ajax_check_captured_output()` | `\core\ajax::check_captured_output()` |
  It is no longer necessary to include `lib/ajax/ajaxlib.php` in any code.

  For more information see [MDL-86168](https://tracker.moodle.org/browse/MDL-86168)
- The Behat `::execute()` method now accepts an array-style callable in addition to the string `classname::method` format.

  The following formats are now accepted:

  ```php
  // String format:
  $this->execute('behat_general::i_click_on', [...]);

  // Array format:
  $this->execute([behat_general::class,' i_click_on'], [...]);
  ```

  For more information see [MDL-86231](https://tracker.moodle.org/browse/MDL-86231)
- The following classes have been moved into namespaces and now support autoloading:

  | Old class name          | New class name                         |
  | ---                     | ---                                    |
  | `\core_xml_parser`      | `\core\xml_parser`                     |
  | `\xml_format_exception` | `\core\exception\xml_format_exception` |

  For more information see [MDL-86256](https://tracker.moodle.org/browse/MDL-86256)
- The `\externallib_advanced_testcase` has been replaced by `\core_external\tests\externallib_testcase` and is now autoloadable.

  For more information see [MDL-86283](https://tracker.moodle.org/browse/MDL-86283)

### Changed

- Changes were implemented to make `checkbox-toggleall` output component more inclusive:

  * Replace the references to `master` checkboxes with `toggler`.
  * Replace the references to `slave` checkboxes with `target`.

  For more information see [MDL-79756](https://tracker.moodle.org/browse/MDL-79756)
- The `\core\attribute\deprecated` attribute constructor `$replacement` parameter now defaults to null, and can be omitted

  For more information see [MDL-84531](https://tracker.moodle.org/browse/MDL-84531)
- The `core_plugin_manager::plugintype_name[_plural]` methods now require language strings for plugin types always be defined via `type_<type>` and `type_<type>_plural` language strings

  For more information see [MDL-84948](https://tracker.moodle.org/browse/MDL-84948)
- Added a new `\core\deprecation::emit_deprecation()` method which should be used in places where a deprecation is known to occur. This method will throw debugging if no deprecation notice was found, for example:
  ```php
  public function deprecated_method(): void {
      \core\deprecation::emit_deprecation([self::class, __FUNCTION__]);
  }
  ```

  For more information see [MDL-85897](https://tracker.moodle.org/browse/MDL-85897)
- The `\core\output\local\dropdown\dialog` class constructor now accepts a `$definition['autoclose']` parameter to define autoclose behaviour of the element

  For more information see [MDL-86015](https://tracker.moodle.org/browse/MDL-86015)
- The default PHPUnit configuration now enables the following properties, ensuring PHP warnings will cause test failures (restoring pre-PHPUnit version 10 behaviour):

  * `failOnDeprecation`
  * `failOnWarning`

  For more information see [MDL-86311](https://tracker.moodle.org/browse/MDL-86311)

### Deprecated

- The following function has been deprecated and should no longer be used: `file_encode_url`. Please consider using the `core\url` factory methods instead.

  For more information see [MDL-31071](https://tracker.moodle.org/browse/MDL-31071)
- The following `core/checkbox-toggleall` templates have been deprecated:

  - `core/checkbox-toggleall-master-button` - This is replaced with `core/checkbox-toggleall-toggler-button`
  - `core/checkbox-toggleall-master` - This is replaced with `core/checkbox-toggleall-toggler`
  - `core/checkbox-toggleall-slave` - This is replaced with `core/checkbox-toggleall-target`

  The following items in the `core/checkbox-toggleall` JS module have been deprecated:

  - Method:
      - `updateSlavesFromMasterState()` - This is replaced with `updateTargetsFromTogglerState()`.

  - Usage of the following selectors:
      - `data-toggle=master` - This is replaced with `data-toggle=toggler`.
      - `data-toggle=slave` - This is replaced with `data-toggle=target`.

  The usage of these selectors will continue to be supported until they are removed by final deprecation. In the meantime, a deprecation warning in the JavaScript console will be shown if usage of these selectors is detected.

  For more information see [MDL-79756](https://tracker.moodle.org/browse/MDL-79756)
- The following global constants have been deprecated in favour of class
  constants:

   | Old constant                       | New constant                                              |
   | ---                                | ---                                                       |
   | `NAVIGATION_CACHE_NAME`            | `\core\navigation\navigation_node::CACHE_NAME`            |
   | `NAVIGATION_SITE_ADMIN_CACHE_NAME` | `\core\navigation\navigation_node::SITE_ADMIN_CACHE_NAME` |

  For more information see [MDL-82159](https://tracker.moodle.org/browse/MDL-82159)
- The `user_preference_allow_ajax_update()` has been removed. It was deprecated without replacement in Moodle 4.3.

  For more information see [MDL-86168](https://tracker.moodle.org/browse/MDL-86168)
- The `xmlize()` method from `lib/xmlize.php` has been deprecated, please instead use the `\core\xml_parser` class

  For more information see [MDL-86256](https://tracker.moodle.org/browse/MDL-86256)
- In toggle.mustache `dataattributes` parameter is deprecated. Use `extraattributes` instead

  For more information see [MDL-86990](https://tracker.moodle.org/browse/MDL-86990)

### Removed

- Final deprecation of device related theme methods. The following two methods have been removed from the core_useragent class:
    - core_useragent::get_device_type_theme
    - core_useragent::get_device_type_cfg_var_name

  For more information see [MDL-78375](https://tracker.moodle.org/browse/MDL-78375)
- Final deprecation of removing the legacy theme settings. The following method has been removed:
    - core_useragent::get_device_type_list()
  The following classes have been removed:
    - core_adminpresets\local\setting\adminpresets_admin_setting_devicedetectregex
    - admin_setting_devicedetectregex

  For more information see [MDL-79052](https://tracker.moodle.org/browse/MDL-79052)
- Removed `core\hook\manager::is_deprecated_plugin_callback()` in favor of `core\hook\manager::get_hooks_deprecating_plugin_callback()`.

  For more information see [MDL-80327](https://tracker.moodle.org/browse/MDL-80327)

## 5.0

### Added

- The `core/sortable_list` Javascript module now emits native events, removing the jQuery dependency from calling code that wants to listen for the events. Backwards compatibility with existing code using jQuery is preserved

  For more information see [MDL-72293](https://tracker.moodle.org/browse/MDL-72293)
- `\core\output\activity_header` now uses the `is_title_allowed()` method when setting the title in the constructor.

  This method has been improved to give priority to the 'notitle' option in the theme config for the current page layout, over the top-level option in the theme.

  For example, the Boost theme sets `$THEME->activityheaderconfig['notitle'] = true;` by default, but in its `secure` pagelayout, it has `'notitle' = false`.
  This prevents display of the title in all layouts except `secure`.

  For more information see [MDL-75610](https://tracker.moodle.org/browse/MDL-75610)
- Behat now supports email content verification using Mailpit.
  You can check the contents of an email using the step `Then the email to "user@example.com" with subject containing "subject" should contain "content".`
  To use this feature:
  1. Ensure that Mailpit is running
  2. Define the following constants in your `config.php`:
      - `TEST_EMAILCATCHER_MAIL_SERVER` - The Mailpit server address (e.g. `0.0.0.0:1025`)
      - `TEST_EMAILCATCHER_API_SERVER` - The Mailpit API server (qe.g. `http://localhost:8025`)

  3. Ensure that the email catcher is set up using the step `Given an email catcher server is configured`.

  For more information see [MDL-75971](https://tracker.moodle.org/browse/MDL-75971)
- A new core\ip_utils::normalize_internet_address() method is created to sanitize an IP address, a range of IP addresses, a domain name or a wildcard domain matching pattern.

  Moodle previously allowed entries such as 192.168. or .moodle.org for certain variables (eg: $CFG->proxybypass). Since MDL-74289, these formats are no longer allowed. This method converts this informations into an authorized format. For example, 192.168. becomes 192.168.0.0/16 and .moodle.org becomes *.moodle.org.

  Also a new core\ip_utils::normalize_internet_address_list() method is created. Based on core\ip_utils::normalize_internet_address(), this method normalizes a string containing a series of Internet addresses.

  For more information see [MDL-79121](https://tracker.moodle.org/browse/MDL-79121)
- The stored progress API has been updated. The `\core\output\stored_progress_bar` class has
  now has a `store_pending()` method, which will create a record for the stored process, but
  without a start time or progress percentage.
  `\core\task\stored_progress_task_trait` has been updated with a new `initialise_stored_progress()` method,
  which will call `store_pending()` for the task's progress bar. This allows the progress bar to be displayed
  in a "pending" state, to show that a process has been queued but not started.

  For more information see [MDL-81714](https://tracker.moodle.org/browse/MDL-81714)
- A new `\core\output\task_indicator` component has been added to display a progress bar and message
  for a background task using `\core\task\stored_progress_task_trait`. See the "Task indicator"
  page in the component library for usage details.

  For more information see [MDL-81714](https://tracker.moodle.org/browse/MDL-81714)
- The deprecated implementation in course/view.php, which uses the extern_server_course function to handle routing between internal and external courses, can be improved by utilizing the Hook API. This enhancement is essential for a project involving multiple universities, as the Hook API provides a more generalized and flexible approach to route users to external courses from within other plugins.

  For more information see [MDL-83473](https://tracker.moodle.org/browse/MDL-83473)
- Add after_role_switched hook that is triggered when we switch role to a new role in a course.

  For more information see [MDL-83542](https://tracker.moodle.org/browse/MDL-83542)
- New generic collapsable section output added. Use core\output\local\collapsable_section or include the core/local/collapsable_section template to use it. See the full documentation in the component library.

  For more information see [MDL-83869](https://tracker.moodle.org/browse/MDL-83869)
- A new method get_instance_record has been added to cm_info object so core can get the activity table record without using the $DB object every time. Also, the method caches de result so getting more than once per execution is much faster.

  For more information see [MDL-83892](https://tracker.moodle.org/browse/MDL-83892)
- Now lib/templates/select_menu.mustache has a new integer headinglevel context value to specify the heading level to keep the header accessibility when used as a tertiary navigation.

  For more information see [MDL-84208](https://tracker.moodle.org/browse/MDL-84208)
- The public method `get_slashargument` has been added to the `url` class.

  For more information see [MDL-84351](https://tracker.moodle.org/browse/MDL-84351)
- The new PHP enum core\output\local\properties\iconsize can be used to limit the amount of icons sizes an output component can use. The enum has the same values available in the theme_boost scss.

  For more information see [MDL-84555](https://tracker.moodle.org/browse/MDL-84555)
- A new method, `core_text::trim_ctrl_chars()`, has been introduced to clean control characters from text. This ensures cleaner input handling and prevents issues caused by invisible or non-printable characters

  For more information see [MDL-84907](https://tracker.moodle.org/browse/MDL-84907)

### Changed

- The {user_preferences}.value database field is now TEXT instead of CHAR. This means that any queries with a condition on this field in a WHERE or JOIN statement will need updating to use `$DB->sql_compare_text()`. See the `$newusers` query in `\core\task\send_new_users_password_task::execute` for an example.

  For more information see [MDL-46739](https://tracker.moodle.org/browse/MDL-46739)
- The `core_renderer::tag_list` function now has a new parameter named `displaylink`. When `displaylink` is set to `true`, the tag name will be displayed as a clickable hyperlink. Otherwise, it will be rendered as plain text.

  For more information see [MDL-75075](https://tracker.moodle.org/browse/MDL-75075)
- All uses of the following PHPUnit methods have been removed as these methods are
  deprecated upstream without direct replacement:

  - `withConsecutive`
  - `willReturnConsecutive`
  - `onConsecutive`

  Any plugin using these methods must update their uses.

  For more information see [MDL-81308](https://tracker.moodle.org/browse/MDL-81308)
- PHPSpreadSheet has been updated to version 4.0.0.

  All library usage should be via the Moodle wrapper and no change should be required.

  For more information see [MDL-81664](https://tracker.moodle.org/browse/MDL-81664)
- The Moodle subplugins.json format has been updated to accept a new `subplugintypes` object.

  This should have the same format as the current `plugintypes` format, except that the paths should be relative to the _plugin_ root instead of the Moodle document root.

  Both options can co-exist, but if both are present they must be kept in-sync.

  ```json
  {
      "subplugintypes": {
          "tiny": "plugins"
      },
      "plugintypes": {
          "tiny": "lib/editor/tiny/plugins"
      }
  }
  ```

  For more information see [MDL-83705](https://tracker.moodle.org/browse/MDL-83705)
- The behat/gherkin has been updated to 4.11.0 which introduces a breaking change where backslashes in feature files need to be escaped.

  For more information see [MDL-83848](https://tracker.moodle.org/browse/MDL-83848)
- The following test classes have been moved into autoloadable locations:

  | Old location | New classname |
  | --- | --- |
  | `\core\tests\route_testcase` | `\core\tests\router\route_testcase` |
  | `\core\router\mocking_route_loader` | `\core\tests\router\mocking_route_loader` |

  For more information see [MDL-83968](https://tracker.moodle.org/browse/MDL-83968)
- Analytics is now disabled by default on new installs.

  For more information see [MDL-84107](https://tracker.moodle.org/browse/MDL-84107)

### Deprecated

- The methods `want_read_slave` and `perf_get_reads_slave` in `lib/dml/moodle_database.php` have been deprecated in favour of renamed versions that substitute `slave` for `replica`.

  For more information see [MDL-71257](https://tracker.moodle.org/browse/MDL-71257)
- The trait `moodle_read_slave_trait` has been deprecated in favour of a functionally identical version called `moodle_read_replica_trait`. The renamed trait substitutes the terminology of `slave` with `replica`, and `master` with `primary`.

  For more information see [MDL-71257](https://tracker.moodle.org/browse/MDL-71257)
- question_make_default_categories()

  No longer creates a default category in either CONTEXT_SYSTEM, CONTEXT_COURSE, or CONTEXT_COURSECAT.
  Superceded by question_get_default_category which can optionally create one if it does not exist.

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)
- question_delete_course()

  No replacement. Course contexts no longer hold question categories.

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)
- question_delete_course_category()

  Course category contexts no longer hold question categories.

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)
- The 'core_renderer::sr_text()' function has been deprecated, use 'core_renderer::visually_hidden_text()' instead.

  For more information see [MDL-81825](https://tracker.moodle.org/browse/MDL-81825)
- The function imagecopybicubic() is now deprecated. The GD lib is a strict requirement, so use imagecopyresampled() instead.

  For more information see [MDL-84449](https://tracker.moodle.org/browse/MDL-84449)

### Removed

- moodle_process_email() has been deprecated with the removal of the unused and non-functioning admin/process_email.php.

  For more information see [MDL-61232](https://tracker.moodle.org/browse/MDL-61232)
- The method `site_registration_form::add_select_with_email()` has been finally deprecated and will now throw an exception if called.

  For more information see [MDL-71472](https://tracker.moodle.org/browse/MDL-71472)
- Remove support deprecated boolean 'primary' parameter in \core\output\single_button. The 4th parameter is now a string and not a boolean (the use was to set it to true to have a primary button)

  For more information see [MDL-75875](https://tracker.moodle.org/browse/MDL-75875)
- Final removal of the following constants/methods from the `\core\encyption` class, removing support for OpenSSL fallback:

  - `METHOD_OPENSSL`
  - `OPENSSL_CIPHER`
  - `is_sodium_installed`

  For more information see [MDL-78869](https://tracker.moodle.org/browse/MDL-78869)
- Final deprecation of core_renderer\activity_information()

  For more information see [MDL-78926](https://tracker.moodle.org/browse/MDL-78926)
- Final removal of `share_activity()` in `core\moodlenet\activity_sender`, please use `share_resource()` instead.

  For more information see [MDL-79086](https://tracker.moodle.org/browse/MDL-79086)
- Final deprecation of methods `task_base::is_blocking` and `task_base::set_blocking`.

  For more information see [MDL-81509](https://tracker.moodle.org/browse/MDL-81509)
- - Remove php-enum library. - It was a dependency of zipstream, but is no longer required as this
    functionality has been replaced by native PHP functionality.

  For more information see [MDL-82825](https://tracker.moodle.org/browse/MDL-82825)
- Oracle support has been removed in LMS

  For more information see [MDL-83172](https://tracker.moodle.org/browse/MDL-83172)
- The Atto HTML editor has been removed from core, along with all standard
  subplugins.

  The editor is available for continued use in the Plugins Database.

  For more information see [MDL-83282](https://tracker.moodle.org/browse/MDL-83282)
- Support for `subplugins.php` files has been removed. All subplugin metadata must be created in a `subplugins.json` file.

  For more information see [MDL-83703](https://tracker.moodle.org/browse/MDL-83703)
- set_alignment(), set_constraint() and do_not_enhance() functions have been fully removed from action_menu class.

  For more information see [MDL-83765](https://tracker.moodle.org/browse/MDL-83765)
- The `core_output_load_fontawesome_icon_map` web service has been fully removed and replaced by `core_output_load_fontawesome_icon_system_map`

  For more information see [MDL-84036](https://tracker.moodle.org/browse/MDL-84036)
- Final deprecation and removal of \core\event\course_module_instances_list_viewed

  For more information see [MDL-84593](https://tracker.moodle.org/browse/MDL-84593)

### Fixed

- url class now correctly supports multi level query parameter parsing and output.

  This was previously supported in some methods such as get_query_string, but not others. This has been fixed to be properly supported.

  For example https://example.moodle.net?test[2]=a&test[0]=b will be parsed as ['test' => [2 => 'a', 0 => 'b']]

  All parameter values that are not arrays are casted to strings.

  For more information see [MDL-77293](https://tracker.moodle.org/browse/MDL-77293)

## 4.5

### Added

- A new method, `\core_user::get_name_placeholders()`, has been added to return an array of user name fields.

  For more information see [MDL-64148](https://tracker.moodle.org/browse/MDL-64148)
- The following classes have been renamed and now support autoloading.
  Existing classes are currently unaffected.

  | Old class name     | New class name     |
  | ---                | ---                |
  | `\core_component`  | `\core\component`  |

  For more information see [MDL-66903](https://tracker.moodle.org/browse/MDL-66903)
- Added the ability for unit tests to autoload classes in the `\[component]\tests\`
  namespace from the `[path/to/component]/tests/classes` directory.

  For more information see [MDL-66903](https://tracker.moodle.org/browse/MDL-66903)
- Added a helper to load fixtures from a components `tests/fixtures/` folder:

  ```php
  advanced_testcase::load_fixture(string $component, string $fixture): void;
  ```

  For more information see [MDL-66903](https://tracker.moodle.org/browse/MDL-66903)
- Redis session cache has been improved to make a single call where two were used before.

  For more information see [MDL-69684](https://tracker.moodle.org/browse/MDL-69684)
- Added stored progress bars

  For more information see [MDL-70854](https://tracker.moodle.org/browse/MDL-70854)
- Two new functions have been introduced in the `\moodle_database` class:
  - `\moodle_database::get_counted_records_sql()`
  - `\moodle_database::get_counted_recordset_sql()`

  These methods are compatible with all databases.

  They will check the current running database engine and apply the `COUNT` window function if it is supported,
  otherwise, they will use the usual `COUNT` function.

  The `COUNT` window function optimization is applied to the following databases:
  - PostgreSQL
  - MariaDB
  - Oracle

  Note: MySQL and SQL Server do not use this optimization due to insignificant performance differences before and
  after the improvement.

  For more information see [MDL-78030](https://tracker.moodle.org/browse/MDL-78030)
- The `after_config()` callback has been converted to a hook, `\core\hook\after_config`.

  For more information see [MDL-79011](https://tracker.moodle.org/browse/MDL-79011)
- The `\core\output\select_menu` widget now supports rendering dividers between menu options. Empty elements (`null` or empty strings) within the array of options are considered and rendered as dividers in the dropdown menu.

  For more information see [MDL-80747](https://tracker.moodle.org/browse/MDL-80747)
- The `\core\output\select_menu` widget now supports a new feature: inline labels. You can render the label inside the combobox widget by passing `true` to the `$inlinelabel` parameter when calling the `->set_label()` method.

  For more information see [MDL-80747](https://tracker.moodle.org/browse/MDL-80747)
- A new hook called `\core\hook\output\after_http_headers` has been created. This hook allow plugins to modify the content after headers are sent.

  For more information see [MDL-80890](https://tracker.moodle.org/browse/MDL-80890)
- The following classes have been renamed.
  Existing classes are currently unaffected.

  | Old class name  | New class name  |
  | ---             | ---             |
  | `\core_user`    | `\core\user`    |

  For more information see [MDL-81031](https://tracker.moodle.org/browse/MDL-81031)
- New DML constant `SQL_INT_MAX` to define the size of a large integer with cross database platform support.

  For more information see [MDL-81282](https://tracker.moodle.org/browse/MDL-81282)
- Added a new `exception` L2 Namespace to APIs.

  For more information see [MDL-81903](https://tracker.moodle.org/browse/MDL-81903)
- Added a mechanism to support autoloading of legacy class files.
  This will help to reduce the number of `require_once` calls in the codebase, and move away from the use of monolithic libraries.

  For more information see [MDL-81919](https://tracker.moodle.org/browse/MDL-81919)
- The following exceptions are now also available in the `\core\exception` namespace:

    - `\coding_exception`
    - `\file_serving_exception`
    - `\invalid_dataroot_permissions`
    - `\invalid_parameter_exception`
    - `\invalid_response_exception`
    - `\invalid_state_exception`
    - `\moodle_exception`
    - `\require_login_exception`
    - `\require_login_session_timeout_exception`
    - `\required_capability_exception`
    - `\webservice_parameter_exception`

  For more information see [MDL-81919](https://tracker.moodle.org/browse/MDL-81919)
- The following classes are now also available in the `\core\` namespace and support autoloading:

  | Old class name       | New class name            |
  | ---                  | ---                       |
  | `\emoticon_manager`  | `\core\emoticon_manager`  |
  | `\lang_string`       | `\core\lang_string`       |

  For more information see [MDL-81920](https://tracker.moodle.org/browse/MDL-81920)
- The following classes have been renamed and now support autoloading.
  Existing classes are currently unaffected.

  | Old class name               | New class name                                          |
  | ---                          | ---                                                     |
  | `\moodle_url`                | `\core\url`                                             |
  | `\progress_trace`            | `\core\output\progress_trace`                           |
  | `\combined_progress_trace`   | `\core\output\progress_trace\combined_progress_trace`   |
  | `\error_log_progress_trace`  | `\core\output\progress_trace\error_log_progress_trace`  |
  | `\html_list_progress_trace`  | `\core\output\progress_trace\html_list_progress_trace`  |
  | `\html_progress_trace`       | `\core\output\progress_trace\html_progress_trace`       |
  | `\null_progress_trace`       | `\core\output\progress_trace\null_progress_trace`       |
  | `\progress_trace_buffer`     | `\core\output\progress_trace\progress_trace_buffer`     |
  | `\text_progress_trace`       | `\core\output\progress_trace\text_progress_trace`       |

  For more information see [MDL-81960](https://tracker.moodle.org/browse/MDL-81960)
- The following classes are now also available in the following new
  locations. They will continue to work in their old locations:

  | Old classname                              | New classname                                                      |
  | ---                                        | ---                                                                |
  | `\action_link`                             | `\core\output\action_link`                                         |
  | `\action_menu_filler`                      | `\core\output\action_menu\filler`                                  |
  | `\action_menu_link_primary`                | `\core\output\action_menu\link_primary`                            |
  | `\action_menu_link_secondary`              | `\core\output\action_menu\link_secondary`                          |
  | `\action_menu_link`                        | `\core\output\action_menu\link`                                    |
  | `\action_menu`                             | `\core\output\action_menu`                                         |
  | `\block_contents`                          | `\core_block\output\block_contents`                                |
  | `\block_move_target`                       | `\core_block\output\block_move_target`                             |
  | `\component_action`                        | `\core\output\actions\component_action`                            |
  | `\confirm_action`                          | `\core\output\actions\confirm_action`                              |
  | `\context_header`                          | `\core\output\context_header`                                      |
  | `\core\output\local\action_menu\subpanel`  | `\core\output\action_menu\subpanel`                                |
  | `\core_renderer_ajax`                      | `\core\output\core_renderer_ajax`                                  |
  | `\core_renderer_cli`                       | `\core\output\core_renderer_cli`                                   |
  | `\core_renderer_maintenance`               | `\core\output\core_renderer_maintenance`                           |
  | `\core_renderer`                           | `\core\output\core_renderer`                                       |
  | `\custom_menu_item`                        | `\core\output\custom_menu_item`                                    |
  | `\custom_menu`                             | `\core\output\custom_menu`                                         |
  | `\file_picker`                             | `\core\output\file_picker`                                         |
  | `\flexible_table`                          | `\core_table\flexible_table`                                       |
  | `\fragment_requirements_manager`           | `\core\output\requirements\fragment_requirements_manager`          |
  | `\help_icon`                               | `\core\output\help_icon`                                           |
  | `\html_table_cell`                         | `\core_table\output\html_table_cell`                               |
  | `\html_table_row`                          | `\core_table\output\html_table_row`                                |
  | `\html_table`                              | `\core_table\output\html_table`                                    |
  | `\html_writer`                             | `\core\output\html_writer`                                         |
  | `\image_icon`                              | `\core\output\image_icon`                                          |
  | `\initials_bar`                            | `\core\output\initials_bar`                                        |
  | `\js_writer`                               | `\core\output\js_writer`                                           |
  | `\page_requirements_manager`               | `\core\output\requirements\page_requirements_manager`              |
  | `\paging_bar`                              | `\core\output\paging_bar`                                          |
  | `\pix_emoticon`                            | `\core\output\pix_emoticon`                                        |
  | `\pix_icon_font`                           | `\core\output\pix_icon_font`                                       |
  | `\pix_icon_fontawesome`                    | `\core\output\pix_icon_fontawesome`                                |
  | `\pix_icon`                                | `\core\output\pix_icon`                                            |
  | `\plugin_renderer_base`                    | `\core\output\plugin_renderer_base`                                |
  | `\popup_action`                            | `\core\output\actions\popup_action`                                |
  | `\preferences_group`                       | `\core\output\preferences_group`                                   |
  | `\preferences_groups`                      | `\core\output\preferences_groups`                                  |
  | `\progress_bar`                            | `\core\output\progress_bar`                                        |
  | `\renderable`                              | `\core\output\renderable`                                          |
  | `\renderer_base`                           | `\core\output\renderer_base`                                       |
  | `\renderer_factory_base`                   | `\core\output\renderer_factory\renderer_factory_base`              |
  | `\renderer_factory`                        | `\core\output\renderer_factory\renderer_factory_interface`         |
  | `\single_button`                           | `\core\output\single_button`                                       |
  | `\single_select`                           | `\core\output\single_select`                                       |
  | `\standard_renderer_factory`               | `\core\output\renderer_factory\standard_renderer_factory`          |
  | `\table_dataformat_export_format`          | `\core_table\dataformat_export_format`                             |
  | `\table_default_export_format_parent`      | `\core_table\base_export_format`                                   |
  | `\table_sql`                               | `\core_table\sql_table`                                            |
  | `\tabobject`                               | `\core\output\tabobject`                                           |
  | `\tabtree`                                 | `\core\output\tabtree`                                             |
  | `\templatable`                             | `\core\output\templatable`                                         |
  | `\theme_config`                            | `\core\output\theme_config`                                        |
  | `\theme_overridden_renderer_factory`       | `\core\output\renderer_factory\theme_overridden_renderer_factory`  |
  | `\url_select`                              | `\core\output\url_select`                                          |
  | `\user_picture`                            | `\core\output\user_picture`                                        |
  | `\xhtml_container_stack`                   | `\core\output\xhtml_container_stack`                               |
  | `\YUI_config`                              | `\core\output\requirements\yui`                                    |

  For more information see [MDL-82183](https://tracker.moodle.org/browse/MDL-82183)
- A new method, `\core\output\::get_deprecated_icons()`, has been added to the `icon_system` class. All deprecated icons should be registered through this method.
  Plugins can implement a callback to `pluginname_get_deprecated_icons()` to register their deprecated icons too.
  When `$CFG->debugpageinfo` is enabled, a console message will display a list of the deprecated icons.

  For more information see [MDL-82212](https://tracker.moodle.org/browse/MDL-82212)
- Two new optional parameters have been added to the `\core\output\notification` constructor:
  - `null|string $title` - `null|string $icon`

  For more information see [MDL-82297](https://tracker.moodle.org/browse/MDL-82297)
- A new method, `\url_select::set_disabled_option()`, has been added to enable or disable an option from its url (the key for the option).

  For more information see [MDL-82490](https://tracker.moodle.org/browse/MDL-82490)
- A new static method, `\advanced_testcase::get_fixture_path()`, has been added to enable unit tests to fetch the path to a fixture.

  For more information see [MDL-82627](https://tracker.moodle.org/browse/MDL-82627)
- A new static method, `\advanced_testcase::get_mocked_http_client()`, has been added to allow unit tests to mock the `\core\http_client` and update the DI container.

  For more information see [MDL-82627](https://tracker.moodle.org/browse/MDL-82627)
- The Moodle autoloader should now be registered using `\core\component::register_autoloader` rather than manually doing so in any exceptional location which requires it.
  Note: It is not normally necessary to include the autoloader manually, as it is registered automatically when the Moodle environment is bootstrapped.

  For more information see [MDL-82747](https://tracker.moodle.org/browse/MDL-82747)
- A new JS module for interacting with the Routed REST API has been introduced.
  For more information see the documentation in the `core/fetch` module.

  For more information see [MDL-82778](https://tracker.moodle.org/browse/MDL-82778)
- The `\section_info` class now includes a new method `\section_info::get_sequence_cm_infos()` that retrieves all `\cm_info` instances associated with the course section.

  For more information see [MDL-82845](https://tracker.moodle.org/browse/MDL-82845)
- When rendering a renderable located within a namespace, the namespace
  will now be included in the renderer method name with double-underscores
  separating the namespace parts.

  Note: Only those renderables within an `output` namespace will be
  considered, for example `\core\output\action_menu\link` and only the
  parts of the namespace after `output` will be included.

  The following are examples of the new behaviour:

  | Renderable name                          | Renderer method name                |
  | ---                                      | ---                                 |
  | `\core\output\action_menu\link`          | `render_action_menu__link`          |
  | `\core\output\action_menu\link_primary`  | `render_action_menu__link_primary`  |
  | `\core\output\action\menu\link`          | `render_action__menu__link`         |
  | `\core\output\user_menu\link`            | `render_user_menu__link`            |

  For more information see [MDL-83164](https://tracker.moodle.org/browse/MDL-83164)

### Changed

- The minimum Redis server version is now 2.6.12. The minimum PHP Redis extension version is now 2.2.4.

  For more information see [MDL-69684](https://tracker.moodle.org/browse/MDL-69684)
- The class autoloader has been moved to an earlier point in the Moodle bootstrap.

  Autoloaded classes are now available to scripts using the `ABORT_AFTER_CONFIG` constant.

  For more information see [MDL-80275](https://tracker.moodle.org/browse/MDL-80275)
- The `\core\dataformat::get_format_instance()` method is now public, and can be used to retrieve a writer instance for a given dataformat.

  For more information see [MDL-81781](https://tracker.moodle.org/browse/MDL-81781)
- The `\get_home_page()` function can now return new constant `HOMEPAGE_URL`, applicable when a third-party hook has extended the default homepage options for the site.

  A new function, `\get_default_home_page_url()` has been added which will return the correct URL when this constant is returned.

  For more information see [MDL-82066](https://tracker.moodle.org/browse/MDL-82066)

### Deprecated

- The following method has been deprecated and should no longer be used: `reset_password_and_mail`. Please consider using `setnew_password_and_mail` as a replacement.

  For more information see [MDL-64148](https://tracker.moodle.org/browse/MDL-64148)
- - The following methods have been finally deprecated and removed:
    - `\plagiarism_plugin::get_configs()`
    - `\plagiarism_plugin::get_file_results()`
    - `\plagiarism_plugin::update_status()`, please use `{plugin name}_before_standard_top_of_body_html` instead.
  - Final deprecation and removal of `\plagiarism_get_file_results()`. Please use `\plagiarism_get_links()` instead.
  - Final deprecation and removal of `\plagiarism_update_status()`. Please use `\{plugin name}_before_standard_top_of_body_html()` instead.

  For more information see [MDL-71326](https://tracker.moodle.org/browse/MDL-71326)
- `\moodle_list` and `\list_item` were only used by `qbank_managecategories`, and these usages have been removed, so these classes, and the `lib/listlib.php` file have now been deprecated. This method was the only usage of the `QUESTION_PAGE_LENGTH` constant, which was defined in `question_category_object.php`, and so is also now deprecated.

  For more information see [MDL-72397](https://tracker.moodle.org/browse/MDL-72397)
- The `$timeout` property of the `\navigation_cache` class has been deprecated.

  For more information see [MDL-79628](https://tracker.moodle.org/browse/MDL-79628)
- The following classes are deprecated as they are handled by core_sms API and smsgateway_aws plugin:
  - `\core\aws\admin_settings_aws_region`
  - `\core\aws\aws_helper`
  - `\core\aws\client_factory`

  For more information see [MDL-80962](https://tracker.moodle.org/browse/MDL-80962)
- The following methods have been deprecated, existing usage should switch to use the secure `\core\encryption::encrypt()` and `\core\encryption::decrypt()` static methods:

  - `\rc4encrypt()`
  - `\rc4decrypt()`
  - `\endecrypt()`

  For more information see [MDL-81940](https://tracker.moodle.org/browse/MDL-81940)
- The following method has been deprecated and should not be used any longer: `\print_grade_menu()`.

  For more information see [MDL-82157](https://tracker.moodle.org/browse/MDL-82157)
- The following files and their contents have been deprecated:

  - `lib/soaplib.php`
  - `lib/tokeniserlib.php`

  For more information see [MDL-82191](https://tracker.moodle.org/browse/MDL-82191)
- The following functions have been initially deprecated:

  - `\get_core_subsystems()`
  - `\get_plugin_types()`
  - `\get_plugin_list()`
  - `\get_plugin_list_with_class()`
  - `\get_plugin_directory()`
  - `\normalize_component()`
  - `\get_component_directory()`
  - `\get_context_instance()`

  Note: These methods have been deprecated for a long time, but previously did not emit any deprecation notice.

  For more information see [MDL-82287](https://tracker.moodle.org/browse/MDL-82287)
- The following methods have been finally deprecated and will now throw an exception if called:

  - `\get_context_instance()`
  - `\can_use_rotated_text()`
  - `\get_system_context()`
  - `\print_arrow()`

  For more information see [MDL-82287](https://tracker.moodle.org/browse/MDL-82287)
- The `global_navigation::load_section_activities` method is now deprecated and replaced by `global_navigation::load_section_activities_navigation`.

  For more information see [MDL-82845](https://tracker.moodle.org/browse/MDL-82845)
- The following renderer methods have been deprecated from the core
  renderer:

  | method                               | replacement                           |
  | ---                                  | ---                                   |
  | `render_action_menu_link`            | `render_action_menu__link`            |
  | `render_action_menu_link_primary`    | `render_action_menu__link_primary`    |
  | `render_action_menu_link_secondary`  | `render_action_menu__link_secondary`  |
  | `render_action_menu_filler`          | `render_action_menu__filler`          |

  For more information see [MDL-83164](https://tracker.moodle.org/browse/MDL-83164)

### Removed

- The previously deprecated function `search_generate_text_SQL` has been removed and can no longer be used.

  For more information see [MDL-48940](https://tracker.moodle.org/browse/MDL-48940)
- The previously deprecated function `\core_text::reset_caches()` has been removed and can no longer be used.

  For more information see [MDL-71748](https://tracker.moodle.org/browse/MDL-71748)
- The following previously deprecated methods have been removed and can no longer be used:
    - `\renderer_base::should_display_main_logo()`

  For more information see [MDL-73165](https://tracker.moodle.org/browse/MDL-73165)
- Final deprecation of `\print_error()`. Please use the `\moodle_exception` class instead.

  For more information see [MDL-74484](https://tracker.moodle.org/browse/MDL-74484)
- Final deprecation of `\core\task\manager::ensure_adhoc_task_qos()`.

  For more information see [MDL-74843](https://tracker.moodle.org/browse/MDL-74843)
- Support for the deprecated block and activity namespaces `<component>\local\views\secondary`, which supported the overriding of secondary navigation, has now been entirely removed.

  For more information see [MDL-74939](https://tracker.moodle.org/browse/MDL-74939)
- Remove deprecation layer for YUI JS Events. The deprecation layer was introduced with MDL-70990 and MDL-72291.

  For more information see [MDL-77167](https://tracker.moodle.org/browse/MDL-77167)

### Fixed

- The `\navigation_cache` class now uses the Moodle Universal Cache (MUC) to store the navigation cache data instead of storing it in the global `$SESSION` variable.

  For more information see [MDL-79628](https://tracker.moodle.org/browse/MDL-79628)
- All the `setUp()` and `tearDown()` methods of `PHPUnit` now are required to, always, call to their parent counterparts. This is a good practice to avoid future problems, especially when updating to PHPUnit >= 10.
  This includes the following methods:
    - `setUp()`
    - `tearDown()`
    - `setUpBeforeClass()`
    - `tearDownAfterClass()`

  For more information see [MDL-81523](https://tracker.moodle.org/browse/MDL-81523)
- Use server timezone when constructing `\DateTimeImmutable` for the system `\core\clock` implementation.

  For more information see [MDL-81894](https://tracker.moodle.org/browse/MDL-81894)
