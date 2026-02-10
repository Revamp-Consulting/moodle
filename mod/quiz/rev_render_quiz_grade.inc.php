<?php
/**
 * This is intendefd to be added in the renderer file directly, after the call to html_writer::table($table); in  view_table() function
 */
// REVAMP =============================
if(!function_exists("rev_get_attempt_grade_for_view")){
    function rev_get_attempt_grade_for_view($attemptobj){
        global $CFG;
        if(!function_exists("grade_get_course_grades")){
            include_once($CFG->dirroot."/grade/querylib.php");
        }
        $resultkrb = grade_get_course_grades($attemptobj->get_courseid(), $attemptobj->get_userid());
        $grd = $resultkrb->grades[$attemptobj->get_userid()]; 
        return "<div id='feedback' class='box py-1 pt-3 generalbox rev-quiz-grade'><h3>".get_string("coursegrade",'completion')." : <span style='font-weight:600;'>".$grd->str_grade."</span></h3></div>";
    }
}
// END REVAMP =============================

// print("<pre>");
// print_r(get_coursemodule_from_id('quiz', $viewobj->attemptobjs[0]->get_quizid() ));
// print("</pre>");
if(!empty($viewobj->attemptobjs)){
    $_quizDisplayOption = mod_quiz_display_options::make_from_quiz($quiz,quiz_attempt_state($quiz, $viewobj->attemptobjs[0]));
    if($_quizDisplayOption->overallfeedback ){
        $output.= rev_get_attempt_grade_for_view($viewobj->attemptobjs[0]);
    }
}



