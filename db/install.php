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
 * Post-installation script for format_mimo.
 *
 * @package    format_mimo
 * @copyright  2025 Tobias Garske
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Post installation procedure.
 */
function xmldb_format_mimo_install() {
    // The bundled images would break core tests which expect a site without additional files.
    // Tests that need the default tags and profiles initialise them on their own.
    if (!defined('PHPUNIT_TEST') || !PHPUNIT_TEST) {
        // Initialize default tags.
        \core\di::get(\format_mimo\tag_manager::class)->initialize_default_tags();
        // Initialize default activity profiles (base_symbols, primary_horst).
        \core\di::get(\format_mimo\profile_manager::class)->initialize_default_profiles();
    }
    // Initialize default description tags.
    \core\di::get(\format_mimo\description_tag_manager::class)->initialize_default_description_tags();
    // Initialize default activity descriptions for all activity types.
    \core\di::get(\format_mimo\activity_description_manager::class)->initialize_default_activity_descriptions();
    // Initialize default completion overrides per module type.
    \core\di::get(\format_mimo\completion_defaults_manager::class)->initialize_default_completion_defaults();
}
