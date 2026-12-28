<?php
// This file is part of Moodle - https://moodle.org/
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

/**
 * Example data of the documentation captures. It creates accounts, a role, a course and four URL activities with invented
 * names, turns the extension on, and it can run again.
 *
 * Options: --remove deletes the example data.
 *
 * @package    smarturlsource_courseurls
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

set_config('disabled', 0, 'smarturlsource_courseurls');
\core_plugin_manager::reset_caches();

$people = [
    'cladmin' => ['Amparo', 'Quiroga'],
    'clteacher' => ['Hugo', 'Benavides'],
    'clstudent' => ['Vera', 'Montalvo'],
];
$system = context_system::instance();

if ($options['remove']) {
    if ($course = $DB->get_record('course', ['shortname' => 'CL-HIST'])) {
        delete_course($course, false);
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'clsiteadmin'])) {
        delete_role($roleid);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $ids[$username] = (int)$DB->get_field('user', 'id', ['username' => $username, 'deleted' => 0])
        ?: (int)$generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
            'lang' => 'en',
        ])->id;
}

$roleid = (int)$DB->get_field('role', 'id', ['shortname' => 'clsiteadmin']);
if (!$roleid) {
    $roleid = create_role('Documentation catalogue administrator', 'clsiteadmin', '');
    set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
}
assign_capability('moodle/site:config', CAP_ALLOW, $roleid, $system->id, true);
role_assign($roleid, $ids['cladmin'], $system->id);
$managerrole = (int)$DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST);
role_assign($managerrole, $ids['cladmin'], $system->id);

$courseid = (int)$DB->get_field('course', 'id', ['shortname' => 'CL-HIST']);
if (!$courseid) {
    $course = $generator->create_course([
        'shortname' => 'CL-HIST',
        'fullname' => 'Local History Project',
        'numsections' => 2,
        'startdate' => time() - WEEKSECS,
    ]);
    $courseid = (int)$course->id;
    $generator->enrol_user($ids['clteacher'], $courseid, 'editingteacher');
    $generator->enrol_user($ids['clstudent'], $courseid, 'student');
}

$links = [
    'Field interview guide' => [
        'https://example.org/interview-guide.pdf',
        'Questions to prepare before visiting a neighbour.',
        1,
    ],
    'Town archive' => ['https://archive.example.org/photographs', 'Photographs of the town from 1900 to 1975.', 1],
    'Museum floor plan' => ['https://museum.example.org/floor-plan', 'Where each room of the local museum is.', 1],
    'Marking criteria' => ['https://example.org/marking-criteria', 'Draft for the teaching team.', 0],
];
$existing = $DB->get_records_menu('url', ['course' => $courseid], '', 'name, id');
foreach ($links as $name => [$address, $description, $visible]) {
    if (!isset($existing[$name])) {
        $generator->create_module('url', [
            'course' => $courseid,
            'section' => 1,
            'name' => $name,
            'externalurl' => $address,
            'intro' => $description,
            'visible' => $visible,
        ]);
    }
}

cli_writeln("Example data ready. Course {$courseid}.");
