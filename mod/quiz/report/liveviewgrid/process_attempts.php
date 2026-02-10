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

/**
 * Process file.
 *
 * @package   local_course_templates
 * @copyright 2017 onwards, emeneo (www.emeneo.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(dirname(__FILE__) . '/../../../../config.php');

@ini_set('max_execution_time', 0);
// @ini_set('display_errors', 0);
// @error_reporting(0);

global $CFG, $DB, $USER;

// $CFG->debugdisplay = 0;

// require_once($CFG->dirroot . '/mod/quiz/classes/externallib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');
require_once($CFG->dirroot."/mod/quiz/report/liveviewgrid/locallib.php");


require_login();
require_sesskey();

if (!defined('AJAX_SCRIPT')) {
    define('AJAX_SCRIPT', true);
}

// TODO: check option users further.
$quizid = optional_param('quizid', 0, PARAM_INT);
$rev_selected_attempts = optional_param_array('rev_selected_attempts', 0, PARAM_INT);
$cmid          = optional_param('cmid', null, PARAM_INT);


if (isset($cmid) && !empty($cmid)) {
    $context = context_module::instance($cmid);
} else {
    $context = context_user::instance($USER->id);
}

if(!
(has_capability('mod/quiz:finish_other_attempts_rev', $context)|| has_capability('mod/quiz:deleteattempts',$context) )
){
    exit(json_encode(array('status'=>0,'message'=>'Not authorized')));
}

$ret = [];
$anyDone = 0;
foreach ($rev_selected_attempts as $attemptid) {
    try{
        $attemptobj = quiz_create_attempt_handling_errors($attemptid, $cmid);
        $timenow = time();
        $status = $attemptobj->process_attempt($timenow, true, false, 0);
        $ret[$attemptid] = [
            'status'=>$status
        ];
        $anyDone++;
    }catch(Exception $e){
        $ret[$attemptid] = [
            'status'=>'error',
            'message'=>"error - ". $e->getMessage() ." - ". $e->getTraceAsString()
        ];
        
    }
}


exit(
    json_encode(
        array(
            'status' => $anyDone > 0, 
            'data'=>array(
                "result"=>$ret,
                "quizId"=>$quizid,
                "ids_sent"=>$rev_selected_attempts
            )
        )
    )
            );