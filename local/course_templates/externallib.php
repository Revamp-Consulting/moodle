<?php
/**
 * Revamp - Adding a new webservice function that does search for courses modified since a specific date and having some 
 * People with exams
 */
defined('MOODLE_INTERNAL') || die;

require_once("$CFG->libdir/externallib.php");
require_once($CFG->dirroot . '/course/externallib.php');
require_once($CFG->dirroot . '/course/format/lib.php');

 class local_course_templates_external extends external_api{
    public static function get_modified_courses_having_grades_parameters(){
        return new external_function_parameters(
            array('modified_since' => 
                                    new external_value(PARAM_INT, 'timestamp ( ecpoch time ) to get the courses with grades since then',
                                    VALUE_REQUIRED)
                                    
            )
        );
    }
    public static function get_modified_courses_having_grades($modified_since = null){
        global $DB;
        // First Lets get the current course temaplte category to ignore
        $namecategoryid = get_config('local_course_templates', 'namecategory');
        // Second, Lets get the course ids we need
        //  AND path like '%/". $courseParentCategoryId ."%' 
        if(empty($modified_since)){
            $modified_since = time() - 2 * 60 * 60; // Default to last 2 hours
        }
        $sql = "select distinct mc.id  as course_id
        from {course} mc left outer join
        {grade_items} mgi on mgi.courseid = mc.id
        left outer join {grade_grades} mgg on mgg.itemid = mgi.id
        where 
        mc.category in ( select id from {course_categories} where path not like '%/".$namecategoryid."%' )
        AND ( mgg.timemodified >= ". $modified_since."  or  mc.timemodified >= ".$modified_since." )";

        $_results = $DB->get_records_sql($sql);    
        // die(var_dump($_results ));
        $_ids = [];
        foreach ($_results as $_resKey =>$_resultRow) {
            $_ids[] = $_resultRow->course_id;
        }

        if(empty($_ids)){
            return [];
        }else{
            $course_external_obj = new core_course_external();
            return $course_external_obj->get_courses(['ids'=>$_ids]);
        }
        // Third, Run get Courses with these ids ( Let the other function process the checks needed)

    }

    public static function get_modified_courses_having_grades_returns(){
        return core_course_external::get_courses_returns();
    }
}