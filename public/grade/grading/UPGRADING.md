# core_grading (subsystem) Upgrade notes

## 6.0dev

### Added

- Grading controllers can now support multiple raters, where each rater has their own current grading instance for an item. This is disabled by default and is enabled with `gradingform_controller::set_allow_multiple_raters()`.

  For more information see [MDL-89410](https://tracker.moodle.org/browse/MDL-89410)

### Changed

- When multiple raters are allowed, `gradingform_controller::get_current_instance()` now only returns the instance belonging to the given rater.

  For more information see [MDL-89410](https://tracker.moodle.org/browse/MDL-89410)

