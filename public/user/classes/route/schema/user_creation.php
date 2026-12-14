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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace core_user\route\schema;

use core\exception\field_errors_exception;
use core\exception\invalid_parameter_exception;
use core\exception\unprocessable_entity_exception;
use core\param;
use core\router\schema\objects\requirable_object;
use core\router\schema\objects\scalar_type;
use core\router\schema\objects\schema_object;
use core\router\schema\objects\type_base;
use core\router\schema\referenced_object;
use core\router\schema\specification;
use core_user\local\credential_options;
use stdClass;

/**
 * The schema of a request to create a user.
 *
 * @package    core_user
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user_creation extends schema_object implements referenced_object {
    /** @var array The value of each optional field with a default, used when it is omitted */
    public const DEFAULTS = [
        'authenticationMethod' => 'manual',
        'confirmed' => true,
        'suspended' => false,
        'timeZonePreference' => null,
        'generatePassword' => false,
    ];

    /** @var string[] The request field for each user record property, nested fields separated by a slash */
    public const PROPERTIES = [
        'username' => 'username',
        'firstname' => 'firstName',
        'lastname' => 'lastName',
        'email' => 'email',
        'mailformat' => 'mailFormat',
        'maildisplay' => 'mailDisplay',
        'idnumber' => 'idnumber',
        'firstnamephonetic' => 'firstNamePhonetic',
        'lastnamephonetic' => 'lastNamePhonetic',
        'middlename' => 'middleName',
        'alternatename' => 'alternateName',
        'lang' => 'language',
        'calendartype' => 'calendarType',
        'auth' => 'authenticationMethod',
        'confirmed' => 'confirmed',
        'suspended' => 'suspended',
        'imagealt' => 'profileImageAlt',
        'timezone' => 'timeZonePreference',
        'city' => 'profile/city',
        'country' => 'profile/country',
        'institution' => 'profile/institution',
        'department' => 'profile/department',
        'address' => 'profile/address',
        'description' => 'profile/description',
        'phone1' => 'profile/phone',
        'phone2' => 'profile/mobilePhone',
    ];

    /** @var string[] The request field for each user record property and credential option, for error pointers */
    public const FIELD_NAMES = self::PROPERTIES + ['generate' => 'generatePassword', 'sendemail' => 'sendPasswordEmail'];

    /**
     * Constructor.
     *
     * @param mixed[] ...$extra
     */
    public function __construct(...$extra) {
        // An optional field may be left out, but not sent as null.
        $optional = fn (param $type, ?string $description = null): scalar_type => new scalar_type(
            $type,
            nullable: false,
            description: $description,
        );

        $extra['content'] = [
            'username' => new scalar_type(param::USERNAME, required: true),
            'firstName' => new scalar_type(param::NOTAGS, required: true),
            'lastName' => new scalar_type(param::NOTAGS, required: true),
            'email' => new scalar_type(param::EMAIL, required: true),
            'mailFormat' => $optional(param::INT, description: 'Email format preference: 0 for plain text, 1 for HTML.'),
            'mailDisplay' => $optional(
                param::INT,
                description: 'Email visibility preference: 0 for hidden, 1 for everyone, 2 for course members.',
            ),
            'idnumber' => $optional(param::RAW),
            'firstNamePhonetic' => $optional(param::NOTAGS),
            'lastNamePhonetic' => $optional(param::NOTAGS),
            'middleName' => $optional(param::NOTAGS),
            'alternateName' => $optional(param::NOTAGS),
            'language' => $optional(param::LANG),
            'calendarType' => $optional(
                param::PLUGIN,
                description: 'Calendar type preference. An empty value follows the site calendar.',
            ),
            'authenticationMethod' => $optional(param::AUTH),
            'confirmed' => $optional(param::BOOL),
            'suspended' => $optional(param::BOOL),
            'profileImageAlt' => $optional(param::TEXT),
            // Null is allowed here, and follows the server timezone.
            'timeZonePreference' => new scalar_type(param::TIMEZONE),
            'profile' => new schema_object(content: [
                'city' => $optional(param::TEXT),
                'country' => $optional(param::ALPHA),
                'institution' => $optional(param::TEXT),
                'department' => $optional(param::TEXT),
                'address' => $optional(param::TEXT),
                'description' => $optional(param::RAW),
                'phone' => $optional(param::NOTAGS),
                'mobilePhone' => $optional(param::NOTAGS),
            ]),
            'password' => $optional(param::RAW),
            'generatePassword' => $optional(param::BOOL),
            'sendPasswordEmail' => $optional(param::BOOL),
        ];

        parent::__construct(...$extra);
    }

    /**
     * Build the user record from a valid request.
     *
     * @param array $data
     * @return stdClass
     */
    public static function get_user(array $data): stdClass {
        $data += self::DEFAULTS;

        foreach ($data['profile'] ?? [] as $key => $value) {
            $data["profile/{$key}"] = $value;
        }

        $user = new stdClass();
        foreach (self::PROPERTIES as $property => $field) {
            if (array_key_exists($field, $data)) {
                $user->{$property} = $data[$field];
            }
        }
        $user->confirmed = (int) $user->confirmed;
        $user->suspended = (int) $user->suspended;

        return $user;
    }

    /**
     * Get the credentials asked for in a valid request.
     *
     * @param array $data
     * @return credential_options
     */
    public static function get_credential_options(array $data): credential_options {
        return new credential_options(
            password: $data['password'] ?? null,
            generate: $data['generatePassword'] ?? self::DEFAULTS['generatePassword'],
            sendemail: $data['sendPasswordEmail'] ?? null,
        );
    }

    /**
     * Validate the request, reporting every missing, unknown and invalid field together.
     *
     * @param mixed $data
     * @return array The data, unchanged
     * @throws unprocessable_entity_exception
     */
    #[\Override]
    public function validate_data(mixed $data) {
        $errors = [];
        foreach ($this->content as $field => $type) {
            if ($type instanceof requirable_object && $type->is_required() && !array_key_exists($field, $data)) {
                $errors[] = field_errors_exception::error('missingfield', get_string('missingfield', 'error', $field), $field);
            }
        }
        $this->validate_object($this, $data, [], $errors);

        if ($errors) {
            throw new unprocessable_entity_exception($errors);
        }

        return $data;
    }

    /**
     * Validate each field of an object against the schema, adding a problem entry for each failure.
     *
     * @param schema_object $schema
     * @param array $data
     * @param string[] $path The names leading to this object in the request
     * @param array $errors The problem entries found so far
     */
    private function validate_object(schema_object $schema, array $data, array $path, array &$errors): void {
        foreach ($data as $key => $value) {
            // Where this field sits in the request, for example ['profile', 'city'], so an error can point at it.
            $fieldpath = [...$path, (string) $key];
            // The same location as a readable name, for example 'profile.city', for the error message.
            $field = implode('.', $fieldpath);

            // Reject a field the schema does not define, then move on to the next field.
            if (!$schema->has($key)) {
                $errors[] = field_errors_exception::error(
                    'unknownfield',
                    get_string('unknownfield', 'error', $field),
                    ...$fieldpath,
                );
                continue;
            }

            $type = $schema->get($key);
            if ($type instanceof schema_object) {
                // A nested object, such as profile, must be a JSON object. That decodes to an associative array,
                // or to an empty array for {}.
                $valid = is_array($value) && ($value === [] || !array_is_list($value));
                if ($valid) {
                    // Check the fields inside it the same way, one level deeper.
                    $this->validate_object($type, $value, $fieldpath, $errors);
                }
            } else {
                // A single value, such as a name or a flag, must match its type.
                $valid = $this->is_valid_scalar($type, $value);
            }

            // Report a value of the wrong kind.
            if (!$valid) {
                $errors[] = field_errors_exception::error(
                    'invalidvalue',
                    get_string('invalidvalue', 'error', $field),
                    ...$fieldpath,
                );
            }
        }
    }

    /**
     * Whether a scalar value is valid for its field.
     *
     * @param type_base $type
     * @param mixed $value
     * @return bool
     */
    private function is_valid_scalar(type_base $type, mixed $value): bool {
        try {
            $type->validate_data($value);
            return true;
        } catch (invalid_parameter_exception) {
            return false;
        }
    }

    #[\Override]
    public function get_openapi_description(
        specification $api,
        ?string $path = null,
    ): ?\stdClass {
        $data = parent::get_openapi_description($api, $path);
        $data->additionalProperties = false;
        $data->properties->profile->additionalProperties = false;
        $data->properties->password->writeOnly = true;
        foreach (self::DEFAULTS as $field => $default) {
            $data->properties->{$field}->default = $default;
        }
        $data->properties->sendPasswordEmail->default = true;

        return $data;
    }
}
