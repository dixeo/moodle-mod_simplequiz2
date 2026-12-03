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
 * Unit tests for the keyed answer order of the activity player.
 *
 * @package    mod_simplequiz2
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \mod_simplequiz2\util\answer_order
 */
final class answer_order_test extends \advanced_testcase {
    /**
     * Set up each test case.
     */
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * The permutation covers every stored index once and is stable for the same arguments.
     */
    public function test_permutation_is_stable_permutation(): void {
        for ($count = 1; $count <= 8; $count++) {
            $permutation = answer_order::permutation(42, 3, $count);
            $sorted = $permutation;
            sort($sorted);
            $this->assertSame(range(0, $count - 1), $sorted);
            $this->assertSame(array_keys($permutation), range(0, $count - 1));
            $this->assertSame($permutation, answer_order::permutation(42, 3, $count));
        }
        $this->assertSame([], answer_order::permutation(42, 3, 0));
    }

    /**
     * The order changes with the attempt, and the first stored answer does not stay first.
     */
    public function test_permutation_varies_by_attempt(): void {
        $distinct = [];
        $firstpositions = [];
        for ($attemptid = 1; $attemptid <= 20; $attemptid++) {
            $permutation = answer_order::permutation($attemptid, 0, 4);
            $distinct[implode(',', $permutation)] = true;
            $firstpositions[array_search(0, $permutation, true)] = true;
        }
        $this->assertGreaterThan(1, count($distinct));
        $this->assertNotSame([0 => true], $firstpositions);
    }

    /**
     * The order depends on the site secret.
     */
    public function test_permutation_depends_on_secret(): void {
        $before = [];
        for ($attemptid = 1; $attemptid <= 20; $attemptid++) {
            $before[] = answer_order::permutation($attemptid, 0, 4);
        }
        set_config('shufflesecret', 'another-secret-value', 'mod_simplequiz2');
        $after = [];
        for ($attemptid = 1; $attemptid <= 20; $attemptid++) {
            $after[] = answer_order::permutation($attemptid, 0, 4);
        }
        $this->assertNotSame($before, $after);
    }

    /**
     * A missing secret is created once and then reused.
     */
    public function test_missing_secret_is_created(): void {
        unset_config('shufflesecret', 'mod_simplequiz2');
        $permutation = answer_order::permutation(7, 1, 5);
        $secret = get_config('mod_simplequiz2', 'shufflesecret');
        $this->assertSame(32, strlen($secret));
        $this->assertSame($permutation, answer_order::permutation(7, 1, 5));
    }

    /**
     * Display positions map to stored indices.
     */
    public function test_to_stored(): void {
        $this->assertSame([3, 0], answer_order::to_stored([2, 0, 1, 3], [3, 1]));
        $this->assertSame([], answer_order::to_stored([2, 0, 1, 3], []));
    }

    /**
     * A position that is not shown for the question is refused.
     */
    public function test_to_stored_refuses_out_of_range(): void {
        $this->expectException(\invalid_parameter_exception::class);
        $this->expectExceptionMessage('Invalid answer index');
        answer_order::to_stored([1, 0], [2]);
    }

    /**
     * Results keyed by stored index come back keyed by display position.
     */
    public function test_results_to_display_round_trips(): void {
        $permutation = answer_order::permutation(11, 2, 6);
        $positions = [0, 4, 5];
        $stored = answer_order::to_stored($permutation, $positions);
        $results = array_combine($stored, [true, false, true]);

        $display = answer_order::results_to_display($permutation, $results);
        ksort($display);
        $this->assertSame([0 => true, 4 => false, 5 => true], $display);
    }
}
