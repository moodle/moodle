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

namespace core\router\schema\objects;

use core\param;
use core\router\schema\referenced_object;
use core\router\schema\specification;
use core\tests\router\route_testcase;
use invalid_parameter_exception;

/**
 * Tests for a scalar type.
 *
 * @package    core
 * @copyright  2023 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\core\router\schema\objects\scalar_type::class)]
final class scalar_type_test extends route_testcase {
    public function test_referenced_object(): void {
        $object = new class (
            type: param::ALPHANUM,
        ) extends scalar_type implements referenced_object {
        };

        $schema = $object->get_openapi_description(new specification());
        $this->assertObjectNotHasProperty('$ref', $schema);
        $this->assertObjectHasProperty('type', $schema);

        $reference = $object->get_openapi_schema(new specification());
        $this->assertObjectNotHasProperty('type', $reference);
        $this->assertObjectHasProperty('$ref', $reference);
    }

    public function test_optional_schema_includes_null_type(): void {
        $object = new scalar_type(
            type: param::INT,
        );

        $schema = $object->get_openapi_description(new specification());
        $this->assertEquals(['integer', 'null'], $schema->type);
    }

    public function test_required_schema_does_not_include_null_type(): void {
        $object = new scalar_type(
            type: param::INT,
            required: true,
        );

        $schema = $object->get_openapi_description(new specification());
        $this->assertEquals('integer', $schema->type);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('nullable_provider')]
    public function test_nullable(bool $required, ?bool $nullable, bool $expected): void {
        $object = new scalar_type(type: param::INT, required: $required, nullable: $nullable);

        $this->assertSame($expected, $object->is_nullable());

        $schema = $object->get_openapi_description(new specification());
        $this->assertEquals($expected ? ['integer', 'null'] : 'integer', $schema->type);

        if ($expected) {
            $this->assertNull($object->validate_data(null));
        } else {
            $this->expectException(invalid_parameter_exception::class);
            $object->validate_data(null);
        }
    }

    /**
     * Data provider for test_nullable.
     *
     * @return \Generator
     */
    public static function nullable_provider(): \Generator {
        yield 'optional defaults to nullable' => [false, null, true];
        yield 'required defaults to not nullable' => [true, null, false];
        yield 'required and explicitly nullable' => [true, true, true];
        yield 'optional and explicitly not nullable' => [false, false, false];
    }

    public function test_nullable_keeps_pattern(): void {
        $schema = (new scalar_type(type: param::ALPHA))->get_openapi_description(new specification());

        $this->assertEquals(['string', 'null'], $schema->type);
        $this->assertObjectHasProperty('pattern', $schema);
    }

    public function test_validation(): void {
        $object = new scalar_type(
            type: param::ALPHA,
        );

        // This should return whatever was input.
        $data = $object->validate_data('alpha');
        $this->assertEquals('alpha', $data);

        // By default parameters are optional.
        $this->assertNull($object->validate_data(null));
    }

    public function test_validation_nullable(): void {
        $object = new scalar_type(
            type: param::ALPHA,
            required: false,
        );

        $this->assertNull($object->validate_data(null));
    }

    public function test_validation_not_nullable(): void {
        $object = new scalar_type(
            type: param::ALPHA,
            required: true,
        );

        $this->expectException(invalid_parameter_exception::class);
        $object->validate_data(null);
    }

    public function test_enum_is_described(): void {
        $object = new scalar_type(param::ALPHA, nullable: false, enum: ['sent', 'failed']);

        $this->assertSame(['sent', 'failed'], $object->get_openapi_description(new specification())->enum);
    }

    public function test_nullable_enum_includes_null(): void {
        $object = new scalar_type(param::ALPHA, enum: ['sent', 'failed']);

        $schema = $object->get_openapi_description(new specification());
        $this->assertSame(['string', 'null'], $schema->type);
        $this->assertSame(['sent', 'failed', null], $schema->enum);
    }

    public function test_enum_validation(): void {
        $object = new scalar_type(param::ALPHA, enum: ['sent', 'failed']);

        $this->assertSame('sent', $object->validate_data('sent'));
        // An optional value may still be omitted.
        $this->assertNull($object->validate_data(null));

        $this->expectException(invalid_parameter_exception::class);
        $object->validate_data('other');
    }

    public function test_is_required(): void {
        $this->assertTrue((new scalar_type(param::ALPHA, required: true))->is_required());
        $this->assertFalse((new scalar_type(param::ALPHA))->is_required());
    }
}
