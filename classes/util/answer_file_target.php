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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/simplequiz2/lib.php');

/**
 * Student URLs of answer files in the activity player.
 *
 * Answer files are stored in the "data" area under the item id of the stored answer.
 * The player links them through the virtual "answer" area instead, as
 * answer/<attemptid>/<questionorder>/<displayposition>/<filepath><filename>, so the
 * URL carries the same display position as the answer button and never the stored
 * index. {@see self::resolve_stored_itemid()} maps such a URL back to the stored item id.
 *
 * @package    mod_simplequiz2
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class answer_file_target {
    /** @var string Virtual file area that serves answer files by display position. */
    public const FILEAREA = 'answer';

    /** @var int Attempt data row id. */
    private int $attemptid;

    /** @var int Zero-based question index. */
    private int $questionorder;

    /** @var int Display position of the answer in this attempt. */
    private int $displayposition;

    /**
     * Target of one answer as shown in one attempt.
     *
     * @param int $attemptid Attempt data row id.
     * @param int $questionorder Zero-based question index.
     * @param int $displayposition Display position of the answer.
     */
    public function __construct(int $attemptid, int $questionorder, int $displayposition) {
        $this->attemptid = $attemptid;
        $this->questionorder = $questionorder;
        $this->displayposition = $displayposition;
    }

    /**
     * Base URL that replaces the @@PLUGINFILE@@/ token of the answer HTML.
     *
     * @param \context $context Module context.
     * @return string URL ending with a slash.
     */
    public function base_url(\context $context): string {
        return \moodle_url::make_pluginfile_url(
            $context->id,
            'mod_simplequiz2',
            self::FILEAREA,
            $this->attemptid,
            "/{$this->questionorder}/{$this->displayposition}/",
            ''
        )->out(false);
    }

    /**
     * URL of one file of the answer.
     *
     * @param \context $context Module context.
     * @param string $filepath File path inside the answer field, starting and ending with a slash.
     * @param string $filename File name.
     * @return string
     */
    public function file_url(\context $context, string $filepath, string $filename): string {
        return \moodle_url::make_pluginfile_url(
            $context->id,
            'mod_simplequiz2',
            self::FILEAREA,
            $this->attemptid,
            "/{$this->questionorder}/{$this->displayposition}" . $filepath,
            $filename
        )->out(false);
    }

    /**
     * Stored "data" item id behind an answer URL, for the owner of the attempt.
     *
     * The answer count comes from the stored question, the same count the player and
     * the grading web service use, so a request cannot choose the permutation.
     *
     * @param \stdClass|\cm_info $cm Course module.
     * @param int $userid User requesting the file.
     * @param int $attemptid Attempt data row id from the URL.
     * @param int $questionorder Zero-based question index from the URL.
     * @param int $displayposition Display position from the URL.
     * @return int|null Item id in the "data" area, or null when the request is refused.
     */
    public static function resolve_stored_itemid(
        \stdClass|\cm_info $cm,
        int $userid,
        int $attemptid,
        int $questionorder,
        int $displayposition
    ): ?int {
        global $DB;

        if (!$DB->record_exists('simplequiz2_attempt_data', ['id' => $attemptid, 'cmid' => $cm->id, 'userid' => $userid])) {
            return null;
        }

        $questions = json_decode((string) $DB->get_field('simplequiz2', 'questions', ['id' => $cm->instance]));
        $questions = is_array($questions) ? $questions : (array) $questions;
        if ($questionorder < 0 || !array_key_exists($questionorder, $questions)) {
            return null;
        }
        $question = simplequiz2_normalize_question((object) $questions[$questionorder]);
        $count = count((array) ($question->answers ?? []));

        try {
            [$stored] = answer_order::to_stored(
                answer_order::permutation($attemptid, $questionorder, $count),
                [$displayposition]
            );
        } catch (\invalid_parameter_exception $e) {
            return null;
        }

        if (!file_itemid::has_itemid($questionorder, $stored)) {
            return null;
        }

        return file_itemid::answer($questionorder, $stored);
    }
}
