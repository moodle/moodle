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

/**
 * Bootstrap the PHPUnit site with a debug-display veto, outside PHPUnit's debugging sink.
 *
 * @package    core
 * @category   test
 * @copyright  2026 Andrew Nicols <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState
if (isset($_SERVER['REMOTE_ADDR'])) {
    die();
}

require_once(__DIR__ . '/../../../../vendor/autoload.php');
require_once(__DIR__ . '/../../classes/debug.php');

\core\debug::set_display_debugging(false);

define('PHPUNIT_UTIL', true);
require(__DIR__ . '/../../phpunit/bootstrap.php');

ini_set('error_log', 'php://stderr');
debugging('Suppressed Moodle debugging');
trigger_error('Suppressed PHP warning', E_USER_WARNING);

echo json_encode([
    'display_errors' => ini_get('display_errors'),
    'debugdisplay' => (bool) $CFG->debugdisplay,
    'no_debug_display' => NO_DEBUG_DISPLAY,
]);
