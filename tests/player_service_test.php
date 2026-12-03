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

namespace mod_simplequiz2;

use mod_simplequiz2\util\answer_order;

/**
 * Unit tests for the player preparation and rendering.
 *
 * @package    mod_simplequiz2
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \mod_simplequiz2\player_service
 */
final class player_service_test extends \advanced_testcase {
    /**
     * Set up each test case.
     */
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * One question with four answers, the correct one stored first.
     *
     * @return array
     */
    protected function four_answer_questions(): array {
        $answers = [];
        for ($i = 0; $i < 4; $i++) {
            $answers[] = (object) ['text' => "Stored{$i}", 'iscorrect' => $i === 0 ? 1 : 0];
        }
        return [(object) ['text' => 'Question', 'answers' => $answers]];
    }

    /**
     * Map the rendered buttons of a player to answer texts.
     *
     * @param string $html Rendered player HTML.
     * @return array<int, string> data-answerid => answer text, in page order.
     */
    protected function rendered_buttons(string $html): array {
        preg_match_all(
            '~data-answerid="(\d+)"[^>]*>\s*<span class="answer-text">(Stored\d)</span>~',
            $html,
            $matches,
            PREG_SET_ORDER
        );
        $buttons = [];
        foreach ($matches as $match) {
            $buttons[(int) $match[1]] = $match[2];
        }
        return $buttons;
    }

    /**
     * Activity mode shows answers in the keyed order and identifies them by display position.
     */
    public function test_activity_mode_uses_display_positions(): void {
        $firstpositions = [];
        for ($attemptid = 1; $attemptid <= 20; $attemptid++) {
            $permutation = answer_order::permutation($attemptid, 0, 4);
            $html = player_service::render_player($this->four_answer_questions(), [
                'embed' => false,
                'attemptid' => $attemptid,
            ]);
            $buttons = $this->rendered_buttons($html);

            $this->assertSame([0, 1, 2, 3], array_keys($buttons));
            foreach ($buttons as $position => $text) {
                $this->assertSame("Stored{$permutation[$position]}", $text);
            }
            $this->assertStringNotContainsString('iscorrect', $html);
            $firstpositions[array_search('Stored0', $buttons, true)] = true;
        }
        // The correct answer, stored first, is not always shown with data-answerid 0.
        $this->assertNotSame([0 => true], $firstpositions);
    }

    /**
     * The same attempt always gets the same order.
     */
    public function test_activity_mode_order_is_stable(): void {
        $first = player_service::prepare_questions_for_display($this->four_answer_questions(), 5);
        $second = player_service::prepare_questions_for_display($this->four_answer_questions(), 5);
        $this->assertEquals($first, $second);
    }

    /**
     * Embed mode keeps the stored index on every answer.
     */
    public function test_embed_mode_keeps_stored_indices(): void {
        $html = player_service::render_player($this->four_answer_questions(), [
            'embed' => true,
            'attemptid' => 3,
        ]);
        $buttons = $this->rendered_buttons($html);

        $this->assertCount(4, $buttons);
        foreach ($buttons as $index => $text) {
            $this->assertSame("Stored{$index}", $text);
        }
    }
}
