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

namespace core\router;

use core\di;
use core\tests\route_testcase;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Tests for the Bulk Request processor.
 *
 * @package    core
 * @category   test
 * @copyright  2024 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\core\router\bulk_route::class)]
final class bulk_route_test extends route_testcase {
    /**
     * Ensure that non-POST requests are rejected.
     *
     * @param string $method
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalid_bulk_http_methods_provider')]
    public function test_non_post_requests(
        string $method,
    ): void {
        self::mock_route_loader();

        $response = $this->process_request(
            $method,
            path: '',
            prefix: route_loader_interface::ROUTE_BATCH_API,
        );

        $this->assert_valid_response(
            $response,
            405, // Method Not Allowed.
        );
    }

    /**
     * Data provider containing request methods not supported by the bulk handler.
     *
     * @return \Generator
     */
    public static function invalid_bulk_http_methods_provider(): \Generator {
        yield 'GET' => ['GET'];
        yield 'PUT' => ['PUT'];
        yield 'PATCH' => ['PATCH'];
        yield 'DELETE' => ['DELETE'];
        yield 'HEAD' => ['HEAD'];
    }

    /**
     * Ensure that requests with a non-multipart/mixed content type are rejected.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalid_bulk_http_content_types_provider')]
    public function test_json_content_type($contenttype): void {
        self::mock_route_loader();

        $response = $this->process_request(
            'POST',
            path: '',
            prefix: route_loader_interface::ROUTE_BATCH_API,
            headers: [
                'Content-Type' => $contenttype,
            ],
        );

        $this->assert_valid_response(
            $response,
            415, // Method Not Allowed.
        );
    }

    /**
     * Ensure that prologue and epilogue have no impact in a batch response.
     */
    public function test_prologue_epilogue_ignored(): void {
        // We need some valid requests to test the prologue.
        $this->add_class_routes_to_route_loader(\core\route\api\templates::class);
        $app = $this->get_app();

        $request = $this->create_request(
            'POST',
            '',
            headers: [
                'Content-Type' => 'multipart/mixed; boundary=boundary',
            ],
            prefix: route_loader_interface::ROUTE_BATCH_API,
        );

        // Add a prologue.
        $request->getBody()->write("Some example junk content in the prologue.\r\n");

        $this->add_request_to_bulk_body(
            $this->create_request(
                'GET',
                '/templates/boost/core/modal',
                prefix: route_loader_interface::ROUTE_GROUP_API,
            ),
            'boundary',
            $request->getBody(),
            1,
        );

        $this->add_request_to_bulk_body(
            $this->create_request(
                'GET',
                '/templates/boost/core/loginform',
                prefix: route_loader_interface::ROUTE_GROUP_API,
            ),
            'boundary',
            $request->getBody(),
            2,
        );

        $this->add_request_to_bulk_body(
            $this->create_request(
                'GET',
                '/templates/boost/core/notfound',
                prefix: route_loader_interface::ROUTE_GROUP_API,
            ),
            'boundary',
            $request->getBody(),
            3,
        );

        $request->getBody()->write("--boundary--\r\n\r\n");

        // Add an epilogue.
        $request->getBody()->write("Some example junk content in the epilogue.\r\n");

        // Handle the request.
        $response = $app->handle($request);

        $this->assert_valid_response($response);

        // Find the boundary from the Response content-type.
        $boundary = bulk_route::get_boundary_from_contenttype($response->getHeaderLine('Content-Type'));
        $response->getBody()->rewind();

        $body = $response->getBody()->getContents();

        // The response should start and end with the boundary.
        $this->assertStringStartsWith("--{$boundary}\r\n", $body);
        $this->assertStringEndsWith("--{$boundary}--", $body);

        // Strip them off.
        $body = trim(substr($body, strlen("--{$boundary}\r\n"), -strlen("--{$boundary}--")));

        $parts = explode("--{$boundary}\r\n", $body);

        // There should only be three parts.
        $this->assertCount(3, $parts);

        // Both of them should return a 200 response.
        $responsea = self::get_response_from_part($parts[0]);
        $this->assertEquals(200, $responsea->getStatusCode());
        $this->assertJson($responsea->getBody());

        $responseb = self::get_response_from_part($parts[1]);
        $this->assertEquals(200, $responseb->getStatusCode());
        $this->assertJson($responsea->getBody());

        $responsec = self::get_response_from_part($parts[2]);
        $this->assertEquals(404, $responsec->getStatusCode());
    }

    /**
     * Each cookie-authenticated write in a batch must provide its own session key.
     */
    public function test_batch_cookie_writes_require_sesskey(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->add_class_routes_to_route_loader(\core_user\route\api\preferences::class);
        set_user_preference('filemanager_recentviewmode', 1);
        $key = sesskey();
        $app = $this->get_app();

        $request = $this->create_request(
            'POST',
            '',
            headers: [
                'Content-Type' => 'multipart/mixed; boundary=boundary',
                'X-Moodle-Sesskey' => $key,
            ],
            prefix: route_loader_interface::ROUTE_BATCH_API,
        );
        $path = $this->get_basepath() . route_loader_interface::ROUTE_GROUP_API
            . '/current/preferences/filemanager_recentviewmode';
        foreach ([null, $key] as $index => $submittedkey) {
            $request->getBody()->write("--boundary\r\nContent-Type: application/http\r\n\r\n");
            $request->getBody()->write("POST {$path}\r\nContent-Type: application/json\r\nContent-ID: {$index}\r\n");
            if ($submittedkey !== null) {
                $request->getBody()->write("X-Moodle-Sesskey: {$submittedkey}\r\n");
            }
            $request->getBody()->write("\r\n" . json_encode(['value' => 2]) . "\r\n");
        }
        $request->getBody()->write("--boundary--\r\n");

        $response = $app->handle($request);
        $this->assert_valid_response($response);
        $boundary = bulk_route::get_boundary_from_contenttype($response->getHeaderLine('Content-Type'));
        $parts = explode("--{$boundary}\r\n", (string) $response->getBody());
        $this->assertEquals(403, self::get_response_from_part($parts[1])->getStatusCode());
        $this->assertEquals(200, self::get_response_from_part($parts[2])->getStatusCode());
        $this->assertEquals(2, get_user_preferences('filemanager_recentviewmode'));
    }

    /**
     * Batch subrequests use the outer request's cookie context.
     *
     * @param bool $outercookie Whether the outer request carries a session cookie
     * @param bool $validkey Whether the subrequest carries a valid session key
     * @param int $expectedstatus The expected subresponse status
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('batch_anonymous_cookie_provider')]
    public function test_batch_anonymous_cookie_context(bool $outercookie, bool $validkey, int $expectedstatus): void {
        global $CFG;

        $this->resetAfterTest();
        $this->setUser();
        $CFG->sessioncookie = '_test';
        self::load_fixture('core', 'router/route_on_method_only.php');
        $this->add_route_to_route_loader(
            \core\fixtures\route_on_method_only::class,
            'anonymous_write',
            route_loader_interface::ROUTE_GROUP_API,
        );
        $app = $this->get_app();
        $request = $this->create_request(
            'POST',
            '',
            headers: ['Content-Type' => 'multipart/mixed; boundary=boundary'],
            cookies: $outercookie ? ['MoodleSession' . ($CFG->sessioncookie ?? '') => 'session-id'] : [],
            prefix: route_loader_interface::ROUTE_BATCH_API,
        );
        $path = $this->get_basepath() . route_loader_interface::ROUTE_GROUP_API . '/anonymous-write';
        $request->getBody()->write("--boundary\r\nContent-Type: application/http\r\n\r\n");
        $request->getBody()->write("POST {$path}\r\nContent-ID: 1\r\nCookie: MoodleSession=spoofed\r\n");
        if ($validkey) {
            $request->getBody()->write('X-Moodle-Sesskey: ' . sesskey() . "\r\n");
        }
        $request->getBody()->write("\r\n--boundary--\r\n");

        $response = $app->handle($request);
        $this->assert_valid_response($response);
        $boundary = bulk_route::get_boundary_from_contenttype($response->getHeaderLine('Content-Type'));
        $parts = explode("--{$boundary}\r\n", (string) $response->getBody());
        $this->assertEquals($expectedstatus, self::get_response_from_part($parts[1])->getStatusCode());
    }

    /**
     * Cases for anonymous batch requests with and without a session cookie.
     *
     * @return \Generator
     */
    public static function batch_anonymous_cookie_provider(): \Generator {
        yield 'no cookie' => [false, false, 200];
        yield 'cookie without key' => [true, false, 403];
        yield 'cookie with key' => [true, true, 200];
    }

    /**
     * Ensure that a missing boundary leads to a 400 response per the spec.
     */
    public function test_boundary_missing(): void {
        // We need some valid requests to test the prologue.
        $this->add_class_routes_to_route_loader(\core\route\api\templates::class);
        $app = $this->get_app();

        // Generate a bulk request with a single request.
        $request = $this->create_request(
            'POST',
            '',
            headers: [
                'Content-Type' => 'multipart/mixed;',
            ],
            prefix: route_loader_interface::ROUTE_BATCH_API,
        );

        $this->add_request_to_bulk_body(
            $this->create_request(
                'GET',
                '/templates/boost/core/modal',
                prefix: route_loader_interface::ROUTE_GROUP_API,
            ),
            'boundary',
            $request->getBody(),
            1,
        );
        $request->getBody()->write("--boundary--\r\n\r\n");

        // Handle the request.
        $response = $app->handle($request);

        $this->assert_valid_response($response, 400);
    }

    /**
     * Ensure a batch cannot mix explicit authentication contexts.
     *
     * @param array $firstheaders
     * @param array $secondheaders
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('mixed_authentication_context_provider')]
    public function test_mixed_authentication_contexts_are_rejected(
        array $firstheaders,
        array $secondheaders,
    ): void {
        self::mock_route_loader();
        $app = $this->get_app();

        $request = $this->create_request(
            'POST',
            '',
            headers: [
                'Content-Type' => 'multipart/mixed; boundary=boundary',
            ],
            prefix: route_loader_interface::ROUTE_BATCH_API,
        );

        foreach ([$firstheaders, $secondheaders] as $index => $headers) {
            $this->add_request_to_bulk_body(
                $this->create_request(
                    'GET',
                    '/templates/boost/core/modal',
                    headers: $headers,
                    prefix: route_loader_interface::ROUTE_GROUP_API,
                ),
                'boundary',
                $request->getBody(),
                $index + 1,
            );
        }
        $request->getBody()->write("--boundary--\r\n\r\n");

        $response = $app->handle($request);

        $this->assert_valid_response($response, 400);
    }

    /**
     * Data provider for mixed authentication context cases.
     *
     * @return \Generator
     */
    public static function mixed_authentication_context_provider(): \Generator {
        yield 'authenticated and cookie-authenticated' => [
            ['Authorization' => 'Bearer token-one'],
            [],
        ];
        yield 'different bearer credentials' => [
            ['Authorization' => 'Bearer token-one'],
            ['Authorization' => 'Bearer token-two'],
        ];
    }

    /**
     * Ensure that a boundary can be extracted from a content type.
     *
     * @param string $contenttype
     * @param string $boundary
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('boundary_from_contenttype_provider')]
    public function test_get_boundary_from_contenttype(
        string $contenttype,
        ?string $boundary,
    ): void {
        $this->assertEquals($boundary, bulk_route::get_boundary_from_contenttype($contenttype));
    }

    /**
     * Data provider for testing boundary extraction.
     *
     * @return \Generator
     */
    public static function boundary_from_contenttype_provider(): \Generator {
        yield 'Single string' => [
            'multipart/mixed; boundary=boundary',
            'boundary',
        ];
        yield 'GUID-4 style' => [
            'multipart/mixed; boundary=6f6e21d4-6323-47f0-a4f0-ca0e46ea05be',
            '6f6e21d4-6323-47f0-a4f0-ca0e46ea05be',
        ];
        yield 'Missing boundary' => [
            'multipart/mixed; boundary=',
            null,
        ];
        yield 'Wrong mimetype' => [
            'multipart/other; boundary=6f6e21d4-6323-47f0-a4f0-ca0e46ea05be',
            null,
        ];
    }

    /**
     * Data provider containing content types not supported by the bulk handler.
     *
     * @return \Generator
     */
    public static function invalid_bulk_http_content_types_provider(): \Generator {
        yield 'application/json' => ['application/json'];
        yield 'application/http' => ['application/http'];
        yield 'application/x-www-form-urlencoded' => ['application/x-www-form-urlencoded'];
    }

    /**
     * Mock the route loader for the bulk route.
     *
     * Note: This could be in the route_testcase, but all other API routes
     * should use the existing mock loaders and not this one.
     */
    protected static function mock_route_loader(): void {
        $routeloader = di::get(\core\tests\router\mocking_route_loader::class);
        di::set(route_loader_interface::class, $routeloader);
    }

    /**
     * Add a ServerRequestInterface to the body of a bulk request.
     *
     * @param ServerRequestInterface $request The request to add.
     * @param string $boundary The boundary of the request.
     * @param StreamInterface $body The body of the bulk request
     * @param int $contentid The content id of the request.
     */
    protected function add_request_to_bulk_body(
        ServerRequestInterface $request,
        string $boundary,
        StreamInterface $body,
        int $contentid,
    ): void {
        $body->write("--{$boundary}\r\n");
        $body->write("Content-Type: application/http\r\n");
        $body->write("\r\n");
        $body->write($request->getMethod() . " " . $request->getUri() . "\r\n");
        foreach ($request->getHeaders() as $name => $values) {
            $body->write("{$name}: " . implode(", ", $values) . "\r\n");
        }
        $body->write("Content-ID: {$contentid}\r\n");

        $body->write((string) $request->getBody());
        $body->write("\r\n\r\n");
    }

    /**
     * Get a Response from a part of a multipart/mixed request.
     *
     * @param string $responsepart
     * @return Response
     */
    public static function get_response_from_part(string $responsepart): Response {
        // Each part is split into:
        // - Headers to describe the request
        // - Two new-lines.
        // - The request headeer.
        // - Two new-lines.
        // - The request body.
        $parts = explode("\r\n\r\n", $responsepart);

        // The multipart header should contain:
        // A Content-Type with value 'application/header'.
        // An optional Content-ID.
        if (count($parts) === 2) {
            [
                $partheader,
                $requestheader,
            ] = $parts;
            $body = null;
        } else if (count($parts) > 2) {
            [
                $partheader,
                $requestheader,
                $body,
            ] = $parts;
        } else {
            throw new \InvalidArgumentException("Invalid request");
        }

        $requestheaders = explode("\r\n", $requestheader);
        [$protocolversion, $code, $reason] = self::get_protocol_and_response_code(array_shift($requestheaders));

        $parsedheaders = [];
        foreach ($requestheaders as $header) {
            [$name, $value] = explode(':', $header, 2);
            $parsedheaders[$name] = $value;
        }

        return new Response(
            $code,
            $parsedheaders,
            $body,
            $protocolversion,
            $reason,
        );
    }

    /**
     * Get the protocol version and response code from a response header.
     *
     * @param string $methodandpath
     * @return string[]
     */
    protected static function get_protocol_and_response_code(string $protocolandresponse): array {
        $protocolandresponse = array_map('trim', explode(' ', $protocolandresponse));
        $protocolversion = array_shift($protocolandresponse);
        $code = array_shift($protocolandresponse);
        if (count($protocolandresponse)) {
            $reason = array_shift($protocolandresponse);
        } else {
            $reason = null;
        }

        $protocolversion = str_replace('HTTP/', '', $protocolversion);

        return [$protocolversion, $code, $reason];
    }
}
