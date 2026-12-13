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

/**
 * @package    local_displace
 * @copyright  2026 Austrian Federal Ministry of Education
 * @author     GTN solutions
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

function xmldb_local_displace_upgrade(int $oldversion): bool {
    if ($oldversion < 2026121301) {
        // Checked checkboxes were stored as "int" (the value of PARAM_INT) instead of "1".
        foreach ((array)get_config('local_displace') as $name => $value) {
            if ($value === 'int') {
                set_config($name, '1', 'local_displace');
            }
        }

        // Replaced by coursecat_enabled_admin and coursecat_enabled_user.
        unset_config('coursecat_enabled', 'local_displace');
        // The page for this redirect never existed.
        unset_config('question_enabled', 'local_displace');

        upgrade_plugin_savepoint(true, 2026121301, 'local', 'displace');
    }

    return true;
}
