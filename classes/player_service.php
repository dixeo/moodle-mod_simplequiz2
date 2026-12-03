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
 * Shared player preparation and rendering for activity and embed modes.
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
 * Prepares question data and renders the student player template.
 */
class player_service {
    /**
     * Prepare question objects for Mustache (order answers, set order flags).
     * Strips iscorrect from answer objects so it is not exposed in HTML.
     *
     * With an attempt id (activity mode), answers follow the keyed order of
     * {@see \mod_simplequiz2\util\answer_order} and each answer's order is its display
     * position, which the grading web service maps back to the stored index.
     * Without one (embed mode), answers are shuffled and keep their stored index.
     *
     * @param array $questionsdata Decoded question structures.
     * @param int|null $attemptid Attempt data row id in activity mode, null in embed mode.
     * @return array Template-ready question list.
     */
    public static function prepare_questions_for_display(array $questionsdata, ?int $attemptid = null): array {
        $data = [];
        $count = count($questionsdata);

        foreach ($questionsdata as $order => $question) {
            if (is_array($question)) {
                $question = (object) $question;
            }

            $question = simplequiz2_normalize_question($question);
            $displayquestion = clone $question;
            $displayquestion->order = $order;
            $displayquestion->rank = $order + 1;
            $displayquestion->islast = ($order + 1 === $count);
            unset(
                $displayquestion->correctfeedback,
                $displayquestion->partiallycorrectfeedback,
                $displayquestion->incorrectfeedback
            );

            $answers = [];
            foreach ($displayquestion->answers as $rank => $answer) {
                if (is_array($answer)) {
                    $answer = (object) $answer;
                }
                $displayanswer = clone $answer;
                $displayanswer->order = $rank;
                unset($displayanswer->iscorrect);
                $answers[] = $displayanswer;
            }

            if ($attemptid === null) {
                shuffle($answers);
            } else {
                $permutation = util\answer_order::permutation($attemptid, (int) $order, count($answers));
                $ordered = [];
                foreach ($permutation as $displayposition => $storedindex) {
                    $displayanswer = $answers[$storedindex];
                    $displayanswer->order = $displayposition;
                    $ordered[] = $displayanswer;
                }
                $answers = $ordered;
            }
            $displayquestion->answers = $answers;
            $data[] = $displayquestion;
        }

        return $data;
    }

    /**
     * Render the quiz player HTML.
     *
     * @param array $questionsdata Raw decoded questions (may include iscorrect).
     * @param array $options embed, show_cancel, title, attemptid (activity mode only)
     * @return string Rendered HTML.
     */
    public static function render_player(array $questionsdata, array $options = []): string {
        global $PAGE;

        $embed = !empty($options['embed']);
        $showcancel = !empty($options['show_cancel']);
        $title = $options['title'] ?? '';

        $renderer = $PAGE->get_renderer('mod_simplequiz2');
        $attemptid = (!$embed && isset($options['attemptid'])) ? (int) $options['attemptid'] : null;
        $prepared = self::prepare_questions_for_display($questionsdata, $attemptid);

        $playerhtml = $renderer->render_from_template('mod_simplequiz2/simplequiz_container', [
            'questions' => $prepared,
            'embed' => $embed,
        ]);

        if ($embed) {
            return $renderer->render_from_template('mod_simplequiz2/embed_wrapper', [
                'playerhtml' => $playerhtml,
            ]);
        }

        return \html_writer::div($playerhtml, 'simplequiz2-player');
    }
}
