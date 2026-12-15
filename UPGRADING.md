# Moodle Upgrade notes

This file contains important information for developers on changes to the Moodle codebase.

More detailed information on key changes can be found in the [Developer update notes](https://moodledev.io/docs/devupdate) for your version of Moodle.

The format of this change log follows the advice given at [Keep a CHANGELOG](https://keepachangelog.com).

## 6.0dev

### core

#### Added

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

#### Changed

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

#### Deprecated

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

#### Removed

- Remove the polyfills in `lib/polyfills`. These were primarily for IE support and can now go, as all browsers now support the features each of the polyfills provided.

  For more information see [MDL-76512](https://tracker.moodle.org/browse/MDL-76512)
- The grunt eslint:react task has been removed. Use grunt xo instead.
  For full documentation, see https://moodledev.io/general/development/policies/codingstyle/typescript

  For more information see [MDL-87988](https://tracker.moodle.org/browse/MDL-87988)
- The long-deprecated `$CFG->httpswwwroot` has been removed. It has been an alias for `$CFG->wwwroot` since Moodle 3.4, and any remaining usage in third-party code should be replaced with `$CFG->wwwroot`

  For more information see [MDL-89722](https://tracker.moodle.org/browse/MDL-89722)

#### Fixed

- A `\core\exception\required_capability_exception` thrown by a REST API route now returns a 403 problem response instead of a 500.

  For more information see [MDL-90873](https://tracker.moodle.org/browse/MDL-90873)

### core_ai

#### Added

- A new site default setting, `moodlecourse/enableaitools`, controls whether AI tools are available in courses. It appears under Site administration > Courses > Course default settings and takes effect once AI providers and placements are configured. On upgrade it is seeded to Yes, preserving the previous behaviour.
  Since the course setting 'enableaitools' only appears after placements are configured, the current value of this settings will be used as the 'enableaitools' setting of courses that were last modified before configuring AI placements. After configuring AI placements, it will be used as the default value when editing the settings.

  For more information see [MDL-89330](https://tracker.moodle.org/browse/MDL-89330)
- Third-party AI provider and placement plugins can now register action classes from any namespace, not only `core_ai\aiactions`. Actions are resolved by their fully-qualified class name, so custom action classes are autoloaded and unambiguously identified. Activity forms resolve action help strings from the action class's component. Custom actions should define `action_<basename>_help` in their component language file, or override `get_language_component()` and `get_help_string_id()`.

  For more information see [MDL-89358](https://tracker.moodle.org/browse/MDL-89358)

#### Changed

- AI actions are now identified by their fully-qualified class name (for example `core_ai\aiactions\generate_text`) instead of their short basename (`generate_text`). This affects:

  * the `ai_action_register.actionname` database field, which has been widened from 100 to 255 characters
  * AI placement configuration keys
  * the value returned by `response_base::get_actionname()`
  * the `plugin` parameter of the external function `core_ai_set_action`, which now contains the fully-qualified class name after the plugin name

  `\core_ai\manager::set_action_state()` now requires the fully-qualified class name via its renamed `$actionclass` parameter, and throws a coding_exception when given an invalid class name. AI provider instance `actionconfig` keys already used fully-qualified class names before this change and do not require migration.

  Existing `ai_action_register` records, AI placement configuration, and course module `enabledaiactions` configuration are migrated automatically during upgrade.

  Third-party providers and placements using hard-coded action basenames will break unless updated: SQL queries against `ai_action_register.actionname` will no longer match migrated records, and placement `get_config()`/`set_config()` calls using legacy basename keys will no longer resolve. Placement action states are now stored in the `enabledactions` JSON configuration, keyed by fully-qualified class name. Provider `actionconfig` arrays must continue to use fully-qualified class names as keys.

  For more information see [MDL-89358](https://tracker.moodle.org/browse/MDL-89358)

### core_completion

#### Fixed

- update_state() now accepts COMPLETION_COMPLETE_PASS when overriding, and a later automatic call (e.g. a grade change) recomputes the complete/complete-pass substate for an overridden activity instead of leaving it frozen.

  For more information see [MDL-87084](https://tracker.moodle.org/browse/MDL-87084)

### core_course

#### Added

- The `core_course/learningoutcomes` template has a new optional `recommendedalert` context variable, holding the rendered HTML of the reminder to meet the recommended number of learning outcomes. Themes that override this template should output it with `{{{recommendedalert}}}`, otherwise the reminder is not shown.

  For more information see [MDL-90514](https://tracker.moodle.org/browse/MDL-90514)

#### Changed

- In the `dates` context of `core_courseformat/local/content/cm/activity`, `activitydates` is now the rendered dates component instead of a list of dates. Likewise, the `activitydates` context of the activity header now provides `hasdates` and the rendered `activitydates` component.

  For more information see [MDL-87838](https://tracker.moodle.org/browse/MDL-87838)
- The `course_summary_exporter` accepts an optional `?int $userid` attribute in its related data structure, to specify for which user course progress should be obtained for (defaults to the current user). A new method on the exporter has been added to additionally facilitate that: `get_course_progress_for_user()`

  For more information see [MDL-89830](https://tracker.moodle.org/browse/MDL-89830)
- `core_course_get_contents` no longer returns an empty `activitybadge` for modules whose badge has no content. The key is now omitted.

  For more information see [MDL-90249](https://tracker.moodle.org/browse/MDL-90249)
- The `core_course/completion_manual` template no longer sets an `aria-label` on the manual completion button, and only sets a `title` when a teacher has overridden the completion state. The button's accessible name is now its visible label followed by the activity name in visually hidden text. When the button shows "Done", or when a teacher has overridden the completion state, the longer status text is now the button's description: an element with the `hidden` attribute after the button, referenced by `aria-describedby`. Themes that override this template should make the same change, so that the button's name starts with its visible label (WCAG 2.2 SC 2.5.3 Label in Name).

  For more information see [MDL-90539](https://tracker.moodle.org/browse/MDL-90539)

#### Deprecated

- The `core_course/activity_date` and `core_course/activity_dates` templates, and the `core_course\output\activity_dates` class, are deprecated and are no longer used by core. The activity dates are now rendered by the `core_course/ActivityDates` React component, using the design system Badge. Use `core_course\output\activity_dates_component` instead, which formats the dates, including the dates relative to another date. Theme overrides of those templates, and of the `core_course/activity_date` block of `core_courseformat/local/content/cm/activity`, are no longer used.

  For more information see [MDL-87838](https://tracker.moodle.org/browse/MDL-87838)
- The `course_summary_exporter::get_course_progress()` method has been deprecated, use the new `::get_course_progress_for_user()` method in it's place

  For more information see [MDL-89830](https://tracker.moodle.org/browse/MDL-89830)

### core_courseformat

#### Changed

- In the course index, clicking a section name now navigates to the section and no longer expands it. Only the chevron expands or collapses a section (a section name without a link still expands it). The `data-action="togglecourseindexsection"` attribute is no longer set on section name links, and pressing Enter on a section no longer expands it.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)
- When the activity name is editable (editing mode on and the user can manage activities), the `core_courseformat/local/content/cm/title` template no longer renders a link to the activity. The whole title is now the inplace editable trigger, so clicking it renames the activity instead of opening it. Behat scenarios that click an activity name on the course page with editing mode on should navigate with `I am on the "<activity name>" "<modname> activity" page` instead.

  For more information see [MDL-87832](https://tracker.moodle.org/browse/MDL-87832)
- The `core_courseformat/local/content/cm/cmicon` template now mounts the `core_course/ActivityIcon` React component, using the design system ActivityIcon, for activities that have an icon in the design system. The previous markup moved to the new `core_courseformat/local/content/cm/cmiconfallback` template, which is rendered inside the mount point until the component loads and on its own for the other activities. Theme overrides of `cmicon` keep the previous icon unless they render the mount point. The `cmicon` context now provides `reactprops`, and `showtooltip` was replaced by `showlabel`, which displays the activity type label to teachers while editing. The icon no longer has an `alt` or `title`, as the activity type is announced by the activity link.

  For more information see [MDL-87840](https://tracker.moodle.org/browse/MDL-87840)
- The icons of the activities that have an icon in the design system are now rendered by the design system. Themes that customise activity icons by replacing `pix_plugins/mod/<modname>/monologo.svg` or `pix_core/f/*.svg` will need to be updated to use their custom icons. Themes can wrap or eject the `core_course/ActivityIcon` component with the `swizzle` command to customise the icons. Activities with an icon of their own, for example a LTI tool, keep their server-rendered icon.

  For more information see [MDL-87840](https://tracker.moodle.org/browse/MDL-87840)
- In edit mode, `core_courseformat\output\local\content\cm\visibility` now exports the visibility dropdown for every activity when the user can change its visibility, or a static indicator otherwise. Course formats can continue to suppress this output by overriding `show_visibility()` to return false. Outside edit mode, the default implementation only displays an indicator for hidden or stealth activities. The dropdown is rendered by the new `core_course/local/cm/VisibilityDropdown` React component, and the `core_courseformat/local/content/cm/visibility` template uses the new `reactprops`, `state`, `icon`, `label`, `accessiblename` and `tooltip` context variables.

  For more information see [MDL-89320](https://tracker.moodle.org/browse/MDL-89320)
- The `core_courseformat\output\local\content\cm\groupmode` now exports the group mode dropdown for all values, including No groups, instead of hiding it behind a card hover. The dropdown is rendered by the new `core_course/local/cm/GroupModeDropdown` React component. The context replaces `autohide` with `accessiblename` and `reactprops`.

  For more information see [MDL-89321](https://tracker.moodle.org/browse/MDL-89321)
- The `core_courseformat/local/content/divider` and `core_courseformat/local/content/section/addsectiondivider` templates no longer use the `bulk-hidden` class, so dividers keep their space during bulk editing and the page no longer shifts. Theme overrides should remove `bulk-hidden` and hide the dividers with `visibility: hidden` instead.

  For more information see [MDL-89322](https://tracker.moodle.org/browse/MDL-89322)
- The checkboxes in the `core_courseformat/local/content/cm/bulkselect` and `core_courseformat/local/content/section/bulkselect` templates now use the `form-check-input` class, and the activity checkbox is positioned inside the card through `.activity-item > .bulkselect`. Theme overrides should keep both the class and that structure.

  For more information see [MDL-89322](https://tracker.moodle.org/browse/MDL-89322)
- The `bulkEnable` mutation in `core_courseformat/local/courseeditor/mutations` is now asynchronous and always returns a Promise, as it announces to screen readers when bulk editing is turned on or off. Code that calls it directly, or overrides it and calls the parent, should await the result.

  For more information see [MDL-89322](https://tracker.moodle.org/browse/MDL-89322)
- The `<nav id="courseindex">` navigation landmark in `core_courseformat/local/courseindex/drawer` now sets `aria-label` using the `courseindex` language string from `core_courseformat`. Themes that override this template should make the same change so the navigation landmark has an accessible name.

  For more information see [MDL-89762](https://tracker.moodle.org/browse/MDL-89762)
- The activity action menu no longer offers the availability and group mode items when the activity card already shows an editable control for them. The new `is_editable_on_card()` method in `core_courseformat\output\local\content\cm\visibility` and `core_courseformat\output\local\content\cm\groupmode` decides this. Formats that change when those card controls are shown must override `is_editable_on_card()` as well, so the setting can still be changed from the menu.

  For more information see [MDL-90163](https://tracker.moodle.org/browse/MDL-90163)
- In course formats that do not support components, the activity card now shows the read-only visibility indicator instead of the visibility control, and the activity action menu keeps its availability item.

  For more information see [MDL-90163](https://tracker.moodle.org/browse/MDL-90163)

### core_grades

#### Deprecated

- The behat steps `following "..." button should download an outcome file that:` and `following "..." link should download an outcome file that:` are deprecated. Use the equivalent `should download a file that:` steps in `behat_download` instead, which work with any element.

  For more information see [MDL-86636](https://tracker.moodle.org/browse/MDL-86636)

### core_grading

#### Added

- Grading controllers can now support multiple raters, where each rater has their own current grading instance for an item. This is disabled by default and is enabled with `gradingform_controller::set_allow_multiple_raters()`.

  For more information see [MDL-89410](https://tracker.moodle.org/browse/MDL-89410)

#### Changed

- When multiple raters are allowed, `gradingform_controller::get_current_instance()` now only returns the instance belonging to the given rater.

  For more information see [MDL-89410](https://tracker.moodle.org/browse/MDL-89410)

### core_reportbuilder

#### Changed

- When using the `date` filter type with the range operator, both `to` and `from` dates are always inclusive

  For more information see [MDL-89542](https://tracker.moodle.org/browse/MDL-89542)

#### Removed

- The implementation of the following deprecated column formatter methods has been removed:

  * `completion::get_days`
  * `enrolment::enrolment_status`
  * `enrolment::enrolment_values`

  For more information see [MDL-82516](https://tracker.moodle.org/browse/MDL-82516)
- The implementation of the following deprecated schedule helper methods has been removed:

  * `create_schedule`
  * `get_report_empty_options`
  * `get_schedule_report_count`
  * `send_schedule_message`

  For more information see [MDL-84439](https://tracker.moodle.org/browse/MDL-84439)
- The implementation of the following deprecated filter manager helper methods has been removed:

  * `get_all_for_user`
  * `merge`
  * `reset_all`
  * `reset_single`

  For more information see [MDL-84711](https://tracker.moodle.org/browse/MDL-84711)
- The implementation of the deprecated renderer `render_new_report_button` method has been removed

  For more information see [MDL-84712](https://tracker.moodle.org/browse/MDL-84712)
- Support for deprecated table names in the following report entities has been removed:

  * `completion` entity `course_completion` table (use `course_completions` table instead)
  * `file` entity `context` table
  * `instance` (tag) entity `context` table

  For more information see [MDL-84713](https://tracker.moodle.org/browse/MDL-84713)
- The `public/reportbuilder/tests/helpers.php` file, containing aliased `core_reportbuilder_testcase` class, has been removed. Tests should instead use namespaced `core_reportbuilder\tests\core_reportbuilder_testcase` class

  For more information see [MDL-84716](https://tracker.moodle.org/browse/MDL-84716)

#### Fixed

- Report entity implementations of `get_deprecated_tables` can now return both lists: `['t1', 't2']`, and associative arrays: `['t3' => 't1']` within the same return structure to indicate deprecated tables and optional replacements

  For more information see [MDL-89923](https://tracker.moodle.org/browse/MDL-89923)

### core_user

#### Added

- A new hook, \core_user\hook\before_deletion_confirmation_html_generation, has been added to allow plugins to extend user deletion confirmation messaging. The hook is dispatched by \core\user::get_deletion_confirmation_text(). Plugins can append HTML to the confirmation dialog by registering a callback in db/hooks.php and calling $hook->add_html($html).

  For more information see [MDL-62843](https://tracker.moodle.org/browse/MDL-62843)
- A new `POST /user/users` REST endpoint creates a user.

  For more information see [MDL-90240](https://tracker.moodle.org/browse/MDL-90240)

### auth_ldap

#### Changed

- LDAP user passwords are no longer cached in the Moodle database by default, and the "Prevent password caching" (preventpassindb) setting has been removed from the admin interface. New sites default to no caching. Existing sites keep their current value. To change it, set `$CFG->forced_plugin_settings = ["auth_ldap" => ["preventpassindb" => 1]];` in config.php (use 0 to allow caching), or use `admin/cli/cfg.php --component=auth_ldap --name=preventpassindb --set=1`.

  For more information see [MDL-84949](https://tracker.moodle.org/browse/MDL-84949)

### enrol_database

#### Deprecated

- The protected `db_get_sql()` method of `enrol_database_plugin` has been deprecated in favour of the new protected `db_get_query()` method. It takes the external database `ADOConnection` as its first parameter and returns an array of `[$sql, $params]`, so condition values are bound by the driver instead of being escaped and concatenated into the statement. The placeholders are generated with the connection's `Param()` method, so each ADOdb driver (including Oracle `oci8`) gets the syntax it binds natively. The plugin itself no longer calls `db_get_sql()`.

  For more information see [MDL-90353](https://tracker.moodle.org/browse/MDL-90353)
- The `db_addslashes()` method of `enrol_database_plugin` has been deprecated, because external database queries now use parameterised statements instead.

  For more information see [MDL-90353](https://tracker.moodle.org/browse/MDL-90353)

#### Removed

- The `dbsybasequoting` admin setting has been removed, since it was only ever used by the now-deprecated `db_addslashes()` method. Any stored value is deleted on upgrade.

  For more information see [MDL-90353](https://tracker.moodle.org/browse/MDL-90353)

### mod_assign

#### Added

- Advanced grading can now be used with multiple markers. Each marker's advanced grading result is saved as their mark. A new `assign::is_using_advanced_grading()` method has been added.

  For more information see [MDL-89410](https://tracker.moodle.org/browse/MDL-89410)

#### Changed

- The `mod_assign_save_grade` and `mod_assign_save_grades` web services now throw an `invalid_parameter_exception` when advanced grading data is supplied for an assignment that uses multiple markers. Previously this data was silently ignored.

  For more information see [MDL-89410](https://tracker.moodle.org/browse/MDL-89410)

### mod_forum

#### Added

- Added the REST API route `GET /api/rest/v2/mod_forum/forums/{forumId}/discussions` to get the discussions of a forum, with the `sortOrder`, `sortDirection`, `page`, `perPage` and `groupId` query parameters. The route is protected by the new `mod_forum:discussion:read` scope.

  For more information see [MDL-90406](https://tracker.moodle.org/browse/MDL-90406)
- The `mod_forum_set_forum_subscription` and `mod_forum_set_forum_tracking` functions now include `capabilities.selfenrol` in their responses.

  For more information see [MDL-90421](https://tracker.moodle.org/browse/MDL-90421)
- Added the REST API route `PATCH /api/rest/v2/mod_forum/discussions/{discussionId}` with the body `{"read": true}` to mark all unread posts of a discussion as read for the current user in both automatic and manual read-tracking modes. The route is protected by the new `mod_forum:discussion:read` and `mod_forum:discussion:write` scopes.

  For more information see [MDL-90427](https://tracker.moodle.org/browse/MDL-90427)

#### Changed

- The `data-content="forum-post"` container in the `mod_forum/forum_discussion_post` and `mod_forum/forum_discussion_nested_v2_first_post` templates no longer has an `aria-label`. The enclosing article retains its accessible name through `aria-labelledby`. Behat steps that locate the whole post using an XPath such as `//div[@aria-label='Subject by Author']` should use the `mod_forum > Post` selector. In the standard layout, that XPath can still match the post actions menu. The named selector accepts the exact subject or the post label, for example `And I click on "Edit" "link" in the "Post subject by Student 1" "mod_forum > Post"`.

  For more information see [MDL-90150](https://tracker.moodle.org/browse/MDL-90150)
- The `GET /api/rest/v2/mod_forum/forums/{forumId}/discussions` REST API route now filters the discussions by group when the forum is in group mode. When `groupId` is not given, the current group of the user in the activity is used, and a `groupId` of 0 requests all participants. A `groupId` the user cannot access, or 0 when the user cannot see all participants, is rejected, unlike `mod_forum_get_groups_from_groupid()`, which uses the given group as it is. The response now includes `groups.current` and `groups.options` when the forum is in group mode.

  For more information see [MDL-90423](https://tracker.moodle.org/browse/MDL-90423)

#### Deprecated

- The following functions in `mod_forum` have been deprecated and moved to the new `\mod_forum\util\read_tracking` class:

  | Function name | Replacement |
  | ------------- | ----------- |
  | `forum_tp_mark_posts_read` | `\mod_forum\util\read_tracking::mark_posts_read()` |
  | `forum_tp_mark_discussion_read` | `\mod_forum\util\read_tracking::mark_discussion_read()` |

  For more information see [MDL-90427](https://tracker.moodle.org/browse/MDL-90427)

### qtype

#### Changed

- The standard question types no longer hardcode colours for the repeated answer, feedback and hint panels in their editing forms, so the panels follow the colour mode. Question type plugins with similar rules should replace them with design system tokens. For example `background-color: var(--mds-bg-surface-strong)` and `border-color: var(--mds-border-default)`.

  For more information see [MDL-90067](https://tracker.moodle.org/browse/MDL-90067)

### qtype_multichoice

#### Added

- A new `qtype_multichoice > Answer option` Behat named selector finds the radio or checkbox of an answer by its accessible name, for example `the focused element is "One" "qtype_multichoice > Answer option"`. The core `field` selector cannot find these inputs, because they are named by `aria-labelledby`, not by a label element.

  For more information see [MDL-89285](https://tracker.moodle.org/browse/MDL-89285)

### smsgateway_aws

#### Changed

- The AWS SMS gateway now uses its configured default country code for phone numbers in local format. Before, these numbers were always sent with the country code 1, whatever was configured. Sites that relied on this, for example in the United States or Canada, must set the gateway's default country code to 1, otherwise local numbers are sent without a country code and fail.

  For more information see [MDL-84943](https://tracker.moodle.org/browse/MDL-84943)

### theme_boost

#### Added

- The completion marks of the course index are drawn from the new `$courseindex-completion-glyph-check` and `$courseindex-completion-glyph-xmark` SCSS variables. Themes can override them with an SVG `url()` whose glyph is centred in a 12x12 box. The image is used as a mask, so the glyph takes the text colour.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)
- The contents of the top navbar are now capped at `$navbar-content-maxwidth` (1440px by default) and centred, while the navbar background and bottom border still span the full window. The cap applies to the new `.navbar-content` class on the navbar's inner container in the `theme_boost/navbar` and `theme_boost/navbar-secure` templates. Child themes can set `$navbar-content-maxwidth: none` to restore the full-width layout.

  For more information see [MDL-89293](https://tracker.moodle.org/browse/MDL-89293)
- The course index drawer can now be resized by dragging or keyboard between 285px and 640px, with the chosen width stored in the drawer-index-width user preference. The effective width is exposed as the --drawer-index-width-effective CSS custom property: themes overriding $drawer-left-width keep working (it remains the default), but styles hardcoding the 285px drawer width should switch to var(--drawer-index-width-effective). The theme_boost/drawer template gained an optional drawerextracontent block.

  For more information see [MDL-89342](https://tracker.moodle.org/browse/MDL-89342)
- Styles previously referring to the `$primary-light-background` variable should now instead use `var(--#{$prefix}primary-light-bg)`, ensuring the layout is responsive to the current page colour mode (e.g. dark mode)

  For more information see [MDL-90665](https://tracker.moodle.org/browse/MDL-90665)

#### Changed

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

#### Deprecated

- `.accesshide` has now been deprecated. Please use Bootstrap's `.visually-hidden` class instead.

  For more information see [MDL-87345](https://tracker.moodle.org/browse/MDL-87345)
- The `$courseindex-item-radius` no longer changes the course index rows. The `$courseindex-item-padding-y` and `$courseindex-item-padding-x` SCSS variables are deprecated. The course index no longer uses them. They are kept in `deprecated.scss` so that themes that read them still compile, and will be removed in a future version.

  For more information see [MDL-87829](https://tracker.moodle.org/browse/MDL-87829)

#### Removed

- The following SCSS variables have been removed from theme_boost: `$drawer-anchor-left-open`, `$drawer-right-anchor-left-open`, `$drawer-anchor-right-open`, `$drawer-right-anchor-right-open`, `$drawer-both-offset`, `$drawer-both-left-anchor`, `$drawer-both-right-anchor`, `$drawer-anchor-both-left`, `$drawer-anchor-both-right`, `$drawer-anchor-xxl-left-open`, `$drawer-anchor-xxl-right-open`, `$drawer-anchor-solo-left-open` and `$drawer-anchor-solo-right-open`. The `drawer-left-anchor()` and `drawer-right-anchor()` SCSS functions replace them. Themes that reference these variables need to be updated.

  For more information see [MDL-90206](https://tracker.moodle.org/browse/MDL-90206)

## 5.3

### core

#### Added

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

#### Changed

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

#### Deprecated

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

#### Fixed

- The `core_course` scope classes for course content and course structure now resolve their summary and description language strings. The string identifiers in `lang/en/course.php` were missing the leading `course_` identifier segment, so `\core\router\scope\abstract_scope::get_summary()` failed for six scopes.

  For more information see [MDL-87706](https://tracker.moodle.org/browse/MDL-87706)
- Fixes an operational-visibility gap: a registered site whose reporting to the hub silently stopped previously gave administrators no indication of the failure. This is now surfaced to administrators. A new scheduled task core\task\registration_reporting_check_task runs daily and sends a notification through the new registrationreportingpaused message provider when reporting pauses, either because new registration fields await confirmation or because the Site registration scheduled task is disabled. \core\hub\registration gains get_reporting_paused_reason(), get_registration_page_notification() and check_reporting_paused_notification(); registration_reminder() is now also called from /my/index.php and /my/courses.php; and core_admin_renderer::registration_warning() renders a warning for a registered site whose reporting is paused because the task is disabled.

  For more information see [MDL-89463](https://tracker.moodle.org/browse/MDL-89463)

### core_admin

#### Added

- The following classes have been renamed and now support autoloading.
  Existing classes are currently unaffected.

  | Old class name                                        | New class name                                                     |
  | ----------------------------------------------------- | ------------------------------------------------------------------ |
  | `\admin_category`                                     | `\core_admin\setting\tree\category`                                |
  | `\admin_externalpage`                                 | `\core_admin\setting\tree\externalpage`                            |
  | `\admin_page_manageblocks`                            | `\core_admin\setting\page\manageblocks`                            |
  | `\admin_page_managefilters`                           | `\core_admin\setting\page\managefilters`                           |
  | `\admin_page_managemessageoutputs`                    | `\core_admin\setting\page\managemessageoutputs`                    |
  | `\admin_page_managemods`                              | `\core_admin\setting\page\managemods`                              |
  | `\admin_page_manageportfolios`                        | `\core_admin\setting\page\manageportfolios`                        |
  | `\admin_page_manageqbehaviours`                       | `\core_admin\setting\page\manageqbehaviours`                       |
  | `\admin_page_manageqtypes`                            | `\core_admin\setting\page\manageqtypes`                            |
  | `\admin_page_managerepositories`                      | `\core_admin\setting\page\managerepositories`                      |
  | `\admin_page_pluginsoverview`                         | `\core_admin\setting\page\pluginsoverview`                         |
  | `\admin_root`                                         | `\core_admin\setting\tree\root`                                    |
  | `\admin_setting`                                      | `\core_admin\setting`                                              |
  | `\admin_setting_agedigitalconsentmap`                 | `\core_admin\setting\setting\agedigitalconsentmap`                 |
  | `\admin_setting_bloglevel`                            | `\core_admin\setting\setting\bloglevel`                            |
  | `\admin_setting_check`                                | `\core_admin\setting\setting\check`                                |
  | `\admin_setting_configbackupfilenamemustachetemplate` | `\core_admin\setting\setting\configbackupfilenamemustachetemplate` |
  | `\admin_setting_configcheckbox`                       | `\core_admin\setting\setting\configcheckbox`                       |
  | `\admin_setting_configcheckbox_with_advanced`         | `\core_admin\setting\setting\configcheckbox_with_advanced`         |
  | `\admin_setting_configcheckbox_with_lock`             | `\core_admin\setting\setting\configcheckbox_with_lock`             |
  | `\admin_setting_configcolourpicker`                   | `\core_admin\setting\setting\configcolourpicker`                   |
  | `\admin_setting_configdirectory`                      | `\core_admin\setting\setting\configdirectory`                      |
  | `\admin_setting_configduration`                       | `\core_admin\setting\setting\configduration`                       |
  | `\admin_setting_configduration_with_advanced`         | `\core_admin\setting\setting\configduration_with_advanced`         |
  | `\admin_setting_configempty`                          | `\core_admin\setting\setting\configempty`                          |
  | `\admin_setting_configexecutable`                     | `\core_admin\setting\setting\configexecutable`                     |
  | `\admin_setting_configfile`                           | `\core_admin\setting\setting\configfile`                           |
  | `\admin_setting_confightmleditor`                     | `\core_admin\setting\setting\confightmleditor`                     |
  | `\admin_setting_configiplist`                         | `\core_admin\setting\setting\configiplist`                         |
  | `\admin_setting_configmixedhostiplist`                | `\core_admin\setting\setting\configmixedhostiplist`                |
  | `\admin_setting_configmulticheckbox`                  | `\core_admin\setting\setting\configmulticheckbox`                  |
  | `\admin_setting_configmulticheckbox2`                 | `\core_admin\setting\setting\configmulticheckbox2`                 |
  | `\admin_setting_configmultiselect`                    | `\core_admin\setting\setting\configmultiselect`                    |
  | `\admin_setting_configmultiselect_modules`            | `\core_admin\setting\setting\configmultiselect_modules`            |
  | `\admin_setting_configpasswordunmask`                 | `\core_admin\setting\setting\configpasswordunmask`                 |
  | `\admin_setting_configpasswordunmask_with_advanced`   | `\core_admin\setting\setting\configpasswordunmask_with_advanced`   |
  | `\admin_setting_configportlist`                       | `\core_admin\setting\setting\configportlist`                       |
  | `\admin_setting_configselect`                         | `\core_admin\setting\setting\configselect`                         |
  | `\admin_setting_configselect_autocomplete`            | `\core_admin\setting\setting\configselect_autocomplete`            |
  | `\admin_setting_configselect_with_advanced`           | `\core_admin\setting\setting\configselect_with_advanced`           |
  | `\admin_setting_configselect_with_lock`               | `\core_admin\setting\setting\configselect_with_lock`               |
  | `\admin_setting_configstoredfile`                     | `\core_admin\setting\setting\configstoredfile`                     |
  | `\admin_setting_configtext`                           | `\core_admin\setting\setting\configtext`                           |
  | `\admin_setting_configtext_with_advanced`             | `\core_admin\setting\setting\configtext_with_advanced`             |
  | `\admin_setting_configtext_with_maxlength`            | `\core_admin\setting\setting\configtext_with_maxlength`            |
  | `\admin_setting_configtextarea`                       | `\core_admin\setting\setting\configtextarea`                       |
  | `\admin_setting_configthemepreset`                    | `\core_admin\setting\setting\configthemepreset`                    |
  | `\admin_setting_configtime`                           | `\core_admin\setting\setting\configtime`                           |
  | `\admin_setting_countrycodes`                         | `\core_admin\setting\setting\countrycodes`                         |
  | `\admin_setting_courselist_frontpage`                 | `\core_admin\setting\setting\courselist_frontpage`                 |
  | `\admin_setting_description`                          | `\core_admin\setting\setting\description`                          |
  | `\admin_setting_emoticons`                            | `\core_admin\setting\setting\emoticons`                            |
  | `\admin_setting_enablemobileservice`                  | `\core_admin\setting\setting\enablemobileservice`                  |
  | `\admin_setting_encryptedpassword`                    | `\core_admin\setting\setting\encryptedpassword`                    |
  | `\admin_setting_filetypes`                            | `\core_admin\setting\setting\filetypes`                            |
  | `\admin_setting_flag`                                 | `\core_admin\setting\setting\flag`                                 |
  | `\admin_setting_forcetimezone`                        | `\core_admin\setting\setting\forcetimezone`                        |
  | `\admin_setting_grade_profilereport`                  | `\core_admin\setting\setting\grade_profilereport`                  |
  | `\admin_setting_gradecat_combo`                       | `\core_admin\setting\setting\gradecat_combo`                       |
  | `\admin_setting_heading`                              | `\core_admin\setting\setting\heading`                              |
  | `\admin_setting_langlist`                             | `\core_admin\setting\setting\langlist`                             |
  | `\admin_setting_manage_fileconverter_plugins`         | `\core_admin\setting\setting\manage_fileconverter_plugins`         |
  | `\admin_setting_manage_plugins`                       | `\core_admin\setting\setting\manage_plugins`                       |
  | `\admin_setting_manageantiviruses`                    | `\core_admin\setting\setting\manageantiviruses`                    |
  | `\admin_setting_manageauths`                          | `\core_admin\setting\setting\manageauths`                          |
  | `\admin_setting_managecontentbankcontenttypes`        | `\core_admin\setting\setting\managecontentbankcontenttypes`        |
  | `\admin_setting_managecustomfields`                   | `\core_admin\setting\setting\managecustomfields`                   |
  | `\admin_setting_managedataformats`                    | `\core_admin\setting\setting\managedataformats`                    |
  | `\admin_setting_manageenrols`                         | `\core_admin\setting\setting\manageenrols`                         |
  | `\admin_setting_manageexternalservices`               | `\core_admin\setting\setting\manageexternalservices`               |
  | `\admin_setting_manageformats`                        | `\core_admin\setting\setting\manageformats`                        |
  | `\admin_setting_managemediaplayers`                   | `\core_admin\setting\setting\managemediaplayers`                   |
  | `\admin_setting_managerepository`                     | `\core_admin\setting\setting\managerepository`                     |
  | `\admin_setting_managewebserviceprotocols`            | `\core_admin\setting\setting\managewebserviceprotocols`            |
  | `\admin_setting_my_grades_report`                     | `\core_admin\setting\setting\my_grades_report`                     |
  | `\admin_setting_php_extension_enabled`                | `\core_admin\setting\setting\php_extension_enabled`                |
  | `\admin_setting_pickfilters`                          | `\core_admin\setting\setting\pickfilters`                          |
  | `\admin_setting_pickroles`                            | `\core_admin\setting\setting\pickroles`                            |
  | `\admin_setting_question_behaviour`                   | `\core_admin\setting\setting\question_behaviour`                   |
  | `\admin_setting_regradingcheckbox`                    | `\core_admin\setting\setting\regradingcheckbox`                    |
  | `\admin_setting_requiredpasswordunmask`               | `\core_admin\setting\setting\requiredpasswordunmask`               |
  | `\admin_setting_requiredtext`                         | `\core_admin\setting\setting\requiredtext`                         |
  | `\admin_setting_savebutton`                           | `\core_admin\setting\setting\savebutton`                           |
  | `\admin_setting_scsscode`                             | `\core_admin\setting\setting\scsscode`                             |
  | `\admin_setting_searchsetupinfo`                      | `\core_admin\setting\setting\searchsetupinfo`                      |
  | `\admin_setting_servertimezone`                       | `\core_admin\setting\setting\servertimezone`                       |
  | `\admin_setting_sitesetcheckbox`                      | `\core_admin\setting\setting\sitesetcheckbox`                      |
  | `\admin_setting_sitesetselect`                        | `\core_admin\setting\setting\sitesetselect`                        |
  | `\admin_setting_sitesettext`                          | `\core_admin\setting\setting\sitesettext`                          |
  | `\admin_setting_special_adminseesall`                 | `\core_admin\setting\setting\special_adminseesall`                 |
  | `\admin_setting_special_backup_auto_destination`      | `\core_admin\setting\setting\special_backup_auto_destination`      |
  | `\admin_setting_special_backupdays`                   | `\core_admin\setting\setting\special_backupdays`                   |
  | `\admin_setting_special_calendar_weekend`             | `\core_admin\setting\setting\special_calendar_weekend`             |
  | `\admin_setting_special_coursecontact`                | `\core_admin\setting\setting\special_coursecontact`                |
  | `\admin_setting_special_debug`                        | `\core_admin\setting\setting\special_debug`                        |
  | `\admin_setting_special_frontpagedesc`                | `\core_admin\setting\setting\special_frontpagedesc`                |
  | `\admin_setting_special_gradebookroles`               | `\core_admin\setting\setting\special_gradebookroles`               |
  | `\admin_setting_special_gradeexport`                  | `\core_admin\setting\setting\special_gradeexport`                  |
  | `\admin_setting_special_gradeexportdefault`           | `\core_admin\setting\setting\special_gradeexportdefault`           |
  | `\admin_setting_special_gradelimiting`                | `\core_admin\setting\setting\special_gradelimiting`                |
  | `\admin_setting_special_grademinmaxtouse`             | `\core_admin\setting\setting\special_grademinmaxtouse`             |
  | `\admin_setting_special_gradepointdefault`            | `\core_admin\setting\setting\special_gradepointdefault`            |
  | `\admin_setting_special_gradepointmax`                | `\core_admin\setting\setting\special_gradepointmax`                |
  | `\admin_setting_special_registerauth`                 | `\core_admin\setting\setting\special_registerauth`                 |
  | `\admin_setting_special_selectsetup`                  | `\core_admin\setting\setting\special_selectsetup`                  |
  | `\admin_setting_users_with_capability`                | `\core_admin\setting\setting\users_with_capability`                |
  | `\admin_setting_webservicesoverview`                  | `\core_admin\setting\setting\webservicesoverview`                  |
  | `\admin_settingdependency`                            | `\core_admin\setting\settingpage\dependency`                       |
  | `\admin_settingpage`                                  | `\core_admin\setting\settingpage\settingpage`                      |
  | `\admin_settings_country_select`                      | `\core_admin\setting\setting\country_select`                       |
  | `\admin_settings_coursecat_select`                    | `\core_admin\setting\setting\coursecat_select`                     |
  | `\admin_settings_h5plib_handler_select`               | `\core_admin\setting\setting\h5plib_handler_select`                |
  | `\admin_settings_num_course_sections`                 | `\core_admin\setting\setting\num_course_sections`                  |
  | `\admin_settings_sitepolicy_handler_select`           | `\core_admin\setting\setting\sitepolicy_handler_select`            |

  For more information see [MDL-81935](https://tracker.moodle.org/browse/MDL-81935)
- `core_admin_renderer::warning_with_label()` has been added. It prefixes a notification with a bold severity category label (for example "Security" or "Warning") and then delegates to `core_admin_renderer::warning()`, whose signature is unchanged.

  For more information see [MDL-89290](https://tracker.moodle.org/browse/MDL-89290)

#### Changed

- The admin notifications page (`/admin/index.php`) now groups and orders notifications by severity (danger, then warning, then notice) and shows a severity count summary line above the list. The legacy campaign banner, services-and-support banner, Marketplace one-line notice and feedback-encouragement notice have been replaced by a single "From Moodle" call to action card grid, rendered by the new `core_admin\output\notification_ctas` renderable and the `core_admin/notification_ctas` template. Individual cards can be hidden with the new config.php-only `$CFG->disablenotificationctas` array setting.

  For more information see [MDL-89290](https://tracker.moodle.org/browse/MDL-89290)

#### Deprecated

- The `core_admin_renderer::upgradekey_form_page(...)` method has been deprecated, existing callers and/or overrides of this method should instead use replacement `core_admin_renderer::upgradekey_form_page_with_validation(...)`

  For more information see [MDL-87896](https://tracker.moodle.org/browse/MDL-87896)
- `core_admin_renderer::admin_notifications_page()` has been deprecated in favour of `core_admin_renderer::notifications_page()`, which carries the same argument list without the `$showcampaigncontent`, `$showfeedbackencouragement` and `$showservicesandsupport` arguments. The deprecated method still renders the page and ignores those three arguments.

  For more information see [MDL-89290](https://tracker.moodle.org/browse/MDL-89290)
- The following `core_admin_renderer` methods have been deprecated, as the content they rendered has been replaced by the "From Moodle" call to action cards:

  - `campaign_content()`
  - `services_and_support_content()`
  - `userfeedback_encouragement()`
  - `marketplace_integration_notice()`

  For more information see [MDL-89290](https://tracker.moodle.org/browse/MDL-89290)

#### Removed

- The `$CFG->showcampaigncontent` setting is no longer used, because the campaign banner it controlled has been removed from the admin notifications page. `$CFG->showservicesandsupportcontent` is still used, but now only controls the "Services and support" link in the help popover (`core_renderer::services_support_link()`); it no longer affects the notifications page.

  For more information see [MDL-89290](https://tracker.moodle.org/browse/MDL-89290)

### core_ai

#### Added

- The ai_action_register table now includes a courseid column, populated at log time (and backfilled in the background for existing rows) by resolving the action's context to a course. A new report_aiusage plugin adds a course-level AI usage report, with new report/aiusage:view and report/aiusage:viewown capabilities.

  For more information see [MDL-80893](https://tracker.moodle.org/browse/MDL-80893)

#### Changed

- The `prompttokens` and `completiontokens` fields have been moved from the AI action child tables (`ai_action_generate_text`, `ai_action_summarise_text`, `ai_action_explain_text`) up to the parent `ai_action_register` table, since they describe the AI provider call rather than the action-specific content. The token counts are now written to the register record by `core_ai\manager::store_action_result()`. Any code querying these columns directly on the child tables will need to be updated.

  For more information see [MDL-89123](https://tracker.moodle.org/browse/MDL-89123)

### core_auth

#### Added

- A new `\core_auth\validate_user` class has been introduced to centralise user validation checks for authentication flows. It is available via DI and provides the following validation methods:

  | Method | Purpose |
  |---|---|
  | `validate_before_external_login()` | Runs all pre-login checks for external services |
  | `validate_before_token_login()` | Runs all pre-login checks for token-based login |
  | `validate_before_web_login()` | Runs all pre-login checks for web login |
  | `validate_maintenance_mode_access()` | Checks maintenance mode access |
  | `validate_not_deleted()` | Ensures user is not deleted |
  | `validate_is_confirmed()` | Ensures user is confirmed |
  | `validate_is_not_suspended()` | Ensures user is not suspended |
  | `validate_auth_not_disabled()` | Ensures auth plugin is enabled |
  | `validate_credentials_not_expired()` | Checks password expiry |
  | `validate_user_is_not_guest_user()` | Ensures user is not a guest |

  Each method throws a specific exception from `\core_auth\exception` on failure.

  For more information see [MDL-88580](https://tracker.moodle.org/browse/MDL-88580)

### core_badges

#### Changed

- The `badge_message_from_template()` method accepts an additional `$user` argument, if specified then additional user name placeholders will also be interpolated in the returned message content

  For more information see [MDL-87859](https://tracker.moodle.org/browse/MDL-87859)

### core_behat

#### Added

- The Behat CLI tools take a --colourmode option, so that a whole run can be exercised in a given colour mode without every feature having to set a user preference, for example `php admin/tool/behat/cli/init.php --colourmode=dark`. The chosen mode is reported in the run header, and behat_get_colour_mode() exposes it to themes.
  Precedence is user preference, then the run option, then the site settings, so a scenario which asserts a particular colour mode must pin it with a user preference rather than relying on the site default. See theme/boost/tests/behat/colour_mode_accessibility.feature. The option also turns colour modes on for the run, as they are off until a site opts in, so a scenario about them being off has to skip itself with "Given the run is not using a colour mode".

  For more information see [MDL-68037](https://tracker.moodle.org/browse/MDL-68037)

### core_course

#### Added

- Activity chooser items can now be disabled by adding the `disabled` and `disabledreason` parameters to the `content_item` class.

  For more information see [MDL-87373](https://tracker.moodle.org/browse/MDL-87373)
- New get_all_section_cms function has been added to course_navigation class to get all course modules of the given section in order, including also activities inside subsections

  For more information see [MDL-88604](https://tracker.moodle.org/browse/MDL-88604)
- New get_adjacent_section() function has been added to course_navigation class to get an adjacent section of a course in the given direction.

  For more information see [MDL-88604](https://tracker.moodle.org/browse/MDL-88604)
- New is_first_navigable() function has been added to course_navigation class to know whether a module is considered the first accessible element of a course.

  For more information see [MDL-88604](https://tracker.moodle.org/browse/MDL-88604)
- New is_last_navigable() function has been added to course_navigation class to know whether a module is considered the last accessible element of a course.

  For more information see [MDL-88604](https://tracker.moodle.org/browse/MDL-88604)
- New get_section() function has been added to get the main section (not delegated) of a course module in the course_navigation class.

  For more information see [MDL-88604](https://tracker.moodle.org/browse/MDL-88604)

#### Changed

- Web services returning course modules now use standard_coursemodule_elements consistently, aligning core_course and module web services (forum, h5p, assign).

  For more information see [MDL-87241](https://tracker.moodle.org/browse/MDL-87241)

#### Deprecated

- The core_courseformat\base:get_view_url() $options sr is now deprecated.  Use pagesectionid instead.

  For more information see [MDL-86284](https://tracker.moodle.org/browse/MDL-86284)
- The core_courseformat\base::get_return_section() function is now deprecated.  Use get_page_section() instead.

  For more information see [MDL-86284](https://tracker.moodle.org/browse/MDL-86284)

### core_courseformat

#### Added

- The `\core_courseformat\base::uses_linear_navigation()` method has been introduced to determine if a format supports linear navigation. Formats should override this to return true (optionally via a format setting) to enable the feature; it remains disabled by default.

  For more information see [MDL-87302](https://tracker.moodle.org/browse/MDL-87302)
- Two new steps have been added to simplify testing of linear navigation: the course linear navigation should/should not be visible

  For more information see [MDL-87575](https://tracker.moodle.org/browse/MDL-87575)
- Add a inline_help flag for course format setting elements.  When this flag is present in the setting definition, or set to true,  the help text is displayed as static text beneath the setting.

  For more information see [MDL-88669](https://tracker.moodle.org/browse/MDL-88669)

#### Changed

- The course index tree semantics for subsections have moved from the delegated section wrapper to the activity that delegates it.

  * The `li[role="treeitem"]` in `core_courseformat/local/courseindex/cm` should add the following attributes when the activity has a delegated section:
    * `aria-owns`, set to the id of that section's collapsible content, `courseindexcollapse{{number}}`
    * `aria-labelledby`, set to the id of that section's title element, `courseindexsection{{number}}-title`
    * `aria-expanded`, set to `false` when the section's `indexcollapsed` is set and `true` otherwise
  * In `core_courseformat/local/courseindex/section`, `role="treeitem"` and those same three attributes should no longer be set when the section is delegated, and the section title element needs `id="courseindexsection{{number}}-title"` so the tree item can reference it.

  Note that the `core_courseformat/local/courseindex/section` JS keeps `aria-expanded` up to date by writing to the closest `[role="treeitem"]` ancestor, so the element carrying the role is the one that receives the state. Plugins overriding either template should update both, as the two are no longer independent.

  For more information see [MDL-88949](https://tracker.moodle.org/browse/MDL-88949)
- The collapse/expand-all toggle rendered by the core_courseformat/local/content template no longer has the collapsesections id. Use the [data-toggle="toggleall"] selector to target it instead.

  For more information see [MDL-89496](https://tracker.moodle.org/browse/MDL-89496)

#### Deprecated

- The section collapse/expand-all toggle (collapsemenu) in core_courseformat\output\local\content\section and in the core_courseformat/local/content/section/content template is deprecated. It is still exported and rendered so that course formats and themes overriding the core_courseformat/local/content template keep working, but the toggle is now part of core_courseformat\output\local\content and the core_courseformat/local/content template, which suppresses the deprecated markup by overriding the core_courseformat/local/content/section/collapsemenu block. Course formats and themes overriding core_courseformat/local/content should update their copy to render the toggle above the section list.

  For more information see [MDL-89496](https://tracker.moodle.org/browse/MDL-89496)

### core_customfield

#### Changed

- MDL-88176 changed `\core_customfield\handler::create()` to cache every handler instance and advised extending handlers to remove their own `create()` implementations. That advice is superseded. The inherited `create()` method again returns a new handler instance by default. Handlers that removed their `create()` implementation following MDL-88176 and require caching can opt in by declaring `protected const CACHE_HANDLER_INSTANCES = true;`.

  For more information see [MDL-89238](https://tracker.moodle.org/browse/MDL-89238)

### core_external

#### Deprecated

- The following legacy classes and functions have been deprecated and replaced with correctly namespaced alternatives:

   | Old class name                  | New class name                                |
   | ---                             | ---                                           |
   | `\external_api`                 | `\core_external\external_api`                 |
   | `\restricted_context_exception` | `\core_external\restricted_context_exception` |
   | `\external_description`         | `\core_external\external_description`         |
   | `\external_value`               | `\core_external\external_value`               |
   | `\external_format_value`        | `\core_external\external_format_value`        |
   | `\external_single_structure`    | `\core_external\external_single_structure`    |
   | `\external_multiple_structure`  | `\core_external\external_multiple_structure`  |
   | `\external_function_parameters` | `\core_external\external_function_parameters` |
   | `\external_util`                | `\core_external\util`                         |
   | `\external_files`               | `\core_external\external_files`               |
   | `\external_warnings`            | `\core_external\external_warnings`            |
   | `\external_settings`            | `\core_external\external_settings`            |

    | Old function name                            | New method name                                          |
    | ---                                          | ---                                                      |
    | `\external_generate_token()`                 | `\core_external\util::generate_token()`                  |
    | `\external_create_service_token()`           | `\core_external\util::generate_token()`                  |
    | `external_delete_descriptions()`             | `\core_external\util::delete_service_descriptions()`     |
    | `external_validate_format()`                 | `\core_external\util::validate_format()`                 |
    | `external_format_string()`                   | `\core_external\util::format_string()`                   |
    | `external_format_text()`                     | `\core_external\util::format_text()`                     |
    | `external_generate_token_for_current_user()` | `\core_external\util::generate_token_for_current_user()` |
    | `external_log_token_request()`               | `\core_external\util::log_token_request()`               |

  For more information see [MDL-81225](https://tracker.moodle.org/browse/MDL-81225)

### core_filters

#### Added

- Rendered TeX/Algebra images are now stored using the File Storage API instead of the `$CFG->dataroot/filter/{tex,algebra}/` directory. A new `rendered_images` cache definition has been added to both `filter_tex` and `filter_algebra`. The upgrade step automatically migrates existing images from the legacy dataroot location to file storage and removes the old directory.

  For more information see [MDL-87554](https://tracker.moodle.org/browse/MDL-87554)

### core_form

#### Changed

- The `duration` form element type now more strictly enforces units as defined by the caller, to avoid undefined behaviour during submission. An exception will be thrown where `defaultunit` is not part of the element `units` array

  For more information see [MDL-89434](https://tracker.moodle.org/browse/MDL-89434)

### core_grades

#### Added

- Outcomes can now be created without an associated scale and linked to course modules. The `grade_outcome` class now provides the methods `add_outcome_to_module()`, `remove_outcome_from_module()`, `get_outcomes_in_module()`, and `get_used_outcomes_in_course()` to manage and query scale-less outcomes in course modules.

  For more information see [MDL-88881](https://tracker.moodle.org/browse/MDL-88881)

#### Changed

- - The `grade/classes/output/general_action_bar.php` now uses the template name `core/navigation_action_bar` instead of `core_grades/general_action_bar`. - The `grade/templates/general_action_bar.mustache` file will be relocated to `lib/templates/navigation_action_bar.mustache` to enable usage across multiple components. - The `grade/report/grader/classes/output/action_bar.php` now uses the template name `core/action_bar` instead of `gradereport_grader/action_bar`. - The `grade/report/grader/templates/action_bar.mustache` file will be relocated to
        `lib/templates/action_bar.mustache` to enable usage across multiple components.

  For more information see [MDL-81096](https://tracker.moodle.org/browse/MDL-81096)
- Courses containing a grade with a penalty deducted from it are now frozen on upgrade to prevent existing grades from being changed unexpectedly by a regrade (see MDL-88407). Courses with no grades identified as affected are not frozen. The pre-MDL-88407 calculation is retained until a user with the `moodle/grade:manage` capability reviews the affected grades and chooses whether to keep the existing grades or apply the fix. When the fix is applied, Assignment grades are used as the authoritative source to restore the affected `rawgrade` values before normal gradebook processing recalculates the final grades. Grades from other activity modules cannot be confidently identified as affected but are still recalculated with the fixed formula once the fix is applied, as every grade item in the course is regraded at that point.

  For more information see [MDL-89497](https://tracker.moodle.org/browse/MDL-89497)

#### Deprecated

- The `grade_item::update_deducted_mark()` method has been deprecated and will be removed in a future release (See MDL-88663 for the final deprecation). Penalties are now applied directly in `penalty_manager` via `adjust_raw_grade()`. There is no replacement for this method.

  For more information see [MDL-88407](https://tracker.moodle.org/browse/MDL-88407)

### core_hub

#### Fixed

- Fixes a data-integrity bug: adding a new site registration field previously stopped ALL registration updates from being sent while that field awaited administrator confirmation, including fields the administrator had already confirmed. \core\hub\registration::update_cron() no longer returns early in that case; it now sends the previously confirmed field set, omitting only the fields returned by get_new_registration_fields(), until the administrator confirms them on the registration form. \core\hub\registration::get_site_info() accepts a new optional $excludefields parameter listing site info keys to omit from the payload, used to implement this.

  For more information see [MDL-89464](https://tracker.moodle.org/browse/MDL-89464)
- Fixes a data-integrity bug: initial site registration truncated at 2000 characters when the site info was spread across the redirect to the hub, silently dropping the remainder. \core\hub\registration::register() now sends only the token, site URL, privacy policy agreement, contact email and language, and \core\hub\registration::confirm_registration() always sends the full site info afterwards. confirm_registration() now returns a bool indicating whether that full payload reached the hub; when it did not, a new \core\task\complete_hub_registration_task adhoc task is queued to retry it. \core\hub\api::call_rest() now throws a moodle_exception when the hub responds with a non-200 status, an empty body or a body that is not valid JSON, instead of silently treating such responses as success and losing the update.

  For more information see [MDL-89474](https://tracker.moodle.org/browse/MDL-89474)
- Fixes a security gap: previously a registration secret alone was sufficient to submit registration updates for a site, so a leaked or stolen secret could be replayed by anyone holding it. \core\hub\api::update_registration() now signs each registration update: it sends additional timestamp and signature parameters with hub_update_site_info, where the signature is an HMAC-SHA256 over the site URL and timestamp keyed on md5() of the site's registration secret, proving control of the site rather than just possession of the secret. Signing is best effort; if a signature cannot be computed the update is still sent unsigned.

  For more information see [MDL-89512](https://tracker.moodle.org/browse/MDL-89512)

### core_question

#### Added

- The `\core\question\local\bank\bulk_action_base` class now defines the `get_action_icon` method. Bulk action classes must override this to return an icon identifier. The icon is displayed on the action's button in the sticky footer. See `\qbank_bulkmove\bulk_move_action` for an example.

  For more information see [MDL-73051](https://tracker.moodle.org/browse/MDL-73051)

### core_reportbuilder

#### Added

- There are three new date-related aggregation types for `TYPE_TIMESTAMP` columns: `week`, `month` and `year`. An abstract `datebase` aggregation class, upon which all date-related types should extend has also been created

  For more information see [MDL-84635](https://tracker.moodle.org/browse/MDL-84635)
- The report `join` trait contains new `prepend_join[s]` methods, which are called from the base entity to ensure entity joins are automatically prepended to all entity columns, filters and conditions

  Entity implementations no longer have to manually add boilerplace to add the same joins to their own columns, filters and conditions

  For more information see [MDL-87405](https://tracker.moodle.org/browse/MDL-87405)
- New `add_header_attributes(...)` method on column class instances for defining additional header attributes for the column when rendered in a report

  For more information see [MDL-89384](https://tracker.moodle.org/browse/MDL-89384)

#### Changed

- The default column `sortable` property is now true; for columns that were previously non-sortable by virtue of omitting a call to `->set_is_sortable(...)` they should now call this method passing false argument

  Entity boilerplate that called the aforementioned method passing true argument can now be removed

  For more information see [MDL-87404](https://tracker.moodle.org/browse/MDL-87404)
- New method of the base report class for setting complex SQL as the main report table, `set_main_table_sql()`

  The `$tablealias` parameter of the existing `set_main_table()` method in the same class is now mandatory

  For more information see [MDL-88397](https://tracker.moodle.org/browse/MDL-88397)
- The `add_fields()` method of the report class now accepts union type parameter of string or array of strings to define the column fields

  For more information see [MDL-89004](https://tracker.moodle.org/browse/MDL-89004)

#### Deprecated

- The base report `get_main_table()` method has been deprecated, calling code should instead call `get_main_table_sql()`

  For more information see [MDL-88397](https://tracker.moodle.org/browse/MDL-88397)

### core_user

#### Changed

- The `user_convert_text_to_menu_items()` method now returns a typed array of `\core_user\output\user_action_menu\base` items

  For more information see [MDL-88938](https://tracker.moodle.org/browse/MDL-88938)

#### Deprecated

- Consumers of the `\core_user\hook\extend_user_menu` hook class for extending the user menu should now call `add_menu_item()` on the hook instance, which accepts only a parameter of type `\core_user\output\user_action_menu\base`

  The previous `add_navitem` method of the hook class has been deprecated in favour of the above

  For more information see [MDL-88938](https://tracker.moodle.org/browse/MDL-88938)

### core_webservice

#### Added

- New "allowcorsrequests" property in external functions definition for allowing specific AJAX Web Services to support CORS

  For more information see [MDL-87150](https://tracker.moodle.org/browse/MDL-87150)

### aiprovider_gemini

#### Added

- A new `gemini31flashimage` model class has been added to support `gemini-3.1-flash-image`, the model Google recommends as the migration path for the retiring Imagen 4 endpoints (`imagen-4.0-generate-001`, `-ultra`, `-fast`), and it is now the default model for the "Generate image" action.

  For more information see [MDL-89431](https://tracker.moodle.org/browse/MDL-89431)

#### Changed

- `process_generate_image` now branches its request and response handling on the configured endpoint's method (`:predict` for Imagen vs `:generateContent` for Gemini's native image generation), instead of assuming the Imagen protocol. This is determined from the endpoint URL rather than the model name, so it also applies to any custom model an admin configures.

  For more information see [MDL-89431](https://tracker.moodle.org/browse/MDL-89431)

### assignfeedback_editpdf

#### Fixed

- Fixed multi-page assignment feedback PDF conversion on Windows. Ghostscript's page number placeholder is no longer stripped by escapeshellarg().

  For more information see [MDL-76966](https://tracker.moodle.org/browse/MDL-76966)

### block_myoverview

#### Changed

- For the correct display of title and context menus, fields like fullname are returned with numeric HTML entities (&#60;) instead of named entities (&lt;) and unencoded quotes.

  For more information see [MDL-79755](https://tracker.moodle.org/browse/MDL-79755)

### block_timeline

#### Added

- The legacy AMD/Mustache frontend for the Timeline block has been replaced with an ESM + React implementation.

  For more information see [MDL-88287](https://tracker.moodle.org/browse/MDL-88287)

#### Removed

- block_timeline\output\main, block_timeline\output\renderer, and the block's external service classes (see db/services.php) have been removed entirely, with no deprecation stub — themes overriding the renderer, or code calling the removed external functions, must be updated.

  For more information see [MDL-88287](https://tracker.moodle.org/browse/MDL-88287)

### core\task\adhoc_task

#### Added

- Added set_soft_retry_delay(), get_soft_retry_delay() and is_adhoc_task_delayed() methods. Call set_soft_retry_delay() from within an adhoc task's execute() method to request a soft retry via manager::adhoc_task_delayed() without marking the task as failed. Pass null for automatic exponential backoff or a positive integer for an explicit delay in seconds.

  For more information see [MDL-79763](https://tracker.moodle.org/browse/MDL-79763)

### core\task\manager

#### Added

- Added adhoc_task_delayed() method to allow an adhoc task to be retried after a delay without marking it as failed. The delay uses exponential backoff based on elapsed time since the task first started, capped at 24 hours.

  For more information see [MDL-79763](https://tracker.moodle.org/browse/MDL-79763)

### editor_tiny

#### Added

- The editor follows the colour mode of the page it is on. The skin is chosen when the editor is set up, so an editor which is already open keeps the skin it started with until the page is loaded again, and the colour mode attribute is repeated on the root of the content iframe so that styles loaded through content_css can respond to it.
  A plugin which styles the editor content, or its own dialogs, should take its colours the same way any other plugin does rather than assuming a light editor. Icons supplied to the toolbar are referenced by URL inside an <image> element, so they are an isolated document that neither currentColor nor a fill from the page stylesheet can reach; a monochrome icon drawn in a dark colour is lightened for dark mode by a filter on the svg[data-buttonsource="moodle"] wrapper.

  For more information see [MDL-68037](https://tracker.moodle.org/browse/MDL-68037)
- The Accordion and List Styles (advlist) bundled TinyMCE plugins have been enabled by default. HTMLPurifier now also allows the HTML5 <details> and <summary> elements, and the lower-greek CSS list-style-type value, so content produced by these plugins is preserved when saved.

  For more information see [MDL-88618](https://tracker.moodle.org/browse/MDL-88618)

### enrol_manual

#### Deprecated

- The manual enrol instance `->enrol_cohort(...)` method is deprecated as it is no longer used/lacked group support

  For more information see [MDL-89439](https://tracker.moodle.org/browse/MDL-89439)

### gradereport_user

#### Changed

- The external function `gradereport_user_get_grade_items` now includes the optional `parentcategoryid` field in its response for category grade items.

  For more information see [MDL-64304](https://tracker.moodle.org/browse/MDL-64304)

### mod_assign

#### Added

- Assignment override logic has been refactored and put in a new override_manager class. There are 3 new web services for managing assignment overrides: - mod_assign_save_overrides - mod_assign_get_overrides - mod_assign_delete_overrides

  For more information see [MDL-86513](https://tracker.moodle.org/browse/MDL-86513)
- mod_assign_get_submission_status now returns an optional feedback.markerfeedback array with per-marker feedback (marker id, position, workflow state, and plugin data) when the assignment uses marking workflow with marking allocation.

  For more information see [MDL-89346](https://tracker.moodle.org/browse/MDL-89346)

#### Changed

- The `assign::calculate_penalised_grade()` method now applies grade-item scaling so the returned value now matches the `finalgrade` stored in the gradebook. It also accepts an optional `\grade_grade $usergraderecord` parameter to avoid redundant database lookups. Callers that previously applied their own grade-item scaling to the returned value should remove it to avoid double scaling.

  For more information see [MDL-88407](https://tracker.moodle.org/browse/MDL-88407)
- The feedback plugin `get_grading_batch_operation_details()` method can return a `'confirmationyes'` key to define the content of the confirmation save button

  For more information see [MDL-88688](https://tracker.moodle.org/browse/MDL-88688)

#### Deprecated

- The delete_override, delete_all_overrides, move_group_override, reorder_group_overrides are now deprecated. Use the corresponding methods in the override_manager class instead: - override_manager::delete_override - override_manager::delete_all_overrides - override_manager::move_group_override - override_manager::reorder_group_overrides

  For more information see [MDL-86513](https://tracker.moodle.org/browse/MDL-86513)
- The ASSIGN_MULTIMARKING_MAX_MARKERS constant has been deprecated. Use ASSIGN_MULTIMARKING_DEFAULT_MAX_MARKERS instead.

  For more information see [MDL-87709](https://tracker.moodle.org/browse/MDL-87709)
- The assign::get_allocated_markers() and assign::update_allocated_markers() functions are now deprecated. Use assign::get_marker_allocations() and assign::update_marker_allocations() instead.

  For more information see [MDL-87709](https://tracker.moodle.org/browse/MDL-87709)
- Event mod_assign\event\marker_updated is no longer triggered. Observers listening to this event should instead listen to mod_assign\event\marker_added and mod_assign\event\marker_removed instead.

  For more information see [MDL-87709](https://tracker.moodle.org/browse/MDL-87709)

### mod_forum

#### Added

- Added the method `discussion::get_discussion_navigation_buttons()` that returns data for the discussion navigation template.

  For more information see [MDL-88602](https://tracker.moodle.org/browse/MDL-88602)

#### Changed

- Add new mod_forum_set_read_state web service to allow clients to manually mark individual forum posts as read or unread (when manual read tracking is enabled), returning a simple status and warnings structure.

  For more information see [MDL-87887](https://tracker.moodle.org/browse/MDL-87887)
- The view and manage subscribers selector of the `mod_forum/forum_subscription_action` template is now rendered as a tertiary navigation selector (`core/tertiary_navigation_selector`) using the new `viewandmanageselectmenu` context variable, which holds `core\output\select_menu` data. Theme overrides of this template should be updated to use it.

  For more information see [MDL-89890](https://tracker.moodle.org/browse/MDL-89890)

#### Deprecated

- The `viewandmanageselect` context variable of the `mod_forum/forum_subscription_action` template has been deprecated in favour of `viewandmanageselectmenu`. It is still exported with its `url_select` data, but is no longer used by the core template.

  For more information see [MDL-89890](https://tracker.moodle.org/browse/MDL-89890)

### mod_quiz

#### Added

- - Add a new external web service get_users_in_report to get the list of users in quiz report.

  For more information see [MDL-81096](https://tracker.moodle.org/browse/MDL-81096)
- A new function print_action_bar has been added to mod/quiz/classes/local/reports/report_base.php. This function is intended to be called by the Quiz report to render a new navigation bar with user-specific filters. Depending on the settings, the new navigation bar will consist of four components:
    + Quiz Report selectors: Displays a list of the current quiz reports that the user can access.
    + User search: Allows users to search and filter reports based on query string.
    + Group selector: Provides a dropdown or selector to filter reports based on user groups.
    + Initial bars filters
  Quiz Report selectors is render by mod/quiz/classes/output/quiz_report_action_selector.php User search, group selector, initial bars filters is implement in mod/quiz/classes/output/quiz_report_navigation_bar.php Add new has_permission to check user permission for each quiz report. Add new setup_report_data function to allow reports customize their sql data and table class. Override QuizUserSearch from combosearch/user to allow quiz report can search and filter user.

  For more information see [MDL-81096](https://tracker.moodle.org/browse/MDL-81096)
- A new duedate field added to 'quiz' and 'quiz_overrides' tables

  For more information see [MDL-82521](https://tracker.moodle.org/browse/MDL-82521)
- The external function mod_quiz_get_users_in_report now also returns a new 'extrafieldsdisplay' array, containing the resolved display name label for each field listed in 'extrafields' (in the same order), including custom user profile fields.

  For more information see [MDL-89765](https://tracker.moodle.org/browse/MDL-89765)

#### Changed

- If your plugin implements its own quiz report (a subclass of `mod_quiz\local\reports\report_base`), you need to update it to keep the old group selector working, because `report_base::print_header_and_tabs()` no longer prints it, and to pick up the new navigation bar (report selector, group selector, user search and initials filter).
  There are two ways to upgrade, depending on how much of the new bar you want:
  - Minimal (see `quiz_statistics_report` for an example): pass `null` for `$options` when calling `$this->print_action_bar('statistics', null, $cm, $reporturl);`. This restores the report selector and group selector while omitting the user search and initials filter widgets.
  IMPORTANT: If your plugin calls `print_standard_header_and_messages()` but does NOT implement `setup_report_data()`, you must explicitly replace `$options` with `null` as the 4th parameter (`$this->print_standard_header_and_messages($cm, $course, $quiz, null, ...)`). Passing `$options` without implementing `setup_report_data()` will cause the AJAX user search widget to fail.
  - Full (see `quiz_responses_report` or `quiz_overview_report` for an example): override `setup_report_data(stdClass $quiz, cm_info $cm, stdClass $course, ?context $context = null): array` to build and return `[$options, $table, $allowedjoins]` for your report (this is what the new `mod_quiz_get_users_in_report` web service calls to populate the search widget), and pass your `attempts_report_options` instance as `$options` into `print_standard_header_and_messages()`.
  If your report enforces its own capability check instead of `mod/quiz:viewreports`, override `has_permission(context $context): void` (see `quiz_grading_report` for an example) rather than calling `require_capability()` directly in `display()`, since `has_permission()` is also called by the `mod_quiz_get_users_in_report` web service before it builds your report's data.

  For more information see [MDL-81096](https://tracker.moodle.org/browse/MDL-81096)

#### Deprecated

- override_manager::get_effective_open_close_times() has been restored as a deprecated wrapper around override_manager::get_effective_times(), preserving its original 'timeopen'/'timeclose'-only return contract. It had been renamed without a backwards-compatible shim; call sites still using the old name should migrate to get_effective_times().

  For more information see [MDL-89711](https://tracker.moodle.org/browse/MDL-89711)

### mod_workshop

#### Deprecated

- Deprecated the Behat step `behat_mod_workshop::i_set_portfolio_instance_to`, please use `behat_portfolio::i_set_the_portfolio_instance_to` instead.

  For more information see [MDL-89069](https://tracker.moodle.org/browse/MDL-89069)

### theme

#### Removed

- Classic theme has been removed from core. During the upgrade, if the Classic theme files are not present, compatible Classic settings are migrated to the Boost theme and the Classic theme is uninstalled. The uninstallation removes all Classic theme settings, and any course, course category, cohort and user themes that referenced Classic are reset. To keep using the Classic theme with all its settings and theme selections intact, install it manually from the Moodle github repository BEFORE running the upgrade: the migration and uninstallation are then skipped entirely. Installing Classic after the upgrade results in a clean-slate theme, previous Classic settings and course/user theme selections are not restored and have to be configured again manually.
  The upgrade cannot change values forced in config.php: sites with $CFG->theme set to 'classic' there must update or remove that line manually, otherwise the site keeps requesting the removed theme and falls back to the default theme with a warning on every page.
  The migration copies the settings that were explicitly customised in Classic (unaddable blocks, brand colour, raw initial/pre SCSS, background and login background images) to Boost, keeping any existing Boost customisation where Classic held its default value. On sites where both themes had been customised, the resulting Boost configuration is therefore a mix of migrated Classic values and pre-existing Boost values, and should be reviewed after the upgrade. Theme presets and uploaded preset files are not migrated: presets are theme-specific SCSS entry points which Classic compiled wrapped in its own pre and post SCSS, so they would compile differently (or fail to compile) under Boost. Sites using a custom Classic preset should create an equivalent Boost preset after the upgrade. Migrated raw SCSS snippets that reference Classic variables or partials may also need to be reviewed. The Classic-only navbardark setting (dark navbar) has no Boost equivalent and is not migrated.
  Block positions are not migrated. Classic provided two block columns (side-pre and side-post) while Boost provides one (side-pre): blocks placed in regions that do not exist in Boost are not lost, they are displayed at the end of the default block region of each page, but their previous column placement and ordering are not preserved. Sites and courses relying on specific block positioning should review their block layout after the upgrade.

  For more information see [MDL-88351](https://tracker.moodle.org/browse/MDL-88351)

### theme_boost

#### Added

- Boost supports a light and a dark colour mode, built on the Bootstrap 5.3 colour modes API. The mode in use is written to the data-bs-theme attribute of the html tag, and theme_boost\colour_mode is the entry point for reading or rendering it. The feature is experimental, so it is off until a site turns on enablecolourmodes on the new Experimental tab of the Boost settings, which is also where the default mode is chosen.
  Themes inheriting from Boost need to be aware of three changes. Boost's stylesheets now refer to the greyscale and the body colours through var(--#{$prefix}gray-*), var(--#{$prefix}white), var(--#{$prefix}black), var(--#{$prefix}body-bg) and var(--#{$prefix}body-color) instead of the matching SCSS variables, so that they follow the mode; the light mode values are unchanged. $card-bg, $card-border-color and the $state-*-bg and $state-*-border variables now default to custom properties rather than literal colours, so a preset overriding them should set a colour that the dark mode can re-point, or override the custom property directly. The dark palette lives in scss/moodle/dark.scss, which is emitted through Bootstrap's color-mode mixin and must stay the last import so that it can override what comes before it.
  A child theme which renders its own navbar should output theme_boost\colour_mode::render_menu() to give its users the switcher.
  The chosen mode is stored as a user preference, and mirrored into a theme_boost_colourmode cookie so that a page which nobody is logged in to, the login page above all, can be rendered in it rather than reverting to the site default. The cookie holds one of light, dark or auto, is written by the browser with the site's own cookie path, domain and secure settings, and is only read when there is no preference to read. Sites which document the cookies they set should add it to their list. No cookie is set until a site turns colour modes on.

  For more information see [MDL-68037](https://tracker.moodle.org/browse/MDL-68037)
- The Noto Sans variable font's cyrillic and cyrillic-ext subsets (normal and italic styles, weights 100-900) are now included in `theme/boost/fonts/noto-sans/`. As a result, sites using cyrillic text will now render in Noto Sans.

  For more information see [MDL-89024](https://tracker.moodle.org/browse/MDL-89024)
- The Noto Sans JP variable font (weights 100-900) has been added to `theme/boost/fonts/noto-sans-jp/`. Noto Sans JP is scoped to `:lang(ja)` so that it is only served when the content language is Japanese, rather than being loaded as part of the global font stack. For sites using Japanese (`ja`, `ja_kids`, or `ja_wp`), the `<html>` element will have `lang="ja"` set. As a result, Japanese content on these sites will be rendered using Noto Sans JP. If the content language is not Japanese and Japanese text is not explicitly marked with `lang="ja"`, Noto Sans JP will not be served and the system font will be used instead.

  For more information see [MDL-89024](https://tracker.moodle.org/browse/MDL-89024)

#### Changed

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

#### Deprecated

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

### tiny_premium

#### Added

- Added support for the TinyMCE Premium Markdown plugin, including per-plugin capability and editor configuration.

  For more information see [MDL-88547](https://tracker.moodle.org/browse/MDL-88547)

### tiny_recordrtc

#### Added

- You can now always download the recorded files.

  For more information see [MDL-88603](https://tracker.moodle.org/browse/MDL-88603)

#### Changed

- When a recording file is too large to upload, users are presented with an option to download the file.

  For more information see [MDL-88603](https://tracker.moodle.org/browse/MDL-88603)

#### Fixed

- Duration metadata is created when recording is stopped to accurately determine the recording duration.

  For more information see [MDL-88603](https://tracker.moodle.org/browse/MDL-88603)

### tool_mobile

#### Changed

- The `\tool_mobile\api::get_subscription_information()` method now accepts an optional `$errormessage` parameter, passed by reference. If an error occurs while contacting the Apps Portal, it will be populated with a description of that error; it is left as an empty string when the request succeeds or when cached data is returned without contacting the Apps Portal.

  For more information see [MDL-88458](https://tracker.moodle.org/browse/MDL-88458)

### tool_task

#### Deprecated

- The `\core\task\manager::task_is_scheduled()` method has been deprecated. Use `\core\task\manager::get_queued_adhoc_task_record()` directly instead.

  For more information see [MDL-86422](https://tracker.moodle.org/browse/MDL-86422)

#### Fixed

- Change semantic of queue_adhoc_task so now it always returns the task id of newly inserted task or existing task (depending on the $checkforexisting) or false if the task component is deprecated or the task could not be queued due to DML error.

  For more information see [MDL-86422](https://tracker.moodle.org/browse/MDL-86422)

## 5.2

### core

#### Added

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

#### Changed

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

#### Deprecated

- The get_moodlenet_info() method has been deprecated and will be removed in a future release (See MDL-87934 for the final deprecation). There is no replacement for this method.

  For more information see [MDL-87350](https://tracker.moodle.org/browse/MDL-87350)

#### Removed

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

#### Fixed

- `restore_qtype_plugin::unset_excluded_fields` now returns the modified questiondata structure,
  in order to support structures that contain arrays.
  If your qtype plugin overrides `restore_qtype_plugin::remove_excluded_question_data` without
  calling the parent method, you may need to modify your overridden method to use the returned
  value.

  For more information see [MDL-85975](https://tracker.moodle.org/browse/MDL-85975)
- When responding to pcntl signals, call existing signal handlers.

  For more information see [MDL-87079](https://tracker.moodle.org/browse/MDL-87079)

### core_analytics

#### Removed

- The `\core_analytics\manager::add_builtin_models()` has been removed from `public/analytics/classes/manager.php`.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### core_availability

#### Removed

- - The `public/availability/amd/src/availability_more.js` file has been removed.
  - The `public/availability/renderer.php` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_backup

#### Removed

- - The following methods have been removed from `public/backup/controller/base_controller.class.php`:
    - `\base_controller::set_copy()`
    - `\base_controller::get_copy()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_badges

#### Added

- The following classes and functions are now also available in the following new
  locations. They will continue to work in their old locations:

  | Old classname/function | New classname/function |
  | --- | --- |
  | `\badge_award_selector_base` | `\core_badges\award_selector_base` |
  | `\badge_potential_users_selector` | `\core_badges\potential_award_selector` |
  | `\badge_existing_users_selector` | `\core_badges\existing_award_selector` |
  | `process_manual_award()` | `\core_badges\award_manager::process_manual_award()` |
  | `process_manual_revoke()` | `\core_badges\award_manager::process_manual_revoke()` |

  For more information see [MDL-83902](https://tracker.moodle.org/browse/MDL-83902)

#### Changed

- The create_issued_badge generator now returns the issued badge object.

  For more information see [MDL-85621](https://tracker.moodle.org/browse/MDL-85621)

#### Deprecated

- The class core_badges_assertion has been deprecated and replaced by \core_badges\achievement_credential. The method badges_get_default_issuer() has also been deprecated because it is no longer needed. The file badges/endorsement.php has been removed because it stopped being used when MDL-84323 was integrated.

  For more information see [MDL-85621](https://tracker.moodle.org/browse/MDL-85621)

#### Removed

- - The following methods have been removed from `public/badges/renderer.php`:
    - `\core_badges_renderer::print_badge_table_actions()`
    - `\core_badges_renderer::render_badge_collection()`
    - `\core_badges_renderer::render_badge_management()`
    - `\core_badges_renderer::render_badge_recipients()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_block

#### Removed

- Removed block_activity_modules from Moodle 5.2.

  For more information see [MDL-86832](https://tracker.moodle.org/browse/MDL-86832)

### core_calendar

#### Removed

- - The `calendar_add_event_metadata()` has been removed from `public/calendar/deprecatedlib.php`.
  - The `\core_external\external_api\calendar_information::prepare_for_view()` has been removed from `public/calendar/lib.php`.
  - The `\core_calendar_renderer::event()` has been removed from `public/calendar/renderer.php`.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### core_completion

#### Changed

- The `completion_info::clear_criteria` method takes an optional `$removetypecriteria` to determine whether to remove course type criteria from other courses that refer to the current course

  For more information see [MDL-86332](https://tracker.moodle.org/browse/MDL-86332)

### core_course

#### Added

- The external function `core_course_get_course_contents` now includes the `candisplay` property for each returned module. If this is false, the module should not be displayed on the course page (for example, for question banks).

  For more information see [MDL-85405](https://tracker.moodle.org/browse/MDL-85405)
- Add a new invalidation event for course action state so we can purge the courseactionsinstances cache when needed.

  For more information see [MDL-86862](https://tracker.moodle.org/browse/MDL-86862)
- Two optional new strings, `modulename_summary` and `modulename_tip`, have been added to modules and will be displayed in the activity chooser interface when defined.

  For more information see [MDL-87117](https://tracker.moodle.org/browse/MDL-87117)
- Add new routes for course module, so we can predict what would be the next page to show when using course linear navigation. The route url will be like course/cms/<cmid>/next. If there is not next page, this will return a 404 error.

  For more information see [MDL-87467](https://tracker.moodle.org/browse/MDL-87467)
- New 'restricted' parameter has been added to course_section_view() function to define whether the section was restricted for the user or not.

  For more information see [MDL-87679](https://tracker.moodle.org/browse/MDL-87679)
- The `cm_info` class now includes `get_navigation_url()`, `set_navigation_url(?url $url)`, and `reset_navigation_url()` methods, allowing activities to explicitly define, override, or suppress their navigation URL. This customisation can be managed within the `cm_info_dynamic callback`. By setting the navigation URL to null, a module can be effectively excluded from the linear navigation flow, such as the automatic "Previous" and "Next" routing URLs. In cases where no override is specified, `get_navigation_url()` will return the default `$cm->url` by fallback.

  For more information see [MDL-87984](https://tracker.moodle.org/browse/MDL-87984)
- A new protected hidesettings property has been added to pagelib  to force the page to hide the settings menu. Use set_hide_settings()  and get_hide_setting() to fully hide the settings menu.

  For more information see [MDL-88214](https://tracker.moodle.org/browse/MDL-88214)

#### Changed

- The description field is no longer available on the edit form for delegated sections like mod_subsection.

  For more information see [MDL-87279](https://tracker.moodle.org/browse/MDL-87279)

#### Deprecated

- Deprecates moveto_module (core_course) in favor of cmactions::move_before or cmactions::move_end_section (core_courseformat\local\cmactions).

  For more information see [MDL-86854](https://tracker.moodle.org/browse/MDL-86854)
- The following methods have been deprecated and should no longer be used: - `course_delete_module` - `course_module_flag_for_async_deletion` Please consider using the equivalent methods, delete and delete_async, in `core_courseformat\local\cmactions` instead.

  For more information see [MDL-86856](https://tracker.moodle.org/browse/MDL-86856)
- Deprecates set_coursemodule_groupmode in favor of core_courseformat\cmactions::set_groupmode

  For more information see [MDL-86857](https://tracker.moodle.org/browse/MDL-86857)
- The duplicate_module has been deprecated in favor of core_courseformat\cmactions::duplicate

  For more information see [MDL-86858](https://tracker.moodle.org/browse/MDL-86858)
- The `course_set_marker` function has been deprecated and should no longer be used. Please consider using the equivalent methods, `set_marker` or `remove_all_markers`, in `core_courseformat\local\sectionactions` instead.

  For more information see [MDL-86860](https://tracker.moodle.org/browse/MDL-86860)

#### Removed

- - The `\core_course_bulk_activity_completion_renderer::edit_default_completion()` has been removed from `public/course/classes/output/bulk_activity_completion_renderer.php`.
  - The `\core_course\reportbuilder\local\formatters\enrolment::enrolment_name()` has been removed from `public/course/classes/reportbuilder/local/formatters/enrolment.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)
- The `replaceSectionActionItem()` has been removed from `public/course/amd/src/actions.js`.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)
- - The `\core_courseformat\output\section_renderer\core_course_renderer::course_category_tree_category()` has removed in `public/course/renderer.php`.

  For more information see [MDL-87427](https://tracker.moodle.org/browse/MDL-87427)

### core_courseformat

#### Added

- Add core_courseformat\cmactions::move_before that will allow to move a coursemodule to a position before another coursemodule. Add core_courseformat\cmactions::move_end_section that will allow to move a coursemodule the end of a section.

  For more information see [MDL-86854](https://tracker.moodle.org/browse/MDL-86854)
- Add delete method to the core_courseformat\cmactions

  For more information see [MDL-86856](https://tracker.moodle.org/browse/MDL-86856)
- Add set_groupmode method to the core_courseformat\cmactions (course format actions)

  For more information see [MDL-86857](https://tracker.moodle.org/browse/MDL-86857)
- Create a new core_courseformat\cmactions::duplicate aiming to replace the course/lib.php version

  For more information see [MDL-86858](https://tracker.moodle.org/browse/MDL-86858)
- Added `set_marker` and `remove_all_markers` methods to the `core_courseformat\sectionactions` class.

  For more information see [MDL-86860](https://tracker.moodle.org/browse/MDL-86860)
- Added the `set_visibility` method to the `core_courseformat\sectionactions` class. To optimize performance, this method does not return the list of affected resources, avoiding unnecessary database queries since the return value is unused.

  For more information see [MDL-86861](https://tracker.moodle.org/browse/MDL-86861)
- Add a new core_courseformat\sectionactions::move_after to replace the current move_section_to logic.

  For more information see [MDL-86862](https://tracker.moodle.org/browse/MDL-86862)
- Add sectionactions::move_at to move a section at a given position.

  For more information see [MDL-86862](https://tracker.moodle.org/browse/MDL-86862)
- A new restricted page has been created using routing for users to access the activity information. Only the activities with visible restrictions will be available.

  For more information see [MDL-87283](https://tracker.moodle.org/browse/MDL-87283)
- Public course_section_cm_unavailable_error_message() function has been changed to return the same message for all restricted activities.

  For more information see [MDL-87283](https://tracker.moodle.org/browse/MDL-87283)

#### Changed

- The `$cm` attribute in `activityoverviewbase` has been updated to public visibility, allowing direct access to the course module instance

  For more information see [MDL-86660](https://tracker.moodle.org/browse/MDL-86660)
- A new `available` attribute has been added to `activityname_exporter` class. It allows the external API to return the activity's availability status relative to the current user.

  For more information see [MDL-86660](https://tracker.moodle.org/browse/MDL-86660)
- Two new public static methods have been added to the `overviewtable`
  class:
  - `is_cm_displayable`: Determines if a course module should be listed in the overview table.
  - `is_cm_available`: Checks if a course module is accessible to the user (and should therefore be rendered as a link).

  For more information see [MDL-86660](https://tracker.moodle.org/browse/MDL-86660)
- Subsections are now always displayed inline within their respective sections (the separate subsection page is no longer used). Descriptions are no longer shown for delegated sections.

  For more information see [MDL-87276](https://tracker.moodle.org/browse/MDL-87276)

#### Deprecated

- The `set_section_visible` function has been deprecated and should no longer be used. Please consider using the equivalent method, `set_visibility`, in `core_courseformat\local\sectionactions` instead.

  For more information see [MDL-86861](https://tracker.moodle.org/browse/MDL-86861)
- Deprecates the move_section_to logic

  For more information see [MDL-86862](https://tracker.moodle.org/browse/MDL-86862)
- Deprecates and remove all usages of reorder_sections that is used only internally.

  For more information see [MDL-86862](https://tracker.moodle.org/browse/MDL-86862)

#### Removed

- - The `\core_courseformat\output\local\content\section\availability::availability_info()` has been removed from `public/course/format/classes/output/local/content/section/availability.php`.
  - The `\core_courseformat\base::get_section_number()` has been removed from `public/course/format/classes/base.php`.
  - The `\core_courseformat\stateactions::section_move()` has been removed from `public/course/format/classes/stateactions.php`.
  - The `\core_courseformat\output\section_renderer\core_course_renderer::render_activity_information()` has been removed from `public/course/renderer.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_customfield

#### Added

- Added new `\core_customfield\api::is_shortname_unique(...)` method to determine whether a shortname is available for use inside a given handler

  For more information see [MDL-87059](https://tracker.moodle.org/browse/MDL-87059)
- A new WebService `core_customfield_convert_category` has been added. It allows the conversion of any entity custom field category to a shared category.

  For more information see [MDL-87690](https://tracker.moodle.org/browse/MDL-87690)

#### Changed

- The base `\core_customfield\handler` class now implements static caching/reset itself, so all implementations of the same from extending handler classes should be removed

  For more information see [MDL-88176](https://tracker.moodle.org/browse/MDL-88176)

#### Deprecated

- The Javascript module `core_customfield/repository/toggle_shared` has been deprecated. Please, use `core_customfield/repository` instead.

  For more information see [MDL-87690](https://tracker.moodle.org/browse/MDL-87690)

### core_enrol

#### Changed

- The external function core_enrol::get_enrolled_users() now behaves consistently with the web version; returning the basic user information even if the current user does not have permission to view the full details.

  For more information see [MDL-87242](https://tracker.moodle.org/browse/MDL-87242)

#### Removed

- - The `\enrol_plugin::update_communication()` has been removed from `public/lib/enrollib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_files

#### Added

- A new method called `removeopt()` has been created in the `curl` class to allow users to remove options previously set with `setopt()`.

  For more information see [MDL-87822](https://tracker.moodle.org/browse/MDL-87822)
- User can pass `'CURLOPT_USERPWD' => false` to the `$options` array for the `put()` method of `curl` to remove the `CURLOPT_USERPWD` option from the request.

  For more information see [MDL-87822](https://tracker.moodle.org/browse/MDL-87822)

#### Removed

- The following methods have been removed from `public/lib/filestorage/file_storage.php`:
  - `\file_storage::content_exists()`
  - `\file_storage::try_content_recovery()`

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### core_filters

#### Removed

- MimeTeX support has been removed from both `filter_tex` and `filter_algebra`. These filters now depend on LaTeX tools (`latex`, `dvips`, and `convert`/`dvisvgm`), and as a result, the `pathmimetex` setting has been removed.

  For more information see [MDL-85233](https://tracker.moodle.org/browse/MDL-85233)

### core_form

#### Removed

- - The following methods have been removed from `public/lib/antivirus/clamav/classes/scanner.php`:
    - `\antivirus_clamav\scanner::scan_data_execute_unixsocket()`
    - `\antivirus_clamav\scanner::scan_file_execute_unixsocket()`
  - The following methods have been removed from `public/lib/form/classes/filetypes_util.php`:
    - `\core_form\filetypes_util::is_whitelisted()`
    - `\core_form\filetypes_util::get_not_whitelisted()`

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### core_grades

#### Removed

- In Moodle 4.2, the legacy Gradebook base widget from 4.1 has been removed and replaced with a simpler class-based system due to a breaking change and excessive complexity in the old pattern. The files `core/grades/basewidget.js` and templates in `grade/templates/searchwidget/` have been deleted, with minimal expected third-party impact.

  For more information see [MDL-78325](https://tracker.moodle.org/browse/MDL-78325)
- - The `\grade_report::get_lang_string()` has been removed from `public/grade/report/lib.php`.
  - The following methods have been removed from `public/grade/tests/behat/behat_grade.php`:
    - `\behat_grade::select_in_gradebook_tabs()`
    - `\behat_grade::select_in_gradebook_navigation_selector()`
  - The following methods have been removed from `public/grade/lib.php`:
    - `\grade_structure::get_element_icon()`
    - `\grade_structure::get_element_type_string()`
    - `\grade_structure::get_element_header()`
    - `\grade_structure::get_activity_link()`
    - `\grade_structure::get_grade_analysis_icon()`
    - `\grade_structure::get_reset_icon()`
    - `\grade_structure::get_edit_icon()`
    - `\grade_structure::get_hiding_icon()`
    - `\grade_structure::get_locking_icon()`
    - `\grade_structure::get_calculation_icon()`
    - `\grade_helper::get_lang_string()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_group

#### Added

- `groups_print_activity_menu()` and `groups_get_activity_group()` now include an additional `$participationonly` parameter, which is true by default. This can be set false when we want the user to be able to select a non-participation group within an activity, for example if a teacher wants to filter assignment submissions by non-participation groups. It should never be used when the menu is displayed to students, as this may allow them to participate using non-participation groups. Non-participation groups are labeled as such.

  For more information see [MDL-81514](https://tracker.moodle.org/browse/MDL-81514)

### core_message

#### Removed

- - The following methods have been removed from `public/message/classes/api.php`:
    - `\core_message\api::search_users_in_course()`
    - `\core_message\api::search_users()`
    - `\core_message\api::get_contacts()`
    - `\core_message\api::get_contacts_with_unread_message_count()`
    - `\core_message\api::get_non_contacts_with_unread_message_count()`
    - `\core_message\api::get_messages()`
    - `\core_message\api::get_most_recent_message()`
    - `\core_message\api::get_profile()`
    - `\core_message\api::delete_conversation()`
    - `\core_message\api::mark_all_read_for_user()`
    - `\core_message\api::can_post_message()`
    - `\core_message\api::is_user_non_contact_blocked()`
    - `\core_message\api::is_user_blocked()`
    - `\core_message\api::get_individual_conversations_between_users()`
    - `\core_message\api::create_conversation_between_users()`
  - The following methods have been removed from `public/message/classes/helper.php`:
    - `\core_message\helper::get_messages()`
    - `\core_message\helper::create_messages()`
    - `\core_message\helper::get_conversations_legacy_formatter()`

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### core_mnet

#### Removed

- The `\mnet_peer::get_public_key()` has been removed from `public/mnet/peer.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_question

#### Added

- During restore of a question_set_reference, mapping of IDs in the filtercondition is now delegated to qbank plugins. If your qbank plugin defines a filter condition that uses database IDs, add an override of `restore_filtercondition()` to the `condition` class, which checks the condition's data and replaces the IDs with mapped values if required. See  `qbank_managecategories\category_condition` for an example.

  For more information see [MDL-86524](https://tracker.moodle.org/browse/MDL-86524)
- Moved the route for returning counts of questions in each of a course's question banks to `/api/rest/v2/question/counts`, for a more RESTful URL and consistency with other `core_question` routes.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)
- Added a new route at `/api/rest/v2/question/categories` for returning a list of question categories in a particular course module.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)

#### Changed

- The UI for switching question banks is now encapsulated in the `core_question/bank_switcher` Javascript module. This takes an existing modal and replaces the content with the switcher. It will then emit a custom `bankSwitched` event on the modal's DOM element when a new bank is selected.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)

#### Deprecated

- `get_next_version()` from questionlib.php is now deprecated. Use `\core_question\versions::get_next_version()` instead.

  For more information see [MDL-86798](https://tracker.moodle.org/browse/MDL-86798)
- The `\core_question\output\switch_question_bank` renderable is now deprecated, as rendering of the switch_question_bank template is now all handled client-side by the `core_question/bank_switcher` Javascript module.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)
- `core_question\output\question_category_selector::question_count_sql` has been replaces with `core_question\local\bank\question_counts\by_category_query`, to keep all the question counting logic together in one place.

  For more information see [MDL-87848](https://tracker.moodle.org/browse/MDL-87848)

#### Removed

- core_question:
      - message: |
          Final deprecation of `moodle-question-chooser` YUI module.
        type: removed
      - message: |
          Final deprecation of `core_question/qbank_chooser` template.
        type: removed

  For more information see [MDL-81961](https://tracker.moodle.org/browse/MDL-81961)
- - The following methods have been removed from `public/question/renderer.php`:
    - `\core_question_bank_renderer::render_category_condition()`
    - `\core_question_bank_renderer::render_category_condition_advanced()`
    - `\core_question_bank_renderer::render_hidden_condition_advanced()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

#### Fixed

- In order to prevent re-use of question version numbers after a version is deleted, the `nextversion` column was added to `question_bank_entries`. This serves as a counter incremented each time a version is created.
  Do not query this field directly. Instead use `core_question\versions::get_next_version()` to read the value, which will initialise it based on the existing versions if it is not set yet. By default, it will increment the version number automatically, unless you pass `increment: false`. Because of this, it is advisable to call it inside a transaction, that is only committed after the version number is used in a `question_versions` record.

  For more information see [MDL-86798](https://tracker.moodle.org/browse/MDL-86798)

### core_reportbuilder

#### Added

- The text filter "Contains" and "Not contains" operators now support `*` and `?` wildcard characters for better text content filtering

  For more information see [MDL-84082](https://tracker.moodle.org/browse/MDL-84082)
- The base entity class now implements a default `initialise` method, that will automatically call each of the following methods to load entity report data:

  * `get_available_columns()`
  * `get_available_filters()`
  * `get_available_conditions()`

  This change allows for a lot of boilerplate to be removed from report entity classes

  For more information see [MDL-86678](https://tracker.moodle.org/browse/MDL-86678)
- There are two new entities intended for reports specific to course module data, in order to provide a baseline in terms of module reporting and API usage:

  * `core_course\reportbuilder\local\entities\{course_module,course_module_base}`

  For more information see [MDL-86699](https://tracker.moodle.org/browse/MDL-86699)

#### Changed

- The order in which `$entitynames` are passed to the datasource `add_all_from_entities()` method is now observed, taking precedence over the order in which they were already added to the report

  For more information see [MDL-87263](https://tracker.moodle.org/browse/MDL-87263)
- The following methods now support both string or entity instance types for parameters referring to entities by name, which prevents lookups of instances which most report sources will already have:

  * `add_all_from_[entity|entities]()`
  * `add_[columns|filters|conditions]_from_entity()`

  For more information see [MDL-87451](https://tracker.moodle.org/browse/MDL-87451)

#### Deprecated

- The following `user_filter_manager` methods have been deprecated:

  * `reset_all()` - to be replaced by new `reset()` method
  * `reset_single()`
  * `merge()`

  For more information see [MDL-86997](https://tracker.moodle.org/browse/MDL-86997)
- The following enrolment entity formatter methods have been deprecated:

  * `enrolment_status()`
  * `enrolment_values()`

  For more information see [MDL-87000](https://tracker.moodle.org/browse/MDL-87000)

#### Removed

- The following deprecated report helper methods have been removed:
  - `audience::get_all_audiences_menu_types()`
  - `report::get_available_columns()`

  The stub `get_default_table_aliases()` method of the base entity class has also been removed as it hasn't been supported for some time

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_repository

#### Removed

- The `\repository::get_file_size()` has been removed from `public/repository/lib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_tag

#### Removed

- The `public/tag/classes/manage_table.php` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### core_user

#### Added

- Added new optional parameter `userid` to the `user_remove_user_device` function.

  For more information see [MDL-87795](https://tracker.moodle.org/browse/MDL-87795)

#### Deprecated

- The MoodleNet profile field has been migrated from a core user table field to a custom profile field. Any existing moodlenetprofile data will be automatically migrated to a custom profile field during upgrade. The core moodlenetprofile column will be removed from the user table.

  For more information see [MDL-87361](https://tracker.moodle.org/browse/MDL-87361)

#### Removed

- - The `\profile_field_base::profile_field_base()` has been removed from `public/user/profile/lib.php`.
  - The `\core_user_renderer::unified_filter()` has been removed from `public/user/renderer.php`.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### core_webservice

#### Changed

- The WebService core_webservice_get_site_info now returns three new fields: "usercanviewconfig" indicating whether the current user can see the administration tree, "usercanchangeconfig" indicating whether the current user can change the site configuration, and site secret.

  For more information see [MDL-87034](https://tracker.moodle.org/browse/MDL-87034)

### aiplacement

#### Added

- A new page-level property has been added to moodle_page to indicate whether AI-related UI elements are preferred to be shown on a given page. This value acts as an advisory hint only. It does not enforce the visibility of AI-related UI elements globally.

  For more information see [MDL-87658](https://tracker.moodle.org/browse/MDL-87658)

### aiprovider_openai

#### Added

- A new `aiprovider_openai\aimodel\openai_image_base` interface has been added. Image generation model classes must now implement this interface to declare their `response_format`, `output_format`, size, and quality mappings. Existing custom model classes that handle image generation should implement this interface to ensure correct API parameters are sent.

  For more information see [MDL-85352](https://tracker.moodle.org/browse/MDL-85352)
- A new `gptimage1` model class has been added to support gpt-image-1.5.
  This model uses `output_format=png` instead of `response_format`, and maps Moodle quality values to the values expected by the API: 'standard' maps to 'medium' and 'hd' maps to 'high'.

  For more information see [MDL-85352](https://tracker.moodle.org/browse/MDL-85352)

#### Changed

- The `dalle3` model class now implements `openai_image_base` and switches from returning a URL to returning `response_format=b64_json`.
  The image is now decoded directly from the API response instead of being downloaded via a second HTTP request. Size and quality logic has been moved into the model class.

  For more information see [MDL-85352](https://tracker.moodle.org/browse/MDL-85352)

### auth_db

#### Deprecated

- The `ext_addslashes()` method has been deprecated from `auth_plugin_db`, because external database queries now use parameterized statements instead. As a result, the `sybasequoting` setting has also been removed, since it was only ever used by that method.

  For more information see [MDL-88138](https://tracker.moodle.org/browse/MDL-88138)

### auth_ldap

#### Removed

- - The following methods have been removed from `auth/ldap/lib.php`:
    - `\auth_plugin_ldap::auth_plugin_ldap()`
    - `\auth_plugin_ldap::iscreator()`
  - The `public/auth/ldap/cli/sync_users.php` file has been removed.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### block_html

#### Changed

- Treat Dashboard (pagetype 'my-index') as trusted in web services so get_content_for_external preserves embedded HTML (e.g. iframes) on user Dashboard.

  For more information see [MDL-85322](https://tracker.moodle.org/browse/MDL-85322)

### customfield_number

#### Changed

- In order to fully support shared custom field categories, additional component/area/itemid parameters have been added to the following:

  * The `customfield_number_recalculate_value` external method
  * The abstract `\customfield_number\provider_base::recalculate()` method
  * The `\customfield_number\task\recalculate` helpers for queueing task instances

  For more information see [MDL-87714](https://tracker.moodle.org/browse/MDL-87714)

### enrol_manual

#### Removed

- The unused parameter 'roleid' has been removed from the external function `unenrol_users()`

  For more information see [MDL-51152](https://tracker.moodle.org/browse/MDL-51152)

### enrol_self

#### Removed

- The `\enrol_self_plugin::get_welcome_email_contact()` has been removed from `public/enrol/self/lib.php`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### gradereport_grader

#### Removed

- - The `\behat_gradereport_grader::get_grade_item_id()` has been removed from `public/grade/report/grader/tests/behat/behat_gradereport_grader.php`.
  - The following methods have been removed from `public/grade/report/grader/lib.php`:
    - `\grade_report_grader::get_left_icons_row()`
    - `\grade_report_grader::get_right_icons_row()`
    - `\grade_report_grader::get_right_avg_row()`
    - `\grade_report_grader::get_icons()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### gradereport_singleview

#### Removed

- - The `public/grade/report/singleview/classes/local/screen/select.php` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### message_airnotifier

#### Added

- A new scheduled task, `message_airnotifier\task\cleanup_task`, has been added. This task removes orphaned records in the `message_airnotifier_devices` table.

  For more information see [MDL-87795](https://tracker.moodle.org/browse/MDL-87795)

### mod_assign

#### Removed

- - The `ASSIGN_ATTEMPT_REOPEN_METHOD_NONE` constant has been removed from the `public/mod/assign/locallib.php`.
  - The `public/mod/assign/renderer.php` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_book

#### Removed

- The `book_get_nav_classes()` has been removed from `public/mod/book/deprecatedlib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_choice

#### Changed

- mod_choice_get_choice_results web service: new userresponse structure. The mod_choice_get_choice_results web service now includes a new userresponse field that returns the current user selections in a structured format with optionid and text properties. This enhancement provides better access to user choice data for API consumers.

  For more information see [MDL-86932](https://tracker.moodle.org/browse/MDL-86932)
- Undo the deletion of public/mod/choice/classes/event/answer_updated.php file.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

#### Removed

- - The following files have been removed:
    - `public/mod/choice/classes/event/answer_submitted.php`
    - `public/mod/choice/classes/event/answer_updated.php`

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### mod_data

#### Removed

- - The following functions have been removed from `public/mod/data/deprecatedlib.php`:
    - `data_print_template()`
    - `data_preset_name()`
    - `data_get_available_presets()`
    - `data_get_available_site_presets()`
    - `data_delete_site_preset()`
    - `data_presets_save()`
    - `data_presets_generate_xml()`
    - `data_presets_export()`
    - `data_user_can_delete_preset()`
    - `data_view()`
    - `is_directory_a_preset()`
  - The `\mod_data_renderer::import_setting_mappings()` has been removed from `public/mod/data/renderer.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_feedback

#### Deprecated

- The method `feedback_init_feedback_session()` has been deprecated, along with all other direct access to `$SESSION` from the module

  For more information see [MDL-86607](https://tracker.moodle.org/browse/MDL-86607)

#### Removed

- - The following files have been removed:
    - `public/mod/feedback/edit_form.php`.
    - `public/mod/feedback/use_templ_form.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_folder

#### Removed

- - The `\mod_folder_renderer::htmllize_tree()` has been removed from `public/mod/folder/renderer.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_forum

#### Deprecated

- The forum report entity `->get_context_joins()` method is deprecated, replaced with `->get_course_modules_joins(...)`

  For more information see [MDL-86699](https://tracker.moodle.org/browse/MDL-86699)

#### Removed

- The `forum_print_discussion_header()` has been removed from `public/mod/forum/deprecatedlib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_glossary

#### Added

- Function mod_glossary_rating_can_see_item_ratings is now implemented for checking permissions to view ratings.

  For more information see [MDL-86960](https://tracker.moodle.org/browse/MDL-86960)

### mod_imscp

#### Removed

- The `imscp_libxml_disable_entity_loader()` has been removed from `public/mod/imscp/deprecatedlib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_lesson

#### Removed

- - The following files have been removed:
    - `public/mod/lesson/classes/event/highscore_added.php`
    - `public/mod/lesson/classes/event/highscores_viewed.php`

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### mod_lti

#### Removed

- The `lti_libxml_disable_entity_loader()` has been removed from `public/mod/lti/deprecatedlib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_quiz

#### Added

- `mod_quiz_cm_info_dynamic()` now uses the new `quiz_overrides` cache via `override_manager`, performing a single cache fetch per quiz/user. This significantly reduces cache calls on course pages with many quizzes and groups.
  The new `mod_quiz:quiz_overrides` cache is keyed by `quizid_userid` using datasource `\mod_quiz\cache\quiz_overrides_cache`. This cache returns all applicable overrides for a user in a quiz (the user override, if any, plus all group overrides for groups they belong to in the quiz's course).
  New class `\mod_quiz\local\quiz_overrides_cache_manager` to interact with the cache:
    - `get_overrides(int $quizid, int $userid): array`
    - `purge_for_user(int $quizid, int $userid): void`
    - `purge_for_users(int $quizid, array $userids): void`
    - `purge_for_group(int $quizid, int $groupid): void`
    - `purge_for_group_members(int $groupid, array $userids): void`

  Hook callbacks in `db/hooks.php` to keep the cache in sync with group membership changes:
    - `\core_group\hook\after_group_membership_added`
    - `\core_group\hook\after_group_membership_removed`

  For more information see [MDL-86493](https://tracker.moodle.org/browse/MDL-86493)

#### Changed

- The WebServices mod_quiz_get_user_best_grade and mod_quiz_get_user_quiz_attempts have been updated to return overall feedback even when quiz marks are hidden in the review options. This change aligns the WebService behaviour with Moodle LMS display logic.

  For more information see [MDL-86916](https://tracker.moodle.org/browse/MDL-86916)

#### Deprecated

- The language strings `addpagebreak` and `removepagebreak` have been deprecated and should no longer be used. These have been replaced by the `addpagebreakafter` and `removepagebreakafter` language strings.

  For more information see [MDL-81608](https://tracker.moodle.org/browse/MDL-81608)
- The quiz overrides cache implementation has been replaced with a faster alternative with a different API. This should be a transparent change but any direct references will still need to be updated.

  For more information see [MDL-86493](https://tracker.moodle.org/browse/MDL-86493)
- The `mod_quiz_output_fragment_switch_question_bank()` Fragment API callback is deprecated in favour of `core_question\route\api\bank::banks()`, available via the route `/api/rest/v2/core/question/banks?courseid=X`.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)
- The "gobacktoquiz" and "selectquestionbank" lang strings have been deprecated. These are only used by the question bank switching UI, so have been replaced with the "switchergoback" and "switcherselectbank" strings in the core_question component.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)

#### Removed

- - The following functions have been removed from `public/mod/quiz/deprecatedlib.php`:
    - `quiz_has_question_use()`
    - `quiz_update_sumgrades()`
    - `quiz_update_all_attempt_sumgrades()`
    - `quiz_update_all_final_grades()`
    - `quiz_set_grade()`
    - `quiz_save_best_grade()`
    - `quiz_calculate_best_grade()`
    - `quiz_calculate_best_attempt()`
    - `quiz_delete_override()`
    - `quiz_delete_all_overrides()`
    - `quiz_add_random_questions()`
  - The following functions have been removed from `public/mod/quiz/classes/output/renderer.php`:
    - `\mod_quiz\output\renderer::no_questions_message()`
    - `\mod_quiz\output\renderer::render_mod_quiz_links_to_other_attempts()`
    - `\mod_quiz\output\renderer::render_quiz_nav_question_button()`
    - `\mod_quiz\output\renderer::render_quiz_nav_section_heading()`
  - The following functions have been removed from `public/mod/quiz/classes/local/structure/slot_random.php`:
    - `\mod_quiz\local\structure\slot_random::set_tags()`
    - `\mod_quiz\local\structure\slot_random::set_tags_by_id()`
  - The `\mod_quiz\structure::is_display_number_customised()` has been removed from `public/mod/quiz/classes/structure.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### mod_subsection

#### Added

- A new ad-hoc task, `migrate_subsection_descriptions_task`, has been added. This task will migrate all existing subsection descriptions into Text and media. To ensure system stability, the task processes records in batches of 100 and clears the original description upon successful migration.

  For more information see [MDL-87281](https://tracker.moodle.org/browse/MDL-87281)
- The subsection generator now includes support for the `summary` field. This has been added specifically to test migration tool compatibility and will be removed in Moodle 7.0. Developers should use this field only for testing migration workflows.

  For more information see [MDL-87621](https://tracker.moodle.org/browse/MDL-87621)
- A new ad-hoc task, `remove_existing_descriptions`, has been added. This task will remove the descriptions for all existing subsection instances. To ensure system stability, the task processes records in batches of 100 and clears the original description upon completion.

  For more information see [MDL-87621](https://tracker.moodle.org/browse/MDL-87621)
- The `manager::clear_description()` method has been added to remove legacy data. When called, it deletes the description text associated with a subsection and any files linked to that description.

  For more information see [MDL-87621](https://tracker.moodle.org/browse/MDL-87621)

#### Changed

- When restoring backups, subsection descriptions are now ignored. This change ensures that subsection do not incorrectly restore legacy summary.

  For more information see [MDL-87621](https://tracker.moodle.org/browse/MDL-87621)

### mod_wiki

#### Removed

- The `\mod_wiki_renderer::wiki_info()` has been removed from `public/mod/wiki/renderer.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### qbank

#### Removed

- - The following methods have been removed from `public/question/engine/bank.php`:
    - `\question_finder::get_questions_from_categories_with_usage_counts()`
    - `\question_finder::get_questions_from_categories_and_tags_with_usage_counts()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### qbank_columnsortorder

#### Removed

- The Behat selector `column move handle` for the `qbank_columnsortorder` plugin has been removed.
  When interacting with the column's move handle, please use the move handle's accessible name and type.
  For example: - `And I drag "Move Created by" "button" and I drop it in "Move T" "button"`

  For more information see [MDL-86855](https://tracker.moodle.org/browse/MDL-86855)

### qbank_history

#### Removed

- The `\qbank_history\question_history_view::display_advanced_search_form()` has been removed from `public/question/bank/history/classes/question_history_view.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### qbank_managecategories

#### Deprecated

- Support for displaying multiple contexts has been removed from the question category management UI. As such, the `editlists` property, `contexts`, `courseid` and `thiscontext` constructor parameters in `qbank_managecategories\question_categories` are deprecated. The constructor now just uses `cmid` to determine the current context  parent course.

  For more information see [MDL-87264](https://tracker.moodle.org/browse/MDL-87264)

#### Removed

- - The following methods have been removed from `public/question/bank/managecategories/classes/category_condition.php`:
    - `\qbank_managecategories\category_condition::display_options()`
    - `\qbank_managecategories\category_condition::display_options_adv()`
    - `\qbank_managecategories\category_condition::display_category_form()`
    - `\qbank_managecategories\category_condition::print_choose_category_message()`
    - `\qbank_managecategories\category_condition::get_current_category()`
    - `\qbank_managecategories\category_condition::print_category_info()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### qbank_statistics

#### Removed

- - The following methods have been removed from `public/question/bank/statistics/classes/helper.php`:
    - `\qbank_statistics\helper::calculate_average_question_facility()`
    - `\qbank_statistics\helper::calculate_average_question_discriminative_efficiency()`
    - `\qbank_statistics\helper::calculate_average_question_discrimination_index()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### report_eventlist

#### Removed

- - The following methods have been removed from `public/report/eventlist/classes/list_generator.php`:
    - `\report_eventlist_list_generator::get_core_events_list()`
    - `\report_eventlist_list_generator::get_non_core_event_list()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### report_log

#### Removed

- The `public/report/log/graph.php` has been removed.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### repository_onedrive

#### Removed

- - The following methods have been removed from `public/repository/onedrive/lib.php`:
    - `\repository_onedrive::can_import_skydrive_files()`
    - `\repository_onedrive::import_skydrive_files()`

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### scormreport_graphs

#### Removed

- The `public/mod/scorm/report/graphs/graph.php` has been removed.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)

### theme

#### Added

- The manual completion button and activity dates have been moved to the activity header to improve visibility and proximity to the activity name. A new theme layout option, `activityinfoinheader`, has been introduced to control this behaviour and is enabled by default. Themes that set `activityinfoinheader` to false must manually override the relevant template (such as `activity_header` or `activity_info`) to ensure the completion information and the activity dates are displayed correctly.

  For more information see [MDL-87662](https://tracker.moodle.org/browse/MDL-87662)
- The `core_courseformat\base` class now includes `set_show_restrictions_expanded()` and `get_show_restrictions_expanded()` to allow course formats to define whether restrictions are displayed as expanded (defaulting to collapsed).

  For more information see [MDL-87929](https://tracker.moodle.org/browse/MDL-87929)

#### Deprecated

- These icons are no longer in use and have been deprecated:
    - `core:t/blocks_drawer`
    - `core:t/blocks_drawer_rtl`
    - `core:t/index_drawer`

  For more information see [MDL-88085](https://tracker.moodle.org/browse/MDL-88085)

### theme_boost

#### Removed

- - The `public/theme/boost/templates/flat_navigation.mustache` file has been removed.
  - The `public/theme/boost/templates/nav-drawer.mustache` file has been removed.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### tool_behat

#### Added

- The `behat_session_trait::ensure_element_[does_not_]exists(...)` methods now accept optional `$container` parameter to define the parent node to look within

  For more information see [MDL-75067](https://tracker.moodle.org/browse/MDL-75067)

### tool_mfa

#### Removed

- The `\tool_mfa\output\renderer::setup_factor()` has been removed from `public/admin/tool/mfa/classes/output/renderer.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

### tool_mobile

#### Changed

- The WS tool_mobile_get_public_config now returns whether MFA and reCAPTCHA are enabled for login/recover password.

  For more information see [MDL-87003](https://tracker.moodle.org/browse/MDL-87003)
- Improve the mobile app subscription page UI and add a subscription cache refresh task and an application-level cache. The cache name used for mobile subscription information has changed, the get_subscription() helper now accepts additional parameters and the undocumented config.php setting $CFG->disablemobileappsubscription has been removed.

  For more information see [MDL-87494](https://tracker.moodle.org/browse/MDL-87494)

### tool_xmldb

#### Changed

- Generated `rename_field(...)` upgrade step code now checks for field existence, to ensure it can be executed multiple times

  For more information see [MDL-87158](https://tracker.moodle.org/browse/MDL-87158)

## 5.1

### core

#### Added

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

#### Changed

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

#### Deprecated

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

#### Removed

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

### core_admin

#### Added

- - Added `searchmatchtype` property to `admin_settings`
    to track search match type.
  - Plugins that extend either `admin_settings` or `admin_externalpage`
    are encouraged to specify a search match type from the available
    types in `admin_search`.

  For more information see [MDL-85518](https://tracker.moodle.org/browse/MDL-85518)

### core_ai

#### Added

- Error message handler for AI subsystem.
  - Object creation
    Use `core_ai\error\factory::create($errorcode, $reason, $errorsource)` to generate the appropriate error object.

  - Extensibility
    Add new error types by extending `core_ai\error\base` and registering them in the factory.
    Please see `core_ai\error\ratelimit` as an example.

  For more information see [MDL-83147](https://tracker.moodle.org/browse/MDL-83147)
- - Added `get_enabled_actions_in_course_module` method in public/ai/classes/manager.php to get enabled AI actions in course module. - Added `is_ai_tools_enabled_in_course` method in public/ai/classes/manager.php to check if AI tools is enabled in course. - Added `is_action_enabled_in_context` method in public/ai/classes/manager.php to check if an action is enabled in a particular context. - Added `get_ai_fields_from_course_module` method in public/ai/classes/manager.php to get the AI related fields from the course module. - Added `is_html_editor_placement_available` method in public/ai/placement/editor/classes/utils.php to check if editor placement is enabled. - Added `get_actions_available` method in public/ai/placement/editor/classes/utils.php to get available actions for editor placement.

  For more information see [MDL-85738](https://tracker.moodle.org/browse/MDL-85738)

#### Changed

- The method `has_model_settings` inside `core_ai\aimodel\base` is now determined by values returned from a new method called `get_model_settings`.

  For more information see [MDL-84779](https://tracker.moodle.org/browse/MDL-84779)

### core_auth

#### Added

- A new method called `get_additional_upgrade_token_parameters` has been added to `oauth2_client` class. This will allow custom clients to override this one and add their extra parameters for upgrade token request.

  For more information see [MDL-80380](https://tracker.moodle.org/browse/MDL-80380)

### core_badges

#### Added

- The class core_badges_observer in badges/classes/observer.php has been moved to  core_badges\event\observer in badges/classes/event/observer.php. A compatibility  layer has been added to maintain backward compatibility, but direct use of the old  class name is now deprecated. If you've extended or directly used the old class,  you should update your code to use the new namespaced class.

  For more information see [MDL-83904](https://tracker.moodle.org/browse/MDL-83904)
- A number of new static methods have been added to `core_badges\backpack_api` to support the new Canvas Credentials backpack provider. These methods allow you to retrieve lists of providers and regions, check if Canvas Credentials fields should be displayed, and get a region URL or API URL based on a given region ID. The new methods include `get_providers`, `get_regions`, `display_canvas_credentials_fields`, `get_region_url`, `get_region_api_url`, `get_regionid_from_url`, and `is_canvas_credentials_region`.

  For more information see [MDL-86174](https://tracker.moodle.org/browse/MDL-86174)

#### Removed

- Final removal of core_badges_renderer::render_badge_collection() and core_badges_renderer::render_badge_recipients()

  For more information see [MDL-80455](https://tracker.moodle.org/browse/MDL-80455)

### core_block

#### Changed

- Subcontext visibility is now turned on by default when adding blocks. This change makes it much easier to manage blocks, for example, in courses that lack a view page.

  For more information see [MDL-85433](https://tracker.moodle.org/browse/MDL-85433)

#### Removed

- Removed block_section_links from Moodle 5.1.

  For more information see [MDL-80556](https://tracker.moodle.org/browse/MDL-80556)

### core_comment

#### Added

- The following classes have been renamed and now support autoloading.
        Existing classes are currently unaffected.

        | Old class name       | New class name                    |
        | ---                  | ---                               |
        | `\comment`           | `\core_comment\manager`           |
        | `\comment_exception` | `\core_comment\comment_exception` |

  For more information see [MDL-86254](https://tracker.moodle.org/browse/MDL-86254)

#### Deprecated

- The `public/comment/locallib.php` file and the `comment_manager` class have been deprecated. All related functionality should now be accessed via the `\core_comment\manager` class.

  For more information see [MDL-86254](https://tracker.moodle.org/browse/MDL-86254)
- The `public/comment/lib.php` file is now empty and will be removed in Moodle 6.0. Please, do not include in your code anymore.

  For more information see [MDL-86254](https://tracker.moodle.org/browse/MDL-86254)

### core_course

#### Added

- The following classes have been renamed and now support autoloading.
  Existing classes are currently unaffected.

   | Old class name    | New class name                |
   | ---               | ---                           |
   | `\course_request` | `\core_course\course_request` |

  For more information see [MDL-82322](https://tracker.moodle.org/browse/MDL-82322)
- Activities can now specify an additional purpose in their PLUGINNAME_supports function by using the new FEATURE_MOD_OTHERPURPOSE feature.

  For more information see [MDL-85598](https://tracker.moodle.org/browse/MDL-85598)
- Added new `gradable` property to `core_course\local\entity\content_item`

  For more information see [MDL-86036](https://tracker.moodle.org/browse/MDL-86036)
- - The following classes have been renamed and now support autoloading.
    Existing classes are currently unaffected.

    | Old class name    | New class name           |
    | ---               | ---                      |
    | `\cm_info`        | `\course\cm_info
    | `\cached_cm_info` | `\course\cached_cm_info` |
    | `\section_info`   | `\course\section_info`   |
    | `\course_modinfo` | `\course\modinfo`        |

  For more information see [MDL-86155](https://tracker.moodle.org/browse/MDL-86155)
- Removed fictitious `__empty()` magic method.

  The `empty()` method does not make use of any `__empty()` method. It is not a
  defined magic method.

  For more information see [MDL-86155](https://tracker.moodle.org/browse/MDL-86155)

#### Changed

- The 'Show description' checkbox is now present in all course formats. Activity descriptions can be displayed via the Additional activities block (formerly the Main menu block), regardless of whether the course format's has_view_page() function returns false.

  For more information see [MDL-85433](https://tracker.moodle.org/browse/MDL-85433)

#### Deprecated

- The core_course_get_course_content_items is now deprecated. Use core_courseformat_get_section_content_items instead.

  For more information see [MDL-80295](https://tracker.moodle.org/browse/MDL-80295)
- The course_section_add_cm_control course renderer method is deprecated. Use section_add_cm_controls instead.

  For more information see [MDL-80295](https://tracker.moodle.org/browse/MDL-80295)
- Passing the section number (integer) to the core_course\output\activitychooserbutton is deprecated. You must use a core_course\section_info instead.

  For more information see [MDL-80295](https://tracker.moodle.org/browse/MDL-80295)
- The getModulesData and activityModules methods from core_course/local/activitychooser/repository are deprecated. Use getSectionModulesData and sectionActivityModules instead

  For more information see [MDL-80295](https://tracker.moodle.org/browse/MDL-80295)
- The duplicatesection param in course/view.php is deprecated. Use course/format/update.php with action section_duplicate instead.

  For more information see [MDL-84216](https://tracker.moodle.org/browse/MDL-84216)
- The changenumsections.php script is deprecated. Please use course/format/update.php instead.

  For more information see [MDL-85284](https://tracker.moodle.org/browse/MDL-85284)
- The `\course\cm_info::$extra` and `\course\cm_info::$score` properties will now
  emit appropriate debugging.

  These have been deprecated for a long time, but did not emit any debugging.

  For more information see [MDL-86155](https://tracker.moodle.org/browse/MDL-86155)
- The `MAX_MODINFO_CACHE_SIZE` constant has been deprecated and replaced with a class constant.

  For more information see [MDL-86155](https://tracker.moodle.org/browse/MDL-86155)
- The course renderer method course_activitychooser is now deprecated. Its logic is not part of the new section_renderer::add_cm_controls method.

  For more information see [MDL-86337](https://tracker.moodle.org/browse/MDL-86337)

#### Removed

- The activitychoosertabmode setting has been removed. Consider implementing your own setting in your theme if needed.

  For more information see [MDL-85533](https://tracker.moodle.org/browse/MDL-85533)

### core_courseformat

#### Added

- From now on, the activity chooser will use core_courseformat_get_section_content_items to get the available modules for a specific section

  For more information see [MDL-80295](https://tracker.moodle.org/browse/MDL-80295)
- Added new core_courseformat\output\local\overview\overviewdialog output class to create dialog elements in the course overview page. Overview dialog will display a combination of title, description and a list of items (label: value).

  For more information see [MDL-83896](https://tracker.moodle.org/browse/MDL-83896)
- A new interface, `main_activity_interface`, is now available. Course format plugins should implement it if they intend to display only a single activity in the course page.

  For more information see [MDL-85433](https://tracker.moodle.org/browse/MDL-85433)
- The core_courseformat\local\overview\overviewfactory now includes a new method, activity_has_overview_integration, which determines if a module supports overview integration.

  For more information see [MDL-85509](https://tracker.moodle.org/browse/MDL-85509)
- New needs_filtering_by_groups() and get_groups_for_filtering() had been created in activityoverviewbase class for a better management of groups filtering in Activities overview page by activities.   needs_filtering_by_groups() returns whether the user needs to filter by groups in the current module, and get_groups_for_filtering() returns which is the filter the user should use with groups API.

  For more information see [MDL-85852](https://tracker.moodle.org/browse/MDL-85852)
- A new has_error() function has been created in activityoverviewbase class to raise when a user is trying to check information about a module set as SEPARATE_GROUPS but the user is not in any group.

  For more information see [MDL-85852](https://tracker.moodle.org/browse/MDL-85852)
- New optional $nogroupserror parameter has been added to activityname class constructor. A set_nogroupserror() setter to change the value after the constructor has been also added.

  For more information see [MDL-85852](https://tracker.moodle.org/browse/MDL-85852)
- Added new `core_courseformat\output\local\overview\overviewaction` output class to create action buttons that now include a badge right next to the button text. It essentially extends the existing action_link class to add a badge, making important actions stand out more on the course overview. Plus, this new structure also makes these badged action links easier to export this information for web services.

  For more information see [MDL-85981](https://tracker.moodle.org/browse/MDL-85981)
- Add a new modinfo::get_instance_of() to retrieve an instance of a cm via its name and instance id. Add a new modinfo::sort_cm_array() to sort an array of cms in their order of appearance in the course page. Replaces calls to get_course_and_cm_from_instance() and get_instances_of() whenever it was just used to retrieve a single instance of a cm.

  For more information see [MDL-86021](https://tracker.moodle.org/browse/MDL-86021)
- The `core_course\output\activitychooserbutton` has been moved to `core_courseformat\output\local\activitychooserbutton` . From now on, format plugins can provide alternative outputs for this element. Also, all the javascript and templates related to the activity chooser are now located inside the core_courseformat subsystem.

  For more information see [MDL-86337](https://tracker.moodle.org/browse/MDL-86337)
- All activity chooser related code has been moved to the `core_courseformat` subsystem. This includes all templates, javascript, and the main output class. If your theme overrides any of these, you will need to update your code accordingly.

  For more information see [MDL-86337](https://tracker.moodle.org/browse/MDL-86337)

#### Changed

- The param $maxsections of get_num_sections_data in addsection output is not used anymore. If your format overrides this method, you should add a default value 0 to be consistent with the new implementation.

  For more information see [MDL-84291](https://tracker.moodle.org/browse/MDL-84291)

#### Deprecated

- The maxsections setting is now considered deprecated and will be removed in Moodle 6.0. Consider implementing your own setting in your format plugin if needed.

  For more information see [MDL-84291](https://tracker.moodle.org/browse/MDL-84291)
- The format base method get_max_sections has been deprecated, as the maxsections setting is also deprecated and no longer in use.

  For more information see [MDL-84291](https://tracker.moodle.org/browse/MDL-84291)
- The course format "numsections" option to increment and decrement the number of sections of the course one by one is now deprecated and will be removed in Moodle 6.0.

  For more information see [MDL-85284](https://tracker.moodle.org/browse/MDL-85284)

### core_customfield

#### Changed

- Added parameters 'component', 'area' and 'itemid' to the `api::get_instance_fields_data()` and `api::get_instances_fields_data()` methods. Added a new field 'shared' to the customfield_category DB table. Added 'component', 'area' and 'itemid' fields to the customfield_data DB table. Modified the customfield_data DB table unique index to include the new fields.

  For more information see [MDL-86065](https://tracker.moodle.org/browse/MDL-86065)

### core_grades

#### Added

- New 'is_gradable()' function has been created to return whether the item has any gradeitem that is GRADE_TYPE_VALUE or GRADE_TYPE_SCALE.

  For more information see [MDL-85837](https://tracker.moodle.org/browse/MDL-85837)
- - New grade_item::is_gradable function has been created to return whether the grade item is GRADE_TYPE_VALUE or GRADE_TYPE_SCALE.

  For more information see [MDL-86173](https://tracker.moodle.org/browse/MDL-86173)

#### Removed

- The previously deprecate methods have been removed:
    - grade_structure::get_grade_analysis_icon
    - grade_structure::get_reset_icon
    - grade_structure::get_edit_icon
    - grade_structure::get_hiding_icon
    - grade_structure::get_locking_icon
    - grade_structure::get_calculation_icon

  For more information see [MDL-77307](https://tracker.moodle.org/browse/MDL-77307)

### core_message

#### Added

- The web service `core_message_get_member_info` additionally returns `cancreatecontact` which is a boolean value for a user's permission to add a contact.

  For more information see [MDL-72123](https://tracker.moodle.org/browse/MDL-72123)
- The `contexturl` property to `\core\message\message` instances can now contain `\core\url` values in addition to plain strings

  For more information see [MDL-83080](https://tracker.moodle.org/browse/MDL-83080)

### core_question

#### Added

- The question backup API has been improved to only include questions that are actually used or owned by backed up activities.
  Any activities that use question references should be supported automatically. Activities that use *question set references* (for example, random quiz questions) need to add a call to `backup_question_set_reference_trait::annotate_set_reference_bank_entries()` alongside the call to `backup_question_set_reference_trait::add_question_set_references()` in their backup step. See `backup_quiz_activity_structure_step::define_structure()` for an example.

  For more information see [MDL-41924](https://tracker.moodle.org/browse/MDL-41924)

#### Changed

- `core_question_search_shared_banks` will now search all question banks, not just those outside the current course.
  This makes the service usable in cases outside of the current "Switch banks" UI, which require searching all banks on the site.
  It also makes the autocomplete in the "Switch banks" UI more consistent, as it was previously excluding some of the banks listed in the UI (Question banks in this course), but not others (Recently viewed question banks).
  This change has also adds a 'requiredcapabilties' parameter to the function, which accepts an list of abbreviated capabilities for  checking access against question banks before they are returned.

  For more information see [MDL-85069](https://tracker.moodle.org/browse/MDL-85069)
- `question_edit_contexts` now only considers the provided context when checking permissions, rather than all parent contexts as well. As questions now exist only at the activity module context level, permissions can be inherited or overridden as normal for each question bank. The previous pattern of checking for a permission in any parent context circumvented the override system, and no longer makes sense.

  For more information see [MDL-85754](https://tracker.moodle.org/browse/MDL-85754)

#### Deprecated

- Intial deprecation of core_question_bank_renderer::render_question_pagination() and the associated template file. Rendering the question pagination is now done via ajax based pagination.

  For more information see [MDL-78091](https://tracker.moodle.org/browse/MDL-78091)

#### Removed

- Final deprecation of:
    - core_question\local\bank\random_question_loader::get_next_question_id()
    - core_question\local\bank\random_question_loader::get_category_key()
    - core_question\local\bank\random_question_loader::ensure_questions_for_category_loaded()
    - core_question\local\bank\random_question_loader::get_question_ids()
    - core_question\local\bank\random_question_loader::is_question_available()
    - core_question\local\bank\random_question_loader::get_questions()
    - core_question\local\bank\random_question_loader::count_questions()
    - core_question\local\bank\view::display_top_pagnation()
    - core_question\local\bank\view::display_bottom_pagination()
    - question_finder::get_questions_from_categories_with_usage_counts()
    - question_finder::get_questions_from_categories_and_tags_with_usage_counts()

  For more information see [MDL-78091](https://tracker.moodle.org/browse/MDL-78091)

#### Fixed

- The unit test repeated\_restore\_test::test\_restore\_course\_with\_same\_stamp\_questions was passing incorrectly on 5.x for question types that use answers.
  Maintainers of third-party question types may want to re-run the test with the fix in place, or if they have copied parts of this test as the basis of a test in their own plugin, review the changes and see if they should be reflected in their own test.

  For more information see [MDL-85556](https://tracker.moodle.org/browse/MDL-85556)

### core_reportbuilder

#### Added

- The `count[distinct]` aggregation types support optional `'callback'` value to customise the formatted output when applied to columns

  For more information see [MDL-82464](https://tracker.moodle.org/browse/MDL-82464)
- The `report_action` class now accepts a `pix_icon` to include inside the rendered action element

  For more information see [MDL-85216](https://tracker.moodle.org/browse/MDL-85216)
- Report schedule types are now extendable by third-party plugins by extending the `core_reportbuilder\local\schedules\base` class in your component namespace: `<component>\reportbuilder\schedule\<type>`

  For more information see [MDL-86066](https://tracker.moodle.org/browse/MDL-86066)
- The report column class has a new `get_effective_type()` method to determine the returned column type, taking into account applied aggregation method

  For more information see [MDL-86151](https://tracker.moodle.org/browse/MDL-86151)

#### Deprecated

- The following methods from the `schedule` helper class have been deprecated, in favour of usage of the new schedule type system:

  * `create_schedule`
  * `get_report_empty_options`
  * `send_schedule_message`

  For more information see [MDL-86066](https://tracker.moodle.org/browse/MDL-86066)

### core_user

#### Added

- New method `\core_user::get_dummy_fullname(...)` for returning dummy user fullname comprised of configured name fields only

  For more information see [MDL-82132](https://tracker.moodle.org/browse/MDL-82132)

### block_site_main_menu

#### Added

- The "Main menu" block has been renamed to "Additional activities." Its title is now customizable, and it can be used in course formats without a dedicated view page (for instance, Single activity). On the Home page, this block has also been renamed; administrators will need to manually revert the name if they wish to retain "Main menu" after upgrading.

  For more information see [MDL-85392](https://tracker.moodle.org/browse/MDL-85392)

### format_social

#### Deprecated

- The social course format is now disabled by default for all new and upgraded installations. Existing courses using this format will continue to function, but administrators must re-enable it to create new social courses.

  For more information see [MDL-85660](https://tracker.moodle.org/browse/MDL-85660)

### format_topics

#### Added

- Now the custom sections format won't ask for initial sections on the creation form. Instead it will use the system number of sections settings directly.

  For more information see [MDL-84291](https://tracker.moodle.org/browse/MDL-84291)

### format_weeks

#### Added

- The weekly sections format now has a system setting called Maximum initial number of weeks that replaced the old "Max sections" when creating a new course

  For more information see [MDL-84291](https://tracker.moodle.org/browse/MDL-84291)

### gradereport_grader

#### Removed

- The previously deprecated methods have been removed:
    - grade_report_grader::get_left_icons_row
    - grade_report_grader::get_right_icons_row
    - grade_report_grader::get_icons

  For more information see [MDL-77307](https://tracker.moodle.org/browse/MDL-77307)

### gradereport_singleview

#### Added

- The `grade/report/singleview/js/singleview.js` file has been removed. And the `grade/report/singleview/amd/src/singleview.js` file has been added. The new file is converted from YUI to native JS.

  For more information see [MDL-84071](https://tracker.moodle.org/browse/MDL-84071)

### mod_assign

#### Added

- Within mod_assign, time() calls have been changed to use the core clock class; this means Behat and PHPunit tests that mock the time will now work as expected in mod_assign.

  For more information see [MDL-85679](https://tracker.moodle.org/browse/MDL-85679)

### mod_bigbluebuttonbn

#### Added

- Add activity_dates class to BigblueButton module.

  For more information see [MDL-83889](https://tracker.moodle.org/browse/MDL-83889)
- Add a new parameter to the mod_bigbluebuttonbn\recording::get_recordings_for_instance so to ignore instance group settings and return all recordings. This is an optional argement and no change is expected from existing calls.

  For more information see [MDL-86192](https://tracker.moodle.org/browse/MDL-86192)

### mod_book

#### Deprecated

- The \mod_book\event\course_module_instance_list_viewed event is now deprecated. Use \core\event\course_resources_list_viewed instead.

  For more information see [MDL-84632](https://tracker.moodle.org/browse/MDL-84632)

### mod_choice

#### Added

- Add manager class to the mod_choice activity. For now this is only for the purpose of implementing the activity overview page but can be improved to be used elsewhere.

  For more information see [MDL-83890](https://tracker.moodle.org/browse/MDL-83890)
- Add new generator for choice responses

  For more information see [MDL-83890](https://tracker.moodle.org/browse/MDL-83890)

### mod_data

#### Added

- Database entries generator could create 'approved' entries.

  For more information see [MDL-83891](https://tracker.moodle.org/browse/MDL-83891)
- New get_approval_requested(), get_all_entries(), filter_entries_by_user(), filter_entries_by_approval() and get_comments() functions have been added to mod_data manager class.

  For more information see [MDL-83891](https://tracker.moodle.org/browse/MDL-83891)

### mod_feedback

#### Added

- Two new methods, `feedback_get_completeds` and `feedback_get_completeds_count`, have been added to the feedback API. These methods allow you to retrieve completed items based on multiple groups.

  For more information see [MDL-85850](https://tracker.moodle.org/browse/MDL-85850)

### mod_folder

#### Deprecated

- The \mod_folder\event\course_module_instance_list_viewed event is now deprecated. Use \core\event\course_resources_list_viewed instead.

  For more information see [MDL-84632](https://tracker.moodle.org/browse/MDL-84632)

### mod_forum

#### Deprecated

- The function forum_tp_get_untracked_forums() has been deprecated because it is no longer used.

  For more information see [MDL-83893](https://tracker.moodle.org/browse/MDL-83893)

### mod_glossary

#### Added

- Added mod_glossary_get_comments(): a method for retrieving comments linked to a glossary.

  For more information see [MDL-85840](https://tracker.moodle.org/browse/MDL-85840)

### mod_h5pactivity

#### Added

- count_attempts() and count_users_attempts() in manager class accept  a new parameter to filter by groups.

  For more information see [MDL-85853](https://tracker.moodle.org/browse/MDL-85853)

### mod_imscp

#### Deprecated

- The \mod_imscp\event\course_module_instance_list_viewed event is now deprecated. Use \core\event\course_resources_list_viewed instead.

  For more information see [MDL-84632](https://tracker.moodle.org/browse/MDL-84632)

### mod_label

#### Removed

- The dndmedia setting has been removed. From now on dropping a media file into a course will always ask the user if they want to create a label.

  For more information see [MDL-83081](https://tracker.moodle.org/browse/MDL-83081)

### mod_lesson

#### Added

- Added new 'count_all_submissions', 'count_submitted_participants' and 'count_all_participants' functions needed by the overview page.

  For more information see [MDL-83896](https://tracker.moodle.org/browse/MDL-83896)

### mod_page

#### Deprecated

- The \mod_page\event\course_module_instance_list_viewed event is now deprecated. Use \core\event\course_resources_list_viewed instead.

  For more information see [MDL-84632](https://tracker.moodle.org/browse/MDL-84632)

### mod_qbank

#### Changed

- The bulk_action_base class has gotten a get_bulk_action_classes function to let bulk actions specify additional classes to add to the bulk action menu entry. If none is defined in the child, '' is returned.

  For more information see [MDL-84548](https://tracker.moodle.org/browse/MDL-84548)

### mod_quiz

#### Added

- Add helper methods in the mod/quiz/lib.php to count the number of attempts (quiz_num_attempts), the number of users who attempted a quiz (quiz_num_users_who_attempted) and users who can attempt (quiz_num_users_who_can_attempt)

  For more information see [MDL-83898](https://tracker.moodle.org/browse/MDL-83898)
- Add a groupidlist option to quiz_num_attempt_summary, quiz_num_attempts and quiz_num_users_who_can_attempt to filter those number by groups (the new argument is a list of ids for groups)

  For more information see [MDL-86223](https://tracker.moodle.org/browse/MDL-86223)
- Additional parameter for quiz_num_attempts so we only count users with specified capabilities

  For more information see [MDL-86520](https://tracker.moodle.org/browse/MDL-86520)

#### Deprecated

- Final deprecations for the quiz. The following functions have been removed:
    - quiz_has_question_use
    - quiz_update_sumgrades
    - quiz_update_all_attempt_sumgrades
    - quiz_update_all_final_grades
    - quiz_set_grade
    - quiz_save_best_grade
    - quiz_calculate_best_grade
    - quiz_calculate_best_attempt

  For more information see [MDL-76612](https://tracker.moodle.org/browse/MDL-76612)
- Initial deprecation add_random_form and associates.
  The just removed mod_quiz\form\add_random_form was the only place in core where the mod_quiz/add_random_form javascript was called, so we can deprecate this now. This also enables us to deprecate the mod_quiz/random_question_form_preview javascript and the mod_quiz/random_question_form_preview_question_list template as they are direct dependends.

  For more information see [MDL-78091](https://tracker.moodle.org/browse/MDL-78091)

#### Removed

- Final deprecations for the quiz. The following files have been removed:
    - mod/quiz/accessmanager_form.php
    - mod/quiz/accessmanager.php
    - mod/quiz/accessrule/accessrulebase.php
    - mod/quiz/attemptlib.php
    - mod/quiz/cronlib.php
    - mod/quiz/override_form.php
    - mod/quiz/renderer.php
    - mod/quiz/report/attemptsreport_form.php
    - mod/quiz/report/attemptsreport_options.php
    - mod/quiz/report/attemptsreport_table.php
    - mod/quiz/report/attemptsreport.php
    - mod/quiz/report/default.php

  For more information see [MDL-76612](https://tracker.moodle.org/browse/MDL-76612)
- Final deprecations for the quiz. The following methods have been removed:
     - mod_quiz\output\renderer::no_questions_message
     - mod_quiz\output\renderer::render_mod_quiz_links_to_other_attempts
     - mod_quiz\output\renderer::render_quiz_nav_question_button
     - mod_quiz\output\renderer::render_quiz_nav_section_heading
     - mod_quiz\structure::get_slot_tags_for_slot_id
     - mod_quiz\structure::is_display_number_customised

  For more information see [MDL-76612](https://tracker.moodle.org/browse/MDL-76612)
- Final deprecations for the quiz. The following classes have been removed:
    - mod_quiz_overdue_attempt_updater
    - moodle_quiz_exception

  For more information see [MDL-76612](https://tracker.moodle.org/browse/MDL-76612)
- The const quiz_statistics\calculator::TIME_TO_CACHE has been removed.

  For more information see [MDL-76612](https://tracker.moodle.org/browse/MDL-76612)
- Final deprecation of:
    - mod_quiz\form\add_random_form::class
    - mod_quiz\local\structure\slot_random::set_tags()
    - mod_quiz\local\structure\slot_random::set_tags_by_id()
    - const quiz_statistics\calculator::TIME_TO_CACHE
    - quiz_add_random_questions()

  For more information see [MDL-78091](https://tracker.moodle.org/browse/MDL-78091)
- Removed the deprecated class callbacks `quiz_structure_modified` and `quiz_attempt_deleted` from mod_quiz, use the `structure_modified` and `attempt_state_changed` hooks instead. These callbacks were deprecated in Moodle 4.4 and were outputting deprecation warnings since then.

  For more information see [MDL-80327](https://tracker.moodle.org/browse/MDL-80327)

### mod_resource

#### Deprecated

- The \mod_resource\event\course_module_instance_list_viewed event is now deprecated. Use \core\event\course_resources_list_viewed instead.

  For more information see [MDL-84632](https://tracker.moodle.org/browse/MDL-84632)

### mod_scorm

#### Added

- Create a manager class to regroup common functionalities for course overview page

  For more information see [MDL-83899](https://tracker.moodle.org/browse/MDL-83899)
- Add a new generator for scorm attempts to simulate user's attempt.

  For more information see [MDL-83899](https://tracker.moodle.org/browse/MDL-83899)
- Add group id list to \mod_scorm\manager::count_users_who_attempted and \mod_scorm\manager::count_participants so we can filter by groups. Empty array means no filtering.

  For more information see [MDL-86216](https://tracker.moodle.org/browse/MDL-86216)

#### Deprecated

- The method `\mod_scorm\report::generate_master_checkbox()` has been deprecated and should no longer be used. SCORM report plugins calling this method should use `\mod_scorm\report::generate_toggler_checkbox()` instead.

  For more information see [MDL-79756](https://tracker.moodle.org/browse/MDL-79756)

### mod_url

#### Deprecated

- The \mod_url\event\course_module_instance_list_viewed event is now deprecated. Use \core\event\course_resources_list_viewed instead.

  For more information see [MDL-84632](https://tracker.moodle.org/browse/MDL-84632)

### mod_wiki

#### Added

- Create a manager class to regroup common functionalities and a wiki_mode enum related to the two different modes

  For more information see [MDL-83900](https://tracker.moodle.org/browse/MDL-83900)

### mod_workshop

#### Deprecated

- The function `workshop::count_submissions` has been deprecated and should no longer be used, use `workshop::count_all_submissions` instead.

  For more information see [MDL-84809](https://tracker.moodle.org/browse/MDL-84809)
- The function `workshop::count_assessments` has been deprecated and should no longer be used, use `workshop::count_all_assessments` instead.

  For more information see [MDL-84809](https://tracker.moodle.org/browse/MDL-84809)

### qtype_multichoice

#### Changed

- Restrict override of margin-bottom for fitem_id_answer_* and fitem_id_fraction_* divs to own edit form. Question type plugins currently benefitting from the unlimited style override will need to change their styles.css accordingly. An example can be found in calculatedmulti's style sheet.

  For more information see [MDL-85240](https://tracker.moodle.org/browse/MDL-85240)

### report_progress

#### Added

- Add download widget for report to download multiple formats.

  For more information see [MDL-83838](https://tracker.moodle.org/browse/MDL-83838)

#### Changed

- Added a new optional parameter $activegroup to render_groups_select()

  For more information see [MDL-82381](https://tracker.moodle.org/browse/MDL-82381)

#### Deprecated

- `report_progress\output\renderer::render_download_buttons` No replacement. We no longer need to render the download custom button links.

  For more information see [MDL-83838](https://tracker.moodle.org/browse/MDL-83838)

### theme

#### Deprecated

- These icons are no longer in use and have been deprecated:
    - core:e/insert_col_after
    - core:e/insert_col_before
    - core:e/split_cells
    - core:e/text_color
    - core:t/locktime
    - tool_policy/level

  For more information see [MDL-85436](https://tracker.moodle.org/browse/MDL-85436)

### theme_boost

#### Added

- Theme can now inherit from their grand-parent and parents.  So if a child theme inherit from a parent theme that declares a new layout, the child theme can use it without redeclaring it. Also inheritance for layout uses the expected grandparent > parent > child with precedence to the child theme.

  For more information see [MDL-79319](https://tracker.moodle.org/browse/MDL-79319)
- Tables affected by unwanted styling (e.g., borders) from the reset of Bootstrap _reboot.scss styles can now opt out and preserve the original behavior by adding the styleless .table-reboot class.

  For more information see [MDL-86548](https://tracker.moodle.org/browse/MDL-86548)

#### Deprecated

- The `core:e/text_highlight` and `core:e/text_highlight_picker` icons are deprecated and will be removed in Moodle 6.0. The UX team recommended this change to reduce visual clutter and improve readability. The icons were removed because they didn't indicate status changes, were repetitive across all notifications, and took up space that could be used for more content.

  For more information see [MDL-85146](https://tracker.moodle.org/browse/MDL-85146)

### tiny_premium

#### Added

- The `tiny_premium_get_api_key` web service now returns an additional field `usecloud` to indicate whether the cloud version or self-hosted version of Tiny Premium plugins should be used.

  For more information see [MDL-85727](https://tracker.moodle.org/browse/MDL-85727)

## 5.0

### core

#### Added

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

#### Changed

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

#### Deprecated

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

#### Removed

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

#### Fixed

- url class now correctly supports multi level query parameter parsing and output.

  This was previously supported in some methods such as get_query_string, but not others. This has been fixed to be properly supported.

  For example https://example.moodle.net?test[2]=a&test[0]=b will be parsed as ['test' => [2 => 'a', 0 => 'b']]

  All parameter values that are not arrays are casted to strings.

  For more information see [MDL-77293](https://tracker.moodle.org/browse/MDL-77293)

### core_adminpresets

#### Removed

- Remove chat and survey from Adminpresets.

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)
- Removed block_mnet_hosts from admin presets

  For more information see [MDL-84309](https://tracker.moodle.org/browse/MDL-84309)

### core_ai

#### Added

- - A new hook, `\core_ai\hook\after_ai_action_settings_form_hook`, has been introduced. It will allows AI provider plugins to add additional form elements for action settings configuration.

  For more information see [MDL-82980](https://tracker.moodle.org/browse/MDL-82980)
- - AI provider plugins that want to implement `pre-defined models` and display additional settings for models must now extend the `\core_ai\aimodel\base` class.

  For more information see [MDL-82980](https://tracker.moodle.org/browse/MDL-82980)

#### Changed

- - The `\core_ai\form\action_settings_form` class has been updated to automatically include action buttons such as Save and Cancel.
  - AI provider plugins should update their form classes by removing the `$this->add_action_buttons();` call, as it is no longer required.

  For more information see [MDL-82980](https://tracker.moodle.org/browse/MDL-82980)

#### Deprecated

- The ai_provider_management_table has been refactored to inherit from flexible_table instead of plugin_management_table. As a result the methods get_plugintype and get_action_url are now unused and have been deprecated in the class.

  For more information see [MDL-82922](https://tracker.moodle.org/browse/MDL-82922)

### core_analytics

#### Removed

- Remove chat and survey from core_analytics.

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)

### core_auth

#### Removed

- Cas authentication is removed from core and added to the following git repository: https://github.com/moodlehq/moodle-auth_cas

  For more information see [MDL-78778](https://tracker.moodle.org/browse/MDL-78778)
- Removed auth_mnet plugin from core

  For more information see [MDL-84307](https://tracker.moodle.org/browse/MDL-84307)

### core_backup

#### Added

- Added several hooks to the restore process to

   1. Hook to allow extra settings to be defined for the course restore process.
   2. Hook to allow adding extra fields to the copy course form.
   3. Hook used by `copy_helper::process_formdata()` to expand the list of required fields.
   4. Hook used to allow interaction with the copy task, before the actual task execution takes place.

  Other changes include
   1. `base_task::add_setting()` is now public to allow hook callbacks to add settings.
   2. Settings are now added to the data sent to the course_restored event.

  For more information see [MDL-83479](https://tracker.moodle.org/browse/MDL-83479)

#### Removed

- Remove all MODE_HUB related code.

  For more information see [MDL-66873](https://tracker.moodle.org/browse/MDL-66873)

### core_badges

#### Added

- Added fields `courseid` and `coursefullname` to `badgeclass_exporter`, which is used in the return structure of external function `core_badges_get_badge`.

  For more information see [MDL-83026](https://tracker.moodle.org/browse/MDL-83026)
- Added field `coursefullname` to `user_badge_exporter`, which is used in the return structure of external functions `core_badges_get_user_badge_by_hash` and `core_badges_get_user_badges`.

  For more information see [MDL-83026](https://tracker.moodle.org/browse/MDL-83026)
- The class in badges/lib/bakerlib.php has been moved to core_badges\png_metadata_handler. If you've extended or directly used the old bakerlib.php, you'll need to update your code to use the new namespaced class.

  For more information see [MDL-83886](https://tracker.moodle.org/browse/MDL-83886)

#### Removed

- The following previously deprecated renderer methods have been removed:

  * `print_badge_table_actions`
  * `render_badge_management`

  For more information see [MDL-79162](https://tracker.moodle.org/browse/MDL-79162)
- The fields imageauthorname, imageauthoremail, and imageauthorurl have been removed from badges due to confusion and their absence from the official specification. These fields also do not appear in OBv3.0. Additionally, the image_author_json.php file has been removed as it is no longer needed.

  For more information see [MDL-83909](https://tracker.moodle.org/browse/MDL-83909)

### core_block

#### Removed

- Removed block_mnet_hosts plugin from core

  For more information see [MDL-84309](https://tracker.moodle.org/browse/MDL-84309)

### core_calendar

#### Deprecated

- Initial deprecation of calendar_sub_month. Use \core_calendar\type_factory::get_calendar_instance()->get_prev_month() instead.

  For more information see [MDL-79434](https://tracker.moodle.org/browse/MDL-79434)
- calendar_day_representation(), calendar_time_representation() and calendar_format_event_time() functions have been deprecated and can't be used anymore. Use humandate and humantimeperiod classes instead.

  For more information see [MDL-83873](https://tracker.moodle.org/browse/MDL-83873)
- calendar_get_courselink(), calendar_events_by_day() functions have been deprecated.

  For more information see [MDL-84617](https://tracker.moodle.org/browse/MDL-84617)
- Initial deprecation of calendar_add_month(). Use \core_calendar\type_factory::get_calendar_instance()->get_next_month() instead.

  For more information see [MDL-84657](https://tracker.moodle.org/browse/MDL-84657)

#### Removed

- Final removal of calendar functions:
    - calendar_top_controls()
    - calendar_get_link_previous()
    - calendar_get_link_next()

  For more information see [MDL-79434](https://tracker.moodle.org/browse/MDL-79434)
- prepare_for_view(), calendar_add_event_metadata() functions have been removed.

  For more information see [MDL-84617](https://tracker.moodle.org/browse/MDL-84617)
- core_calendar_renderer::event() method has been removed.

  For more information see [MDL-84617](https://tracker.moodle.org/browse/MDL-84617)

### core_completion

#### Added

- Add hook after_cm_completion_updated triggered when an activity completion is updated.

  For more information see [MDL-83542](https://tracker.moodle.org/browse/MDL-83542)
- The method `count_modules_completed` now delegate the logic to count the completed modules to the DBMS improving the performance of the method.

  For more information see [MDL-83917](https://tracker.moodle.org/browse/MDL-83917)

### core_course

#### Added

- Now the core_courseformat\local\content\cm\completion output is more reusable. All the HTML has been moved to its own mustache file, and the output class has a new set_smallbutton method to decide wether to rendered it as a small button (like in the course page) or as a normal one (for other types of pages).

  For more information see [MDL-83872](https://tracker.moodle.org/browse/MDL-83872)
- New core_course\output\activity_icon class to render activity icons with or without purpose color. This output will centralize the way Moodle renders activity icons

  For more information see [MDL-84555](https://tracker.moodle.org/browse/MDL-84555)

#### Deprecated

- The core_course_edit_module and core_course_edit_section external functions are now deprecated. Use core_courseformat_update_course instead

  For more information see [MDL-82342](https://tracker.moodle.org/browse/MDL-82342)
- The core_course_get_module external function is now deprecated. Use fragment API using component core_courseformat and fragment cmitem instead

  For more information see [MDL-82342](https://tracker.moodle.org/browse/MDL-82342)
- The course_format_ajax_support function is now deprecated. Use course_get_format($course)->supports_ajax() instead.

  For more information see [MDL-82351](https://tracker.moodle.org/browse/MDL-82351)
- course_get_cm_edit_actions is now deprecated. Formats should extend core_courseformat\output\local\content\cm\controlmenu instead.

  For more information see [MDL-83527](https://tracker.moodle.org/browse/MDL-83527)

#### Removed

- Final deprecation of edit_default_completion()

  For more information see [MDL-78711](https://tracker.moodle.org/browse/MDL-78711)
- Final removal of core_course\output\activity_information

  For more information see [MDL-78926](https://tracker.moodle.org/browse/MDL-78926)
- Final deprecation of core_course_renderer\render_activity_information()

  For more information see [MDL-78926](https://tracker.moodle.org/browse/MDL-78926)

### core_courseformat

#### Added

- A new core_courseformat\base::get_generic_section_name method is created to know how a specific format name the sections. This method is also used by plugins to know how to name the sections instead of using using a direct get_string on "sectionnamer" that may not exists.

  For more information see [MDL-82349](https://tracker.moodle.org/browse/MDL-82349)
- A new course/format/update.php url is added as a non-ajax alternative to the core_courseformat_course_update webservice

  For more information see [MDL-82767](https://tracker.moodle.org/browse/MDL-82767)
- Add core_courseformat\base::invalidate_all_session_caches to reset course editor cache for all users when course is changed. This method can be used as an alternative to core_courseformat\base::session_cache_reset for resetting the cache for the current user  in case the change in the course should be reflected for all users.

  For more information see [MDL-83185](https://tracker.moodle.org/browse/MDL-83185)
- Add after_course_content_updated hook triggered when a course content is updated (module modified, ...) through edition.

  For more information see [MDL-83542](https://tracker.moodle.org/browse/MDL-83542)

#### Changed

- From now on, deleting an activity without Ajax will be consistent with deleting an activity using Ajax. This ensures that all activity deletions will use the recycle bin and avoid code duplication. If your format uses the old non-Ajax method to bypass the recycle bin it won't work anymore as the non-Ajax deletions are now handled in course/format/update.php.

  For more information see [MDL-82767](https://tracker.moodle.org/browse/MDL-82767)

#### Deprecated

- The state actions section_move and all related functions are final deprecated and cannot be used anymore. Use the newer section_move_after from now on.

  For more information see [MDL-80116](https://tracker.moodle.org/browse/MDL-80116)
- The core_courseformat::base get_section_number and set_section_number are now final deprecated. Use get_sectionum and set_sectionnum instead.

  For more information see [MDL-80116](https://tracker.moodle.org/browse/MDL-80116)
- All course editing YUI modules are now deprecated. All course formats not using components must migrate before 6.0. Follow the devdocs guide https://moodledev.io/docs/5.0/apis/plugintypes/format/migration to know how to proceed.

  For more information see [MDL-82341](https://tracker.moodle.org/browse/MDL-82341)
- The core_courseformat\base::get_non_ajax_cm_action_url is now deprecated. Use get_update_url instead.

  For more information see [MDL-82767](https://tracker.moodle.org/browse/MDL-82767)
- Many get actions from course/view.php and course/mod.php are now deprecated. Use the new course/format/update.php instead to replace all direct edit urls  in your code. The affected actions are: indent, duplicate, hide, show, stealth, delete, groupmode and marker (highlight). The course/format/updates.php uses the same parameters as the core_courseformat_course_update webservice

  For more information see [MDL-82767](https://tracker.moodle.org/browse/MDL-82767)
- Deprecate the use of element ID selectors in favor of querySelector for Reactive component initialisation. We will use '#id' instead of 'id' for example.

  For more information see [MDL-83339](https://tracker.moodle.org/browse/MDL-83339)
- The core_courseformat_create_module web service has been deprecated. Please use core_courseformat_new_module as its replacement.

  For more information see [MDL-83469](https://tracker.moodle.org/browse/MDL-83469)
- The state mutation addModule, primarily used for creating mod_subsection instances, has been deprecated. Replace it with newModule. Additionally, all course formats using links with data-action="addModule" must be updated to use data-action="newModule" and include a data-sectionid attribute specifying the target section ID.

  For more information see [MDL-83469](https://tracker.moodle.org/browse/MDL-83469)
- Using arrays to define course menu items is deprecated. All course formats that extend the section or activity control menus (format_NAME\output\courseformat\content\section\controlmenu or format_NAME\output\courseformat\cm\section\controlmenu) should return standard action_menu_link objects instead.

  For more information see [MDL-83527](https://tracker.moodle.org/browse/MDL-83527)
- The externservercourse.php feature used to override the course view page has been deprecated in favor of using hooks. The following hooks are available to do  something similar: \core_course\hook\before_course_viewed.

  For more information see [MDL-83764](https://tracker.moodle.org/browse/MDL-83764)

#### Removed

- Protected function `core_courseformat\output\local\content\section\availability::availability_info()` has been fully removed. Use `core_courseformat\output\local\content\section\availability::get_availability_data()` instead.

  For more information see [MDL-78489](https://tracker.moodle.org/browse/MDL-78489)
- The old UI for moving activities and sections without javascript is not avaiable anymore from the actions dropdown. From now, on the only UI to move activities and sections is using the move action in the course editor. Format plugins can still use the old links to make the "move here" elements appear, but they will show deprecated messages. All the non-ajax moving will be removed in Moodle 6.0.

  For more information see [MDL-83562](https://tracker.moodle.org/browse/MDL-83562)

#### Fixed

- HTML IDs relating to section collapse/expand have been changed in the course format templates.
  - core_courseformat/local/content/section/header #collapssesection{{num}} has been changed to #collapsesectionid{{id}}
  - core_courseformat/local/content/section/content #coursecontentcollapse{{num}} had been changed to #coursecontentcollapseid{{id}}

  For more information see [MDL-82679](https://tracker.moodle.org/browse/MDL-82679)

### core_customfield

#### Added

- Added a new custom field exporter to export custom field data in `\core_customfield\external\field_data_exporter`

  For more information see [MDL-83552](https://tracker.moodle.org/browse/MDL-83552)

### core_enrol

#### Added

- New method enrol_plugin::get_instance_name_for_management_page() can be used to display additional details next to the instance name.

  For more information see [MDL-84139](https://tracker.moodle.org/browse/MDL-84139)
- Plugins implementing enrol_page_hook() method are encouraged to use the renderable \core_enrol\output\enrol_page to produce HTML for the enrolment page. Forms should be displayed in a modal dialogue. See enrol_self plugin as an example.

  For more information see [MDL-84142](https://tracker.moodle.org/browse/MDL-84142)
- It's now possible for themes to override the course enrolment index page by overriding the new course renderer `enrolment_options` method

  For more information see [MDL-84143](https://tracker.moodle.org/browse/MDL-84143)

#### Changed

- The `after_user_enrolled` hook now contains a `roleid` property to allow for listeners to determine which role was assigned during user enrolment (if any)

  The base enrolment `enrol_plugin::send_course_welcome_message_to_user` method also now accepts a `$roleid` parameter in order to correctly populate the `courserole` placeholder

  For more information see [MDL-83432](https://tracker.moodle.org/browse/MDL-83432)

#### Removed

- Final removal of base `enrol_plugin` class method `update_communication`

  For more information see [MDL-80491](https://tracker.moodle.org/browse/MDL-80491)
- Removed enrol_mnet plugin from core

  For more information see [MDL-84310](https://tracker.moodle.org/browse/MDL-84310)

### core_files

#### Added

- A new function `file_clear_draft_area()` has been added to delete the files in a draft area.

  For more information see [MDL-72050](https://tracker.moodle.org/browse/MDL-72050)
- Adds a new ad-hoc task `core_files\task\asynchronous_mimetype_upgrade_task` to upgrade the mimetype of files
  asynchronously during core upgrades. The upgradelib also comes with a new utility function
  `upgrade_create_async_mimetype_upgrade_task` for creating said ad-hoc task.

  For more information see [MDL-81437](https://tracker.moodle.org/browse/MDL-81437)

### core_form

#### Changed

- The `cohort` form element now accepts new `includes` option, which is passed to the corresponding external service to determine which cohorts to return (self, parents, all)

  For more information see [MDL-83641](https://tracker.moodle.org/browse/MDL-83641)

### core_grades

#### Added

- `grade_regrade_final_grades()` now has an additional `async` parameter, which allows full course
  regrades to be performed in the background. This avoids blocking the user for long periods and
  while making changes to a large course. The actual regrade is performed using the
  `\core_course\task\regrade_final_grades` adhoc task, which calls `grade_regrade_final_grades()`
  with `async: false`.

  For more information see [MDL-81714](https://tracker.moodle.org/browse/MDL-81714)

#### Changed

- The `grade_object::fetch_all_helper()` now accepts a new `$sort` parameter with a default value is `id ASC` to sort the grade instances

  For more information see [MDL-85115](https://tracker.moodle.org/browse/MDL-85115)

#### Deprecated

- Deprecate print_graded_users_selector() from Moodle 2 era

  For more information see [MDL-84673](https://tracker.moodle.org/browse/MDL-84673)

#### Removed

- Removed unused grade_edit_tree_column_select class

  For more information see [MDL-77668](https://tracker.moodle.org/browse/MDL-77668)
- The previously deprecated `grade_helper::get_lang_string` method has been removed

  For more information see [MDL-78780](https://tracker.moodle.org/browse/MDL-78780)
- Final deprecation of
    grade_structure::get_element_type_string(),
    grade_structure::get_element_header(),
    grade_structure::get_element_icon(),
    grade_structure::get_activity_link()

  For more information see [MDL-79907](https://tracker.moodle.org/browse/MDL-79907)
- The external function core_grades_get_enrolled_users_for_search_widget has been fully removed.

  For more information see [MDL-84036](https://tracker.moodle.org/browse/MDL-84036)
- The external function core_grades_get_groups_for_search_widget has been fully removed.

  For more information see [MDL-84036](https://tracker.moodle.org/browse/MDL-84036)

### core_mnet

#### Removed

- Remove deprecated mnet_peer::get_public_key()

  For more information see [MDL-78304](https://tracker.moodle.org/browse/MDL-78304)

### core_portfolio

#### Removed

- Removed portfolio_mahara plugin from core

  For more information see [MDL-84308](https://tracker.moodle.org/browse/MDL-84308)

### core_question

#### Added

- The `get_bulk_actions()` method on the base `plugin_features_base` class has been changed to allow a qbank view object to be passed through. This is nullable and therefore optional for qbank plugins which don't need to do so.

  For more information see [MDL-79281](https://tracker.moodle.org/browse/MDL-79281)
- Question bank Condition classes can now implement a function called "filter_invalid_values($filterconditions)" to remove anything from the filterconditions array which is invalid or should not be there.

  For more information see [MDL-83784](https://tracker.moodle.org/browse/MDL-83784)

#### Changed

- question_attempt_step's constructor now accepts the class constant TIMECREATED_ON_FIRST_RENDER as a value for the
  $timecreated parameter. Calling question_attempt::render for the first time will now set the first step's timecreated
  to the current time if it is set to this value. Note, null could not be used here as it is already used to indicate
  timecreated should be set to the current time.

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)
- The definition of the abstract `core_question\local\bank\condition` class has changed to make it clearer which methods are required  in child classes.
  The `get_filter_class` method is no longer declared as abstract, and will return `null` by default to use the base  `core/datafilter/filtertype` class. If you have defined this method to return `null` in your own class, it will continue to work, but it is no longer necessary.
  `build_query_from_filter` and `get_condition_key` are now declared as abstract, since all filter condition classes must define these  (as well as existing abstract methods) to function. Again, exsiting child classes will continue to work if they did before, as they  already needed these methods.

  For more information see [MDL-83859](https://tracker.moodle.org/browse/MDL-83859)

#### Deprecated

- question_type::generate_test

  No replacement, not used anywhere in core.

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)
- Deprecated method `mod_quiz\question\bank\qbank_helper::get_version_options` in favour of `core_question\local\bank\version_options::get_version_options` so that the method is in core rather than a module, and can safely be used from anywhere as required.

  For more information see [MDL-77713](https://tracker.moodle.org/browse/MDL-77713)
- Behat steps `behat_qbank_comment::i_should_see_on_the_column` and `behat_qbank_comment::i_click_on_the_row_containing` have been deprecated in favour of the new component named selectors, `qbank_comment > Comment count link` and `qbank_comment > Comment count text` which can be used with the standard `should exist` and `I click on` steps to replace the custom steps.

  For more information see [MDL-79122](https://tracker.moodle.org/browse/MDL-79122)

#### Removed

- Final deprecation of:
    - core_question\local\bank\action_column_base::class
    - core_question\local\bank\menu_action_column_base::class
    - core_question\local\bank\menuable_action::interface
    - core_question\local\bank\view::print_choose_category_message()
    - core_question\local\bank\view::display_advanced_search_form()
    - core_question\local\bank\view::display_showtext_checkbox()
    - core_question\local\bank\view::init_search_conditions()
    - core_question\local\bank\view::get_current_category()
    - core_question\local\bank\view::display_options_form()
    - core_question\local\bank\view::start_table()
    - core_question\local\bank\view::end_table()
    - core_question\statistics\questions\all_calculated_for_qubaid_condition::TIME_TO_CACHE
    - core_question\statistics\responses\analyser::TIME_TO_CACHE
    - core_question_bank_renderer::render_category_condition_advanced()
    - core_question_bank_renderer::render_hidden_condition_advanced()
    - core_question_bank_renderer::render_category_condition()

  For more information see [MDL-78090](https://tracker.moodle.org/browse/MDL-78090)

#### Fixed

- Duplication or multiple restores of questions has been modified to avoid errors where a question with the same stamp already exists in the target category.
  To achieve this all data for the question is hashed, excluding any ID fields.

  The question data from the backup is first reformatted to match the questiondata structure returned by calling `get_question_options()` (see  https://docs.moodle.org/dev/Question_data_structures#Representation_1:_%24questiondata). Common question elements will be handled automatically, but any elements that the qtype adds to the backup will need to be handled by overriding `restore_qtype_plugin::convert_backup_to_questiondata`. See `restore_qtype_match_plugin` as an example.
  If a qtype plugin calls any `$this->add_question_*()` methods in its `restore_qtype_*_plugin::define_question_plugin_structure()` method, the ID fields used in these records will be excluded automatically.
  If a qtype plugin defines its own tables with ID fields, it must define `restore_qtype_*_plugin::define_excluded_identity_hash_fields()` to return  an array of paths to these fields within the question data. This should be all that is required for the majority of plugins. See the PHPDoc of `restore_qtype_plugin::define_excluded_identity_hash_fields()` for a full explanation of how these paths should be defined, and  `restore_qtype_truefalse_plugin` for an example.
  If the data structure for a qtype returned by calling `get_question_options()` contains data other than ID fields that are not contained in the backup structure or vice-versa, it will need to override `restore_qtype_*_plugin::remove_excluded_question_data()`  to remove the inconsistent data. See `restore_qtype_multianswer_plugin` as  an example.

  For more information see [MDL-83541](https://tracker.moodle.org/browse/MDL-83541)

### core_reportbuilder

#### Added

- New `report` helper class `get_report_row_count` method for retrieving row count of custom or system report, without having to retrieve the report content

  For more information see [MDL-74488](https://tracker.moodle.org/browse/MDL-74488)
- New `get_deprecated_tables` method in base entity, to be overridden when an entity no longer uses a table (due to column/filter re-factoring, etc) in order to avoid breaking third-party reports

  For more information see [MDL-78118](https://tracker.moodle.org/browse/MDL-78118)
- The base report class, used by both `\core_reportbuilder\system_report` and `\core_reportbuilder\datasource`, contains new methods for enhancing report rendering

  * `set_report_action` allows for an action button to belong to your report, and be rendered alongside the filters button;
  * `set_report_info_container` allows for content to be rendered by your report, between the action buttons and the table content

  For more information see [MDL-82936](https://tracker.moodle.org/browse/MDL-82936)
- The base aggregation class has a new `column_groupby` method, to be implemented in aggregation types to determime whether report tables should group by the fields of the aggregated column

  For more information see [MDL-83361](https://tracker.moodle.org/browse/MDL-83361)
- There is a new `date` aggregation type, that can be applied in custom and system reports

  For more information see [MDL-83361](https://tracker.moodle.org/browse/MDL-83361)
- The `core_reportbuilder_testcase` class has been moved to new autoloaded `core_reportbuilder\tests\core_reportbuilder_testcase` location, affected tests no longer have to manually require `/reportbuilder/tests/helpers.php`

  For more information see [MDL-84000](https://tracker.moodle.org/browse/MDL-84000)
- Columns added to system reports can render help icons in table headers via `[set|get]_help_icon` column instance methods

  For more information see [MDL-84016](https://tracker.moodle.org/browse/MDL-84016)
- The `groupconcat[distinct]` aggregation types support optional `'separator'` value to specify the text to display between aggregated items

  For more information see [MDL-84537](https://tracker.moodle.org/browse/MDL-84537)

#### Changed

- The `get_active_conditions` method of the base report class has a new `$checkavailable` parameter to determine whether to check the returned conditions availability

  For more information see [MDL-82809](https://tracker.moodle.org/browse/MDL-82809)
- When the `select` filter contains upto two options only then the operator field is removed, switching to a simpler value selection field only (this may affect your Behat scenarios)

  For more information see [MDL-82913](https://tracker.moodle.org/browse/MDL-82913)
- Report table instances no longer populate the `countsql` and `countparams` class properties. Instead calling code can access `totalrows` to obtain the same value, or by calling the helper method `report::get_report_row_count`

  For more information see [MDL-83718](https://tracker.moodle.org/browse/MDL-83718)
- For columns implementing custom sorting via their `set_is_sortable` method, the specified sort fields must also be part of the columns initially selected fields

  For more information see [MDL-83718](https://tracker.moodle.org/browse/MDL-83718)
- The `select` filter type is now stricter in it's filtering, in that it will now discard values that aren't present in available filter options

  For more information see [MDL-84213](https://tracker.moodle.org/browse/MDL-84213)
- Aggregation types can access passed options set via the base class constructor in the `$this->options[]` class property. As such, their `format_value` method is no longer static and is always called from an instantiated class instance

  For more information see [MDL-84537](https://tracker.moodle.org/browse/MDL-84537)
- New `$options` argument added to the `column::set_aggregation` method for system reports, to set aggregation type-specific options

  Report entities can call new `column::set_aggregation_options` to achieve the same

  For more information see [MDL-84537](https://tracker.moodle.org/browse/MDL-84537)

#### Deprecated

- The `schedule` helper class `get_schedule_report_count` method is now deprecated, existing code should instead use `report::get_report_row_count`

  For more information see [MDL-74488](https://tracker.moodle.org/browse/MDL-74488)
- The `render_new_report_button` method of the `core_reportbuilder` renderer has been deprecated. Instead, refer to the report instance `set_report_action` method

  For more information see [MDL-82936](https://tracker.moodle.org/browse/MDL-82936)
- Use of the `course_completion` table is deprecated in the `completion` entity, please use `course_completions` instead

  For more information see [MDL-84135](https://tracker.moodle.org/browse/MDL-84135)

#### Removed

- The following deprecated report entity elements have been removed:

  - `comment:context`
  - `comment:contexturl`
  - `enrolment:method` (plus enrolment formatter `enrolment_name` method)
  - `enrolment:role`
  - `file:context`
  - `file:contexturl`
  - `instance:context` (tag)
  - `instance:contexturl` (tag)

  Use of the `context` table is also deprecated in the `file` and `instance` (tag) entities

  For more information see [MDL-78118](https://tracker.moodle.org/browse/MDL-78118)
- Various Oracle-specific support/workarounds in APIs and component report entities have been removed

  For more information see [MDL-80173](https://tracker.moodle.org/browse/MDL-80173)
- Final removal of support for `get_default_table_aliases` method. Entities must now implement `get_default_tables`, which is now abstract, to define the tables they use

  For more information see [MDL-80430](https://tracker.moodle.org/browse/MDL-80430)

### core_repository

#### Removed

- Final removal of base `repository` class method `get_file_size`

  For more information see [MDL-78706](https://tracker.moodle.org/browse/MDL-78706)

### core_sms

#### Added

- Introducing a new function \core_sms\gateway::truncate_message() to truncate SMS message content according to the length limit of the gateway.

  For more information see [MDL-84342](https://tracker.moodle.org/browse/MDL-84342)

### core_tag

#### Changed

- The `core_tag\taglist` class now includes a new property called `displaylink`, which has a default value of `true`. When `displaylink` is set to `true`, the tag name will be displayed as a clickable hyperlink. If `displaylink` is set to `false`, the tag name will be rendered as plain text instead.

  For more information see [MDL-75075](https://tracker.moodle.org/browse/MDL-75075)

### core_user

#### Removed

- Final removal of the following user preference helpers, please use the `core_user/repository` module instead:

  - `user_preference_allow_ajax_update`
  - `M.util.set_user_preference`
  - `lib/ajax/setuserpref.php`

  For more information see [MDL-79124](https://tracker.moodle.org/browse/MDL-79124)

### aiplacement_courseassist

#### Added

- The `aiplacement_courseassist` templates and CSS have been modified. These changes allow for multiple actions to be nested in a dropdown menu.

  For more information see [MDL-82942](https://tracker.moodle.org/browse/MDL-82942)

### block_site_main_menu

#### Removed

- 'Activity' selector in site_main_menu block has been deleted.

  For more information see [MDL-83733](https://tracker.moodle.org/browse/MDL-83733)

### block_social_activities

#### Removed

- 'Activity' selector in social_activities block has been deleted.

  For more information see [MDL-83733](https://tracker.moodle.org/browse/MDL-83733)

### editor_tiny

#### Added

- New external function `editor_tiny_get_configuration`.
  TinyMCE subplugins can provide configuration to the new external function by implementing the `plugin_with_configuration_for_external` interface and/or overriding the `is_enabled_for_external` method.

  For more information see [MDL-84353](https://tracker.moodle.org/browse/MDL-84353)

### enrol_guest

#### Deprecated

- Class enrol_guest_enrol_form is deprecated, use enrol_guest\form\enrol_form instead

  For more information see [MDL-84142](https://tracker.moodle.org/browse/MDL-84142)

### enrol_self

#### Deprecated

- Class enrol_self_enrol_form is deprecated, use enrol_self\form\enrol_form instead

  For more information see [MDL-84142](https://tracker.moodle.org/browse/MDL-84142)

#### Removed

- Final removal of `enrol_self_plugin::get_welcome_email_contact` method, please use `enrol_plugin::get_welcome_message_contact` instead

  For more information see [MDL-81185](https://tracker.moodle.org/browse/MDL-81185)

### format_topics

#### Deprecated

- In format topics, the section controlmenu class deprecates the get_course_url method. This may affect formats extending the topics format and adding extra items to the section menu. Use $this->format->get_update_url instead.

  For more information see [MDL-82767](https://tracker.moodle.org/browse/MDL-82767)
- The get_highlight_control in the section controlmenu class is now deprecated. Use get_section_highlight_item instead

  For more information see [MDL-83527](https://tracker.moodle.org/browse/MDL-83527)

### gradereport

#### Removed

- The previously deprecated `grade_report::get_lang_string` method has been removed

  For more information see [MDL-78780](https://tracker.moodle.org/browse/MDL-78780)

### gradereport_grader

#### Deprecated

- The method `gradereport_grader::get_right_avg_row()` has been finally deprecated and will now throw an exception if called.

  For more information see [MDL-78890](https://tracker.moodle.org/browse/MDL-78890)

#### Removed

- The `behat_gradereport_grader::get_grade_item_id` step helper has been removed, please use the equivalent `behat_grades` method instead

  For more information see [MDL-77107](https://tracker.moodle.org/browse/MDL-77107)

### mlbackend_php

#### Removed

- The plugin `mlbackend_php` has been removed and replaced by `mlbackend_python` as the new default value for the Analytics setting `predictionsprocessor`. The plugin is available at https://github.com/moodlehq/moodle-mlbackend_php.

  For more information see [MDL-84107](https://tracker.moodle.org/browse/MDL-84107)

### mnetservice

#### Deprecated

- The plugintype mnetservice was deprecated. MNet has been deprecated for many years now and will be removed.

  For more information see [MDL-84311](https://tracker.moodle.org/browse/MDL-84311)

### mnetservice_enrol

#### Removed

- Removed mnetservice_enrol plugin from core

  For more information see [MDL-84311](https://tracker.moodle.org/browse/MDL-84311)

### mod

#### Removed

- Remove mod_survey for Moodle 5.0

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)
- Remove mod_chat from Moodle 5.0

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)

### mod_assign

#### Added

- Assign sub-plugins have a new method `assign_plugin::settings_validation` which can be overridden to validate the data when the assignments form is saved.

  For more information see [MDL-83440](https://tracker.moodle.org/browse/MDL-83440)
- There is a new method `submission_summary_for_messages()` for submission sub-plugins to summarise what has been submitted for inclusion in confirmation messages to students.

  For more information see [MDL-84387](https://tracker.moodle.org/browse/MDL-84387)
- When the assignment activity sends notifications, it now sets more information in the $a object passed to the languages strings for the message subject and body. This is to give more flexibility to people using Language Customisation. The avaiable information is the same as the template context for the two templates in the next paragraph, but without the messagetext/html.
  Also, the overall structure of these messages is now rendered using templates mod_assign/messages/notification_html and mod_assign/messages/notification_html, so they can be overridden by themes. As a result of this, the methods format_notification_message_text and format_notification_message_html (which should have been private to mod_assign and not used anywhere else) have been removed.

  For more information see [MDL-84733](https://tracker.moodle.org/browse/MDL-84733)

#### Deprecated

- The assign_course_index_summary is now deprecated. The assign index is now generated using the mod_assign\course\overview integration class.

  For more information see [MDL-83888](https://tracker.moodle.org/browse/MDL-83888)

#### Fixed

- The unit test for the privacy provider has been marked as final.

  A number of core tests had been incorrectly configured to extend this test
  but should instead be extending `\mod_assign\tests\provider_testcase`.

  Any community plugins extending the `\mod_assign\privacy\provider_test` test
  class should be updated to extend `\mod_assign\tests\provider_testcase` instead.

  For more information see [MDL-81520](https://tracker.moodle.org/browse/MDL-81520)

### mod_book

#### Deprecated

- The method book_get_nav_classes has been finally
  deprecated and will now throw an exception if called.

  For more information see [MDL-81328](https://tracker.moodle.org/browse/MDL-81328)

### mod_choice

#### Changed

- The WebService `mod_choice_get_choice_results` has a new parameter `groupid` that allows specifying the group to get the results for. The default behaviour hasn't changed: if a choice has groups and the parameter isn't specified the WebService will return the results for the active group.

  For more information see [MDL-78449](https://tracker.moodle.org/browse/MDL-78449)
- The function `choice_get_response_data` has a new parameter that allows specifying the group to get the results for. The default behaviour hasn't changed: if a choice has groups and the parameter isn't used, the function will return the results for the active group.

  For more information see [MDL-78449](https://tracker.moodle.org/browse/MDL-78449)

### mod_data

#### Deprecated

- The following unused capabilities have been deprecated:

  * `mod/data:comment`
  * `mod/data:managecomments`

  For more information see [MDL-84267](https://tracker.moodle.org/browse/MDL-84267)

#### Removed

- Final deprecation and removal of the following classes:
    - data_preset_importer
    - data_preset_existing_importer
    - data_preset_upload_importer
    - data_import_preset_zip_form

  For more information see [MDL-75189](https://tracker.moodle.org/browse/MDL-75189)
- - Final deprecation of \mod_data_renderer::import_setting_mappings(). Please use \mod_data_renderer::importing_preset() instead. - Final deprecation of data_print_template() function. Please use mod_data\manager::get_template and mod_data\template::parse_entries instead. - Final deprecation of data_preset_name(). Please use preset::get_name_from_plugin() instead. - Final deprecation of data_get_available_presets(). Please use manager::get_available_presets() instead. - Final deprecation of data_get_available_site_presets(). Please use manager::get_available_saved_presets() instead. - Final deprecation of data_delete_site_preset(). Please use preset::delete() instead. - Final deprecation of is_directory_a_preset(). Please use preset::is_directory_a_preset() instead. - Final deprecation of data_presets_save(). Please use preset::save() instead. - Final deprecation of data_presets_generate_xml(). Please use preset::generate_preset_xml() instead. - Final deprecation of data_presets_export(). Please use preset::export() instead. - Final deprecation of data_user_can_delete_preset(). Please use preset::can_manage() instead. - Final deprecation of data_view(). Please use mod_data\manager::set_module_viewed() instead.

  For more information see [MDL-75189](https://tracker.moodle.org/browse/MDL-75189)

### mod_feedback

#### Added

- Added new `mod_feedback_questions_reorder` external function

  For more information see [MDL-81745](https://tracker.moodle.org/browse/MDL-81745)

#### Deprecated

- The 'mode' parameter has been deprecated from 'edit_template_action_bar' and 'templates_table' contructors.

  For more information see [MDL-81744](https://tracker.moodle.org/browse/MDL-81744)

#### Removed

- The 'use_template' template has been removed as it is not needed anymore.

  For more information see [MDL-81744](https://tracker.moodle.org/browse/MDL-81744)

### mod_folder

#### Removed

- Method htmllize_tree() has been removed. Please use renderable_tree_elements instead

  For more information see [MDL-79214](https://tracker.moodle.org/browse/MDL-79214)

### mod_h5pactivity

#### Changed

- The external function get_user_attempts now returns the total number of attempts.

  For more information see [MDL-82775](https://tracker.moodle.org/browse/MDL-82775)

### mod_imscp

#### Removed

- Final removal of deprecated `imscp_libxml_disable_entity_loader` function

  For more information see [MDL-78635](https://tracker.moodle.org/browse/MDL-78635)

### mod_lesson

#### Removed

- Remove unused /mod/lesson/tabs.php

  For more information see [MDL-82937](https://tracker.moodle.org/browse/MDL-82937)

### mod_lti

#### Removed

- Final removal of deprecated `lti_libxml_disable_entity_loader` function

  For more information see [MDL-78635](https://tracker.moodle.org/browse/MDL-78635)

### mod_quiz

#### Added

- quiz_attempt now has 2 additional state values, NOT_STARTED and SUBMITTED. These represent attempts when an attempt has been

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)
- New quiz setting "precreateperiod" controls the period before timeopen during which attempts will be pre-created using the new
  NOT_STARTED state. This setting is marked advanced and locked by default, so can only be set by administrators. This setting
  is read by the \mod_quiz\task\precreate_attempts task to identify quizzes due for pre-creation.

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)

#### Changed

- quiz_attempt_save_started now sets the IN_PROGRESS state, timestarted, and saves the attempt, while the new quiz_attempt_save_not_started function sets the NOT_STARTED state and saves the attempt.

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)
- quiz_attempt_save_started Now takes an additional $timenow parameter, to specify the timestart of the attempt. This was previously
  set in quiz_create_attempt, but is now set in quiz_attempt_save_started and quiz_attempt_save_not_started.

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)
- The `quiz_question_tostring` method now includes a new boolean parameter, `displaytaglink`. This parameter specifies whether the tag name in the question bank should be displayed as a clickable hyperlink (`true`) or as plain text (`false`).

  For more information see [MDL-75075](https://tracker.moodle.org/browse/MDL-75075)
- The `\mod_quiz\attempt_walkthrough_from_csv_test` unit test has been marked as final and should not be extended by other tests.

  All shared functionality has been moved to a new autoloadable test-case:
  `\mod_quiz\tests\attempt_walkthrough_testcase`.

  To support this testcase the existing `$files` instance property should be replaced with a new static method, `::get_test_files`.
  Both the existing instance property and the new static method can co-exist.

  For more information see [MDL-81521](https://tracker.moodle.org/browse/MDL-81521)

#### Deprecated

- quiz_attempt::process_finish is now deprecated, and its functionality is split between ::process_submit, which saves the
  submission, sets the finish time and sets the SUBMITTED status, and ::process_grade_submission which performs automated
  grading and sets the FINISHED status.

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)
- The webservice function `mod_quiz_get_user_attempts` is now deprecated in favour of `mod_quiz_get_user_quiz_attempts`.

  With the introduction of the new NOT_STARTED quiz attempt state, `mod_quiz_get_user_attempts` has been modified to not return NOT_STARTED attempts, allowing clients such as the mobile app to continue working without modifications.

  `mod_quiz_get_user_quiz_attempts` will return attempts in all states, as `mod_quiz_get_user_attempts` did before. Once clients are updated to handle NOT_STARTED attempts, they can migrate to use this function.

  A minor modification to `mod_quiz_start_attempt` has been made to allow it to transparently start an existing attempt that is in the NOT_STARTED state, rather than creating a new one.

  For more information see [MDL-68806](https://tracker.moodle.org/browse/MDL-68806)

#### Removed

- Final removal of quiz_delete_override() and quiz_delete_all_overrides()

  For more information see [MDL-80944](https://tracker.moodle.org/browse/MDL-80944)

### mod_wiki

#### Removed

- Final deprecation of mod_wiki_renderer\wiki_info()

  For more information see [MDL-78926](https://tracker.moodle.org/browse/MDL-78926)

### qbank

#### Removed

- Final deprecation of:
    - qbank_managecategories\output\renderer::class
    - qbank_statistics\helper::calculate_average_question_discriminative_efficiency()
    - qbank_statistics\helper::calculate_average_question_discrimination_index()
    - qbank_statistics\helper::get_all_places_where_questions_were_attempted()
    - qbank_statistics\helper::calculate_average_question_stats_item()
    - qbank_statistics\helper::calculate_average_question_facility()
    - qbank_statistics\helper::load_statistics_for_place()
    - qbank_statistics\helper::extract_item_value()
    - template qbank_managecategories/category_condition_advanced
    - template qbank_managecategories/category_condition
    - template qbank_managecategories/listitem

  For more information see [MDL-78090](https://tracker.moodle.org/browse/MDL-78090)

### qbank_bulkmove

#### Deprecated

- qbank_bulkmove/helper::get_displaydata

  Superceded by a modal and webservice, see qbank_bulkmove/modal_question_bank_bulkmove and core_question_external\move_questions

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)
- qbank_bulkmove\output\renderer::render_bulk_move_form

  Superceded by qbank_bulkmove\output\bulk_move

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)

### report_insights

#### Removed

- report_insights_set_notuseful_prediction() external function has been fully removed.

  For more information see [MDL-84036](https://tracker.moodle.org/browse/MDL-84036)
- report_insights_set_fixed_prediction() external function has been fully removed.

  For more information see [MDL-84036](https://tracker.moodle.org/browse/MDL-84036)

### report_log

#### Removed

- Support for the $grouplist public member in the report_log_renderable class has been removed.

  For more information see [MDL-81155](https://tracker.moodle.org/browse/MDL-81155)

### theme_boost

#### Changed

- From now on, themes can customise the activity icon colours using simple CSS variables. The new variables are $activity-icon-administration-bg, $activity-icon-assessment-bg, $activity-icon-collaboration-bg, $activity-icon-communication-bg, $activity-icon-content-bg, $activity-icon-interactivecontent-bg. All previous `$activity-icon-*-filter` elements can be removed, as they are no longer in use.

  For more information see [MDL-83725](https://tracker.moodle.org/browse/MDL-83725)

#### Deprecated

- Added new bs4-compat SCSS file (initially deprecated) to help third-party plugins the migration process from BS4 to BS5

  For more information see [MDL-80519](https://tracker.moodle.org/browse/MDL-80519)
- New `theme_boost/bs4-compat` JS module added (directly deprecated) to allow third-party-plugins to directly convert old Bootstrap 4 data attribute syntax to the new Bootstrap 5

  For more information see [MDL-84450](https://tracker.moodle.org/browse/MDL-84450)

#### Removed

- Remove SCSS deprecated in 4.4

  For more information see [MDL-80156](https://tracker.moodle.org/browse/MDL-80156)
- Remove chat and survey styles. Important note: the styles have been moved to the plugins as CSS files (and not SCSS) so themes might now need to override the mod_chat and mod_survey styles specifically as css does not have any definition for primary, gray and other colors accessible in the original scss version.

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)

### tool_admin_presets

#### Deprecated

- behat_admin_presets::following_in_the_should_download_between_and_bytes is deprecated. Use: the following element should download a file that:

  For more information see [MDL-83035](https://tracker.moodle.org/browse/MDL-83035)

### tool_behat

#### Added

- New Behat step `\behat_general::the_url_should_match()` has been added to allow checking the current URL. You can use it to check whether a user has been redirected to the expected location.
  e.g. `And the url should match "/mod/forum/view\.php\?id=[0-9]+"`

  For more information see [MDL-83617](https://tracker.moodle.org/browse/MDL-83617)

### tool_brickfield

#### Deprecated

- tool_brickfield\local\areas\core_question\answerbase::find_system_areas

  No replacement. System context no longer a valid context to assign a question category

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)
- tool_brickfield\local\areas\core_question\base::find_system_areas

  No replacement. System context no longer a valid context to assign a question category

  For more information see [MDL-71378](https://tracker.moodle.org/browse/MDL-71378)

#### Removed

- Remove chat and survey support from tool_brickfield.

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)

### tool_lp

#### Deprecated

- behat_tool_lp_data_generators::the_following_lp_exist is deprecated. Use the following "core_competency > [competency|framework|plan...]" exist:

  For more information see [MDL-82866](https://tracker.moodle.org/browse/MDL-82866)

### tool_mfa

#### Added

- The new factor management table uses `plugin_management_table`, so not only the functions that changed, but the file needs to be moved from `admin/tool/mfa/classes/local/admin_setting_managemfa.php` to `admin/tool/mfa/classes/table/admin_setting_managemfa.php`

  For more information see [MDL-83516](https://tracker.moodle.org/browse/MDL-83516)
- Introduce the new language string `settings:shortdescription`, which is mandatory for each factor.

  For more information see [MDL-83516](https://tracker.moodle.org/browse/MDL-83516)

#### Deprecated

- The two language strings in the tool_mfa plugin, namely `inputrequired` and `setuprequired`, are deprecated.

  For more information see [MDL-83516](https://tracker.moodle.org/browse/MDL-83516)

#### Removed

- The previously deprecated `setup_factor` renderer method has been removed

  For more information see [MDL-80995](https://tracker.moodle.org/browse/MDL-80995)

### tool_mobile

#### Removed

- Remove chat and survey support from tool_mobile.

  For more information see [MDL-82457](https://tracker.moodle.org/browse/MDL-82457)

## 4.5

### core

#### Added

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

#### Changed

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

#### Deprecated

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

#### Removed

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

#### Fixed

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

### core_availability

#### Removed

- The previously deprecated renderer `render_core_availability_multiple_messages` method has been removed.

  For more information see [MDL-82223](https://tracker.moodle.org/browse/MDL-82223)

### core_backup

#### Removed

- The `\core_backup\copy\copy` class has been deprecated and removed. Please use `\copy_helper` instead.

  For more information see [MDL-75022](https://tracker.moodle.org/browse/MDL-75022)
- The following methods in the `\base_controller` class have been removed:

  | Method                          | Replacement                                                     |
  | ---                             | ---                                                             |
  | `\base_controller::set_copy()`  | Use a restore controller for storing copy information instead.  |
  | `\base_controller::get_copy()`  | `\restore_controller::get_copy()`                               |

  For more information see [MDL-75025](https://tracker.moodle.org/browse/MDL-75025)

### core_badges

#### Added

- The following new webservices have been added:

   - `core_badges_enable_badges`

   - `core_badges_disable_badges`

  For more information see [MDL-82168](https://tracker.moodle.org/browse/MDL-82168)

#### Changed

- New fields have been added to the return structure of the `core_badges_get_user_badge_by_hash` and `core_badges_get_user_badges` external functions:
    - `recipientid`: The ID of the user who received the badge.
    - `recipientfullname`: The full name of the user who received the badge.

  For more information see [MDL-82742](https://tracker.moodle.org/browse/MDL-82742)

#### Deprecated

- The `badges/newbadge.php` page has been deprecated and merged with `badges/edit.php`. Please, use `badges/edit.php` instead.

  For more information see [MDL-43938](https://tracker.moodle.org/browse/MDL-43938)
- The `OPEN_BADGES_V1` constant is deprecated and should not be used anymore.

  For more information see [MDL-70983](https://tracker.moodle.org/browse/MDL-70983)
- The `course_badges` systemreport has been deprecated and merged with the badges systemreport. Please, use the badges systemreport instead.

  For more information see [MDL-82503](https://tracker.moodle.org/browse/MDL-82503)
- The `$showmanage` parameter to the `\core_badges\output\standard_action_bar` constructor has been deprecated and should not be used anymore.

  For more information see [MDL-82503](https://tracker.moodle.org/browse/MDL-82503)
- The `badges/view.php` page has been deprecated and merged with `badges/index.php`. Please, use `badges/index.php` instead.

  For more information see [MDL-82503](https://tracker.moodle.org/browse/MDL-82503)

#### Removed

- Final removal of `BADGE_BACKPACKAPIURL` and `BADGE_BACKPACKWEBURL` constants.

  For more information see [MDL-70983](https://tracker.moodle.org/browse/MDL-70983)

### core_cache

#### Added

- The following classes have been renamed and now support autoloading.

  Existing classes are currently unaffected.

  | Old class name                     | New class name                                     |
  | ---                                | ---                                                |
  | `\cache_definition`                | `\core_cache\definition`                           |
  | `\cache_request`                   | `\core_cache\request_cache`                        |
  | `\cache_session`                   | `\core_cache\session_cache`                        |
  | `\cache_cached_object`             | `\core_cache\cached_object`                        |
  | `\cache_config`                    | `\core_cache\config`                               |
  | `\cache_config_writer`             | `\core_cache\config_writer`                        |
  | `\cache_config_disabled`           | `\core_cache\disabled_config`                      |
  | `\cache_disabled`                  | `\core_cache\disabled_cache`                       |
  | `\config_writer`                   | `\core_cache\config_writer`                        |
  | `\cache_data_source`               | `\core_cache\data_source_interface`                |
  | `\cache_data_source_versionable`   | `\core_cache\versionable_data_source_interface`    |
  | `\cache_exception`                 | `\core_cache\exception/cache_exception`            |
  | `\cache_factory`                   | `\core_cache\factory`                              |
  | `\cache_factory_disabled`          | `\core_cache\disabled_factory`                     |
  | `\cache_helper`                    | `\core_cache\helper`                               |
  | `\cache_is_key_aware`              | `\core_cache\key_aware_cache_interface`            |
  | `\cache_is_lockable`               | `\core_cache\lockable_cache_interface`             |
  | `\cache_is_searchable`             | `\core_cache\searchable_cache_interface`           |
  | `\cache_is_configurable`           | `\core_cache\configurable_cache_interface`         |
  | `\cache_loader`                    | `\core_cache\loader_interface`                     |
  | `\cache_loader_with_locking`       | `\core_cache\loader_with_locking_interface`        |
  | `\cache_lock_interface`            | `\core_cache\cache_lock_interface`                 |
  | `\cache_store`                     | `\core_cache\store`                                |
  | `\cache_store_interface`           | `\core_cache\store_interface`                      |
  | `\cache_ttl_wrapper`               | `\core_cache\ttl_wrapper`                          |
  | `\cacheable_object`                | `\core_cache\cacheable_object_interface`           |
  | `\cacheable_object_array`          | `\core_cache\cacheable_object_array`               |
  | `\cache_definition_mappings_form`  | `\core_cache\form/cache_definition_mappings_form`  |
  | `\cache_definition_sharing_form`   | `\core_cache\form/cache_definition_sharing_form`   |
  | `\cache_lock_form`                 | `\core_cache\form/cache_lock_form`                 |
  | `\cache_mode_mappings_form`        | `\core_cache\form/cache_mode_mappings_form`        |

  For more information see [MDL-82158](https://tracker.moodle.org/browse/MDL-82158)

### core_communication

#### Changed

- The `\core_communication\helper::get_enrolled_users_for_course()` method now accepts an additional argument that can filter only active enrolments.

  For more information see [MDL-81951](https://tracker.moodle.org/browse/MDL-81951)

### core_completion

#### Added

- A new `FEATURE_COMPLETION` plugin support constant has been added. In the future, this constant will be used to indicate when a plugin does not allow completion and it is enabled by default.

  For more information see [MDL-83008](https://tracker.moodle.org/browse/MDL-83008)

#### Changed

- The `\core_completion\activity_custom_completion::get_overall_completion_state()` method can now also return `COMPLETION_COMPLETE_FAIL` and not only `COMPLETION_COMPLETE` and `COMPLETION_INCOMPLETE`.

  For more information see [MDL-81749](https://tracker.moodle.org/browse/MDL-81749)

### core_course

#### Added

- - New optional `sectionNum` parameter has been added to `activitychooser` AMD module initializer.
  - New option `sectionnum` parameter has been added to `get_course_content_items()` external function.
  - New optional `sectionnum` parameter has been added to `get_content_items_for_user_in_course()` function.

  For more information see [MDL-81675](https://tracker.moodle.org/browse/MDL-81675)
- The `core_course_get_courses_by_field` web service now accepts a new parameter `sectionid` to be able to retrieve the course that has the indicated section.

  For more information see [MDL-81699](https://tracker.moodle.org/browse/MDL-81699)
- Added new `activitychooserbutton` output class to display the activitychooser button. New `action_links` can be added to the button via hooks converting it into a dropdown.

  For more information see [MDL-81767](https://tracker.moodle.org/browse/MDL-81767)
- New `\core_course\hook\before_activitychooserbutton_exported` hook added to allow third-party plugins to extend activity chooser button options.

  For more information see [MDL-81767](https://tracker.moodle.org/browse/MDL-81767)
- The following methods have been updated to accept a section name in addition to the section number:
  - `\behat_course::i_open_section_edit_menu()`
  - `\behat_course::i_show_section()`
  - `\behat_course::i_hide_section(),`
  - `\behat_course::i_wait_until_section_is_available()`
  - `\behat_course::show_section_link_exists()`
  - `\behat_course::hide_section_link_exists()`
  - `\behat_course::section_exists()`

  For more information see [MDL-82259](https://tracker.moodle.org/browse/MDL-82259)

#### Changed

- The reset course page has been improved. The words "Delete" and "Remove" have been removed from all the options to make it easier to focus on the data to be removed and avoid inconsistencies and duplicated information. Third party plugins implementing reset methods might need to:
  - Add static element in the _reset_course_form_definition method before all the options with the Delete string:
      `$mform->addElement('static', 'assigndelete', get_string('delete'));`
  - Review all the strings used in the reset page to remove the "Delete" or "Remove" words from them.

  For more information see [MDL-81872](https://tracker.moodle.org/browse/MDL-81872)
- The external function `core_course_get_contents` now returns the `component` and `itemid` of sections.

  For more information see [MDL-82385](https://tracker.moodle.org/browse/MDL-82385)

#### Deprecated

- The `data-sectionid` attribute in the activity chooser has been deprecated. Please update your code to use `data-sectionnum` instead.

  For more information see [MDL-81676](https://tracker.moodle.org/browse/MDL-81676)
- The `$course` parameter in the constructor of the `\core_course\output\actionbar\group_selector` class has been deprecated and is no longer used.

  For more information see [MDL-82393](https://tracker.moodle.org/browse/MDL-82393)

#### Removed

- The previously deprecated `\print_course_request_buttons()` method has been removed and can no longer be used.

  For more information see [MDL-73976](https://tracker.moodle.org/browse/MDL-73976)
- The `$course` class property in the `\core_course\output\actionbar\group_selector` class has been removed.

  For more information see [MDL-82393](https://tracker.moodle.org/browse/MDL-82393)

### core_courseformat

#### Added

- The constructor of `\core_courseformat\output\local\state\cm` has been updated to accept a new optional parameter, `$istrackeduser`.
  If `istrackeduser` is pre-computed for the course module's course, it can be provided here to avoid an additional function call.

  For more information see [MDL-81610](https://tracker.moodle.org/browse/MDL-81610)
- Added new `core_courseformat_create_module` webservice to create new module (with quickcreate feature) instances in the course.

  For more information see [MDL-81767](https://tracker.moodle.org/browse/MDL-81767)
- A new `$disabled` parameter has been added to the following `html_writer` methods:

  - `\core\output\html_writer::select()`
  - `\core\output\html_writer::select_optgroup()`
  - `\core\output\html_writer::select_option()`

  For more information see [MDL-82146](https://tracker.moodle.org/browse/MDL-82146)
- A new class, `\core_courseformat\output\local\content\basecontrolmenu`, has been created.
  The following existing classes extend the new class:

   - `\core_courseformat\output\local\content\cm\controlmenu`
   - `\core_courseformat\output\local\content\section\controlmenu`

  For more information see [MDL-82510](https://tracker.moodle.org/browse/MDL-82510)
- Course sections now use an action menu to display possible actions that a user may take in each section. This action menu is rendered using the `\core_courseformat\output\local\content\cm\delegatedcontrolmenu` renderable class.

  For more information see [MDL-82510](https://tracker.moodle.org/browse/MDL-82510)

### core_customfield

#### Changed

- The field controller `\core_customfield\field_controller::get_formatted_name()` method now accepts an optional `$escape` parameter to define whether to escape the returned name.

  For more information see [MDL-82488](https://tracker.moodle.org/browse/MDL-82488)

### core_external

#### Changed

- The external function `core_webservice_external::get_site_info` now returns the default home page URL when needed.

  For more information see [MDL-82844](https://tracker.moodle.org/browse/MDL-82844)

### core_files

#### Added

- A new hook, `\core_files\hook\after_file_created`, has been created to allow the inspection of files after they have been saved in the filesystem.

  For more information see [MDL-75850](https://tracker.moodle.org/browse/MDL-75850)
- A new hook, `\core_files\hook\before_file_created`, has been created to allow modification of a file immediately before it is stored in the file system.

  For more information see [MDL-83245](https://tracker.moodle.org/browse/MDL-83245)

### core_filters

#### Added

- Added support for autoloading of filters from `\filter_[filtername]\filter`. Existing classes should be renamed to use the new namespace.

  For more information see [MDL-82427](https://tracker.moodle.org/browse/MDL-82427)

#### Deprecated

- The `\core_filters\filter_manager::text_filtering_hash` method has been finally deprecated and removed.

  For more information see [MDL-82427](https://tracker.moodle.org/browse/MDL-82427)

### core_form

#### Added

- The `duration` form field type has been modified to validate that the supplied value is a positive value.
  Previously it could be any numeric value, but every usage of this field in Moodle was expecting a positive value. When a negative value was provided and accepted, subtle bugs could occur.
  Where a negative duration _is_ allowed, the `allownegative` attribute can be set to `true`.

  For more information see [MDL-82687](https://tracker.moodle.org/browse/MDL-82687)

### core_grades

#### Changed

- The grade `itemname` property contained in the return structure of the following external methods is now PARAM_RAW:
    - `core_grades_get_gradeitems`
    - `gradereport_user_get_grade_items`

  For more information see [MDL-80017](https://tracker.moodle.org/browse/MDL-80017)

#### Deprecated

- The behat step definition `\behat_grade::i_confirm_in_search_within_the_gradebook_widget_exists()` has been deprecated. Please use `\behat_general::i_confirm_in_search_combobox_exists()` instead.

  For more information see [MDL-80744](https://tracker.moodle.org/browse/MDL-80744)
- The behat step definition `\behat_grade::i_confirm_in_search_within_the_gradebook_widget_does_not_exist()` has been deprecated. Please use `\behat_general::i_confirm_in_search_combobox_does_not_exist()` instead.

  For more information see [MDL-80744](https://tracker.moodle.org/browse/MDL-80744)
- The behat step definition `\behat_grade::i_click_on_in_search_widget()` has been deprecated. Please use `\behat_general::i_click_on_in_search_combobox()` instead.

  For more information see [MDL-80744](https://tracker.moodle.org/browse/MDL-80744)
- The `\core_grades_renderer::group_selector()` method has been deprecated. Please use `\core_course\output\actionbar\renderer` to render a `group_selector` renderable instead.

  For more information see [MDL-80745](https://tracker.moodle.org/browse/MDL-80745)

#### Removed

- The following previously deprecated Behat step helper methods have been removed and can no longer be used:
   - `\behat_grade::select_in_gradebook_navigation_selector()`
   - `\behat_grade::select_in_gradebook_tabs()`

  For more information see [MDL-74581](https://tracker.moodle.org/browse/MDL-74581)

### core_message

#### Changed

- The `\core_message\helper::togglecontact_link_params()` method now accepts a new optional `$isrequested` parameter to indicate the status of the contact request.

  For more information see [MDL-81428](https://tracker.moodle.org/browse/MDL-81428)

#### Deprecated

- The `core_message/remove_contact_button` template is deprecated and will be removed in a future release.

  For more information see [MDL-81428](https://tracker.moodle.org/browse/MDL-81428)

#### Removed

- Final deprecation of the `MESSAGE_DEFAULT_LOGGEDOFF`, and `MESSAGE_DEFAULT_LOGGEDIN` constants.

  For more information see [MDL-73284](https://tracker.moodle.org/browse/MDL-73284)

### core_question

#### Added

- A new utility function `\question_utils::format_question_fragment()` has been created so that question content can filter based on filters.

  For more information see [MDL-78662](https://tracker.moodle.org/browse/MDL-78662)

#### Changed

- `\core_question\local\bank\column_base::from_column_name()` method now accepts a `bool $ingoremissing` parameter, which can be used to ignore if the class does not exist, instead of throwing an exception.

  For more information see [MDL-81407](https://tracker.moodle.org/browse/MDL-81407)

### core_report

#### Added

- Report has been added to subsystem components list.

  For more information see [MDL-81771](https://tracker.moodle.org/browse/MDL-81771)
- A new general output class, `\core_report\output\coursestructure`, has been created.

  For more information see [MDL-81771](https://tracker.moodle.org/browse/MDL-81771)

#### Changed

- The `\core\report_helper::print_report_selector()` method accepts a new `$additional`` argument for adding content to the tertiary navigation to align with the report selector.

  For more information see [MDL-78773](https://tracker.moodle.org/browse/MDL-78773)

#### Removed

- The previously deprecated `\core\report_helper::save_selected_report()` method has been removed and can no longer be used.

  For more information see [MDL-72353](https://tracker.moodle.org/browse/MDL-72353)

### core_reportbuilder

#### Added

- The return type of the `set_checkbox_toggleall` callback, defined by system reports, can now be null. Use if the checkbox should not be shown for the row.

  For more information see [MDL-52046](https://tracker.moodle.org/browse/MDL-52046)
- System reports now support native entity column aggregation via each columns `set_aggregation()` method

  For more information see [MDL-76392](https://tracker.moodle.org/browse/MDL-76392)
- The following external methods now return tags data relevant to each custom report:
    - `core_reportbuilder_list_reports`
    - `core_reportbuilder_retrieve_report`

  For more information see [MDL-81433](https://tracker.moodle.org/browse/MDL-81433)
- Added a new database helper method `sql_replace_parameters` to help ensure uniqueness of parameters within a SQL expression.

  For more information see [MDL-81434](https://tracker.moodle.org/browse/MDL-81434)
- A new static method, `\core_reportbuilder\local\helpers\format::format_time()`, has been added for use in column callbacks that represent a duration of time (for example "3 days 4 hours").

  For more information see [MDL-82466](https://tracker.moodle.org/browse/MDL-82466)
- The following methods have been moved from `\core_reportbuilder\datasource` class to its parent class `\core_reportbuilder\base` to make them available for use in system reports:

    - `add_columns_from_entity()`
    - `add_filters_from_entity()`
    - `report_element_search()`

  For more information see [MDL-82529](https://tracker.moodle.org/browse/MDL-82529)

#### Changed

- In order to better support float values in filter forms, the following filter types now cast given SQL prior to comparison:

    - `duration`
    - `filesize`
    - `number`

  For more information see [MDL-81168](https://tracker.moodle.org/browse/MDL-81168)
- The base datasource `\core_reportbuilder\datasource::add_all_from_entities()` method accepts a new optional `array $entitynames` parameter to specify which entities to add elements from.

  For more information see [MDL-81330](https://tracker.moodle.org/browse/MDL-81330)
- All time-related code has been updated to the PSR-20 Clock interface, as such the following methods no longer accept a `$timenow` parameter (instead please use `\core\clock` dependency injection):
  - `core_reportbuilder_generator::create_schedule`
  - `core_reportbuilder\local\helpers\schedule::create_schedule()`
  - `core_reportbuilder\local\helpers\schedule::calculate_next_send_time()`

  For more information see [MDL-82041](https://tracker.moodle.org/browse/MDL-82041)
- The following classes have been moved to use the new exception API as a L2 namespace:

  | Old class                                           | New class                                                     |
  | -----------                                         | -----------                                                   |
  | `\core_reportbuilder\report_access_exception`       | `\core_reportbuilder\exception\report_access_exception`       |
  | `\core_reportbuilder\source_invalid_exception`      | `\core_reportbuilder\exception\source_invalid_exception`      |
  | `\core_reportbuilder\source_unavailable_exception`  | `\core_reportbuilder\exception\source_unavailable_exception`  |

  For more information see [MDL-82133](https://tracker.moodle.org/browse/MDL-82133)

#### Removed

- Support for the following entity classes, renamed since 4.1, have now been removed completely:

  - `\core_admin\local\entities\task_log`
  - `\core_cohort\local\entities\cohort`
  - `\core_cohort\local\entities\cohort_member`
  - `\core_course\local\entities\course_category`
  - `\report_configlog\local\entities\config_change`

  For more information see [MDL-74583](https://tracker.moodle.org/browse/MDL-74583)
- The following previously deprecated local helper methods have been removed and can no longer be used:
    - `\core_reportbuilder\local\helpers\audience::get_all_audiences_menu_types()`
    - `\core_reportbuilder\local\helpers\report::get_available_columns()`

  For more information see [MDL-76690](https://tracker.moodle.org/browse/MDL-76690)

### core_role

#### Added

- All session management has been moved to the `\core\session\manager` class.
  This removes the dependancy to use the `sessions` table.

  Session management plugins (like Redis) should now inherit
  the base `\core\session\handler` class, which implements
  `SessionHandlerInterface`, and override methods as required.

  The following methods in `\core\session\manager` have been deprecated:
  | Old method name                  | New method name           |
  | ---                              | ---                       |
  | `kill_all_sessions`              | `destroy_all`             |
  | `kill_session`                   | `destroy`                 |
  | `kill_sessions_for_auth_plugin`  | `destroy_by_auth_plugin`  |
  | `kill_user_sessions`             | `destroy_user_sessions`   |

  For more information see [MDL-66151](https://tracker.moodle.org/browse/MDL-66151)

### core_sms

#### Added

- A new `\core_sms` subsystem has been created.

  For more information see [MDL-81924](https://tracker.moodle.org/browse/MDL-81924)

### core_table

#### Added

- A new `$reponsive` property (defaulting to `true`) has been added to the `\core_table\flexible_table` class.
  This property allows you to control whether the table is rendered as a responsive table.

  For more information see [MDL-80748](https://tracker.moodle.org/browse/MDL-80748)

#### Changed

- The `\core_table\dynamic` class declares a new method `::has_capability()` to allow classes implementing this interface to perform access checks on the dynamic table.
  Note: This is a breaking change. All implementations of the `\core_table\dynamic` table interface _must_ implement the new `has_capability(): bool` method for continued functionality.

  For more information see [MDL-82567](https://tracker.moodle.org/browse/MDL-82567)

### core_user

#### Added

- New `\core_user\hook\extend_user_menu` hook added to allow third party plugins to extend the user menu navigation.

  For more information see [MDL-71823](https://tracker.moodle.org/browse/MDL-71823)
- A new hook, `\core_user\hook\extend_default_homepage`, has been added to allow third-party plugins to extend the default homepage options for the site.

  For more information see [MDL-82066](https://tracker.moodle.org/browse/MDL-82066)

#### Changed

- The visibility of the following methods have been increased to public:
  - `\core_user\form\private_files::check_access_for_dynamic_submission()`
  - `\core_user\form\private_files::get_options()`

  For more information see [MDL-78293](https://tracker.moodle.org/browse/MDL-78293)
- The user profile field `\profile_field_base::display_name()` method now accepts an optional `$escape` parameter to define whether to escape the returned name.

  For more information see [MDL-82494](https://tracker.moodle.org/browse/MDL-82494)

#### Deprecated

- The `\core_user\table\participants_search::get_total_participants_count()` is no longer used since the total count can be obtained from `\core_user\table\participants_search::get_participants()`.

  For more information see [MDL-78030](https://tracker.moodle.org/browse/MDL-78030)

### availability

#### Changed

- The base class `\core_availability\info::get_groups()` method now accepts a `$userid` parameter to specify which user you want to retrieve course groups (defaults to current user).

  For more information see [MDL-81850](https://tracker.moodle.org/browse/MDL-81850)

### customfield_number

#### Added

- A new hook, `\customfield_number\hook\add_custom_providers`, has been added which allows automatic calculation of number course custom field.

  For more information see [MDL-82715](https://tracker.moodle.org/browse/MDL-82715)
- A new class, `\customfield_number\local\numberproviders\nofactivities`, has been added that allows to automatically calculate number of activities of a given type in a given course.

  For more information see [MDL-82715](https://tracker.moodle.org/browse/MDL-82715)
- Added new webservice `customfield_number_recalculate_value`, has been added to recalculate a value of number course custom field.

  For more information see [MDL-82715](https://tracker.moodle.org/browse/MDL-82715)
- A new task, `\customfield_number\task\cron`, cron task that recalculates automatically calculated number course custom fields.

  For more information see [MDL-82715](https://tracker.moodle.org/browse/MDL-82715)

### customfield_select

#### Changed

- The field controller `get_options` method now returns each option pre-formatted.

  For more information see [MDL-82481](https://tracker.moodle.org/browse/MDL-82481)

### editor_tiny

#### Changed

- The `helplinktext` language string is no longer required by editor plugins, instead the `pluginname` will be used in the help dialogue.

  For more information see [MDL-81572](https://tracker.moodle.org/browse/MDL-81572)

### factor_sms

#### Removed

- The following classes are removed as the SMS feature now takes advantage of `core_sms` API:
  - `\factor_sms\event\sms_sent`
  - `\factor_sms\local\smsgateway\aws_sns`
  - `\factor_sms\local\smsgateway\gateway_interface`

  For more information see [MDL-80962](https://tracker.moodle.org/browse/MDL-80962)

### gradereport_grader

#### Deprecated

- The `gradereport_grader/group` ESM has been deprecated. Please use `core_course/actionbar/group` instead.

  For more information see [MDL-80745](https://tracker.moodle.org/browse/MDL-80745)

### gradereport_singleview

#### Deprecated

- The `gradereport_singleview/group` ESM has been deprecated. Please use `core_course/actionbar/group` instead.

  For more information see [MDL-80745](https://tracker.moodle.org/browse/MDL-80745)

### gradereport_user

#### Deprecated

- The `gradereport_user/group` ESM has been deprecated. Please use `core_course/actionbar/group` instead.

  For more information see [MDL-80745](https://tracker.moodle.org/browse/MDL-80745)

### mod

#### Added

- Added new `FEATURE_QUICKCREATE` for modules that can be quickly created in the course wihout filling a previous form.

  For more information see [MDL-81767](https://tracker.moodle.org/browse/MDL-81767)

### mod_assign

#### Added

- Added 2 new settings:
    - `mod_assign/defaultgradetype`
      - The value of this setting dictates which of the `GRADE_TYPE_X` constants is the default option when creating new instances of the assignment.
      - The default value is `GRADE_TYPE_VALUE` (Point)
    - `mod_assign/defaultgradescale`
      - The value of this setting dictates which of the existing scales is the default option when creating new instances of the assignment.

  For more information see [MDL-54105](https://tracker.moodle.org/browse/MDL-54105)
- A new web service called `mod_assign_remove_submission` has been created to remove the submission for a specific user ID and assignment activity ID.

  For more information see [MDL-74050](https://tracker.moodle.org/browse/MDL-74050)
- A new default value for `attemptreopenmethod` has been set to "Automatically until pass".

  For more information see [MDL-80741](https://tracker.moodle.org/browse/MDL-80741)
- A new method, `\assign_feedback_plugin::get_grading_batch_operation_details()`, has been added to the `assign_feedback_plugin` abstract class. Assignment feedback plugins can now override this method to define bulk action buttons that will appear in the sticky footer on the assignment grading page.

  For more information see [MDL-80750](https://tracker.moodle.org/browse/MDL-80750)

#### Deprecated

- The constant `ASSIGN_ATTEMPT_REOPEN_METHOD_NONE` has been deprecated, and a new default value for `attemptreopenmethod` has been set to "Automatically until pass".

  For more information see [MDL-80741](https://tracker.moodle.org/browse/MDL-80741)
- The `\assign_feedback_plugin::get_grading_batch_operations()` method is now deprecated. Use `assign_feedback_plugin::get_grading_batch_operation_details` instead.

  For more information see [MDL-80750](https://tracker.moodle.org/browse/MDL-80750)
- The `\assign_grading_table::plugingradingbatchoperations` property has been removed. You can use `\assign_feedback_plugin::get_grading_batch_operation_details()` instead.

  For more information see [MDL-80750](https://tracker.moodle.org/browse/MDL-80750)
- The `$submissionpluginenabled` and `$submissioncount` parameters from the constructor of the `\mod_assign\output::grading_actionmenu` class have been deprecated.

  For more information see [MDL-80752](https://tracker.moodle.org/browse/MDL-80752)
- The method `\assign::process_save_grading_options()` has been deprecated as it is no longer used.

  For more information see [MDL-82681](https://tracker.moodle.org/browse/MDL-82681)

#### Removed

- The default option "Never" for the `attemptreopenmethod` setting, which disallowed multiple attempts at the assignment, has been removed. This option was unnecessary because limiting attempts to 1 through the `maxattempts` setting achieves the same behavior.

  For more information see [MDL-80741](https://tracker.moodle.org/browse/MDL-80741)
- The `\mod_assign_grading_options_form` class has been removed since it is no longer used.

  For more information see [MDL-82857](https://tracker.moodle.org/browse/MDL-82857)

### mod_bigbluebuttonbn

#### Added

- Added new `meeting_info` value to show presentation file on BBB activity page

  For more information see [MDL-82520](https://tracker.moodle.org/browse/MDL-82520)
- The `broker::process_meeting_events()` method has been extended to call the `::process_action()` method implemented by plugins.

  For more information see [MDL-82872](https://tracker.moodle.org/browse/MDL-82872)

#### Removed

- Mobile support via plugin has been removed as it is now natively available in the Moodle App.

  For more information see [MDL-82447](https://tracker.moodle.org/browse/MDL-82447)

### mod_data

#### Added

- The `\data_add_record()` method accepts a new `$approved` parameter to set the corresponding state of the new record.

  For more information see [MDL-81274](https://tracker.moodle.org/browse/MDL-81274)

#### Deprecated

- The `\mod_data_renderer::render_fields_footer()` method has been deprecated as it's no longer used.

  For more information see [MDL-81321](https://tracker.moodle.org/browse/MDL-81321)

### mod_feedback

#### Deprecated

- The `\feedback_check_is_switchrole()` function has been deprecated as it didn't work.

  For more information see [MDL-72424](https://tracker.moodle.org/browse/MDL-72424)
- The method `\mod_feedback\output\renderer::create_template_form()` has been deprecated. It is not used anymore.

  For more information see [MDL-81742](https://tracker.moodle.org/browse/MDL-81742)

### mod_quiz

#### Added

- The following methods of the `quiz_overview_report` class now take a new optional `$slots` parameter used to only regrade some slots in each attempt (default all):
  - `\quiz_overview_report::regrade_attempts()`
  - `\quiz_overview_report::regrade_batch_of_attempts()`

  For more information see [MDL-79546](https://tracker.moodle.org/browse/MDL-79546)

### qbank_managecategories

#### Changed

- The `\qbank_managecategories\question_category_object` class has been deprecated.
  Methods previously part of this class have been moved to either

   - `\qbank_managecategories\question_categories`,
    for the parts used within this plugin for display a list of categories; or

  `\core_question\category_manager`,
    for the parts used for generate CRUD operations on question categories, including outside of this plugin.

  This change will allow `\qbank_managecategories\question_category_object` to be deprecated, and avoids other parts of the system wishing to manipulate question categories from having to violate cross-component communication rules.

  For more information see [MDL-72397](https://tracker.moodle.org/browse/MDL-72397)

#### Deprecated

- Category lists are now generated by templates. The following classes have been deprecated:
  - `\qbank_managecategories\question_category_list`
  - `\qbank_managecategories\question_category_list_item`

  For more information see [MDL-72397](https://tracker.moodle.org/browse/MDL-72397)
- The following methods of `\qbank_managecategories\helper`have been deprecated and moved to
  `\core_question\category_manager`:

  | Method                                               | Replacement                                                                  |
  | ---                                                  | ---                                                                          |
  | `question_is_only_child_of_top_category_in_context`  | `\core_question\category_manager::is_only_child_of_top_category_in_context`  |
  | `question_is_top_category`                           | `\core_question\category_manager::is_top_category`                           |
  | `question_can_delete_cat`                            | `\core_question\category_manager::can_delete_cat`                            |

  For more information see [MDL-72397](https://tracker.moodle.org/browse/MDL-72397)
- `\qbank_managecategories\question_category_object` is now completely deprecated. Its methods have either been migrated to `\qbank_managecategories\question_categories`, `\core_question\category_manager`, or are no longer used at all.

  For more information see [MDL-72397](https://tracker.moodle.org/browse/MDL-72397)

### report_eventlist

#### Deprecated

- The following deprecated methods in `report_eventlist_list_generator` have been removed:
  - `\report_eventlist_list_generator::get_core_events_list()`
  - `\report_eventlist_list_generator::get_non_core_event_list()`

  For more information see [MDL-72786](https://tracker.moodle.org/browse/MDL-72786)

### report_log

#### Added

- The `\report_log_renderable::get_activities_list()` method return values now includes an array of disabled elements, in addition to the array of activities.

  For more information see [MDL-82146](https://tracker.moodle.org/browse/MDL-82146)

### repository_onedrive

#### Removed

- The following previously deprecated methods have been removed and can no longer be used:
  - `\repository_onedrive::can_import_skydrive_files()`
  - `\repository_onedrive::import_skydrive_files()`

  For more information see [MDL-72620](https://tracker.moodle.org/browse/MDL-72620)

### theme

#### Added

- Added a new `\renderer_base::get_page` getter method.

  For more information see [MDL-81597](https://tracker.moodle.org/browse/MDL-81597)
- New `core/context_header` mustache template has been added. This template can be overridden by themes to modify the context header.

  For more information see [MDL-81597](https://tracker.moodle.org/browse/MDL-81597)

#### Deprecated

- The method `\core\output\core_renderer::render_context_header` has been deprecated please use `\core\output\core_renderer::render($contextheader)` instead

  For more information see [MDL-82160](https://tracker.moodle.org/browse/MDL-82160)

#### Removed

- Removed all references to `iconhelp`, `icon-pre`, `icon-post`, `iconlarge`, and `iconsort` CSS classes.

  For more information see [MDL-74251](https://tracker.moodle.org/browse/MDL-74251)

### theme_boost

#### Added

- Bridged `theme-color-level` using a new `shift-color` function to prepare for its deprecation in Boostrap 5.

  For more information see [MDL-81816](https://tracker.moodle.org/browse/MDL-81816)
- Upon upgrading Font Awesome from version 4 to 6, the solid family was selected by default.

  Support for the `regular`, and `brands` families of icons has now been added, allowing icons defined with `\core\outut\icon_system::FONTAWESOME` to use them.

  Icons can select the FontAwesome family (`fa-regular`, `fa-brands`, `fa-solid`) by using the relevant class name when display the icon.

  For more information see [MDL-82210](https://tracker.moodle.org/browse/MDL-82210)

#### Changed

- The Bootstrap `.no-gutters` class is no longer used, use `.g-0`  instead.

  For more information see [MDL-81818](https://tracker.moodle.org/browse/MDL-81818)
- The `.page-header-headings` CSS class now has a background colour applied to the maintenance and secure layouts.
  You may need to override this class in your maintenance and secure layouts if both of the following are true:
  - Your theme plugin inherits from `theme_boost` and uses this CSS class
  - Your theme plugin applies a different styling for the page header for the maintenance and secure layouts.

  For more information see [MDL-83047](https://tracker.moodle.org/browse/MDL-83047)

### tool

#### Removed

- The Convert to InnoDB plugin (`tool_innodb`) has been completely removed.

  For more information see [MDL-78776](https://tracker.moodle.org/browse/MDL-78776)

### tool_behat

#### Added

- Behat tests are now checking for deprecated icons. This check can be disabled by using the `--no-icon-deprecations` option in the behat CLI.

  For more information see [MDL-82212](https://tracker.moodle.org/browse/MDL-82212)

### tool_oauth2

#### Added

- The `\core\oautuh2\client::get_additional_login_parameters()` method now supports adding the language code to the authentication request so that the OAuth2 login page matches the language in Moodle.

  For more information see [MDL-67554](https://tracker.moodle.org/browse/MDL-67554)
