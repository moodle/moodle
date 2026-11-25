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

use core\exception\access_denied_exception;
use core\router\route;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Middleware to check Moodle authentication.
 *
 * @package    core
 * @copyright  Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moodle_api_authentication_middleware extends moodle_authentication_middleware {
    #[\Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface {
        global $CFG;

        // Get the Moodle Route from the request. We need this to determine if login is required for this page.
        $moodleroute = $request->getAttribute(route::class);

        // Currently only Cookie authentication is supported.
        $sessionauthenticated = $moodleroute?->cookies && isloggedin();
        $requirements = $moodleroute?->get_require_login();
        if ($requirements) {
            if ($requirements) {
                $courseattributename = $requirements->get_course_attribute_name();
                $courseorid = $courseattributename ? $request->getAttribute($courseattributename, null) : null;

                if ($requirements->should_require_course_login()) {
                    require_course_login(
                        $courseorid,
                        $requirements->should_autologin_guest(),
                    );
                } else if ($requirements->should_require_login()) {
                    require_login(
                        $courseorid,
                        $requirements->should_autologin_guest(),
                    );
                }
            }
        }

        if (
            $moodleroute
            && $moodleroute->cookies
            && (
                $sessionauthenticated
                || !empty($request->getCookieParams()['MoodleSession' . ($CFG->sessioncookie ?? '')])
            )
            && in_array(strtoupper($request->getMethod()), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
        ) {
            $sesskey = sesskey();
            $submittedkey = $request->getHeaderLine('X-Moodle-Sesskey');
            if (!$sesskey || $submittedkey === '' || !hash_equals($sesskey, $submittedkey)) {
                throw new access_denied_exception('invalidsesskey');
            }
        }

        return $handler->handle($request);
    }
}
