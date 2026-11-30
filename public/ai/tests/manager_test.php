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

namespace core_ai;

use aiplacement_editor\tests\aiactions\custom_action;
use core_ai\aiactions\generate_image;
use core_ai\aiactions\generate_text;
use core_ai\aiactions\summarise_text;
use core_ai\aiactions\explain_text;
use core_ai\aiactions\responses\response_generate_image;
use core_ai\aiactions\responses\response_generic;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/ai_test_trait.php');

/**
 * Test ai subsystem manager methods.
 *
 * @package    core_ai
 * @copyright  2024 Matt Porritt <matt.porritt@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\core_ai\manager::class)]
#[\PHPUnit\Framework\Attributes\CoversMethod(\core_ai\placement::class, 'is_available_in_context')]
#[\PHPUnit\Framework\Attributes\CoversMethod(\core_ai\placement::class, 'get_actions_available')]
final class manager_test extends \advanced_testcase {
    use ai_test_trait;

    /**
     * Test the default placement context API.
     */
    public function test_default_placement_context_api(): void {
        $placement = new class extends placement {
            /**
             * Get the action list.
             *
             * @return array
             */
            public static function get_action_list(): array {
                return [];
            }
        };

        $context = \context_system::instance();
        $this->assertFalse($placement::is_available_in_context($context));
        $this->assertEmpty($placement::get_actions_available($context));
    }

    /**
     * Test get_ai_plugin_classname.
     */
    public function test_get_ai_plugin_classname(): void {
        $manager = \core\di::get(manager::class);

        // We're working with a private method here, so we need to use reflection.
        $method = new \ReflectionMethod($manager, 'get_ai_plugin_classname');

        // Test a provider plugin.
        $classname = $method->invoke($manager, 'aiprovider_fooai');
        $this->assertEquals('aiprovider_fooai\\provider', $classname);

        // Test a placement plugin.
        $classname = $method->invoke($manager, 'aiplacement_fooplacement');
        $this->assertEquals('aiplacement_fooplacement\\placement', $classname);

        // Test an invalid plugin.
        $this->expectException(\coding_exception::class);
        $this->expectExceptionMessage('Plugin name does not start with \'aiprovider_\' or \'aiplacement_\': bar');
        $method->invoke($manager, 'bar');
    }

    /**
     * Test get_supported_actions.
     */
    public function test_get_supported_actions(): void {
        $manager = \core\di::get(manager::class);
        $actions = $manager->get_supported_actions('aiprovider_openai');

        // Assert array keys match the expected actions.
        $this->assertEquals([
            generate_text::class,
            generate_image::class,
            summarise_text::class,
            explain_text::class,
        ], $actions);
    }

    /**
     * Test setting the enabled state of a custom action.
     */
    public function test_set_action_state_for_custom_action(): void {
        $this->resetAfterTest();
        set_config('enabledactions', json_encode([custom_action::class => 0]), 'aiplacement_editor');
        $manager = \core\di::get(manager::class);

        $this->assertTrue($manager->set_action_state('aiplacement_editor', custom_action::class, 1));
        $this->assertTrue($manager->is_action_enabled('aiplacement_editor', custom_action::class));
    }

    /**
     * Test setting the enabled state with an invalid class.
     */
    public function test_set_action_state_rejects_non_action_class(): void {
        $manager = \core\di::get(manager::class);

        $this->expectException(\coding_exception::class);
        $manager->set_action_state('aiplacement_editor', \stdClass::class, 1);
    }

    /**
     * Test get placements available in a context.
     */
    public function test_get_placements_available_in_context(): void {
        $this->resetAfterTest();

        set_config('enabled', 1, 'aiplacement_courseassist');
        set_config('enabled', 1, 'aiplacement_editor');
        \core_plugin_manager::reset_caches();
        $course = self::getDataGenerator()->create_course();
        $placements = manager::get_placements_available_in_context(\context_course::instance($course->id));
        $this->assertArrayHasKey('aiplacement_courseassist', $placements);
        $this->assertArrayHasKey('aiplacement_editor', $placements);
        $placements = manager::get_placements_available_in_context(\context_system::instance());
        $this->assertArrayNotHasKey('aiplacement_courseassist', $placements);
        $this->assertArrayHasKey('aiplacement_editor', $placements);

        unset_config('version', 'aiplacement_courseassist');
        \core_plugin_manager::reset_caches();
        $placements = manager::get_placements_available_in_context(\context_course::instance($course->id));
        $this->assertArrayNotHasKey('aiplacement_courseassist', $placements);
        $this->assertArrayHasKey('aiplacement_editor', $placements);
        $this->assertEmpty(manager::get_placement_actions_available(\context_system::instance(), false));
    }

    /**
     * Test getting enabled placements without a concrete context.
     */
    public function test_get_enabled_placements(): void {
        $this->resetAfterTest();

        set_config('enabled', 1, 'aiplacement_courseassist');
        set_config('enabled', 1, 'aiplacement_editor');
        \core_plugin_manager::reset_caches();

        $placements = manager::get_enabled_placements();
        $this->assertArrayHasKey('aiplacement_courseassist', $placements);
        $this->assertArrayHasKey('aiplacement_editor', $placements);

        set_config('enabled', 0, 'aiplacement_courseassist');
        \core_plugin_manager::reset_caches();

        $placements = manager::get_enabled_placements();
        $this->assertArrayNotHasKey('aiplacement_courseassist', $placements);
        $this->assertArrayHasKey('aiplacement_editor', $placements);
    }

    /**
     * Test placement actions are excluded when the editor placement is uninstalled.
     */
    public function test_get_placement_actions_available_with_editor_uninstalled(): void {
        $this->resetAfterTest();

        set_config('enabled', 1, 'aiplacement_courseassist');
        set_config('enabled', 1, 'aiplacement_editor');
        unset_config('version', 'aiplacement_editor');
        \core_plugin_manager::reset_caches();

        $course = self::getDataGenerator()->create_course();
        $placements = manager::get_placements_available_in_context(\context_course::instance($course->id));
        $this->assertArrayHasKey('aiplacement_courseassist', $placements);
        $this->assertArrayNotHasKey('aiplacement_editor', $placements);
        $this->assertEmpty(manager::get_placement_actions_available(\context_system::instance(), false));
    }

    /**
     * Test create_provider_instance method.
     */
    public function test_create_provider_instance(): void {
        $this->resetAfterTest();
        global $DB;

        // Create the provider instance.
        $manager = \core\di::get(\core_ai\manager::class);
        $config = ['data' => 'goeshere'];
        $provider = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy',
            config: $config,
        );

        $this->assertIsInt($provider->id);
        $this->assertFalse($provider->enabled);
        $this->assertEquals('goeshere', $provider->config['data']);

        // Check the record was written to the DB.
        $record = $DB->get_record('ai_providers', ['id' => $provider->id], '*', MUST_EXIST);
        $this->assertEquals($provider->id, $record->id);
    }

    /**
     * Test create_provider_instance non provider class.
     */
    public function test_create_provider_instance_non_provider_class(): void {
        $this->resetAfterTest();

        // Should throw an exception as the class is not a provider.
        $this->expectException(\coding_exception::class);
        $this->expectExceptionMessage(' Provider class not valid: ' . $this::class);

        // Create the provider instance.
        $manager = \core\di::get(\core_ai\manager::class);
        $manager->create_provider_instance(
            classname: $this::class,
            name: 'dummy',
        );
    }

    /**
     * Test get_provider_record method
     */
    public function test_get_provider_record(): void {
        global $DB;

        $this->resetAfterTest();

        // Create a dummy provider record directly in the database.
        $config = ['data' => 'goeshere'];
        $record = new \stdClass();
        $record->name = 'dummy1';
        $record->provider = 'dummy';
        $record->enabled = 1;
        $record->config = json_encode($config);
        $record->actionconfig = json_encode([generate_text::class => 1]);
        $record->id = $DB->insert_record('ai_providers', $record);

        $manager = \core\di::get(\core_ai\manager::class);
        $provider = $manager->get_provider_record(['provider' => 'dummy']);

        $this->assertEquals($record->id, $provider->id);
    }

    /**
     * Test get_provider_records method.
     */
    public function test_get_provider_records(): void {
        $this->resetAfterTest();
        global $DB;

        // Create some dummy provider records directly in the database.
        $config = ['data' => 'goeshere'];
        $record1 = new \stdClass();
        $record1->name = 'dummy1';
        $record1->provider = 'dummy';
        $record1->enabled = 1;
        $record1->config = json_encode($config);
        $record1->actionconfig = json_encode([generate_text::class => 1]);

        $record2 = new \stdClass();
        $record2->name = 'dummy2';
        $record2->provider = 'dummy';
        $record2->enabled = 1;
        $record2->config = json_encode($config);
        $record2->actionconfig = json_encode([generate_text::class => 1]);

        $DB->insert_records('ai_providers', [
                $record1,
                $record2,
        ]);

        // Get the provider records.
        $manager = \core\di::get(\core_ai\manager::class);
        $providers = $manager->get_provider_records(['provider' => 'dummy']);

        // Assert that the records were returned.
        $this->assertCount(2, $providers);
    }

    /**
     * Test get_provider_instances method.
     */
    public function test_get_provider_instances(): void {
        $this->resetAfterTest();
        global $DB;

        $manager = \core\di::get(\core_ai\manager::class);
        $config = ['data' => 'goeshere'];

        $provider = $manager->create_provider_instance(
                classname: '\aiprovider_openai\provider',
                name: 'dummy',
                config: $config,
        );

        // Create an instance record for a non provider class.
        $record = new \stdClass();
        $record->name = 'dummy';
        $record->provider = 'dummy';
        $record->enabled = 1;
        $record->config = json_encode($config);

        $DB->insert_record('ai_providers', $record);

        // Get the provider instances.
        $instances = $manager->get_provider_instances();
        $this->assertDebuggingCalled('Unable to find a provider class for dummy');
        $this->assertCount(1, $instances);
        $this->assertEquals($provider->id, $instances[$provider->id]->id);
    }

    /**
     * Test update_provider_instance method.
     */
    public function test_update_provider_instance(): void {
        $this->resetAfterTest();
        global $DB;

        // Create the provider instance.
        $manager = \core\di::get(\core_ai\manager::class);
        $config = ['data' => 'goeshere'];
        $provider = $manager->create_provider_instance(
                classname: '\aiprovider_openai\provider',
                name: 'dummy',
                config: $config,
        );

        // Update the provider instance.
        $config['data'] = 'updateddata';
        $manager->update_provider_instance($provider, $config);

        // Check the record was updated in the DB.
        $record = $DB->get_record('ai_providers', ['id' => $provider->id], '*', MUST_EXIST);
        $this->assertEquals($provider->id, $record->id);
        $this->assertEquals('updateddata', json_decode($record->config)->data);
    }

    /**
     * Test delete_provider_instance method.
     */
    public function test_delete_provider_instance(): void {
        $this->resetAfterTest();
        global $DB;

        // Create the provider instance.
        $manager = \core\di::get(\core_ai\manager::class);
        $config = ['data' => 'goeshere'];
        $provider1 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy 1',
            enabled: true,
            config: $config,
        );
        $provider2 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy 2',
            enabled: true,
            config: $config,
        );
        $provider3 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy 3',
            enabled: true,
            config: $config,
        );

        // Delete the provider instance.
        $manager->delete_provider_instance($provider2);

        // Check the record was deleted from the DB.
        $record = $DB->record_exists('ai_providers', ['id' => $provider2->id]);
        $this->assertFalse($record);

        // Ensure the deleted provider's ID is removed from provider_order.
        $this->assertSame(
            "{$provider1->id},{$provider3->id}",
            get_config('core_ai', 'provider_order')
        );

        // Verify reordering works seamlessly after deletion.
        $this->assertTrue($manager->change_provider_order($provider1->id, \core\plugininfo\aiprovider::MOVE_DOWN));
        $this->assertSame(
            "{$provider3->id},{$provider1->id}",
            get_config('core_ai', 'provider_order')
        );
    }

    /**
     * Test updating provider order filters out non-existent provider IDs (e.g. uninstalled plugins).
     */
    public function test_update_provider_order_filters_nonexistent_providers(): void {
        global $DB;
        $this->resetAfterTest();

        $manager = \core\di::get(\core_ai\manager::class);
        $config = ['data' => 'goeshere'];
        $provider1 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'Provider 1',
            enabled: true,
            config: $config,
        );
        $provider2 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'Provider 2',
            enabled: true,
            config: $config,
        );
        $provider3 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'Provider 3',
            enabled: true,
            config: $config,
        );
        $provider4 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'Provider 4',
            enabled: true,
            config: $config,
        );

        $this->assertSame(
            "{$provider1->id},{$provider2->id},{$provider3->id},{$provider4->id}",
            get_config('core_ai', 'provider_order')
        );

        // Simulate uninstalling provider 3 directly from database without delete_provider_instance().
        $DB->delete_records('ai_providers', ['id' => $provider3->id]);

        // Move provider 2 down. It should filter out non-existent provider 3 and swap with provider 4.
        $this->assertTrue($manager->change_provider_order($provider2->id, \core\plugininfo\aiprovider::MOVE_DOWN));
        $this->assertSame(
            "{$provider1->id},{$provider4->id},{$provider2->id}",
            get_config('core_ai', 'provider_order')
        );

        // Move provider 2 back up. It should swap with provider 4.
        $this->assertTrue($manager->change_provider_order($provider2->id, \core\plugininfo\aiprovider::MOVE_UP));
        $this->assertSame(
            "{$provider1->id},{$provider2->id},{$provider4->id}",
            get_config('core_ai', 'provider_order')
        );
    }

    /**
     * Test regression for ENABLE and DISABLE actions in update_provider_order for index 0 ($key === 0).
     */
    public function test_update_provider_order_enable_disable_first_item(): void {
        $this->resetAfterTest();

        $manager = \core\di::get(\core_ai\manager::class);
        $config = ['data' => 'goeshere'];
        $provider1 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'Provider 1',
            enabled: true,
            config: $config,
        );
        $provider2 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'Provider 2',
            enabled: true,
            config: $config,
        );

        // Provider 1 is at index 0.
        $this->assertSame("{$provider1->id},{$provider2->id}", get_config('core_ai', 'provider_order'));

        // 1. Regression test for DISABLE when provider is at index 0 ($key !== false).
        $manager->update_provider_order($provider1->id, \core\plugininfo\aiprovider::DISABLE);
        $this->assertSame("{$provider2->id}", get_config('core_ai', 'provider_order'));

        // Calling DISABLE again when already disabled ($key === false) should not alter the order.
        $manager->update_provider_order($provider1->id, \core\plugininfo\aiprovider::DISABLE);
        $this->assertSame("{$provider2->id}", get_config('core_ai', 'provider_order'));

        // 2. Regression test for ENABLE when provider is already enabled at index 0 ($key === 0).
        // provider2 is now at index 0. Calling ENABLE on it must NOT duplicate it.
        $manager->update_provider_order($provider2->id, \core\plugininfo\aiprovider::ENABLE);
        $this->assertSame("{$provider2->id}", get_config('core_ai', 'provider_order'));

        // Enabling provider1 (which is not in order, $key === false) appends it.
        $manager->update_provider_order($provider1->id, \core\plugininfo\aiprovider::ENABLE);
        $this->assertSame("{$provider2->id},{$provider1->id}", get_config('core_ai', 'provider_order'));
    }

    /**
     * Test get_providers_for_actions.
     */
    public function test_get_providers_for_actions(): void {
        $this->resetAfterTest();
        $manager = \core\di::get(manager::class);
        $actions = [
            generate_text::class,
            summarise_text::class,
            explain_text::class,
        ];

        // Create two provider instances.
        $config = [
            'apikey' => 'goeshere',
            'endpoint' => 'https://example.com',
        ];
        $provider1 = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy1',
            enabled: true,
            config: $config,
        );

        $config['apiendpoint'] = 'https://example.com';
        $provider2 = $manager->create_provider_instance(
            classname: '\aiprovider_azureai\provider',
            name: 'dummy2',
            enabled: true,
            config: $config,
        );

        // Get the providers for the actions.
        $providers = $manager->get_providers_for_actions($actions);

        // Assert that the providers array is indexed by action name.
        $this->assertEquals($actions, array_keys($providers));

        // Assert that there is only one provider for each action.
        $this->assertCount(2, $providers[generate_text::class]);
        $this->assertCount(2, $providers[summarise_text::class]);
        $this->assertCount(2, $providers[explain_text::class]);

        // Disable the generate text action for the Open AI provider.
        $setresult = $manager->set_action_state(
            plugin: $provider1->provider,
            actionclass: generate_text::class,
            enabled: 0,
            instanceid: $provider1->id
        );
        // Assert that the action was disabled.
        $this->assertFalse($setresult);

        $providers = $manager->get_providers_for_actions($actions, true);

        // Assert that there is no provider for the generate text action.
        $this->assertCount(1, $providers[generate_text::class]);
        $this->assertCount(2, $providers[summarise_text::class]);

        // Ordering the provider instances.
        // Re-enable the generate text action for the Openai provider.
        $manager->set_action_state(
            plugin: $provider1->provider,
            actionclass: generate_text::class,
            enabled: 1,
            instanceid: $provider1->id,
        );

        // Move the $provider2 to the first provider for the generate text action.
        $manager->change_provider_order($provider2->id, \core\plugininfo\aiprovider::MOVE_UP);
        // Get the new providers for the actions.
        $providers = $manager->get_providers_for_actions($actions);
        // Assert whether provider2 is the first provider and provider1 is the last provider for the generate text action.
        $this->assertEquals($providers[generate_text::class][0], $provider2);
        $this->assertEquals($providers[generate_text::class][1], $provider1);

        // Move the $provider2 to the last provider for the generate text action.
        $manager->change_provider_order($provider2->id, \core\plugininfo\aiprovider::MOVE_DOWN);
        // Get the new providers for the actions.
        $providers = $manager->get_providers_for_actions($actions);
        // Assert whether provider1 is the first provider and provider2 is the last provider for the generate text action.
        $this->assertEquals($providers[generate_text::class][0], $provider1);
        $this->assertEquals($providers[generate_text::class][1], $provider2);
    }

    /**
     * Test process_action fail.
     */
    public function test_process_action_fail(): void {
        $this->resetAfterTest();
        global $DB;
        $managermock = $this->getMockBuilder(manager::class)
            ->setConstructorArgs([$DB])
            ->onlyMethods(['call_action_provider'])
            ->getMock();

        $expectedresult = new aiactions\responses\response_generate_image(
            success: true,
        );

        // Set up the expectation for call_action_provider to return the defined result.
        $managermock->expects($this->any())
            ->method('call_action_provider')
            ->willReturn($expectedresult);

        $action = new generate_image(
            contextid: 1,
            userid: 1,
            prompttext: 'This is a test prompt',
            quality: 'hd',
            aspectratio: 'square',
            numimages: 1,
            style: 'vivid',
        );

        // Success should be false as there are no enabled providers.
        $result = $managermock->process_action($action);
        $this->assertFalse($result->get_success());
    }

    /**
     * Test process_action returns a generic failure response for a custom action with no provider.
     */
    public function test_process_action_custom_action_without_provider(): void {
        $this->resetAfterTest();
        $action = new custom_action(contextid: \context_system::instance()->id);

        $result = \core\di::get(manager::class)->process_action($action);

        $this->assertInstanceOf(response_generic::class, $result);
        $this->assertFalse($result->get_success());
        $this->assertSame(custom_action::class, $result->get_actionname());
    }

    /**
     * Test process_action.
     */
    public function test_process_action(): void {
        $this->resetAfterTest();
        global $DB;

        // Create two provider instances.
        $manager = \core\di::get(manager::class);
        $config = ['apikey' => 'goeshere'];
        $provider1 = $manager->create_provider_instance(
                classname: '\aiprovider_openai\provider',
                name: 'dummy1',
                enabled: true,
                config: $config,
        );

        $config['apiendpoint'] = 'https://example.com';
        $provider2 = $manager->create_provider_instance(
                classname: '\aiprovider_azureai\provider',
                name: 'dummy2',
                enabled: true,
                config: $config,
        );

        $managermock = $this->getMockBuilder(manager::class)
            ->setConstructorArgs([$DB])
            ->onlyMethods(['call_action_provider'])
            ->getMock();

        $expectedresult = new aiactions\responses\response_generate_image(
            success: true,
        );

        // Set up the expectation for call_action_provider to return the defined result.
        $managermock->expects($this->any())
            ->method('call_action_provider')
            ->willReturn($expectedresult);

        $action = new generate_image(
            contextid: 1,
            userid: 1,
            prompttext: 'This is a test prompt',
            quality: 'hd',
            aspectratio: 'square',
            numimages: 1,
            style: 'vivid',
        );

        // Should now return the expected result.
        $result = $managermock->process_action($action);
        $this->assertEquals($expectedresult, $result);
    }

    /**
     * Test set_user_policy.
     */
    public function test_set_user_policy(): void {
        $this->resetAfterTest();
        global $DB;

        $result = manager::user_policy_accepted(1, 1);
        $this->assertTrue($result);

        // Check record exists.
        $record = $DB->record_exists('ai_policy_register', ['userid' => 1, 'contextid' => 1]);
        $this->assertTrue($record);
    }

    /**
     * Test get_user_policy.
     */
    public function test_get_user_policy(): void {
        $this->resetAfterTest();
        global $DB;

        // Should be false for user initially.
        $result = manager::get_user_policy_status(1);
        $this->assertFalse($result);

        // Manually add record to the database.
        $record = new \stdClass();
        $record->userid = 1;
        $record->contextid = 1;
        $record->timeaccepted = time();

        $DB->insert_record('ai_policy_register', $record);

        // Should be true for user now.
        $result = manager::get_user_policy_status(1);
        $this->assertTrue($result);
    }

    /**
     * Test policy cache data source.
     */
    public function test_user_policy_caching(): void {
        global $DB;
        $this->resetAfterTest();

        $user1 = $this->getDataGenerator()->create_user();
        $user2 = $this->getDataGenerator()->create_user();
        $user3 = $this->getDataGenerator()->create_user();

        // Manually add records to the database.
        $record1 = new \stdClass();
        $record1->userid = $user1->id;
        $record1->contextid = 1;
        $record1->timeaccepted = time();

        $record2 = new \stdClass();
        $record2->userid = $user2->id;
        $record2->contextid = 1;
        $record2->timeaccepted = time();

        $DB->insert_records('ai_policy_register', [
            $record1,
            $record2,
        ]);

        $policycache = \cache::make('core', 'ai_policy');

        // Test single user.
        $this->assertFalse($policycache->has($user1->id));
        $this->assertFalse($policycache->has($user2->id));
        $this->assertFalse($policycache->has($user3->id));

        $result = $policycache->get($user1->id);
        $this->assertTrue($result);
        $result = $policycache->get($user2->id);
        $this->assertTrue($result);
        $result = $policycache->get($user3->id);
        $this->assertFalse($result);

        $this->assertTrue($policycache->has($user1->id));
        $this->assertTrue($policycache->has($user2->id));

        // Purge the cache.
        $policycache->purge();

        // Test multiple users.
        $this->assertFalse($policycache->has($user1->id));
        $this->assertFalse($policycache->has($user2->id));
        $this->assertFalse($policycache->has($user3->id));

        $result = $policycache->get_many([$user1->id, $user2->id, $user3->id]);
        $this->assertNotEmpty($policycache->get_many($result));
        $this->assertTrue($result[$user1->id]);
        $this->assertTrue($result[$user2->id]);
        $this->assertFalse($result[$user3->id]);

        $this->assertTrue($policycache->has($user1->id));
        $this->assertTrue($policycache->has($user2->id));
    }

    /**
     * Test store_action_result.
     */
    public function test_store_action_result(): void {
        $this->resetAfterTest();
        global $DB;

        $contextid = 1;
        $userid = 1;
        $prompttext = 'This is a test prompt';
        $aspectratio = 'square';
        $quality = 'hd';
        $numimages = 1;
        $style = 'vivid';

        $action = new generate_image(
            contextid: 1,
            userid: $userid,
            prompttext: $prompttext,
            quality: $quality,
            aspectratio: $aspectratio,
            numimages: $numimages,
            style: $style
        );

        $body = [
            'revisedprompt' => 'This is a revised prompt',
            'imageurl' => 'https://example.com/image.png',
            'model' => 'dall-e-3',
        ];
        $actionresponse = new response_generate_image(
            success: true,
        );
        $actionresponse->set_response_data($body);

        $manager = \core\di::get(manager::class);
        $config = ['data' => 'goeshere'];
        $provider = $manager->create_provider_instance(
                classname: '\aiprovider_openai\provider',
                name: 'dummy',
                config: $config,
        );

        // We're working with a private method here, so we need to use reflection.
        $method = new \ReflectionMethod($manager, 'store_action_result');
        $storeresult = $method->invoke($manager, $provider, $action, $actionresponse);

        // Check the record was written to the DB with expected values.
        $record = $DB->get_record('ai_action_register', ['id' => $storeresult], '*', MUST_EXIST);
        $this->assertEquals($action::class, $record->actionname);
        $this->assertEquals($userid, $record->userid);
        $this->assertEquals($contextid, $record->contextid);
        $this->assertEquals($provider->get_name(), $record->provider);
        $this->assertEquals($actionresponse->get_errorcode(), $record->errorcode);
        $this->assertEquals($actionresponse->get_errormessage(), $record->errormessage);
        $this->assertEquals($action->get_configuration('timecreated'), $record->timecreated);
        $this->assertEquals($actionresponse->get_timecreated(), $record->timecompleted);
        $this->assertEquals($actionresponse->get_model_used(), $record->model);
        // The generate image response does not report token counts, so they should not be set.
        $this->assertNull($record->prompttokens);
        $this->assertNull($record->completiontokens);
    }

    /**
     * Test store_action_result stores the token counts on the register record.
     */
    public function test_store_action_result_token_counts(): void {
        $this->resetAfterTest();
        global $DB;

        $contextid = 1;
        $userid = 1;
        $prompttext = 'This is a test prompt';

        $action = new generate_text(
            contextid: $contextid,
            userid: $userid,
            prompttext: $prompttext,
        );

        $body = [
            'id' => 'chatcmpl-123',
            'fingerprint' => 'fp_44709d6fcb',
            'generatedcontent' => 'This is the generated content',
            'finishreason' => 'stop',
            'prompttokens' => 9,
            'completiontokens' => 12,
            'model' => 'gpt-4o',
        ];
        $actionresponse = new aiactions\responses\response_generate_text(
            success: true,
        );
        $actionresponse->set_response_data($body);

        $manager = \core\di::get(manager::class);
        $config = ['data' => 'goeshere'];
        $provider = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy',
            config: $config,
        );

        // We're working with a private method here, so we need to use reflection.
        $method = new \ReflectionMethod($manager, 'store_action_result');
        $storeresult = $method->invoke($manager, $provider, $action, $actionresponse);

        // Check the token counts were stored on the register record rather than the child table.
        $record = $DB->get_record('ai_action_register', ['id' => $storeresult], '*', MUST_EXIST);
        $this->assertEquals($body['prompttokens'], $record->prompttokens);
        $this->assertEquals($body['completiontokens'], $record->completiontokens);
        // Context id 1 is the system context, which does not resolve to a course.
        $this->assertEquals(-1, $record->courseid);
    }

    /**
     * Test store_action_result() derives and stores the courseid from a context that does resolve to a course.
     */
    public function test_store_action_result_with_course_context(): void {
        $this->resetAfterTest();
        global $DB;

        $course = $this->getDataGenerator()->create_course();
        $coursecontext = \context_course::instance($course->id);
        $userid = 1;

        $action = new generate_image(
            contextid: $coursecontext->id,
            userid: $userid,
            prompttext: 'This is a test prompt',
            quality: 'hd',
            aspectratio: 'square',
            numimages: 1,
            style: 'vivid',
        );

        $actionresponse = new response_generate_image(success: true);
        $actionresponse->set_response_data([
            'revisedprompt' => 'This is a revised prompt',
            'imageurl' => 'https://example.com/image.png',
            'model' => 'dall-e-3',
        ]);

        $manager = \core\di::get(manager::class);
        $provider = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy',
            config: ['data' => 'goeshere'],
        );

        $method = new \ReflectionMethod($manager, 'store_action_result');
        $storeresult = $method->invoke($manager, $provider, $action, $actionresponse);

        $record = $DB->get_record('ai_action_register', ['id' => $storeresult], '*', MUST_EXIST);
        $this->assertEquals($course->id, $record->courseid);
    }

    /**
     * Test resolve_courseid() resolves a course context to the course id.
     */
    public function test_resolve_courseid_with_course_context(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $coursecontext = \context_course::instance($course->id);

        $this->assertEquals($course->id, manager::resolve_courseid($coursecontext->id));
    }

    /**
     * Test resolve_courseid() resolves a context within a course (e.g. a module context) to that course's id.
     */
    public function test_resolve_courseid_with_module_context(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $modcontext = \context_module::instance($page->cmid);

        $this->assertEquals($course->id, manager::resolve_courseid($modcontext->id));
    }

    /**
     * Test resolve_courseid() returns -1 for a context that does not resolve to a course.
     */
    public function test_resolve_courseid_with_system_context(): void {
        $this->resetAfterTest();

        $this->assertEquals(-1, manager::resolve_courseid(\context_system::instance()->id));
    }

    /**
     * Test resolve_courseid() returns -1 for an invalid contextid rather than throwing.
     */
    public function test_resolve_courseid_with_invalid_context(): void {
        $this->resetAfterTest();

        $this->assertEquals(-1, manager::resolve_courseid(-1));
    }

    /**
     * Test get_action_detail() merges the ai_action_register row with its per-action-type row.
     */
    public function test_get_action_detail_with_text_action(): void {
        $this->resetAfterTest();
        global $DB;

        $childid = $DB->insert_record('ai_action_generate_text', (object) [
            'prompt' => 'This is a test prompt',
            'generatedcontent' => 'This is the generated content',
        ]);

        $registerid = $DB->insert_record('ai_action_register', (object) [
            'actionname' => generate_text::class,
            'actionid' => $childid,
            'success' => 1,
            'userid' => 1,
            'contextid' => \context_system::instance()->id,
            'provider' => 'aiprovider_openai',
            'timecreated' => time(),
            'timecompleted' => time(),
            'model' => 'gpt-test',
            'courseid' => -1,
            'prompttokens' => 12,
            'completiontokens' => 34,
        ]);

        $detail = manager::get_action_detail($registerid);

        $this->assertEquals(generate_text::class, $detail->actionname);
        $this->assertEquals('This is a test prompt', $detail->typedata->prompt);
        $this->assertEquals('This is the generated content', $detail->typedata->generatedcontent);
        $this->assertEquals(12, $detail->prompttokens);
        $this->assertEquals(34, $detail->completiontokens);
    }

    /**
     * Test get_action_detail() returns null for a non-existent ai_action_register id.
     */
    public function test_get_action_detail_with_invalid_id(): void {
        $this->resetAfterTest();

        $this->assertNull(manager::get_action_detail(-1));
    }

    /**
     * Test call_action_provider.
     */
    public function test_call_action_provider(): void {
        $this->resetAfterTest();
        $contextid = 1;
        $userid = 1;
        $prompttext = 'This is a test prompt';
        $aspectratio = 'square';
        $quality = 'hd';
        $numimages = 1;
        $style = 'vivid';

        $action = new generate_image(
            contextid: $contextid,
            userid: $userid,
            prompttext: $prompttext,
            quality: $quality,
            aspectratio: $aspectratio,
            numimages: $numimages,
            style: $style
        );

        $manager = \core\di::get(manager::class);
        $config = ['apikey' => 'goeshere'];
        $provider = $manager->create_provider_instance(
                classname: '\aiprovider_openai\provider',
                name: 'dummy',
                config: $config,
        );

        // We're working with a private method here, so we need to use reflection.
        $method = new \ReflectionMethod($manager, 'call_action_provider');
        $actionresult = $method->invoke($manager, $provider, $action);

        // Assert the result was of the correct type.
        $this->assertInstanceOf(response_generate_image::class, $actionresult);
    }

    /**
     * Test is_action enabled.
     */
    public function test_is_action_enabled(): void {
        $this->resetAfterTest();
        $action = generate_image::class;
        $manager = \core\di::get(manager::class);

        $config = ['apikey' => 'goeshere'];
        $provider = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy',
            config: $config,
        );

        // Should be enabled by default.
        $result = $manager->is_action_enabled(
            plugin: $provider->provider,
            actionclass: $action,
            instanceid: $provider->id
        );
        $this->assertTrue($result);

        // Disable the action.
        $manager->set_action_state(
            plugin: $provider->provider,
            actionclass: $action,
            enabled: 0,
            instanceid: $provider->id
        );

        // Should now be disabled.
        $result = $manager->is_action_enabled(
            plugin: $provider->provider,
            actionclass: $action,
            instanceid: $provider->id
        );
        $this->assertFalse($result);
    }

    /**
     * Test malformed placement action configuration defaults to enabled.
     */
    public function test_is_action_enabled_with_malformed_placement_config(): void {
        $this->resetAfterTest();
        set_config('enabledactions', '{', 'aiplacement_editor');

        $manager = \core\di::get(manager::class);

        $this->assertTrue($manager->is_action_enabled('aiplacement_editor', generate_image::class));
    }

    /**
     * Test enable_action.
     */
    public function test_enable_action(): void {
        $this->resetAfterTest();
        $action = generate_image::class;

        $manager = \core\di::get(manager::class);

        $config = ['apikey' => 'goeshere'];
        $provider = $manager->create_provider_instance(
                classname: '\aiprovider_openai\provider',
                name: 'dummy',
                config: $config,
        );

        // Disable the action.
        $setresult = $manager->set_action_state(
            plugin: $provider->provider,
            actionclass: $action,
            enabled: 0,
            instanceid: $provider->id
        );

        // Should now be disabled.
        $this->assertFalse($setresult);
        $result = $manager->is_action_enabled(
                plugin: $provider->provider,
                actionclass: $action,
                instanceid: $provider->id
        );
        $this->assertFalse($result);

        // Enable the action.
        $manager = \core\di::get(manager::class);
        $result = $manager->set_action_state(
            plugin: $provider->provider,
            actionclass: generate_text::class,
            enabled: 1,
            instanceid: $provider->id
        );
        $this->assertTrue($result);
    }

    /**
     * Test is_action_available method.
     */
    public function test_is_action_available(): void {
        $this->resetAfterTest();
        $action = generate_image::class;

        // Plugin is disabled by default, action state should not matter. Everything should be false.
        $manager = \core\di::get(manager::class);
        $result = $manager->is_action_available($action);
        $this->assertFalse($result);

        // Create the provider instance, actions will be enabled by default when the plugin is enabled.
        $config = ['apikey' => 'goeshere'];
        $provider = $manager->create_provider_instance(
            classname: '\aiprovider_openai\provider',
            name: 'dummy',
            enabled: true,
            config: $config,
        );

        // Should now be available.
        $result = $manager->is_action_available($action);
        $this->assertTrue($result);

        // Disable the action.
        $manager->set_action_state(
            plugin: $provider->provider,
            actionclass: $action,
            enabled: 0,
            instanceid: $provider->id
        );

        // Should now be unavailable.
        $result = $manager->is_action_available($action);
        $this->assertFalse($result);
    }

    /**
     * Test is_action_available does not initialise the theme and output.
     *
     * It runs on back-end requests too, for example when an activity is created.
     */
    public function test_is_action_available_does_not_initialise_output(): void {
        global $PAGE;
        $this->resetAfterTest();

        $this->create_ai_provider(['generate_text'], \aiprovider_openai\provider::class);
        $manager = \core\di::get(manager::class);

        $this->assertTrue($manager->is_action_available(generate_text::class));
        $this->assertNull($PAGE->get_where_theme_was_initialised());
    }

    /**
     * Test is_ai_tools_enabled_in_course method.
     *
     * @return void
     */
    public function test_is_ai_tools_enabled_in_course(): void {
        global $DB;

        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $context = \context_course::instance($course->id);

        $manager = \core\di::get(manager::class);
        $aitoolsenabled = $manager::is_ai_tools_enabled_in_course($context);
        $this->assertTrue($aitoolsenabled);

        $course->enableaitools = 0;
        $DB->update_record('course', $course);

        $aitoolsenabled = $manager::is_ai_tools_enabled_in_course($context);
        $this->assertFalse($aitoolsenabled);

        set_config('enableaitools', 0, 'moodlecourse');
        $course = $generator->create_course();
        $context = \context_course::instance($course->id);
        $aitoolsenabled = $manager::is_ai_tools_enabled_in_course($context);
        $this->assertFalse($aitoolsenabled);

        // A site default of Yes applies to a course that has no explicit value.
        set_config('enableaitools', 1, 'moodlecourse');
        $course = $generator->create_course();
        $context = \context_course::instance($course->id);
        $aitoolsenabled = $manager::is_ai_tools_enabled_in_course($context);
        $this->assertTrue($aitoolsenabled);

        // An explicit course value overrides the site default.
        set_config('enableaitools', 0, 'moodlecourse');
        $course = $generator->create_course();
        $DB->set_field('course', 'enableaitools', 1, ['id' => $course->id]);
        $context = \context_course::instance($course->id);
        $aitoolsenabled = $manager::is_ai_tools_enabled_in_course($context);
        $this->assertTrue($aitoolsenabled);
    }

    /**
     * Test get_enabled_actions_in_course_module method.
     *
     * @param string $enabledactions
     * @param array $expectedactions
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('ai_actions_provider')]
    public function test_get_enabled_actions_in_course_module(
        string $enabledactions,
        array $expectedactions,
    ): void {
        global $PAGE;

        $this->resetAfterTest();

        $manager = \core\di::get(manager::class);
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();

        // Create forum module and add enabled AI actions.
        $module = $generator->create_module('forum', [
            'course' => $course->id,
            'enabledaiactions' => $enabledactions,
        ]);

        // Set the page context to the module context.
        $ctx = \context_module::instance($module->cmid);
        $PAGE->set_context($ctx);

        // Get all enabled actions in a course module.
        $record = $manager::get_ai_fields_from_course_module($module->cmid);
        $allactions = $manager::get_enabled_actions_in_course_module($record);
        foreach ($expectedactions as $expectedaction) {
            $this->assertContains($expectedaction, $allactions);
        }
        $this->assertCount(count($expectedactions), $allactions);
    }

    /**
     * Test action form field names are stable and namespace-specific.
     */
    public function test_get_action_form_field_name(): void {
        $coreaction = generate_text::class;
        $customaction = 'local_example\\aiactions\\generate_text';

        $corefield = manager::get_action_form_field_name($coreaction);

        $this->assertSame($corefield, manager::get_action_form_field_name($coreaction));
        $this->assertSame($corefield, manager::get_action_form_field_name("\\{$coreaction}"));
        $this->assertNotSame($corefield, manager::get_action_form_field_name($customaction));
        $this->assertSame('action-core_ai--aiactions--generate_text', $corefield);
    }

    /**
     * Test stored action choices can be read independently of module-wide enablement.
     */
    public function test_get_enabled_actions_from_json(): void {
        $settings = json_encode([
            generate_text::class => 1,
            explain_text::class => 1,
            generate_image::class => 0,
        ]);

        $this->assertSame(
            [generate_text::class, explain_text::class],
            manager::get_enabled_actions_from_json($settings),
        );
    }

    /**
     * Test is_action_enabled_in_context method.
     *
     * @return void
     */
    public function test_is_action_enabled_in_context(): void {
        global $PAGE;

        $this->resetAfterTest();

        $manager = \core\di::get(manager::class);
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();

        // Create forum module and enabled only the generate text action.
        $module = $generator->create_module('forum', [
            'course' => $course->id,
            'enabledaiactions' => json_encode([generate_text::class => 1]),
        ]);

        // Set the page context to the module context.
        $modulecontext = \context_module::instance($module->cmid);
        $PAGE->set_context($modulecontext);

        // Only the generate text action should be available.
        $result = $manager->is_action_enabled_in_context($modulecontext, generate_text::class);
        $this->assertTrue($result);
        $result = $manager->is_action_enabled_in_context($modulecontext, explain_text::class);
        $this->assertFalse($result);

        // Explain text should be available outside the module context.
        $systemcontext = \context_system::instance();
        $result = $manager->is_action_enabled_in_context($systemcontext, explain_text::class);
        $this->assertTrue($result);
    }

    /**
     * Data provider for {@see test_get_enabled_actions_in_course_module}
     *
     * @return array
     */
    public static function ai_actions_provider(): array {
        return [
            'actioncombo1' => [
                json_encode([generate_text::class => 1, generate_image::class => 1]),
                [
                    generate_text::class,
                    generate_image::class,
                ],
            ],
            'actioncombo2' => [
                json_encode([summarise_text::class => 1, explain_text::class => 1]),
                [
                    summarise_text::class,
                    explain_text::class,
                ],
            ],
            'actioncombo3' => [
                json_encode([
                    summarise_text::class => 1,
                    explain_text::class => 0,
                    generate_text::class => 1,
                    generate_image::class => 1,
                ]),
                [
                    summarise_text::class,
                    generate_text::class,
                    generate_image::class,
                ],
            ],
            'actioncombo4' => [
                json_encode([
                    summarise_text::class => 0,
                    explain_text::class => 1,
                    generate_text::class => 0,
                    generate_image::class => 0,
                ]),
                [
                    explain_text::class,
                ],
            ],
        ];
    }
}
