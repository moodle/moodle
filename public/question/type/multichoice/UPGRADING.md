# qtype_multichoice Upgrade notes

## 6.0dev

### Added

- A new `qtype_multichoice > Answer option` Behat named selector finds the radio or checkbox of an answer by its accessible name, for example `the focused element is "One" "qtype_multichoice > Answer option"`. The core `field` selector cannot find these inputs, because they are named by `aria-labelledby`, not by a label element.

  For more information see [MDL-89285](https://tracker.moodle.org/browse/MDL-89285)

## 5.1

### Changed

- Restrict override of margin-bottom for fitem_id_answer_* and fitem_id_fraction_* divs to own edit form. Question type plugins currently benefitting from the unlimited style override will need to change their styles.css accordingly. An example can be found in calculatedmulti's style sheet.

  For more information see [MDL-85240](https://tracker.moodle.org/browse/MDL-85240)
