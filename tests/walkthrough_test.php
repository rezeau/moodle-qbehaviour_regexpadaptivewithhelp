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

namespace qbehaviour_regexpadaptivewithhelp;

use question_state;
use test_question_maker;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/lib.php');
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');

/**
 * Walkthrough tests for the regexpadaptivewithhelp behaviour, using a regexp question with letter hints.
 *
 * @package    qbehaviour_regexpadaptivewithhelp
 * @copyright  2026 Joseph Rézeau
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\qbehaviour_regexpadaptivewithhelp::class)]
final class walkthrough_test extends \qbehaviour_walkthrough_test_base {

    /**
     * Asking for help is recorded, counted, and the student's own text is never output as HTML.
     *
     * @covers \qbehaviour_regexpadaptivewithhelp::process_helpme
     */
    public function test_help_requests(): void {
        $rx = test_question_maker::make_question('regexp', 'frenchflagletterhint');
        $this->start_attempt_at_question($rx, 'adaptive');
        $qa = $this->quba->get_question_attempt($this->slot);
        $this->assertInstanceOf(\qbehaviour_regexpadaptivewithhelp::class, $qa->get_behaviour());
        $this->check_current_state(question_state::$todo);

        // First request for help with a partial answer.
        $this->process_submission(['answer' => "it's blue", '-helpme' => 1]);
        $this->check_current_state(question_state::$todo);
        $this->assertEquals(1, $qa->get_last_behaviour_var('_helps'));
        $this->render();

        // Second request for help: the count must go up.
        $this->process_submission(['answer' => "it's blue,", '-helpme' => 1]);
        $this->assertEquals(2, $qa->get_last_behaviour_var('_helps'));
        $this->render();

        // HTML typed by the student must not reach the page as markup.
        $this->process_submission(['answer' => '<b>xss</b>', '-submit' => 1]);
        $this->render();
        $this->assertStringNotContainsString('<b>xss</b>', $this->currentoutput);

        // The correct answer completes the question.
        $this->process_submission(['answer' => "it's blue, white and red", '-submit' => 1]);
        $this->check_current_state(question_state::$complete);
        $this->assertLessThan(1, $this->quba->get_question_fraction($this->slot));
    }
}
