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
 * Server-side authoring rules for questions submitted through the activity form.
 *
 * @package    mod_simplequiz2
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_simplequiz2\util;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/simplequiz2/lib.php');

/**
 * Validates the question slots of the activity form.
 *
 * Mirrors the client-side rules in edit.js: every question with text needs at least two
 * answers and at least one of them marked correct. Answers are counted the same way as
 * simplequiz2_prepare_question_from_mod_form() stores them.
 */
final class question_authoring {
    /**
     * Validate the question slots of submitted form data.
     *
     * @param array $data Submitted form data (as passed to moodleform::validation()).
     * @return array<string, string> Errors keyed by the question text element name.
     */
    public static function validate_form_questions(array $data): array {
        $errors = [];

        for ($i = 0; $i < MOD_SIMPLEQUIZ2_MAX_QUESTION_NB; $i++) {
            $slot = $data["questions{$i}"] ?? null;
            if (!is_array($slot)) {
                continue;
            }

            $text = $slot['text']['text'] ?? '';
            if (editor_content::is_empty(is_string($text) ? $text : '')) {
                continue;
            }

            $answercount = 0;
            $correctcount = 0;
            $answers = is_array($slot['answers'] ?? null) ? $slot['answers'] : [];
            $correctflags = is_array($slot['correctanswers'] ?? null) ? $slot['correctanswers'] : [];
            foreach ($answers as $j => $answer) {
                $answertext = is_array($answer) ? ($answer['text'] ?? '') : '';
                if (editor_content::is_empty(is_string($answertext) ? $answertext : '')) {
                    continue;
                }
                if ($answercount >= MOD_SIMPLEQUIZ2_MAX_ANSWER_NB) {
                    break;
                }
                $answercount++;
                if (!empty($correctflags[$j])) {
                    $correctcount++;
                }
            }

            $element = "questions{$i}[text][text]";
            if ($answercount < 2) {
                $errors[$element] = get_string('notenoughanswerserror', 'simplequiz2');
            } else if ($correctcount === 0) {
                $errors[$element] = get_string('norightanswererror', 'simplequiz2');
            }
        }

        return $errors;
    }
}
