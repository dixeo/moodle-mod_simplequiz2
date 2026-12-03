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

/**
 * Unit tests for the server-side question authoring rules.
 *
 * @package    mod_simplequiz2
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \mod_simplequiz2\util\question_authoring
 */
final class question_authoring_test extends \advanced_testcase {
    /**
     * Build one question slot in the shape the activity form submits.
     *
     * @param string $text Question text.
     * @param string[] $answers Answer texts, by slot.
     * @param int[] $correct Correct flags, by slot.
     * @return array
     */
    protected function form_slot(string $text, array $answers, array $correct): array {
        global $CFG;
        require_once($CFG->dirroot . '/mod/simplequiz2/lib.php');

        $slot = [
            'questionorder' => 0,
            'text' => ['text' => $text, 'format' => FORMAT_HTML, 'itemid' => 0],
            'answers' => [],
            'correctanswers' => [],
        ];
        for ($j = 0; $j < MOD_SIMPLEQUIZ2_MAX_ANSWER_NB; $j++) {
            $slot['answers'][$j] = ['text' => $answers[$j] ?? '', 'format' => FORMAT_HTML, 'itemid' => 0];
            $slot['correctanswers'][$j] = $correct[$j] ?? 0;
        }
        return $slot;
    }

    /**
     * A question with two answers and no correct one is refused.
     */
    public function test_question_without_correct_answer(): void {
        $errors = question_authoring::validate_form_questions([
            'questions0' => $this->form_slot('<p>Q</p>', ['<p>A</p>', '<p>B</p>'], [0, 0]),
        ]);
        $this->assertSame(
            ['questions0[text][text]' => get_string('norightanswererror', 'simplequiz2')],
            $errors
        );
    }

    /**
     * A question with a single answer is refused, even when that answer is correct.
     */
    public function test_question_with_single_answer(): void {
        $errors = question_authoring::validate_form_questions([
            'questions0' => $this->form_slot('<p>Q</p>', ['<p>A</p>'], [1]),
        ]);
        $this->assertSame(
            ['questions0[text][text]' => get_string('notenoughanswerserror', 'simplequiz2')],
            $errors
        );
    }

    /**
     * A question with two answers and one correct answer is accepted.
     */
    public function test_valid_question(): void {
        $errors = question_authoring::validate_form_questions([
            'questions0' => $this->form_slot('<p>Q</p>', ['<p>A</p>', '<p>B</p>'], [0, 1]),
        ]);
        $this->assertSame([], $errors);
    }

    /**
     * A slot without question text is ignored, even with an invalid answer set.
     */
    public function test_empty_question_slot_is_ignored(): void {
        $errors = question_authoring::validate_form_questions([
            'questions0' => $this->form_slot('<p>Q</p>', ['<p>A</p>', '<p>B</p>'], [1, 0]),
            'questions1' => $this->form_slot('<p><br></p>', ['<p>A</p>'], [0]),
        ]);
        $this->assertSame([], $errors);
    }

    /**
     * A correct flag on an empty answer does not count as a correct answer.
     */
    public function test_correct_flag_on_empty_answer_does_not_count(): void {
        $errors = question_authoring::validate_form_questions([
            'questions2' => $this->form_slot('<p>Q</p>', ['<p>A</p>', '<p>B</p>', '<p><br></p>'], [0, 0, 1]),
        ]);
        $this->assertSame(
            ['questions2[text][text]' => get_string('norightanswererror', 'simplequiz2')],
            $errors
        );
    }
}
