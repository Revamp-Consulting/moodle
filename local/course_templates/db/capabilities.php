<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = array(
    'mod/local_course_templates:view_create_exam_link' => array(
        'riskbitmask'  => RISK_SPAM | RISK_PERSONAL | RISK_XSS | RISK_CONFIG,
        'captype'      => 'write',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes'   => array(
            'student'        => CAP_DENY,
            'teacher'        => CAP_DENY,
            'editingteacher' => CAP_ALLOW,
            'manager'          => CAP_ALLOW
        )
    ),

    // Add more capabilities here ...
);