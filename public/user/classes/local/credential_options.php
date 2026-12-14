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

namespace core_user\local;

/**
 * The credentials requested for a new user.
 *
 * @package    core_user
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class credential_options {
    /**
     * Constructor.
     *
     * @param string|null $password An explicit password
     * @param bool $generate Whether to generate a password
     * @param bool|null $sendemail Whether to email a generated password, or null if not stated
     */
    public function __construct(
        /** @var string|null An explicit password */
        public readonly ?string $password = null,
        /** @var bool Whether to generate a password */
        public readonly bool $generate = false,
        /** @var bool|null Whether to email a generated password, or null if not stated */
        public readonly ?bool $sendemail = null,
    ) {
    }

    /**
     * Whether an explicit password was given.
     *
     * @return bool
     */
    public function has_password(): bool {
        return $this->password !== null && $this->password !== '';
    }

    /**
     * Whether a generated password should be emailed, which is the default.
     *
     * @return bool
     */
    public function should_email(): bool {
        return $this->generate && ($this->sendemail ?? true);
    }
}
