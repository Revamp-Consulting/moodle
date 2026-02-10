<?php

/**
 * @package  moodle_local_modli_redirects_for_students
 * @copyright 2024, Waleed Meligy <wmeligy@revampco.com>
 * @license MIT
 * @doc https://docs.moodle.org/dev/Events_API
 */

// Event handlers (subscriptions) are defined here. It lists all the events that your plugin want to observe and be notified about.
 
defined('MOODLE_INTERNAL') || die();

$observers = array(
    array(
        'eventname' => '\core\event\user_loggedin', // Use the 'user_loggedin' event
        'callback' => 'modli_redirects_for_students::handle_user_authenticated', // Replace with your callback function
        'includefile' => '/local/modli_redirects_for_students/lib.php', // Path to your plugin's lib.php file
    ),
    array(
        'eventname' => '\core\event\user_updated', // Use the 'user_loggedin' event
        'callback' => 'modli_redirects_for_students::handle_user_updated', // Replace with your callback function
        'includefile' => '/local/modli_redirects_for_students/lib.php', // Path to your plugin's lib.php file
    )
);