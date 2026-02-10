<?php
namespace local_course_templates;

defined('MOODLE_INTERNAL') || die();

class shortcodes {

    public static function create_exam_from_template_link() {
        global $USER;
        // $systemcontext = \context_system::instance();
        // die("ffff");
        $context = \context_user::instance($USER->id);
        // ob_start();
        // var_dump("SSSS",$context,"DDDD",
        //     has_capability('local/course_templates:view',$context,$USER),
        //     has_capability('local/course_templates:view',$systemcontext,$USER),
        // );
        // return ob_get_clean();
        // return has_capability('local/course_templates:view',$context,$USER);
        if(has_capability('local/course_templates:view',$context,$USER)){
            return '<div style="margin-left:30px;text-align:center;" class="editor-indent"><h2><a href="/local/course_templates/index.php">Create an Exam from a template</a></h2></div>';
        }else{
            return '';
        }
    }

}