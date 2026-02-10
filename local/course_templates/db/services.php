<?php

// REvamp - Adding list of latest exams created
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_coursetemplates_get_modified_courses_having_grades' => [
        'classname'   => 'local_course_templates_external',
        'methodname'  => 'get_modified_courses_having_grades',
        'description' => 'Get the latest courses modified and having grades since the specific time',
        'type'        => 'read',
        'ajax'        => true,
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE]
    ]
];
