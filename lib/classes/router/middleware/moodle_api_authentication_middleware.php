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
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Middleware to validate session keys for cookie-authenticated API writes.
 *
 * @package    core
 * @copyright  Andrew Nicols <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class moodle_api_authentication_middleware implements MiddlewareInterface {
    #[\Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface {
        global $CFG;

        $moodleroute = $request->getAttribute(route::class);
        $sessionauthenticated = $moodleroute?->cookies && isloggedin();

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
