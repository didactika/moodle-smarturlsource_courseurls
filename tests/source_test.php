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

namespace smarturlsource_courseurls;

use mod_smarturl\external\get_catalogue_resources;
use mod_smarturl\local\catalogue\catalogue;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(source::class)]
/**
 * Tests the URL activities the course links catalogue offers, and how Smart URL shows them.
 *
 * @package    smarturlsource_courseurls
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlsource_courseurls\source
 */
final class source_test extends \advanced_testcase {
    /**
     * A course with three URL activities, one of them hidden from students, and a teacher and a student in it.
     *
     * @return array The course context, the teacher and the student.
     */
    private function course(): array {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $generator->create_module('url', ['course' => $course->id, 'name' => 'Reading list',
            'externalurl' => 'https://library.example.org/reading', 'intro' => '<p>The <b>books</b> of the term.</p>',
            'introformat' => FORMAT_HTML]);
        $generator->create_module('url', ['course' => $course->id, 'name' => 'Course guide',
            'externalurl' => 'https://example.org/guide.pdf', 'intro' => 'Weeks 1 to 4.']);
        $generator->create_module('url', ['course' => $course->id, 'name' => 'Answers', 'visible' => 0,
            'externalurl' => 'https://example.org/answers.pdf', 'intro' => 'Solutions.']);
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $student = $generator->create_and_enrol($course, 'student');
        return [\context_course::instance($course->id), $teacher, $student];
    }

    /**
     * The URL activities a person can see in the course, by name.
     */
    public function test_lists_the_url_activities_a_person_sees(): void {
        $this->resetAfterTest();
        [$context, $teacher, $student] = $this->course();

        $this->setUser($teacher);
        $this->assertSame([
            ['title' => 'Answers', 'url' => 'https://example.org/answers.pdf', 'description' => 'Solutions.'],
            ['title' => 'Course guide', 'url' => 'https://example.org/guide.pdf', 'description' => 'Weeks 1 to 4.'],
            ['title' => 'Reading list', 'url' => 'https://library.example.org/reading', 'description' => 'The books of the term.'],
        ], (new source())->resources($context));

        $this->setUser($student);
        $this->assertSame(['Course guide', 'Reading list'], array_column((new source())->resources($context), 'title'));
    }

    /**
     * A course without URL activities offers nothing.
     */
    public function test_offers_nothing_without_url_activities(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setAdminUser();
        $this->assertSame([], (new source())->resources(\context_course::instance($course->id)));
    }

    /**
     * Smart URL offers the catalogue to the form and its resources through its web service, with the host of each link.
     */
    public function test_smart_url_offers_the_catalogue(): void {
        $this->resetAfterTest();
        [$context, $teacher, $student] = $this->course();
        $this->setUser($teacher);

        $this->assertContains(
            ['name' => 'courseurls', 'title' => get_string('pluginname', 'smarturlsource_courseurls')],
            catalogue::catalogues(),
        );
        $resources = get_catalogue_resources::execute((int)$context->instanceid, 0, 'courseurls')['resources'];
        $this->assertSame(['Answers', 'Course guide', 'Reading list'], array_column($resources, 'title'));
        $this->assertSame('library.example.org', $resources[2]['host']);
        $this->assertSame('The books of the term.', $resources[2]['description']);

        $this->setUser($student);
        try {
            get_catalogue_resources::execute((int)$context->instanceid, 0, 'courseurls');
            $this->fail('A student may not write the link of a Smart URL.');
        } catch (\required_capability_exception) {
            $this->assertTrue(true);
        }
    }

    /**
     * Once the catalogue is disabled, Smart URL neither offers it nor lists its resources.
     */
    public function test_a_disabled_catalogue_is_not_offered(): void {
        $this->resetAfterTest();
        [$context, $teacher] = $this->course();
        $this->setUser($teacher);
        \mod_smarturl\plugininfo\smarturlsource::enable_plugin('courseurls', 0);

        $this->assertNotContains('courseurls', array_column(catalogue::catalogues(), 'name'));
        $this->expectException(\invalid_parameter_exception::class);
        catalogue::resources($context, 'courseurls');
    }
}
