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
 * Keyed answer order for the activity player.
 *
 * @package    mod_simplequiz2
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_simplequiz2\util;

/**
 * Maps the display position of an answer to its stored index, per attempt and question.
 *
 * The order must be stable for one attempt and question, so the page and the grading
 * web service agree on it without storing it, and unpredictable without the site secret,
 * so the page never reveals which stored answer a button holds.
 */
final class answer_order {
    /**
     * Keyed permutation of the answers of one question in one attempt.
     *
     * @param int $attemptid Attempt data row id.
     * @param int $questionindex Zero-based question index.
     * @param int $count Number of answers of the question.
     * @return int[] Display position => stored answer index; empty when there are no answers.
     */
    public static function permutation(int $attemptid, int $questionindex, int $count): array {
        if ($count <= 0) {
            return [];
        }

        $secret = self::secret();
        $keys = range(0, $count - 1);
        // Keyed Fisher-Yates: stable for one attempt and question, unpredictable without the secret.
        for ($i = $count - 1; $i > 0; $i--) {
            $hash = hash_hmac('sha256', "{$attemptid}:{$questionindex}:{$i}", $secret);
            $j = hexdec(substr($hash, 0, 7)) % ($i + 1);
            [$keys[$i], $keys[$j]] = [$keys[$j], $keys[$i]];
        }

        return $keys;
    }

    /**
     * Map display positions to stored answer indices.
     *
     * @param int[] $permutation Display position => stored answer index.
     * @param int[] $displaypositions Display positions chosen by the user.
     * @return int[] Stored answer indices, in the same order.
     * @throws \invalid_parameter_exception When a position is not shown for this question.
     */
    public static function to_stored(array $permutation, array $displaypositions): array {
        $stored = [];
        foreach ($displaypositions as $position) {
            if (!array_key_exists($position, $permutation)) {
                throw new \invalid_parameter_exception('Invalid answer index');
            }
            $stored[] = $permutation[$position];
        }

        return $stored;
    }

    /**
     * Re-key a per-answer result map from stored indices to display positions.
     *
     * @param int[] $permutation Display position => stored answer index.
     * @param array $results Results keyed by stored answer index.
     * @return array<int, mixed> Results keyed by display position.
     */
    public static function results_to_display(array $permutation, array $results): array {
        $displaybystored = array_flip($permutation);
        $display = [];
        foreach ($results as $storedindex => $result) {
            if (array_key_exists($storedindex, $displaybystored)) {
                $display[$displaybystored[$storedindex]] = $result;
            }
        }

        return $display;
    }

    /**
     * The site secret that keys the permutation.
     *
     * Install and upgrade create it; it is created here only if it is missing.
     *
     * @return string
     */
    private static function secret(): string {
        $secret = (string) get_config('mod_simplequiz2', 'shufflesecret');
        if ($secret === '') {
            $secret = random_string(32);
            set_config('shufflesecret', $secret, 'mod_simplequiz2');
        }

        return $secret;
    }
}
