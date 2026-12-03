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
 * Shared question grading for the activity and embed web services.
 *
 * @package    mod_simplequiz2
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_simplequiz2;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/simplequiz2/lib.php');

/**
 * Grade a simplequiz2 question against selected answer indices.
 */
class question_grading_service {
    /**
     * Grade selected answers for one question.
     *
     * @param object $question Normalized question object.
     * @param string $useranswerscsv Comma-separated answer indices, or empty string.
     * @return array{iscorrect: bool, results: array<int, bool>, haspartialcorrect: bool}
     * @throws \invalid_parameter_exception When the selection is malformed or names an answer that does not exist.
     */
    public static function grade_question(object $question, string $useranswerscsv): array {
        return self::grade_selection($question, self::parse_selection($useranswerscsv));
    }

    /**
     * Parse a comma-separated list of answer indices.
     *
     * Every token must be a non-negative integer; duplicates are removed.
     *
     * @param string $csv Comma-separated answer indices, or empty string.
     * @return int[]
     * @throws \invalid_parameter_exception When a token is not a non-negative integer.
     */
    public static function parse_selection(string $csv): array {
        if (trim($csv) === '') {
            return [];
        }

        $selected = [];
        foreach (explode(',', $csv) as $token) {
            $token = trim($token);
            if (!preg_match('/^\d+$/', $token)) {
                throw new \invalid_parameter_exception('Invalid answer index');
            }
            $selected[] = (int) $token;
        }

        return array_values(array_unique($selected));
    }

    /**
     * Grade a parsed selection of stored answer indices for one question.
     *
     * Fails closed: an index that is not one of the question's answers is refused, and a question
     * without any correct answer can never be graded correct.
     *
     * @param object $question Question object (normalized here).
     * @param int[] $selectedids Stored answer indices chosen by the user.
     * @return array{iscorrect: bool, results: array<int, bool>, haspartialcorrect: bool}
     * @throws \invalid_parameter_exception When a selected index is not an answer of the question.
     */
    public static function grade_selection(object $question, array $selectedids): array {
        $question = simplequiz2_normalize_question($question);
        $answers = (array) ($question->answers ?? []);
        $answerkeys = array_map('intval', array_keys($answers));
        $selectedids = array_map('intval', $selectedids);

        foreach ($selectedids as $selectedid) {
            if (!in_array($selectedid, $answerkeys, true)) {
                throw new \invalid_parameter_exception('Invalid answer index');
            }
        }

        $results = [];

        if ($selectedids === []) {
            $iscorrect = false;
        } else {
            $iscorrect = false;
            foreach ($answers as $answer) {
                if ((int) ((object) $answer)->iscorrect === 1) {
                    $iscorrect = true;
                    break;
                }
            }

            foreach ($answers as $answerid => $answer) {
                $answerid = (int) $answerid;
                if (is_array($answer)) {
                    $answer = (object) $answer;
                }

                if ((int) $answer->iscorrect === 1 && !in_array($answerid, $selectedids, true)) {
                    $iscorrect = false;
                    continue;
                }

                if ((int) $answer->iscorrect === 0 && in_array($answerid, $selectedids, true)) {
                    $iscorrect = false;
                    $results[$answerid] = false;
                    continue;
                }

                if (in_array($answerid, $selectedids, true)) {
                    $results[$answerid] = true;
                }
            }
        }

        $haspartialcorrect = false;
        if (!$iscorrect && $selectedids !== []) {
            foreach ($results as $result) {
                if ($result === true) {
                    $haspartialcorrect = true;
                    break;
                }
            }
        }

        return [
            'iscorrect' => $iscorrect,
            'results' => $results,
            'haspartialcorrect' => $haspartialcorrect,
        ];
    }

    /**
     * Plain text of the first correct answer (for tutor context after check).
     *
     * @param object $question Normalized question object.
     * @return string
     */
    public static function first_correct_answer_plaintext(object $question): string {
        $question = simplequiz2_normalize_question($question);

        foreach ($question->answers as $answer) {
            if (is_array($answer)) {
                $answer = (object) $answer;
            }
            if ((int) $answer->iscorrect === 1) {
                return trim(html_to_text($answer->text ?? '', 0, false));
            }
        }

        return '';
    }
}
