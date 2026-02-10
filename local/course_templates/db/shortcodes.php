<?php
defined('MOODLE_INTERNAL') || die();

$shortcodes = [

    'createexamfromtemplatelink' => [
        'callback' => 'local_course_templates\shortcodes::create_exam_from_template_link',
        'description'=>'Show the create exam from template for related users'
    ]
];