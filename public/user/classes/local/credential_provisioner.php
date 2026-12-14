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

use core\authentication;
use core\authentication\password;
use core\exception\field_errors_exception;
use stdClass;

/**
 * Applies the authentication plugin and password policy to the credentials of a new user.
 *
 * @package    core_user
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class credential_provisioner {
    /**
     * Constructor.
     *
     * @param authentication $authentication
     * @param password $password
     */
    public function __construct(
        /** @var authentication The authentication plugin manager */
        protected authentication $authentication,
        /** @var password The password policy and hashing service */
        protected password $password,
    ) {
    }

    /**
     * Get the problems with the requested credentials.
     *
     * @param stdClass $user The new user record, with a valid auth
     * @param credential_options $options
     * @return array[] One problem entry per problem, see field_errors_exception::error()
     */
    public function validate(stdClass $user, credential_options $options): array {
        $errors = [];
        if (!$this->authentication->is_internal($user->auth)) {
            if ($options->has_password() || $options->generate) {
                $errors[] = $this->error('passwordnotsupported', $options->has_password() ? 'password' : 'generate');
            }
        } else if ($options->has_password() && $options->generate) {
            $errors[] = $this->error('passwordconflict', 'generate');
        } else if (!$options->has_password() && !$options->generate) {
            $errors[] = $this->error('passwordrequired', 'password');
        } else if ($options->has_password() && !$this->password->check_policy($options->password, $errmsg, $user)) {
            $errors[] = field_errors_exception::error('invalidpasswordpolicy', $errmsg, 'password');
        }

        if ($options->sendemail !== null && !$options->generate) {
            $errors[] = $this->error('sendpasswordemailnotgenerated', 'sendemail');
        }

        return $errors;
    }

    /**
     * Set the password of the new user record before it is saved.
     *
     * @param stdClass $user
     * @param credential_options $options
     * @return bool Whether the authentication plugin must store the password when the user is saved
     */
    public function prepare(stdClass $user, credential_options $options): bool {
        if (!$this->authentication->is_internal($user->auth)) {
            $user->password = AUTH_PASSWORD_NOT_CACHED;
            return false;
        }

        if ($options->should_email()) {
            // The password is set when it is emailed, after the user is saved.
            $user->password = '';
            return false;
        }

        $user->password = $options->generate ? $this->password->generate() : $options->password;
        return true;
    }

    /**
     * Apply any policy which needs the saved user, within the same transaction.
     *
     * @param stdClass $user The saved user
     * @param credential_options $options
     */
    public function after_insert(stdClass $user, credential_options $options): void {
        if ($options->generate) {
            set_user_preference('auth_forcepasswordchange', 1, $user->id);
        }
    }

    /**
     * Email a generated password, once the user has been committed.
     *
     * @param stdClass $user The full saved user record
     * @param credential_options $options
     * @return string|null The credentialEmailStatus, or null if no password was generated
     */
    public function deliver(stdClass $user, credential_options $options): ?string {
        if (!$options->generate) {
            return null;
        }

        if (!$options->should_email()) {
            return 'notRequested';
        }

        try {
            // A suspended user is not emailed, though the password is still set.
            $sent = setnew_password_and_mail($user) && empty($user->suspended);
        } catch (\Throwable $e) {
            // The user is already saved, so an email which throws, for example from a hook, is a failed email.
            $sent = false;
        }
        return $sent ? 'sent' : 'failed';
    }

    /**
     * Build a problem entry described by its error string.
     *
     * @param string $code The error string identifier, in the error component
     * @param string $field The credential option
     * @return array
     */
    private function error(string $code, string $field): array {
        return field_errors_exception::error($code, get_string($code, 'error'), $field);
    }
}
