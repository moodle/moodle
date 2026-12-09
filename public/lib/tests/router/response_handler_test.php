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
use core\exception\access_denied_exception;
use core\exception\invalid_parameter_exception;
use core\exception\required_capability_exception;
use core\router\schema\response\payload_response;
use core\router\schema\response\view_response;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ServerRequest;
use Psr\Http\Message\ResponseInterface;

/**
 * Tests for \core\router\response_handler.
 *
 * @package    core
 * @category   test
 * @copyright  2024 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\core\router\response_handler::class)]
final class response_handler_test extends \advanced_testcase {
    public function test_standardise_response_from_response(): void {
        $response = new Response();

        $handler = di::get(response_handler::class);

        $result = $handler->standardise_response($response);
        $this->assertSame($response, $result);
    }

    public function test_standardise_response_from_payload_response(): void {
        $request = new ServerRequest('GET', 'http://example.com');
        $payload = new payload_response(['key' => 'value'], $request);

        $handler = di::get(response_handler::class);

        $result = $handler->standardise_response($payload);
        $this->assertInstanceOf(ResponseInterface::class, $result);

        // The body should be json and contain the same data.
        $value = json_decode($result->getBody());
        $this->assertSame(
            ['key' => 'value'],
            (array) $value,
        );

        // The content type should be application/json.
        $this->assertStringContainsString('application/json', $result->getHeaderLine('Content-Type'));

        // The status code should be 200.
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function test_standardise_response_from_payload_response_and_response(): void {
        $request = new ServerRequest('GET', 'http://example.com');
        $response = new Response();

        // Add some test headers.
        $response = $response->withAddedHeader('Content-Type', 'text/plain')
            ->withAddedHeader('X-Example', 'example-value');

        $payload = new payload_response(['key' => 'value'], $request, $response);

        $handler = di::get(response_handler::class);

        $result = $handler->standardise_response($payload);
        $this->assertInstanceOf(ResponseInterface::class, $result);

        // The body should be json and contain the same data.
        $value = json_decode($result->getBody());
        $this->assertSame(
            ['key' => 'value'],
            (array) $value,
        );

        // The content type should be application/json and the text/plain header should have been replaced.
        $this->assertStringContainsString('application/json', $result->getHeaderLine('Content-Type'));

        // The status code should be 200.
        $this->assertEquals(200, $result->getStatusCode());

        // The X-Example header should be present.
        $this->assertEquals('example-value', $result->getHeaderLine('X-Example'));
    }

    public function test_standardise_response_from_view_response(): void {
        global $OUTPUT;

        $request = new ServerRequest('GET', 'http://example.com');

        // Add some test headers.
        $initialresponse = new Response();
        $initialresponse = $initialresponse->withAddedHeader('Content-Type', 'application/json')
            ->withAddedHeader('X-Example', 'example-value');

        $response = new view_response(
            template: 'core/welcome',
            parameters: [
                'welcomemessage' => 'Hello, everybody!',
            ],
            request: $request,
            response: $initialresponse,
        );

        $handler = di::get(response_handler::class);

        $result = $handler->standardise_response($response);
        $this->assertInstanceOf(ResponseInterface::class, $result);

        // The content type should be application/json and the text/plain header should have been replaced.
        $this->assertStringContainsString('text/html', $result->getHeaderLine('Content-Type'));

        // The status code should be 200.
        $this->assertEquals(200, $result->getStatusCode());

        // The X-Example header should be present.
        $this->assertEquals('example-value', $result->getHeaderLine('X-Example'));

        $body = (string) $result->getBody();
        $this->assertStringContainsString('Hello, everybody!', $body);
        $this->assertEquals(
            $OUTPUT->render_from_template('core/welcome', ['welcomemessage' => 'Hello, everybody!']),
            $body,
        );
    }

    /**
     * Test that the response handler can get a response from an exception.
     */
    public function test_get_response_from_exception(): void {
        $request = new ServerRequest('GET', 'http://example.com');
        $exception = new \Exception('Test exception');

        $handler = di::get(response_handler::class);

        $result = $handler->get_response_from_exception($request, $exception);
        $this->assertInstanceOf(ResponseInterface::class, $result);

        // The body should be json and contain the exception message, per the RFC-9457 format.
        $value = json_decode($result->getBody(), true);
        $this->assertArrayHasKey('detail', (array) $value);
        $this->assertArrayHasKey('title', (array) $value);
        $this->assertArrayHasKey('status', (array) $value);

        $this->assertEquals(
            'Test exception',
            $value['detail'],
        );

        // The content type should be application/json.
        $this->assertStringContainsString('application/problem+json', $result->getHeaderLine('Content-Type'));

        // The status code should be 500.
        $this->assertEquals(500, $result->getStatusCode());
    }

    /**
     * Test that the response handler can get a response from an exception.
     */
    public function test_get_response_from_response_aware_exception(): void {
        $request = new ServerRequest('GET', 'http://example.com');

        $exception = new access_denied_exception('Test exception');
        $handler = di::get(response_handler::class);

        $result = $handler->get_response_from_exception($request, $exception);
        $this->assertInstanceOf(ResponseInterface::class, $result);

        // The body should be json and contain the exception message, per the RFC-9457 format.
        $value = json_decode($result->getBody(), true);
        $this->assertArrayHasKey('detail', (array) $value);
        $this->assertArrayHasKey('title', (array) $value);
        $this->assertArrayHasKey('status', (array) $value);

        // The content type should be application/json.
        $this->assertStringContainsString('application/problem+json', $result->getHeaderLine('Content-Type'));

        // The status code should be 500.
        $this->assertEquals(403, $result->getStatusCode());
    }

    /**
     * A failed capability check is mapped to problem details with a 403 status.
     */
    public function test_get_response_from_required_capability_exception(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());

        try {
            require_capability('moodle/site:config', \core\context\system::instance());
            $this->fail('The capability check should have failed');
        } catch (required_capability_exception $exception) {
            $request = new ServerRequest('GET', 'http://example.com/api/items');
            $result = di::get(response_handler::class)->get_response_from_exception($request, $exception);
        }

        $payload = json_decode((string) $result->getBody(), true);
        $this->assertSame(403, $result->getStatusCode());
        $this->assertSame(403, $payload['status']);
        $this->assertSame('nopermissions', $payload['errorcode']);
    }

    /**
     * Invalid parameter exceptions are mapped to problem details with a 400 status.
     */
    public function test_get_response_from_invalid_parameter_exception(): void {
        $request = new ServerRequest('GET', 'http://example.com/api/items?invalid=value');
        $exception = new invalid_parameter_exception('Invalid value');

        $result = di::get(response_handler::class)->get_response_from_exception($request, $exception);
        $payload = json_decode((string) $result->getBody(), true);

        $this->assertSame(400, $result->getStatusCode());
        $this->assertSame('application/problem+json', $result->getHeaderLine('Content-Type'));
        $this->assertSame(400, $payload['status']);
        $this->assertSame('Bad Request', $payload['title']);
        $this->assertSame('/api/items', $payload['instance']);
        $this->assertSame('invalidparameter', $payload['errorcode']);
    }
}
