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

use core\exception\invalid_parameter_exception;
use core\param;
use core\router\schema\specification;

/**
 * A scalar type.
 *
 * @package    core
 * @copyright  2023 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class scalar_type extends type_base implements requirable_object {
    /**
     * Instantiate a new Scalar Type
     *
     * @param param $type The Moodle PARAM_ type
     * @param bool $required Whether the value is required or not
     * @param mixed $default The value used if none was supplied (request bodies only)
     * @param array|null $enum The allowed values
     * @param bool|null $nullable Whether null is a valid value. When not set, null is valid if the value is not required.
     * @param mixed[] ...$extra
     */
    public function __construct(
        /** @var param The type of the parameter content */
        protected param $type,
        /** @var bool Whether the value is required or not */
        protected bool $required = false,
        /** @var mixed $default The value used if none was supplied (request bodies only) */
        protected mixed $default = null,
        /** @var array|null The allowed values */
        protected ?array $enum = null,
        /** @var bool|null Whether null is a valid value, or null to derive it from $required */
        protected ?bool $nullable = null,
        ...$extra,
    ) {
        parent::__construct(...$extra);
    }

    #[\Override]
    public function get_openapi_description(
        specification $api,
        ?string $path = null,
    ): ?\stdClass {
        $data = $this->get_schema_from_type($this->type);
        if (!empty($this->description)) {
            $data->description = $this->description;
    }
        if ($this->is_nullable()) {
            $data->type = [$data->type, 'null'];
        }

        if ($this->enum) {
            // A nullable value must list null too, or the enum rejects it.
            $data->enum = $this->is_nullable() ? [...$this->enum, null] : $this->enum;
        }

        return $data;
    }

    /**
     * Whether null is a valid value.
     *
     * A value which is not required is nullable unless this was set explicitly, which also allows a required value to be null.
     *
     * @return bool
     */
    public function is_nullable(): bool {
        return $this->nullable ?? !$this->required;
    }

    #[\Override]
    public function validate_data(mixed $data) {
        $value = $this->type->validate_param(
            param: $data,
            allownull: $this->is_nullable() ? NULL_ALLOWED : NULL_NOT_ALLOWED,
        );

        if ($value !== null && $this->enum && !in_array($value, $this->enum, true)) {
            throw new invalid_parameter_exception('The value must be one of: ' . implode(', ', $this->enum));
        }

        return $value;
    }

    #[\Override]
    public function is_required(): bool {
        return $this->required;
    }
}
