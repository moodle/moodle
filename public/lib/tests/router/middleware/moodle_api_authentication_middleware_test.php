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

use core\di;
use core\router\route;
use core\tests\router\route_testcase;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ServerRequest;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Tests for the Moodle API Authentication middleware.
 *
 * @package    core
 * @category   test
 * @copyright  Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(moodle_api_authentication_middleware::class)]
final class moodle_api_authentication_middleware_test extends route_testcase {
    public function test_require_login_without_course(): void {
        $app = $this->get_simple_app();
        $app->add(di::get(moodle_api_authentication_middleware::class));
        $app->addRoutingMiddleware();

        $app->map(['GET'], '/test', function ($request, $response) {
            return $response;
        });

        $parentroute = new \core\router\route(
            requirelogin: new \core\router\require_login(
                requirelogin: true,
                autologinguest: false,
            ),
        );
        $route = (new \core\router\route())->set_parent($parentroute);

        $request = (new ServerRequest('GET', '/test'))
            ->withAttribute(\core\router\route::class, $route);

        // We expect a redirect to be returned as the user is not logged in and autologin guest is disabled.
        // This will be updated in the future to check for a 401 response once `require_login` and `require_course_login`
        // are rewritten.
        $this->expectException(\core\exception\moodle_exception::class);

        // Handle the request.
        $returns = $app->handle($request);
    }

    /**
     * Verify the session key is required only for session-backed writes.
     *
     * @param string $method HTTP method
     * @param string $context Authentication context
     * @param string $key Submitted key
     * @param bool $allowed Whether the request should be allowed
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('sesskey_provider')]
    public function test_sesskey(string $method, string $context, string $key, bool $allowed): void {
        global $CFG;

        $this->resetAfterTest();
        $this->setUser();
        if ($context === 'user') {
            $this->setUser($this->getDataGenerator()->create_user());
        } else if ($context === 'guest') {
            $this->setGuestUser();
        }

        $request = (new ServerRequest($method, '/test'))
            ->withAttribute(route::class, new route(cookies: $context !== 'disabled'));
        if ($context === 'cookie') {
            $CFG->sessioncookie = '_test';
            $request = $request->withCookieParams(['MoodleSession_test' => 'session-id']);
        }
        if ($key === 'valid') {
            $request = $request->withHeader('X-Moodle-Sesskey', sesskey());
        } else if ($key === 'invalid') {
            $request = $request->withHeader('X-Moodle-Sesskey', 'invalid');
        } else if ($key === 'query') {
            $request = $request->withQueryParams(['sesskey' => sesskey()]);
        }

        $handler = new class implements RequestHandlerInterface {
            /** @var bool Whether the handler was called. */
            public bool $called = false;

            #[\Override]
            public function handle(ServerRequestInterface $request): ResponseInterface {
                $this->called = true;
                return new Response(200);
            }
        };
        try {
            $response = di::get(moodle_api_authentication_middleware::class)->process($request, $handler);
            $this->assertTrue($allowed, 'Request should have been rejected');
            $this->assertSame(200, $response->getStatusCode());
            $this->assertTrue($handler->called);
        } catch (\core\exception\access_denied_exception $exception) {
            $this->assertFalse($allowed, 'Request should have been allowed');
            $this->assertFalse($handler->called);
        }
    }

    /**
     * Cases covering writes, safe methods and session contexts.
     *
     * @return \Generator
     */
    public static function sesskey_provider(): \Generator {
        foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
            yield "{$method} anonymous" => [$method, 'anonymous', 'missing', true];
            yield "{$method} valid" => [$method, 'user', 'valid', true];
            yield "{$method} invalid" => [$method, 'user', 'invalid', false];
            yield "{$method} missing" => [$method, 'user', 'missing', false];
            yield "{$method} query" => [$method, 'user', 'query', false];
        }
        foreach (['GET', 'HEAD', 'OPTIONS'] as $method) {
            yield "{$method} safe" => [$method, 'user', 'missing', true];
        }
        yield 'anonymous cookie' => ['POST', 'cookie', 'missing', false];
        yield 'anonymous cookie with key' => ['POST', 'cookie', 'valid', true];
        yield 'guest' => ['POST', 'guest', 'missing', false];
        yield 'cookies disabled' => ['POST', 'disabled', 'missing', true];
    }
}
