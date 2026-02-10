<?php
unset($CFG);
global $CFG;
$CFG = new stdClass();

$CFG->dbtype    = 'mysqli';
$CFG->dblibrary = 'native';
$CFG->dbhost    = 'localhost';
$CFG->dbname    = 'moodle_modli';
$CFG->dbuser    = 'moodle_db_user';
$CFG->dbpass    = 'kaZ7XD6UVdWjhT9p';
$CFG->prefix    = 'mdl_';

$CFG->dboptions = array (
  'dbpersist' => 0,
  'dbport' => '',
  'dbsocket' => '',
  'dbcollation' => 'utf8mb4_unicode_ci',
);

$CFG->wwwroot   = 'https://moodlev2.revampconsulting.com';
$CFG->dataroot  = '/opt/moodle_data/moodle_modli';
$CFG->admin     = 'admin';

$CFG->directorypermissions = 0777;

require_once(__DIR__ . '/lib/setup.php');

$CFG->skipupdatereleasecheck = true;
$CFG->skiplangupgrade = true;
