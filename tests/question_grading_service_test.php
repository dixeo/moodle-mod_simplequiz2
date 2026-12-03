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
 * Unit tests for question_grading_service.
 *
 * @package    mod_simplequiz2
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_simplequiz2;

/**
 * Tests for {@see question_grading_service}.
 */
final class question_grading_service_test extends \advanced_testcase {
    /**
     * Build a sample question object.
     *
     * @return \stdClass
     */
    protected function sample_question(): \stdClass {
        return (object) [
            'text' => 'Pick one',
            'correctfeedback' => 'Yes',
            'partiallycorrectfeedback' => 'Partly',
            'incorrectfeedback' => 'No',
            'answers' => [
                (object) ['text' => 'A', 'iscorrect' => 1],
                (object) ['text' => 'B', 'iscorrect' => 0],
            ],
        ];
    }

    /**
     * Fully correct single selection.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     */
    public function test_grade_question_correct(): void {
        $grading = question_grading_service::grade_question($this->sample_question(), '0');
        $this->assertTrue($grading['iscorrect']);
        $this->assertFalse($grading['haspartialcorrect']);
        $this->assertEquals([0 => true], $grading['results']);
    }

    /**
     * Wrong selection only.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     */
    public function test_grade_question_incorrect(): void {
        $grading = question_grading_service::grade_question($this->sample_question(), '1');
        $this->assertFalse($grading['iscorrect']);
        $this->assertFalse($grading['haspartialcorrect']);
        $this->assertEquals([1 => false], $grading['results']);
    }

    /**
     * Empty selection is incorrect.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     */
    public function test_grade_question_empty(): void {
        $grading = question_grading_service::grade_question($this->sample_question(), '');
        $this->assertFalse($grading['iscorrect']);
        $this->assertFalse($grading['haspartialcorrect']);
        $this->assertSame([], $grading['results']);
    }

    /**
     * first_correct_answer_plaintext returns stripped answer text.
     *
     * @covers \mod_simplequiz2\question_grading_service::first_correct_answer_plaintext
     */
    public function test_first_correct_answer_plaintext(): void {
        $text = question_grading_service::first_correct_answer_plaintext($this->sample_question());
        $this->assertSame('A', $text);
    }

    /**
     * An eight-answer question with three correct answers.
     *
     * @return \stdClass
     */
    protected function eight_answer_question(): \stdClass {
        $answers = [];
        for ($i = 0; $i < 8; $i++) {
            $answers[] = (object) ['text' => 'A' . $i, 'iscorrect' => in_array($i, [1, 4, 7], true) ? 1 : 0];
        }
        return (object) [
            'text' => 'Pick three',
            'correctfeedback' => 'Yes',
            'partiallycorrectfeedback' => 'Partly',
            'incorrectfeedback' => 'No',
            'answers' => $answers,
        ];
    }

    /**
     * Eight answers with three correct: the exact set, a partial set and a wrong set.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     */
    public function test_grade_eight_answers_three_correct(): void {
        $full = question_grading_service::grade_question($this->eight_answer_question(), '1,4,7');
        $this->assertTrue($full['iscorrect']);
        $this->assertFalse($full['haspartialcorrect']);

        $partial = question_grading_service::grade_question($this->eight_answer_question(), '1,7,2');
        $this->assertFalse($partial['iscorrect']);
        $this->assertTrue($partial['haspartialcorrect']);
        $this->assertEquals([1 => true, 2 => false, 7 => true], $partial['results']);

        $wrong = question_grading_service::grade_question($this->eight_answer_question(), '0,6');
        $this->assertFalse($wrong['iscorrect']);
        $this->assertFalse($wrong['haspartialcorrect']);
    }

    /**
     * A question whose answers are all wrong.
     *
     * @return \stdClass
     */
    protected function no_correct_answer_question(): \stdClass {
        return (object) [
            'text' => 'Nothing is right',
            'answers' => [
                (object) ['text' => 'A', 'iscorrect' => 0],
                (object) ['text' => 'B', 'iscorrect' => 0],
            ],
        ];
    }

    /**
     * An index that is not one of the answers is refused, even when no correct answer could be missed.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     * @covers \mod_simplequiz2\question_grading_service::grade_selection
     */
    public function test_grade_question_refuses_unknown_index(): void {
        $this->expectException(\invalid_parameter_exception::class);
        $this->expectExceptionMessage('Invalid answer index');
        question_grading_service::grade_question($this->no_correct_answer_question(), '5');
    }

    /**
     * A question without any correct answer is never graded correct.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     * @covers \mod_simplequiz2\question_grading_service::grade_selection
     */
    public function test_grade_question_without_correct_answer_is_incorrect(): void {
        $grading = question_grading_service::grade_question($this->no_correct_answer_question(), '0');
        $this->assertFalse($grading['iscorrect']);
        $this->assertFalse($grading['haspartialcorrect']);
        $this->assertEquals([0 => false], $grading['results']);
    }

    /**
     * A question without answers refuses any selected index.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_question
     * @covers \mod_simplequiz2\question_grading_service::grade_selection
     */
    public function test_grade_question_without_answers_refuses_selection(): void {
        $question = (object) ['text' => 'No answers', 'answers' => []];
        $this->expectException(\invalid_parameter_exception::class);
        $this->expectExceptionMessage('Invalid answer index');
        question_grading_service::grade_question($question, '0');
    }

    /**
     * Selections are trimmed, deduplicated and returned as integers.
     *
     * @covers \mod_simplequiz2\question_grading_service::parse_selection
     */
    public function test_parse_selection_valid(): void {
        $this->assertSame([1, 2], question_grading_service::parse_selection('1, 2'));
        $this->assertSame([3], question_grading_service::parse_selection('3,3'));
        $this->assertSame([], question_grading_service::parse_selection(''));
    }

    /**
     * Data provider of malformed selections.
     *
     * @return array<string, array{0: string}>
     */
    public static function malformed_selection_provider(): array {
        return [
            'letter' => ['a'],
            'negative' => ['-1'],
            'empty token' => ['1,,2'],
            'decimal' => ['1.5'],
        ];
    }

    /**
     * Malformed selections are refused.
     *
     * @dataProvider malformed_selection_provider
     * @covers \mod_simplequiz2\question_grading_service::parse_selection
     * @param string $csv Malformed selection.
     */
    public function test_parse_selection_refuses_malformed(string $csv): void {
        $this->expectException(\invalid_parameter_exception::class);
        $this->expectExceptionMessage('Invalid answer index');
        question_grading_service::parse_selection($csv);
    }

    /**
     * A parsed selection of the stored correct index is graded correct.
     *
     * @covers \mod_simplequiz2\question_grading_service::grade_selection
     */
    public function test_grade_selection_correct(): void {
        $grading = question_grading_service::grade_selection($this->sample_question(), [0]);
        $this->assertTrue($grading['iscorrect']);
        $this->assertEquals([0 => true], $grading['results']);
    }
}
