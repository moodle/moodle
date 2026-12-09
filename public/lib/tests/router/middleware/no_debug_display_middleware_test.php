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

namespace core\router\middleware;

use core\debug;
use core\di;
use core\tests\router\route_testcase;
use GuzzleHttp\Psr7\ServerRequest;

/**
 * Tests for the no debug display middleware.
 *
 * @package    core
 * @category   test
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(no_debug_display_middleware::class)]
final class no_debug_display_middleware_test extends route_testcase {
    /**
     * Only marked routes suppress debugging, without clearing an existing veto.
     *
     * @param bool $marked Whether the route is marked for suppression
     * @param bool $initial Whether debugging is initially permitted
     * @param bool $expected Whether debugging is permitted in the route
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('debug_display_provider')]
    public function test_debugging_not_displayed_in_route(bool $marked, bool $initial, bool $expected): void {
        debug::set_display_debugging($initial);
        $app = $this->get_simple_app();
        $app->add(di::get(no_debug_display_middleware::class));
        $app->addRoutingMiddleware();

        $displayed = null;
        $route = $app->map(['GET'], '/test', function ($request, $response) use (&$displayed) {
            $displayed = debug::should_display_debugging();
            return $response;
        });
        if ($marked) {
            $route->setArgument(no_debug_display_middleware::class, '1');
        }

        $app->handle(new ServerRequest('GET', '/test'));
        $this->assertSame($expected, $displayed);
    }

    /**
     * Routes with and without a debug-display veto.
     *
     * @return array
     */
    public static function debug_display_provider(): array {
        return [
            'Marked route' => [true, true, false],
            'Unmarked route' => [false, true, true],
            'Existing veto' => [false, false, false],
        ];
    }
}
