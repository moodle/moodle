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

namespace core_user\local;

use core\dml\database_proxy;
use core\exception\conflict_exception;
use core\exception\field_errors_exception;
use core\exception\unprocessable_entity_exception;
use stdClass;

/**
 * Creates a user from a user record.
 *
 * @package    core_user
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user_creator {
    /**
     * Constructor.
     *
     * @param database_proxy $db
     * @param credential_provisioner $credentials
     */
    public function __construct(
        /** @var database_proxy The database */
        protected database_proxy $db,
        /** @var credential_provisioner Applies the authentication and password policy */
        protected credential_provisioner $credentials,
    ) {
    }

    /**
     * Create a user.
     *
     * @param stdClass $user The new user record, with an auth and any other properties to save
     * @param credential_options $options
     * @param string[] $fieldnames The caller's name for each user property or credential option, used to point
     *     at it in errors, nested names separated by a slash. Any other is pointed at by its own name.
     * @return array The UserCreationReceipt
     * @throws unprocessable_entity_exception If any value is not allowed
     * @throws conflict_exception If the username or email address is already in use
     */
    public function create(stdClass $user, credential_options $options, array $fieldnames = []): array {
        global $CFG;

        $user = clone $user;
        $errors = $this->validate($user, $fieldnames);
        // The credential rules depend on the authentication plugin, so they can only be checked when it is valid.
        if (!array_key_exists('auth', $errors)) {
            $errors = array_merge($errors, $this->credentials->validate($user, $options));
        }
        if ($errors) {
            throw new unprocessable_entity_exception($this->name_errors(array_values($errors), $fieldnames));
        }

        $user->timezone ??= '99';
        $user->mnethostid = $CFG->mnet_localhost_id;
        // Two concurrent requests can both pass this check. The second then fails on the unique username index
        // with a 500 rather than a 409.
        $this->check_conflicts($user, $fieldnames);

        $transaction = $this->db->start_delegated_transaction();
        try {
            $updatepassword = $this->credentials->prepare($user, $options);
            $user->id = \core\user::create_user($user, $updatepassword, false);
            $this->credentials->after_insert($user, $options);
            \core\event\user_created::create_from_userid($user->id)->trigger();
            $transaction->allow_commit();
        } catch (\Throwable $e) {
            $transaction->rollback($e);
        }

        $receipt = ['id' => (int) $user->id, 'username' => $user->username];
        $status = $this->credentials->deliver($this->db->get_record('user', ['id' => $user->id]), $options);
        if ($status !== null) {
            $receipt['credentialEmailStatus'] = $status;
        }

        return $receipt;
    }

    /**
     * Point each problem entry at the caller's name for the property or option it is about.
     *
     * @param array[] $errors Entries pointing at a property or option name
     * @param string[] $fieldnames
     * @return array[]
     */
    private function name_errors(array $errors, array $fieldnames): array {
        return array_map(function (array $error) use ($fieldnames): array {
            $name = $fieldnames[substr($error['pointer'], 2)] ?? null;
            if ($name === null) {
                return $error;
            }

            return field_errors_exception::error($error['code'], $error['detail'], ...explode('/', $name));
        }, $errors);
    }

    /**
     * Get the problems with the values of the user record.
     *
     * @param stdClass $user
     * @param string[] $fieldnames The caller's name for each property, for the error message
     * @return array[] One problem entry per invalid property, keyed by the property
     */
    private function validate(stdClass $user, array $fieldnames): array {
        // The same plugins as core_user_create_users: mnet users need a remote host, and webservice users are not created here.
        $auths = array_diff_key(\core_component::get_plugin_list('auth'), ['mnet' => true, 'webservice' => true]);
        $columns = $this->db->get_columns('user');

        $errors = [];
        foreach ((array) $user as $property => $value) {
            // A null value is left for the default, and anything which is not a column is not saved.
            if ($value === null || !isset($columns[$property])) {
                continue;
            }

            $valid = match ($property) {
                'auth' => array_key_exists($value, $auths),
                // The same choices as the email preference forms: 0 for plain text, 1 for HTML.
                'mailformat' => in_array($value, [0, 1], true),
                'maildisplay' => in_array($value, [
                    \core_user::MAILDISPLAY_HIDE,
                    \core_user::MAILDISPLAY_EVERYONE,
                    \core_user::MAILDISPLAY_COURSE_MEMBERS_ONLY,
                ], true),
                // The server default is chosen with null, so 99 is not an accepted name.
                'timezone' => array_key_exists($value, \core_date::get_list_of_timezones()),
                default => true,
            };
            $valid = $valid && \core\user::validate([$property => $value]) === true;
            $maxlength = $columns[$property]->max_length;
            if ($valid && is_string($value) && $maxlength > 0) {
                $valid = \core_text::strlen($value) <= $maxlength;
            }

            if (!$valid) {
                $name = str_replace('/', '.', $fieldnames[$property] ?? $property);
                $errors[$property] = field_errors_exception::error(
                    'invalidvalue',
                    get_string('invalidvalue', 'error', $name),
                    $property,
                );
            }
        }

        return $errors;
    }

    /**
     * Check that the username, and the email address where the site requires it, are not already in use.
     *
     * @param stdClass $user
     * @param string[] $fieldnames
     * @throws conflict_exception
     */
    private function check_conflicts(stdClass $user, array $fieldnames): void {
        global $CFG;

        $errors = [];
        if ($this->db->record_exists('user', ['username' => $user->username, 'mnethostid' => $user->mnethostid])) {
            $errors[] = field_errors_exception::error('usernameexists', get_string('usernameexists'), 'username');
        }

        if (empty($CFG->allowaccountssameemail)) {
            $select = $this->db->sql_equal('email', ':email', false) . ' AND mnethostid = :mnethostid';
            if ($this->db->record_exists_select('user', $select, ['email' => $user->email, 'mnethostid' => $user->mnethostid])) {
                $errors[] = field_errors_exception::error('emailexists', get_string('emailexists'), 'email');
            }
        }

        if ($errors) {
            throw new conflict_exception($this->name_errors($errors, $fieldnames));
        }
    }
}
