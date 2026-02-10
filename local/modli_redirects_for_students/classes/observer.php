<?php

/**
 * @package  moodle_local_modli_redirects_for_students
 * @copyright 2024, Waleed Meligy <wmeligy@revampco.com>
 * @license MIT
 * @doc https://docs.moodle.org/dev/Plugin_files
 */
 
defined('MOODLE_INTERNAL') || die();
require_once(dirname(__FILE__) . '/../../config.php');

global $CFG, $DB, $USER, $PAGE, $OUTPUT;

public class modli_redirects_for_students_observer{
    public static function handle_user_authenticated($event) {

        global $SESSION,$CFG;
        // Access the authenticated user object:
        $user = $event->get_user();
        
        $contextuser = context_user::instance($user->id);

        $needsRedirects = has_capability('local/modli_redirects:updateprofileonlogin', $contextuser);

        if($needsRedirects){
            $returnurl = new moodle_url('/user/edit.php', array('id' => $user->id));
            $SESSION->modli_need_to_save_profile = true;
            return redirect($returnurl,get_string('message_to_student'),5);
        }
        // Perform actions based on user authentication:
        // - Log events
        // - Send notifications
        // - Update user data
        // - Trigger other processes
    }

    public static function handle_user_updated($event) {

        global $SESSION,$CFG;
        // Access the authenticated user object:
        $user = $event->get_user();
    
        if(!empty($SESSION) && !empty($SESSION->modli_need_to_save_profile)){
            $SESSION->modli_need_to_save_profile = false;
            $returnurl = new moodle_url('/user/edit.php', array('id' => $user->id));
            return redirect($returnurl);
        }
    }
}
