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

namespace mod_simplequiz2\util;

use mod_simplequiz2\simplequiz;

/**
 * Unit tests for the student URLs of answer files.
 *
 * @package    mod_simplequiz2
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \mod_simplequiz2\util\answer_file_target
 */
final class answer_file_target_test extends \advanced_testcase {
    /**
     * Set up each test case.
     */
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Create a one-question activity with four answers that each carry a file in "data".
     *
     * @return array{0: \stdClass, 1: \cm_info, 2: \stdClass, 3: int}
     */
    private function create_picture_question(): array {
        $answers = [];
        for ($i = 0; $i < 4; $i++) {
            $answers[] = (object) [
                'text' => "<img src=\"@@PLUGINFILE@@/pic{$i}.png\" alt=\"Answer {$i}\">",
                'iscorrect' => $i === 0 ? 1 : 0,
            ];
        }
        $question = (object) [
            'text' => '<p>Pick a picture</p>',
            'correctfeedback' => '',
            'partiallycorrectfeedback' => '',
            'incorrectfeedback' => '',
            'answers' => $answers,
        ];
        $course = $this->getDataGenerator()->create_course();
        $instance = $this->getDataGenerator()->get_plugin_generator('mod_simplequiz2')->create_instance([
            'course' => $course->id,
            'questions' => json_encode([$question]),
        ]);
        $cm = get_fast_modinfo($course)->get_cm($instance->cmid);
        $context = \context_module::instance($cm->id);
        $fs = get_file_storage();
        for ($i = 0; $i < 4; $i++) {
            $fs->create_file_from_string([
                'contextid' => $context->id,
                'component' => 'mod_simplequiz2',
                'filearea' => 'data',
                'itemid' => file_itemid::answer(0, $i),
                'filepath' => '/',
                'filename' => "pic{$i}.png",
            ], "picture {$i}");
        }
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($student);
        $attemptid = (new simplequiz((int) $cm->id))->get_or_create_open_attempt((int) $student->id);

        return [$course, $cm, $student, $attemptid];
    }

    /**
     * The owner of the attempt reaches the stored answer shown at each display position.
     */
    public function test_owner_resolves_every_display_position(): void {
        [, $cm, $student, $attemptid] = $this->create_picture_question();
        $permutation = answer_order::permutation($attemptid, 0, 4);

        for ($d = 0; $d < 4; $d++) {
            $this->assertSame(
                file_itemid::answer(0, $permutation[$d]),
                answer_file_target::resolve_stored_itemid($cm, (int) $student->id, $attemptid, 0, $d)
            );
        }
    }

    /**
     * Requests outside the owner's attempt and the question's answers are refused.
     */
    public function test_refusals(): void {
        [$course, $cm, $student, $attemptid] = $this->create_picture_question();
        $userid = (int) $student->id;
        $this->assertNotNull(answer_file_target::resolve_stored_itemid($cm, $userid, $attemptid, 0, 0));

        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->assertNull(answer_file_target::resolve_stored_itemid($cm, (int) $other->id, $attemptid, 0, 0));

        $othercm = $this->getDataGenerator()->get_plugin_generator('mod_simplequiz2')->create_instance([
            'course' => $course->id,
        ]);
        $othercminfo = get_fast_modinfo($course)->get_cm($othercm->cmid);
        $this->assertNull(answer_file_target::resolve_stored_itemid($othercminfo, $userid, $attemptid, 0, 0));

        $this->assertNull(answer_file_target::resolve_stored_itemid($cm, $userid, $attemptid, 0, 4));
        $this->assertNull(answer_file_target::resolve_stored_itemid($cm, $userid, $attemptid, 0, -1));
        $this->assertNull(answer_file_target::resolve_stored_itemid($cm, $userid, $attemptid, 1, 0));
        $this->assertNull(answer_file_target::resolve_stored_itemid($cm, $userid, $attemptid, -1, 0));
    }

    /**
     * Student URLs carry the attempt, question and display position.
     */
    public function test_urls(): void {
        [, $cm] = $this->create_picture_question();
        $context = \context_module::instance($cm->id);
        $target = new answer_file_target(12, 3, 2);

        $this->assertStringEndsWith(
            "/pluginfile.php/{$context->id}/mod_simplequiz2/answer/12/3/2/",
            $target->base_url($context)
        );
        $this->assertStringEndsWith(
            "/pluginfile.php/{$context->id}/mod_simplequiz2/answer/12/3/2/sub/pic.png",
            $target->file_url($context, '/sub/', 'pic.png')
        );
    }
}
