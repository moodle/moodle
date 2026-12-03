# mod_forum Upgrade notes

## 6.0dev

### Added

- Added the REST API route `GET /api/rest/v2/mod_forum/forums/{forumId}/discussions` to get the discussions of a forum, with the `sortOrder`, `sortDirection`, `page`, `perPage` and `groupId` query parameters. The route is protected by the new `mod_forum:discussion:read` scope.

  For more information see [MDL-90406](https://tracker.moodle.org/browse/MDL-90406)
- Added the REST API route `PATCH /api/rest/v2/mod_forum/discussions/{discussionId}` with the body `{"read": true}` to mark all unread posts of a discussion as read for the current user in both automatic and manual read-tracking modes. The route is protected by the new `mod_forum:discussion:read` and `mod_forum:discussion:write` scopes.

  For more information see [MDL-90427](https://tracker.moodle.org/browse/MDL-90427)

### Deprecated

- The following functions in `mod_forum` have been deprecated and moved to the new `\mod_forum\util\read_tracking` class:

  | Function name | Replacement |
  | ------------- | ----------- |
  | `forum_tp_mark_posts_read` | `\mod_forum\util\read_tracking::mark_posts_read()` |
  | `forum_tp_mark_discussion_read` | `\mod_forum\util\read_tracking::mark_discussion_read()` |

  For more information see [MDL-90427](https://tracker.moodle.org/browse/MDL-90427)

## 5.3

### Added

- Added the method `discussion::get_discussion_navigation_buttons()` that returns data for the discussion navigation template.

  For more information see [MDL-88602](https://tracker.moodle.org/browse/MDL-88602)

### Changed

- Add new mod_forum_set_read_state web service to allow clients to manually mark individual forum posts as read or unread (when manual read tracking is enabled), returning a simple status and warnings structure.

  For more information see [MDL-87887](https://tracker.moodle.org/browse/MDL-87887)
- The view and manage subscribers selector of the `mod_forum/forum_subscription_action` template is now rendered as a tertiary navigation selector (`core/tertiary_navigation_selector`) using the new `viewandmanageselectmenu` context variable, which holds `core\output\select_menu` data. Theme overrides of this template should be updated to use it.

  For more information see [MDL-89890](https://tracker.moodle.org/browse/MDL-89890)

### Deprecated

- The `viewandmanageselect` context variable of the `mod_forum/forum_subscription_action` template has been deprecated in favour of `viewandmanageselectmenu`. It is still exported with its `url_select` data, but is no longer used by the core template.

  For more information see [MDL-89890](https://tracker.moodle.org/browse/MDL-89890)

## 5.2

### Deprecated

- The forum report entity `->get_context_joins()` method is deprecated, replaced with `->get_course_modules_joins(...)`

  For more information see [MDL-86699](https://tracker.moodle.org/browse/MDL-86699)

### Removed

- The `forum_print_discussion_header()` has been removed from `public/mod/forum/deprecatedlib.php`.

  For more information see [MDL-87425](https://tracker.moodle.org/browse/MDL-87425)

## 5.1

### Deprecated

- The function forum_tp_get_untracked_forums() has been deprecated because it is no longer used.

  For more information see [MDL-83893](https://tracker.moodle.org/browse/MDL-83893)
