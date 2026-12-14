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

namespace core_user\route\api;

use core\tests\router\route_testcase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the user collection API handler.
 *
 * @package    core_user
 * @category   test
 * @copyright  Andrew Lyons <andrew@nicols.co.uk>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(users::class)]
#[CoversClass(\core_user\local\visible_user_finder::class)]
#[CoversClass(\core_user\local\user_representation::class)]
#[CoversClass(\core_user\route\responses\user_collection_response::class)]
#[CoversClass(\core_user\route\responses\user_response::class)]
final class users_test extends route_testcase {
    public function test_user_response_documents_etag(): void {
        $spec = new \core\router\schema\specification();
        $response = new \core_user\route\responses\user_response();
        $header = new \core\router\schema\objects\etag();
        $description = $response->get_openapi_description($spec);

        $this->assertSame($header->get_reference(), $description->headers['ETag']->{'$ref'});
        $this->assertTrue($spec->is_reference_defined($header->get_reference()));
    }

    public function test_user_picture_without_page_context(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        $user = $this->getDataGenerator()->create_user();
        $this->setAdminUser();

        foreach (['/users', "/users/{$user->id}"] as $path) {
            $PAGE = new class extends \moodle_page {
                protected function magic_get_context() {
                    // CLI normally masks the missing context which produces a diagnostic in web requests.
                    if ($this->_context === null) {
                        throw new \core\exception\coding_exception('$PAGE->context was not set.');
                    }
                    return parent::magic_get_context();
                }
            };
            $response = $this->process_api_request('GET', $path);
            $this->assert_valid_response($response);
            $this->assertDebuggingNotCalled();
        }
    }

    public function test_required_scopes(): void {
        $this->assert_route_required_scopes(
            [['core_user:user:read:self'], ['core_user:user:read']],
            [users::class, 'list_users'],
        );
    }

    public function test_sortable_fields_match_query(): void {
        $route = \core\router\route::from_reflection(
            new \ReflectionClass(users::class),
            new \ReflectionMethod(users::class, 'list_users'),
        );

        $this->assertEquals(
            array_keys(\core_user\local\visible_user_finder::SORT_COLUMNS),
            $route->collection->sortable,
        );

        $schema = $route->get_query_parameters()['sort']->get_openapi_description(new \core\router\schema\specification());
        $this->assertStringContainsString('Sortable fields: firstName, lastName.', $schema->description);
        $this->assertSame('^-?(firstName|lastName)(,-?(firstName|lastName))*$', $schema->schema->pattern);
    }

    public function test_list_requires_login(): void {
        $route = (new \ReflectionClass(users::class))
            ->getAttributes(\core\router\route::class)[0]->newInstance();

        $this->assertTrue($route->requirelogin->should_require_login());
    }

    /**
     * The class-level login requirement applies to every endpoint in the class.
     *
     * @param string $path
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('login_required_path_provider')]
    public function test_endpoints_require_login(string $path, int $unauthenticatedstatus): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        $this->setUser();

        $response = $this->process_api_request('GET', $path);
        $this->assertNotSame($unauthenticatedstatus, $response->getStatusCode());
    }

    /**
     * Data provider for endpoints which require a login.
     *
     * @return array
     */
    public static function login_required_path_provider(): array {
        return [
            'list users' => ['/users', 200],
            'get user' => ['/users/current', 404],
        ];
    }

    public function test_list_as_admin(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $user = $this->getDataGenerator()->create_user([
            'username' => 'alice',
            'firstname' => 'Alice',
            'lastname' => 'Anderson',
            'email' => 'alice@example.com',
        ]);
        $deleted = $this->getDataGenerator()->create_user(['deleted' => 1]);
        $this->setAdminUser();

        $response = $this->process_api_request('GET', '/users?pageSize=100');
        $this->assert_valid_response($response);
        $payload = $this->decode_response($response, true);

        $this->assertEquals(1, $payload['pagination']['page']);
        $this->assertEquals(100, $payload['pagination']['pageSize']);

        $ids = array_column($payload['items'], 'id');
        $this->assertContains((int) $user->id, $ids);
        $this->assertNotContains((int) $deleted->id, $ids);
        $this->assertNotContains((int) guest_user()->id, $ids);
        $this->assertNull($payload['pagination']['totalItems']);
        $this->assertFalse($payload['pagination']['hasMore']);

        $item = $payload['items'][array_search((int) $user->id, $ids)];
        $this->assertEquals('alice', $item['username']);
        $this->assertFalse($item['deleted']);
        $this->assertEquals('Alice Anderson', $item['fullName']);
        $this->assertEquals('Alice', $item['firstName']);
        $this->assertEquals('alice@example.com', $item['email']);
        $this->assertNotEmpty($item['profileImageUrl']);
        $this->assertArrayNotHasKey('firstAccess', $item);
        $this->assertArrayNotHasKey('lastAccess', $item);
    }

    public function test_get_deleted_user_returns_not_found(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        $deleted = $this->getDataGenerator()->create_user([
            'deleted' => 1,
            'idnumber' => 'deleted-user-idnumber',
            'username' => 'deleted-user',
        ]);
        $this->setAdminUser();

        $identifiers = [
            (string) $deleted->id,
            "idnumber:{$deleted->idnumber}",
            "username:{$deleted->username}",
        ];
        foreach ($identifiers as $identifier) {
            $response = $this->process_api_request('GET', "/users/{$identifier}");
            $this->assert_not_found_response($response);
        }
    }

    public function test_default_order_is_by_name_not_id(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $generator = $this->getDataGenerator();
        // Created in the opposite order to their names.
        $c = $generator->create_user(['firstname' => 'Cara', 'lastname' => 'Zzorder']);
        $b = $generator->create_user(['firstname' => 'Bea', 'lastname' => 'Zzorder']);
        $a = $generator->create_user(['firstname' => 'Ann', 'lastname' => 'Zzorder']);
        $this->setAdminUser();

        $response = $this->process_api_request('GET', '/users?search=Zzorder');
        $this->assert_valid_response($response);
        $this->assertEquals(
            [(int) $a->id, (int) $b->id, (int) $c->id],
            array_column($this->decode_response($response, true)['items'], 'id'),
        );

        $response = $this->process_api_request('GET', '/users?search=Zzorder&sort=-firstName');
        $this->assert_valid_response($response);
        $this->assertEquals(
            [(int) $c->id, (int) $b->id, (int) $a->id],
            array_column($this->decode_response($response, true)['items'], 'id'),
        );

        // The id is not offered as a sort field.
        $this->assertEquals(400, $this->process_api_request('GET', '/users?sort=id')->getStatusCode());
    }

    public function test_pagination_and_sort(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        foreach (['Cara', 'Anna', 'Bella', 'Dina'] as $name) {
            $this->getDataGenerator()->create_user(['firstname' => $name, 'lastname' => 'Zed']);
        }
        $this->setAdminUser();

        $response = $this->process_api_request('GET', '/users?search=Zed&sort=firstName&pageSize=3');
        $this->assert_valid_response($response);
        $payload = $this->decode_response($response, true);
        $this->assertNull($payload['pagination']['totalItems']);
        $this->assertTrue($payload['pagination']['hasMore']);
        $this->assertEquals(['Anna', 'Bella', 'Cara'], array_column($payload['items'], 'firstName'));

        $response = $this->process_api_request('GET', '/users?search=Zed&sort=-firstName&pageSize=3&page=2');
        $payload = $this->decode_response($response, true);
        $this->assertEquals(['Anna'], array_column($payload['items'], 'firstName'));
        $this->assertFalse($payload['pagination']['hasMore']);

        // Out of range pages are empty.
        $response = $this->process_api_request('GET', '/users?search=Zed&page=5');
        $this->assert_valid_response($response);
        $this->assertEmpty($this->decode_response($response, true)['items']);
    }

    public function test_invalid_pagination(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        $this->setAdminUser();

        foreach (['page=0', 'pageSize=101', 'sort=password', 'sort=email', 'sort=firstname', 'sort=lastname'] as $query) {
            $response = $this->process_api_request('GET', "/users?{$query}");
            $this->assertEquals(400, $response->getStatusCode(), $query);
        }
    }

    public function test_sort_by_public_name_fields(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        $generator = $this->getDataGenerator();
        $a = $generator->create_user(['firstname' => 'Anna', 'lastname' => 'ZzsortA']);
        $b = $generator->create_user(['firstname' => 'Bella', 'lastname' => 'ZzsortA']);
        $c = $generator->create_user(['firstname' => 'Cara', 'lastname' => 'ZzsortB']);
        $d = $generator->create_user(['firstname' => 'Anna', 'lastname' => 'ZzsortA']);
        $e = $generator->create_user(['firstname' => 'Anna', 'lastname' => 'ZzsortB']);
        $this->setAdminUser();

        $sorts = [
            'firstName' => [$a->id, $d->id, $e->id, $b->id, $c->id],
            '-firstName' => [$c->id, $b->id, $a->id, $d->id, $e->id],
            'lastName' => [$a->id, $d->id, $b->id, $e->id, $c->id],
            'lastName,-firstName' => [$b->id, $a->id, $d->id, $c->id, $e->id],
            '-lastName,firstName' => [$e->id, $c->id, $a->id, $d->id, $b->id],
        ];
        foreach ($sorts as $sort => $expected) {
            $response = $this->process_api_request('GET', "/users?search=Zzsort&sort={$sort}");
            $this->assert_valid_response($response);
            $this->assertEquals($expected, array_column($this->decode_response($response, true)['items'], 'id'));
        }
    }

    public function test_user_without_capability_only_sees_themselves(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $this->getDataGenerator()->create_user();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $this->assertFalse(has_capability('moodle/user:viewdetails', \context_system::instance()));

        $response = $this->process_api_request('GET', '/users');
        $this->assert_valid_response($response);
        $payload = $this->decode_response($response, true);

        $this->assertEquals([(int) $user->id], array_column($payload['items'], 'id'));
        $this->assertNull($payload['pagination']['totalItems']);
        $this->assertFalse($payload['pagination']['hasMore']);
    }

    public function test_user_sees_users_in_shared_courses_only(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $student = $generator->create_and_enrol($course, 'student');
        $secondcourse = $generator->create_course();
        $generator->enrol_user($teacher->id, $secondcourse->id, 'editingteacher');
        $secondstudent = $generator->create_and_enrol($secondcourse, 'student');
        $outsider = $generator->create_user();

        $this->setUser($teacher);
        // Teachers can view details of users within their courses, but not site-wide by default.
        $systemcontext = \context_system::instance();
        $this->assertFalse(has_capability('moodle/user:viewdetails', $systemcontext));

        $response = $this->process_api_request('GET', '/users');
        $this->assert_valid_response($response);
        $ids = array_column($this->decode_response($response, true)['items'], 'id');

        $this->assertContains((int) $teacher->id, $ids);
        $this->assertContains((int) $student->id, $ids);
        $this->assertContains((int) $secondstudent->id, $ids);
        $this->assertNotContains((int) $outsider->id, $ids);
    }

    public function test_visible_course_lookup_is_batched(): void {
        global $DB;

        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $firstcourse = $generator->create_course();
        $secondcourse = $generator->create_course();
        $teacher = $generator->create_user();
        $firststudent = $generator->create_user();
        $secondstudent = $generator->create_user();
        $outsider = $generator->create_user();
        $generator->enrol_user($teacher->id, $firstcourse->id, 'editingteacher');
        $generator->enrol_user($teacher->id, $secondcourse->id, 'editingteacher');
        $generator->enrol_user($firststudent->id, $firstcourse->id, 'student');
        $generator->enrol_user($secondstudent->id, $secondcourse->id, 'student');
        $this->setUser($teacher);

        $finder = \core\di::get(\core_user\local\visible_user_finder::class);
        $courses = $finder->get_courses_with_viewdetails();
        $before = $DB->perf_get_queries();
        $coursemap = $finder->get_first_matching_course_for_users(
            [$firststudent, $secondstudent, $outsider],
            $courses,
        );

        $this->assertSame(1, $DB->perf_get_queries() - $before);
        $this->assertSame((int) $firstcourse->id, (int) $coursemap[$firststudent->id]->id);
        $this->assertSame((int) $secondcourse->id, (int) $coursemap[$secondstudent->id]->id);
        $this->assertArrayNotHasKey($outsider->id, $coursemap);
    }

    public function test_get_user_required_scopes(): void {
        $this->assert_route_required_scopes(
            [['core_user:user:read:self'], ['core_user:user:read']],
            [users::class, 'get_user'],
        );
    }

    public function test_get_user(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $user = $this->getDataGenerator()->create_user(['username' => 'alice', 'idnumber' => 'ID1']);
        $this->setAdminUser();

        foreach (["/users/{$user->id}", '/users/username:alice', '/users/idnumber:ID1'] as $path) {
            $response = $this->process_api_request('GET', $path);
            $this->assert_valid_response($response);
            $payload = $this->decode_response($response, true);
            $this->assertEquals((int) $user->id, $payload['id'], $path);
            $this->assertEquals('alice', $payload['username']);
            $this->assertSame('ID1', $payload['idnumber']);
            $this->assertFalse($payload['deleted']);
            $this->assertNotEmpty($response->getHeaderLine('ETag'));
        }
    }

    public function test_get_user_timezone_is_an_iana_name(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        set_config('timezone', 'Europe/London');
        $this->setAdminUser();

        $expected = [
            'Australia/Perth' => 'Australia/Perth',
            // The server default.
            '99' => 'Europe/London',
            // A legacy numeric offset.
            '8.0' => 'Etc/GMT-8',
        ];
        $preferences = ['Australia/Perth' => 'Australia/Perth', '99' => null, '8.0' => 'Etc/GMT-8'];
        foreach ($expected as $stored => $name) {
            $user = $this->getDataGenerator()->create_user(['timezone' => (string) $stored]);
            $response = $this->process_api_request('GET', "/users/{$user->id}");
            $this->assert_valid_response($response);
            $payload = $this->decode_response($response, true);
            $this->assertSame($name, $payload['timeZone'], "Stored {$stored}");
            $this->assertSame($preferences[$stored], $payload['timeZonePreference'], "Stored {$stored}");
        }
    }

    public function test_get_user_name_fields_and_image_alt(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $user = $this->getDataGenerator()->create_user([
            'firstnamephonetic' => 'Ah-liss',
            'lastnamephonetic' => 'An-der-son',
            'middlename' => 'Maria',
            'alternatename' => 'Ally',
            'imagealt' => 'Alice smiling',
        ]);
        $this->setAdminUser();

        $payload = $this->decode_response($this->process_api_request('GET', "/users/{$user->id}"), true);
        $this->assertSame('Ah-liss', $payload['firstNamePhonetic']);
        $this->assertSame('An-der-son', $payload['lastNamePhonetic']);
        $this->assertSame('Maria', $payload['middleName']);
        $this->assertSame('Ally', $payload['alternateName']);
        $this->assertSame('Alice smiling', $payload['profileImageAlt']);
    }

    public function test_user_account_fields_visibility(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $student = $generator->create_and_enrol($course, 'student', [
            'lang' => 'en',
            'idnumber' => 'STUDENT1',
            'mailformat' => 0,
            'maildisplay' => 2,
        ]);

        foreach ([$student, get_admin()] as $viewer) {
            $this->setUser($viewer);
            foreach (["/users/{$student->id}", '/users?pageSize=100'] as $path) {
                $response = $this->process_api_request('GET', $path);
                $this->assert_valid_response($response);
                $payload = $this->decode_response($response, true);
                $item = isset($payload['items']) ? array_column($payload['items'], null, 'id')[$student->id] : $payload;
                $this->assertSame('en', $item['language']);
                $this->assertSame('gregorian', $item['calendarType']);
                $this->assertSame('STUDENT1', $item['idnumber']);
                $this->assertTrue($item['confirmed']);
                $this->assertSame($student->auth, $item['authenticationMethod']);
                $this->assertSame(0, $item['mailFormat']);
                $this->assertSame(2, $item['mailDisplay']);
            }
        }

        $this->setUser($teacher);
        $response = $this->process_api_request('GET', '/users');
        $this->assert_valid_response($response);
        $items = array_column($this->decode_response($response, true)['items'], null, 'id');
        $this->assertNull($items[$student->id]['language']);
        $this->assertNull($items[$student->id]['calendarType']);
        $this->assertNull($items[$student->id]['idnumber']);
        $this->assertNull($items[$student->id]['confirmed']);
        $this->assertNull($items[$student->id]['authenticationMethod']);
        $this->assertNull($items[$student->id]['mailFormat']);
        $this->assertNull($items[$student->id]['mailDisplay']);
        $response = $this->process_api_request('GET', "/users/{$student->id}");
        $this->assert_valid_response($response);
        $item = $this->decode_response($response, true);
        $this->assertNull($item['mailFormat']);
        $this->assertNull($item['mailDisplay']);

        $this->setAdminUser();
        $unconfirmed = $generator->create_user(['confirmed' => 0]);
        $response = $this->process_api_request('GET', "/users/{$unconfirmed->id}");
        $this->assert_valid_response($response);
        $this->assertFalse($this->decode_response($response, true)['confirmed']);
    }

    public function test_standard_profile_fields(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $user = $this->getDataGenerator()->create_user([
            'city' => 'Perth',
            'country' => 'AU',
            'institution' => 'Example University',
            'department' => 'Computing',
            'phone1' => '+61 8 1234 5678',
            'phone2' => '+61 400 123 456',
            'address' => '123 Example Street',
            'description' => '<p>A <strong>formatted</strong> profile.</p>',
            'descriptionformat' => FORMAT_HTML,
        ]);
        set_config('showuseridentity', 'phone1,phone2,institution,department');

        $expected = [
            'city' => 'Perth',
            'country' => 'AU',
            'institution' => 'Example University',
            'department' => 'Computing',
            'phone' => '+61 8 1234 5678',
            'mobilePhone' => '+61 400 123 456',
            'address' => '123 Example Street',
            'description' => '<p>A <strong>formatted</strong> profile.</p>',
            'descriptionFormat' => (int) FORMAT_HTML,
        ];
        foreach ([$user, get_admin()] as $viewer) {
            $this->setUser($viewer);
            foreach (["/users/{$user->id}", '/users?pageSize=100'] as $path) {
                $response = $this->process_api_request('GET', $path);
                $this->assert_valid_response($response);
                $payload = $this->decode_response($response, true);
                $item = isset($payload['items']) ? array_column($payload['items'], null, 'id')[$user->id] : $payload;
                foreach ($expected as $field => $value) {
                    if ($viewer->id === $user->id && in_array($field, ['phone', 'mobilePhone'])) {
                        // Self access alone does not grant access to phone identity fields in get_user_details().
                        $value = null;
                    }
                    $this->assertSame($value, $item[$field], "{$path}: {$field}");
                }
            }
        }
    }

    public function test_standard_profile_fields_course_visibility(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $student = $generator->create_and_enrol($course, 'student', [
            'city' => 'Perth',
            'country' => 'AU',
            'institution' => 'Example University',
            'department' => 'Computing',
            'phone1' => '12345678',
            'phone2' => '87654321',
            'description' => '<p>Private profile</p>',
            'descriptionformat' => FORMAT_HTML,
        ]);
        set_config('hiddenuserfields', 'city,country,description');
        set_config('showuseridentity', '');
        $roleid = $generator->create_role();
        $context = \core\context\course::instance($course->id);
        assign_capability('moodle/course:viewhiddenuserfields', CAP_PROHIBIT, $roleid, $context);
        assign_capability('moodle/user:viewalldetails', CAP_PROHIBIT, $roleid, $context);
        role_assign($roleid, $teacher->id, $context);
        $this->setUser($teacher);

        foreach (["/users/{$student->id}", '/users'] as $path) {
            $response = $this->process_api_request('GET', $path);
            $this->assert_valid_response($response);
            $payload = $this->decode_response($response, true);
            $item = isset($payload['items']) ? array_column($payload['items'], null, 'id')[$student->id] : $payload;
            $hiddenfields = [
                'city', 'country', 'institution', 'department', 'phone', 'mobilePhone', 'description', 'descriptionFormat',
            ];
            foreach ($hiddenfields as $field) {
                $this->assertArrayHasKey($field, $item);
                $this->assertNull($item[$field], "{$path}: {$field}");
            }
        }

        set_config('hiddenuserfields', '');
        set_config('showuseridentity', 'phone1,phone2,institution,department');
        assign_capability('moodle/site:viewuseridentity', CAP_ALLOW, $roleid, $context);
        $response = $this->process_api_request('GET', "/users/{$student->id}");
        $this->assert_valid_response($response);
        $payload = $this->decode_response($response, true);
        $this->assertSame('Perth', $payload['city']);
        $this->assertSame('AU', $payload['country']);
        $this->assertSame('Example University', $payload['institution']);
        $this->assertSame('Computing', $payload['department']);
        $this->assertSame('12345678', $payload['phone']);
        $this->assertSame('87654321', $payload['mobilePhone']);
        $this->assertSame('<p>Private profile</p>', $payload['description']);
        $this->assertSame((int) FORMAT_HTML, $payload['descriptionFormat']);
    }

    public function test_empty_standard_profile_fields(): void {
        global $DB;

        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $user = $this->getDataGenerator()->create_user([
            'city' => '',
            'country' => '',
            'institution' => '',
            'department' => '',
            'phone1' => '',
            'phone2' => '',
            'address' => '',
            'description' => '',
            'descriptionformat' => FORMAT_HTML,
        ]);
        $this->setUser($user);

        foreach (['/users/current', "/users/{$user->id}"] as $path) {
            $response = $this->process_api_request('GET', $path);
            $this->assert_valid_response($response);
            $payload = $this->decode_response($response, true);
            // The user-details helper omits these empty values.
            $emptyfields = ['city', 'country', 'institution', 'phone', 'mobilePhone', 'address'];
            foreach ($emptyfields as $field) {
                $this->assertArrayHasKey($field, $payload);
                $this->assertNull($payload[$field], "{$path}: {$field}");
            }
            $this->assertSame('', $payload['department']);
            $this->assertSame('', $payload['description']);
            $this->assertSame((int) FORMAT_HTML, $payload['descriptionFormat']);
        }

        $DB->set_field('user', 'description', null, ['id' => $user->id]);
        foreach (['/users/current', "/users/{$user->id}"] as $path) {
            $response = $this->process_api_request('GET', $path);
            $this->assert_valid_response($response);
            $payload = $this->decode_response($response, true);
            $this->assertNull($payload['description'], $path);
            $this->assertNull($payload['descriptionFormat'], $path);
        }
    }

    public function test_get_user_etag(): void {
        global $DB;

        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $user = $this->getDataGenerator()->create_user();
        $this->setAdminUser();

        $response = $this->process_api_request('GET', "/users/{$user->id}");
        $etag = $response->getHeaderLine('ETag');

        $response = $this->process_api_request('GET', "/users/{$user->id}", headers: ['If-None-Match' => $etag]);
        $this->assertEquals(304, $response->getStatusCode());

        $DB->set_field('user', 'city', 'Perth', ['id' => $user->id]);
        $response = $this->process_api_request('GET', "/users/{$user->id}", headers: ['If-None-Match' => $etag]);
        $this->assert_valid_response($response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertNotSame($etag, $response->getHeaderLine('ETag'));
        $this->assertSame('Perth', $this->decode_response($response, true)['city']);

        $response = $this->process_api_request('GET', "/users/{$user->id}", headers: ['If-None-Match' => '"other"']);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_get_user_not_visible(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);

        $other = $this->getDataGenerator()->create_user();
        $this->setUser($this->getDataGenerator()->create_user());

        $response = $this->process_api_request('GET', "/users/{$other->id}");
        $this->assertEquals(404, $response->getStatusCode());

        $response = $this->process_api_request('GET', '/users/current');
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_get_user_unknown(): void {
        $this->resetAfterTest();
        $this->add_class_routes_to_route_loader(users::class);
        $this->setAdminUser();

        $response = $this->process_api_request('GET', '/users/99999999');
        $this->assertEquals(404, $response->getStatusCode());
    }

    public function test_create_required_scopes(): void {
        $this->assert_route_required_scopes([['core_user:user:create']], [users::class, 'create_user']);
    }

    /**
     * Send a request to create a user.
     *
     * @param array|string $body The request, or a raw body
     * @return \Psr\Http\Message\ResponseInterface
     */
    private function post_user(array|string $body): \Psr\Http\Message\ResponseInterface {
        $this->add_class_routes_to_route_loader(users::class);

        return $this->process_api_request(
            'POST',
            '/users',
            body: \GuzzleHttp\Psr7\Utils::streamFor(is_string($body) ? $body : json_encode($body)),
        );
    }

    public function test_create_user(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        $response = $this->post_user([
            'username' => 'alice',
            'firstName' => 'Alice',
            'lastName' => 'Anderson',
            'email' => 'alice@example.com',
            'password' => 'Secret-Pass-1',
            'profile' => ['city' => 'Perth'],
        ]);

        $this->assert_valid_response($response, 201);
        $user = $DB->get_record('user', ['username' => 'alice'], '*', MUST_EXIST);
        $this->assertSame(['id' => (int) $user->id, 'username' => 'alice'], $this->decode_response($response, true));
        $this->assertSame(
            \core\router\util::get_path_for_callable([users::class, 'get_user'], ['userId' => $user->id])->out(false),
            $response->getHeaderLine('Location'),
        );
        $this->assertStringEndsWith("/users/{$user->id}", $response->getHeaderLine('Location'));
        $this->assertFalse($response->hasHeader('ETag'));
        $this->assertSame('Perth', $user->city);
    }

    public function test_create_as_anonymous_is_refused(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setUser();

        $response = $this->post_user([
            'username' => 'alice',
            'firstName' => 'Alice',
            'lastName' => 'Anderson',
            'email' => 'alice@example.com',
            'password' => 'Secret-Pass-1',
        ]);

        // Whether the login requirement or the capability check stops it, no account is created.
        $this->assertNotSame(201, $response->getStatusCode());
        $this->assertFalse($DB->record_exists('user', ['username' => 'alice']));
    }

    public function test_create_requires_capability(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());

        $response = $this->post_user([
            'username' => 'alice',
            'firstName' => 'Alice',
            'lastName' => 'Anderson',
            'email' => 'alice@example.com',
            'password' => 'Secret-Pass-1',
        ]);

        $this->assert_access_denied_response($response);
        $this->assertFalse($DB->record_exists('user', ['username' => 'alice']));
    }

    public function test_create_invalid_fields(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $response = $this->post_user(['username' => 'alice', 'timeZone' => 'Australia/Perth']);

        $this->assert_exception_response($response, 422);
        $this->assertSame(
            ['#/firstName', '#/lastName', '#/email', '#/timeZone'],
            array_column($this->decode_response($response, true)['errors'], 'pointer'),
        );
    }

    public function test_create_does_not_return_the_password(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_debugging(DEBUG_DEVELOPER);

        $response = $this->post_user([
            'username' => 'alice',
            'firstName' => 'Alice',
            'lastName' => 'Anderson',
            'email' => 'alice@example.com',
            'password' => 'weakpassword',
        ]);

        $this->assert_exception_response($response, 422);
        $this->assertStringNotContainsString('weakpassword', (string) $response->getBody());
        $this->assertNotEmpty($this->decode_response($response, true)['stacktrace']);
    }

    public function test_create_conflict(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->getDataGenerator()->create_user(['username' => 'alice']);

        $response = $this->post_user([
            'username' => 'alice',
            'firstName' => 'Alice',
            'lastName' => 'Anderson',
            'email' => 'alice@example.com',
            'password' => 'Secret-Pass-1',
        ]);

        $this->assert_exception_response($response, 409);
        $this->assertSame('usernameexists', $this->decode_response($response, true)['errors'][0]['code']);
    }

    public function test_create_without_body(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $this->assert_invalid_parameter_response($this->post_user(''));
    }

    public function test_create_is_documented(): void {
        $spec = new \core\router\schema\specification();
        $route = \core\router\route::from_reflection(
            new \ReflectionClass(users::class),
            new \ReflectionMethod(users::class, 'create_user'),
        );

        $operation = $spec->get_openapi_schema_for_route($route, 'core_user', '/users')->post;

        $this->assertEqualsCanonicalizing([201, 403, 409, 422, 400, 404], array_keys($operation->responses));
        $this->assertTrue($operation->requestBody->required);
        $this->assertCount(6, (array) $operation->requestBody->content->{'application/json'}->examples);
        $this->assertSame(
            (new \core\router\schema\parameters\location())->get_reference(),
            $operation->responses[201]->headers['Location']->{'$ref'},
        );
    }

    public function test_create_examples_are_valid(): void {
        $spec = new \core\router\schema\specification();
        $route = \core\router\route::from_reflection(
            new \ReflectionClass(users::class),
            new \ReflectionMethod(users::class, 'create_user'),
        );
        $examples = $spec->get_openapi_schema_for_route($route, 'core_user', '/users')
            ->post->requestBody->content->{'application/json'}->examples;

        foreach ($examples as $name => $example) {
            $value = json_decode(json_encode($example->value), true);
            $this->assertSame($value, (new \core_user\route\schema\user_creation())->validate_data($value), $name);
        }

        $additional = json_decode(json_encode($examples['additionalFields']->value), true);
        $this->assertArrayHasKey('mailFormat', $additional);
        $this->assertArrayHasKey('mailDisplay', $additional);
        $this->assertArrayHasKey('calendarType', $additional);
    }
}
