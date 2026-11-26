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
 * Version information for the regexpadaptivewithhelp question behaviour.
 *
 * @package    qbehaviour_regexpadaptivewithhelp
 * @subpackage regexpadaptivewithhelp
 * @copyright  2011-2026 Joseph Rézeau
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'qbehaviour_regexpadaptivewithhelp';
$plugin->version  = 2026112600;
// Requires Moodle 5.0. Sites on Moodle 4.x should keep release 4.5.
$plugin->requires = 2025041400.00;
$plugin->supported = [500, 503];
$plugin->release = '5.3.0';
$plugin->maturity = MATURITY_STABLE;
