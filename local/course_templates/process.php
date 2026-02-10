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

require_once(dirname(__FILE__) . '/../../config.php');

@ini_set('max_execution_time', 0);
@ini_set('display_errors', 0);
@error_reporting(0);

global $CFG, $DB, $USER;

$CFG->debugdisplay = 0;

require_once($CFG->dirroot . '/course/externallib.php');
require_once($CFG->dirroot . '/course/format/lib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

require_login();
require_sesskey();

if (!defined('AJAX_SCRIPT')) {
    define('AJAX_SCRIPT', true);
}

// TODO: check option users further.
$fullname = optional_param('course_name', '', PARAM_RAW);
$shortname = optional_param('course_short_name', '', PARAM_RAW);
$categoryid = optional_param('cateid', 1, PARAM_INT);
$courseid = optional_param('cid', 0, PARAM_INT);


if (isset($categoryid) && !empty($categoryid)) {
    $context = context_coursecat::instance($categoryid);
} else {
    $context = context_user::instance($USER->id);
}

$capabilities = array(
    'moodle/backup:backupcourse',
    'moodle/backup:userinfo',
    'moodle/restore:restorecourse',
    'moodle/restore:userinfo',
    'moodle/course:create',
    'moodle/site:approvecourse',
);

require_capability('local/course_templates:view', $context);
require_all_capabilities($capabilities, $context);

$options = array(
    array('name' => 'blocks', 'value' => 1),
    array('name' => 'activities', 'value' => 1),
    array('name' => 'filters', 'value' => 1),
    array('name' => 'users', 'value' => 0)
);
$visible = 1;

$startdatetime = optional_param('start_datetime', '', PARAM_RAW);
$enddatetime = optional_param('end_datetime', '', PARAM_RAW);
$location = optional_param('location', '', PARAM_RAW);
$coursedatestart = optional_param('course_date_start', '', PARAM_RAW);
$coursedateend = optional_param('course_date_end', '', PARAM_RAW);
// Revamp - Extra fields
$customfield_enrollment_key = optional_param('customfield_enrollment_key', '', PARAM_RAW);
$course_allow_student_see_result = optional_param('course_allow_student_see_result','',PARAM_RAW);
$coursereference_field = optional_param('coursereference_field','',PARAM_RAW);
// $coursegradepermission_field = optional_param('coursegradepermission_field','',PARAM_RAW);


// die(var_dump($customfield_enrollment_key, $coursedate, $startdatetime, $enddatetime));
if (!empty($startdatetime)) {
    $startdatetime = strtotime($coursedatestart.' '.$startdatetime);
}

if (!empty($enddatetime)) {
    $enddatetime = strtotime($coursedateend.' '.$enddatetime);
}

if (!$fullname || !$shortname || !$categoryid || !$courseid) {
    exit(json_encode(array('status' => 2, 'id' => $courseid, 'cateid' => $categoryid)));
}

$externalobj = new core_course_external();

try {
    // Make sure the course's sections have proper labels.
    // See the set_label() method in /backup/util/ui/backup_ui_setting.class.php.
    // The set_label() method sanitizes the section name using PARAM_CLEANHTML (as of Moodle 3.11).
    $sections = $DB->get_records('course_sections', array('course' => $courseid), 'section');

    foreach ($sections as $section) {
        if (isset($section->name) && clean_param($section->name, PARAM_CLEANHTML) === '') {
            course_get_format($section->course)->inplace_editable_update_section_name($section, 'sectionname', null);

            $section->name = null;
            $DB->update_record('course_sections', $section);
        }
    }

    $res = $externalobj->duplicate_course($courseid, $fullname, $shortname, $categoryid, $visible, $options);
} catch (moodle_exception $e) {
    \core\notification::error($e->getMessage());
    exit(json_encode(array('status' => 0)));
}

sleep(3);

if (@isset($res['id'])) {
    try {
        $course = $DB->get_record('course', array('id' => $res['id']));

        // -------------------------
        // Revamp - Save summary
        if(!empty($coursereference_field)){
            $course->summary = $coursereference_field;
            $course->summaryformat = 2; // Plain text
            $DB->update_record('course', $course);
        }
        // -------------------------
        if (!empty($startdatetime)) {
            $course->startdate = $startdatetime;
            $course->enddate = $enddatetime;
            // Add missing to actually change timemodified for this course
            $course->timemodified = time();
            $course->timecreated = time();
            $DB->update_record('course', $course);
        }


        if (!empty($location)) {
            $eventoption = $DB->get_record(
                'course_format_options',
                array(
                    'courseid' => $course->id,
                    'format' => 'event',
                    'name' => 'location'
                )
            );
            $eventoption->value = $location;
            $DB->update_record('course_format_options', $eventoption);
        }
        // REVAMP update password
        if(!empty($customfield_enrollment_key)){
            $enrol_rec = $DB->get_record(
                'enrol',
                array(
                    'courseid' => $course->id,
                    'enrol' => 'self',
                )
            );
            $enrol_rec->password = $customfield_enrollment_key;
            $DB->update_record('enrol', $enrol_rec);

        }



        // Rename Quiz

        $quiz_rec = $DB->get_record(
            'quiz',
            array(
                'course' => $course->id
            )
        );
        $quiz_rec->name = $shortname;
        // Now check the Review marks , from quiz/locallib.php  mod_quiz_display_options
        //  const IMMEDIATELY_AFTER = 0x01000;
        if($course_allow_student_see_result == "Y"){
            $quiz_rec->reviewmarks = $quiz_rec->reviewmarks |  mod_quiz_display_options::IMMEDIATELY_AFTER ;
        }else{
            $quiz_rec->reviewmarks = $quiz_rec->reviewmarks &  (0x11111 ^ mod_quiz_display_options::IMMEDIATELY_AFTER );
        }
        if (!empty($startdatetime)) {
            $quiz_rec->timeopen = $startdatetime;
        }
        if (!empty($enddatetime)) {
            $quiz_rec->timeclose = $enddatetime;
        }
        $quiz->timemodified = time();
        $DB->update_record('quiz', $quiz_rec);


        // var_dump("1111",$coursegradepermission_field);
        // if(!empty($coursegradepermission_field)){
        //     $customer_field_field = $DB->get_record(
        //         'customfield_field',
        //         array(
        //             'shortname' => 'grades_permission'
        //         )
        //     );
        //     // var_dump("2222",$customer_field_field);
        //     if(!empty($customer_field_field)){
        //         $customer_field_data = $DB->get_record(
        //             'customfield_data',
        //             array(
        //                 'fieldid' => $customer_field_field->id,
        //                 'instanceid'=>$course->id
        //             )
        //         );
        //         // var_dump("3333",$customer_field_data);
        //         if(!empty($customer_field_data)){
        //             $customer_field_data->intvalue = intval($coursegradepermission_field);
        //             $customer_field_data->value = $coursegradepermission_field;
        //             $DB->update_record('customfield_data', $customer_field_data);
        //         }else{
        //             // Get mdl context to user
        //             $customer_field_context = $DB->get_record(
        //                 'context',
        //                 array(
        //                     'contextlevel' => 50,
        //                     'instanceid'=>$course->id
        //                 )
        //             );
        //             // var_dump($customer_field_context);
        //             if(!empty($customer_field_context)){
        //                 $new = new stdClass();
        //                 $new->fieldid = $customer_field_field->id;
        //                 $new->instanceid = $course->id;
        //                 $new->contextid = $customer_field_context->id;
        //                 $new->intvalue = intval($coursegradepermission_field);
        //                 $new->value = $coursegradepermission_field;
        //                 $new->valueformat = 0;
        //                 $new->timecreated = time();
        //                 $new->timemodified = time();
        //                 $DB->insert_record('customfield_data',$new);
        //             }
        //         }
                
        //     }
            

        // }

        // Add Exam Key  in Custom fields
        $customr_field_key_field = $DB->get_record(
            'customfield_field',
            array(
                'shortname' => 'exam_key'
            )
        );
        // var_dump("2222",$customr_field_key_field);
        if(!empty($customr_field_key_field)){
            $custom_field_key_data = $DB->get_record(
                'customfield_data',
                array(
                    'fieldid' => $customr_field_key_field->id,
                    'instanceid'=>$course->id
                )
            );
            // var_dump("22233",$custom_field_key_data);
            if(!empty($custom_field_key_data)){
                // $custom_field_key_data->intvalue = intval($coursegradepermission_field);
                $custom_field_key_data->value = $customfield_enrollment_key;
                $custom_field_key_data->charvalue = $customfield_enrollment_key;
                $DB->update_record('customfield_data', $custom_field_key_data);
            }else{
                // Get mdl context to user
                $customer_field_context = $DB->get_record(
                    'context',
                    array(
                        'contextlevel' => 50,
                        'instanceid'=>$course->id
                    )
                );
                // var_dump($customer_field_context);
                if(!empty($customer_field_context)){
                    $new = new stdClass();
                    $new->fieldid = $customr_field_key_field->id;
                    $new->instanceid = $course->id;
                    $new->contextid = $customer_field_context->id;
                    $new->value = $customfield_enrollment_key;
                    $new->charvalue = $customfield_enrollment_key;
                    $new->valueformat = 0;
                    $new->timecreated = time();
                    $new->timemodified = time();
                    $DB->insert_record('customfield_data',$new);
                }
            }
        }
        // Add Exam template name in Custom fields

        $customr_field_template_field = $DB->get_record(
            'customfield_field',
            array(
                'shortname' => 'exam_template'
            )
        );
        // var_dump("333",$customr_field_template_field);
        if(!empty($customr_field_template_field)){
            $template_course_data = $DB->get_record('course',array('id'=>$courseid));
            $custom_field_template_data = $DB->get_record(
                'customfield_data',
                array(
                    'fieldid' => $customr_field_template_field->id,
                    'instanceid'=>$course->id
                )
            );
            // var_dump("3333",$customer_field_data);
            if(!empty($custom_field_template_data)){
                // $custom_field_key_data->intvalue = intval($coursegradepermission_field);
                $custom_field_template_data->value = $template_course_data->shortname;
                $custom_field_template_data->charvalue = $template_course_data->shortname;
                $DB->update_record('customfield_data', $custom_field_template_data);
            }else{
                // Get mdl context to user
                $customer_field_context = $DB->get_record(
                    'context',
                    array(
                        'contextlevel' => 50,
                        'instanceid'=>$course->id
                    )
                );
                // var_dump($customer_field_context, );
                if(!empty($customer_field_context)){

                    $new = new stdClass();
                    $new->fieldid = $customr_field_template_field->id;
                    $new->instanceid = $course->id;
                    $new->contextid = $customer_field_context->id;
                    $new->value = $template_course_data->shortname;
                    $new->charvalue = $template_course_data->shortname;
                    $new->valueformat = 0;
                    $new->timecreated = time();
                    $new->timemodified = time();
                    $DB->insert_record('customfield_data',$new);
                }
            }
        }

    } catch (\Exception $e) {
        \core\notification::error($e->getMessage());
        // var_dump($e);
        exit(json_encode(array('status' => 0)));
    }

    exit(json_encode(array('status' => 1, 'id' => $res['id'], 'shortname' => $res['shortname'])));
} else {
    \core\notification::error(get_string('unknownerror', 'core'));
    // var_dump($e);
    exit(json_encode(array('status' => 0)));
}
