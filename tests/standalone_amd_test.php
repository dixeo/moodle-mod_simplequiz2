<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace mod_simplequiz2;

/**
 * Keeps the plugin's AMD modules independent of local_dixeo and away from the core exception dialog.
 *
 * The plugin works without local_dixeo, so no module may load a local_dixeo module, and failures are
 * shown through the plugin's own network module alert.
 *
 * @package    mod_simplequiz2
 * @category   test
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class standalone_amd_test extends \advanced_testcase {
    /** @var string[] Patterns of a call to or an import of the core exception dialog. */
    private const EXCEPTION_PATTERNS = [
        '/\bNotification\.exception\b/',
        '/\bexception\s+as\s+\w+\s*\}?\s*from\s*[\'"]core\/notification[\'"]/',
        '/\{[^}]*\bexception\b[^}]*\}\s*from\s*[\'"]core\/notification[\'"]/',
    ];

    /**
     * No module references a local_dixeo module.
     */
    public function test_no_local_dixeo_module(): void {
        $offending = [];
        foreach ($this->sources() as $relative => $code) {
            if (preg_match('~[\'"]local_dixeo/~', $code)) {
                $offending[] = $relative;
            }
        }
        $this->assertSame([], $offending, 'AMD modules must not load local_dixeo modules');
    }

    /**
     * No module opens the core exception dialog.
     */
    public function test_no_core_exception_dialog(): void {
        $offending = [];
        foreach ($this->sources() as $relative => $code) {
            foreach (self::EXCEPTION_PATTERNS as $pattern) {
                if (preg_match($pattern, $code)) {
                    $offending[] = $relative . ' matches ' . $pattern;
                }
            }
        }
        $this->assertSame([], $offending, 'AMD modules must report failures through the network module alert');
    }

    /**
     * The plugin's own AMD sources, keyed by path relative to amd/src.
     *
     * @return array<string, string>
     */
    private function sources(): array {
        $source = \core_component::get_component_directory('mod_simplequiz2') . '/amd/src';
        $sources = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($source) + 1));
            $ownmodule = $file->isFile() && substr($relative, -3) === '.js' && strpos($relative, 'lib/') !== 0;
            if (!$ownmodule) {
                continue;
            }
            $sources[$relative] = file_get_contents($file->getPathname());
        }
        $this->assertNotEmpty($sources, 'amd/src must contain modules');
        return $sources;
    }
}
