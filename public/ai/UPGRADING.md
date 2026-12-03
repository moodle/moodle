# core_ai (subsystem) Upgrade notes

## 6.0dev

### Added

- A new site default setting, `moodlecourse/enableaitools`, controls whether AI tools are available in courses. It appears under Site administration > Courses > Course default settings and takes effect once AI providers and placements are configured. On upgrade it is seeded to Yes, preserving the previous behaviour.
  Since the course setting 'enableaitools' only appears after placements are configured, the current value of this settings will be used as the 'enableaitools' setting of courses that were last modified before configuring AI placements. After configuring AI placements, it will be used as the default value when editing the settings.

  For more information see [MDL-89330](https://tracker.moodle.org/browse/MDL-89330)
- Third-party AI provider and placement plugins can now register action classes from any namespace, not only `core_ai\aiactions`. Actions are resolved by their fully-qualified class name, so custom action classes are autoloaded and unambiguously identified. Activity forms resolve action help strings from the action class's component. Custom actions should define `action_<basename>_help` in their component language file, or override `get_language_component()` and `get_help_string_id()`.

  For more information see [MDL-89358](https://tracker.moodle.org/browse/MDL-89358)

### Changed

- AI actions are now identified by their fully-qualified class name (for example `core_ai\aiactions\generate_text`) instead of their short basename (`generate_text`). This affects:

  * the `ai_action_register.actionname` database field, which has been widened from 100 to 255 characters
  * AI placement configuration keys
  * the value returned by `response_base::get_actionname()`
  * the `plugin` parameter of the external function `core_ai_set_action`, which now contains the fully-qualified class name after the plugin name

  `\core_ai\manager::set_action_state()` now requires the fully-qualified class name via its renamed `$actionclass` parameter, and throws a coding_exception when given an invalid class name. AI provider instance `actionconfig` keys already used fully-qualified class names before this change and do not require migration.

  Existing `ai_action_register` records, AI placement configuration, and course module `enabledaiactions` configuration are migrated automatically during upgrade.

  Third-party providers and placements using hard-coded action basenames will break unless updated: SQL queries against `ai_action_register.actionname` will no longer match migrated records, and placement `get_config()`/`set_config()` calls using legacy basename keys will no longer resolve. Placement action states are now stored in the `enabledactions` JSON configuration, keyed by fully-qualified class name. Provider `actionconfig` arrays must continue to use fully-qualified class names as keys.

  For more information see [MDL-89358](https://tracker.moodle.org/browse/MDL-89358)

## 5.3

### Added

- The ai_action_register table now includes a courseid column, populated at log time (and backfilled in the background for existing rows) by resolving the action's context to a course. A new report_aiusage plugin adds a course-level AI usage report, with new report/aiusage:view and report/aiusage:viewown capabilities.

  For more information see [MDL-80893](https://tracker.moodle.org/browse/MDL-80893)

### Changed

- The `prompttokens` and `completiontokens` fields have been moved from the AI action child tables (`ai_action_generate_text`, `ai_action_summarise_text`, `ai_action_explain_text`) up to the parent `ai_action_register` table, since they describe the AI provider call rather than the action-specific content. The token counts are now written to the register record by `core_ai\manager::store_action_result()`. Any code querying these columns directly on the child tables will need to be updated.

  For more information see [MDL-89123](https://tracker.moodle.org/browse/MDL-89123)

## 5.1

### Added

- Error message handler for AI subsystem.
  - Object creation
    Use `core_ai\error\factory::create($errorcode, $reason, $errorsource)` to generate the appropriate error object.

  - Extensibility
    Add new error types by extending `core_ai\error\base` and registering them in the factory.
    Please see `core_ai\error\ratelimit` as an example.

  For more information see [MDL-83147](https://tracker.moodle.org/browse/MDL-83147)
- - Added `get_enabled_actions_in_course_module` method in public/ai/classes/manager.php to get enabled AI actions in course module. - Added `is_ai_tools_enabled_in_course` method in public/ai/classes/manager.php to check if AI tools is enabled in course. - Added `is_action_enabled_in_context` method in public/ai/classes/manager.php to check if an action is enabled in a particular context. - Added `get_ai_fields_from_course_module` method in public/ai/classes/manager.php to get the AI related fields from the course module. - Added `is_html_editor_placement_available` method in public/ai/placement/editor/classes/utils.php to check if editor placement is enabled. - Added `get_actions_available` method in public/ai/placement/editor/classes/utils.php to get available actions for editor placement.

  For more information see [MDL-85738](https://tracker.moodle.org/browse/MDL-85738)

### Changed

- The method `has_model_settings` inside `core_ai\aimodel\base` is now determined by values returned from a new method called `get_model_settings`.

  For more information see [MDL-84779](https://tracker.moodle.org/browse/MDL-84779)

## 5.0

### Added

- - A new hook, `\core_ai\hook\after_ai_action_settings_form_hook`, has been introduced. It will allows AI provider plugins to add additional form elements for action settings configuration.

  For more information see [MDL-82980](https://tracker.moodle.org/browse/MDL-82980)
- - AI provider plugins that want to implement `pre-defined models` and display additional settings for models must now extend the `\core_ai\aimodel\base` class.

  For more information see [MDL-82980](https://tracker.moodle.org/browse/MDL-82980)

### Changed

- - The `\core_ai\form\action_settings_form` class has been updated to automatically include action buttons such as Save and Cancel.
  - AI provider plugins should update their form classes by removing the `$this->add_action_buttons();` call, as it is no longer required.

  For more information see [MDL-82980](https://tracker.moodle.org/browse/MDL-82980)

### Deprecated

- The ai_provider_management_table has been refactored to inherit from flexible_table instead of plugin_management_table. As a result the methods get_plugintype and get_action_url are now unused and have been deprecated in the class.

  For more information see [MDL-82922](https://tracker.moodle.org/browse/MDL-82922)
