# mod_forum Upgrade notes

## 5.2.6+

### Changed

- The `data-content="forum-post"` container in the `mod_forum/forum_discussion_post` and `mod_forum/forum_discussion_nested_v2_first_post` templates no longer has an `aria-label`. The enclosing article retains its accessible name through `aria-labelledby`. Behat steps that locate the whole post using an XPath such as `//div[@aria-label='Subject by Author']` should use the `mod_forum > Post` selector. In the standard layout, that XPath can still match the post actions menu. The named selector accepts the exact subject or the post label, for example `And I click on "Edit" "link" in the "Post subject by Student 1" "mod_forum > Post"`.

  For more information see [MDL-90150](https://tracker.moodle.org/browse/MDL-90150)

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
