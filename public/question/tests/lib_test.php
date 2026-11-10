<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace core_question;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/lib.php');

/**
 * Tests for the question fragment callbacks in question/lib.php.
 *
 * @package   core_question
 * @copyright 2026 Vincent Schneider
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('core_question_output_fragment_category_selector')]
final class lib_test extends \advanced_testcase {
    /**
     * Build a question bank activity holding a named category.
     *
     * @param \stdClass $course course to create the bank in.
     * @param string $categoryname name of the category to create in the bank.
     * @return array [cm_info-like bank cm, category record]
     */
    private function create_bank_with_category(\stdClass $course, string $categoryname): array {
        $generator = $this->getDataGenerator();
        $bank = $generator->create_module('qbank', ['course' => $course->id]);
        $category = $generator->get_plugin_generator('core_question')->create_question_category([
            'contextid' => \context_module::instance($bank->cmid)->id,
            'name' => $categoryname,
        ]);
        return [$bank, $category];
    }

    /**
     * The category selector fragment rejects a cmid that is not a question bank.
     */
    public function test_category_selector_rejects_non_bank_cmid(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();

        $course = $generator->create_course();
        $assign = $generator->create_module('assign', ['course' => $course->id]);
        $teacher = $generator->create_and_enrol($course, 'editingteacher');

        $this->setUser($teacher);
        $this->expectException(\invalid_parameter_exception::class);
        core_question_output_fragment_category_selector(['bankcmid' => $assign->cmid]);
    }

    /**
     * A user without question access on the bank cannot read its category structure.
     */
    public function test_category_selector_requires_question_access(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();

        $course = $generator->create_course();
        [$bank] = $this->create_bank_with_category($course, 'SECRET_CATEGORY');
        // A user with no enrolment and no role on the bank's context.
        $outsider = $generator->create_user();

        $this->setUser($outsider);
        $this->expectException(\moodle_exception::class);
        core_question_output_fragment_category_selector(['bankcmid' => $bank->cmid]);
    }

    /**
     * A user with question access on the bank gets the category selector.
     */
    public function test_category_selector_allows_question_access(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();

        $course = $generator->create_course();
        [$bank] = $this->create_bank_with_category($course, 'OWN_CATEGORY');
        $teacher = $generator->create_and_enrol($course, 'editingteacher');

        $this->setUser($teacher);
        $html = core_question_output_fragment_category_selector(['bankcmid' => $bank->cmid]);
        $this->assertStringContainsString('OWN_CATEGORY', $html);
    }
}
