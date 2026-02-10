<?php

/**
 * The definition of the plugin's 'course languages' form.
 *
 * @package     local_course_templates
 * @copyright   2024 Waleed Meligy
 * @author      Waleed Meligy
 */

namespace local_course_templates;

defined('MOODLE_INTERNAL') || die();

global $CFG;

require_once($CFG->libdir.'/formslib.php');

/**
 * The courselanguageselectform class.
 *
 * This class is this plugin's 'list templates' form.
 */
class courselanguageselectform extends \moodleform {

    protected $languages = [];

    /**
     * The form's main definition method.
     *
     * @throws \coding_exception
     */
    protected function definition() {
        $mform = $this->_form;

        if (isset($this->_customdata['languages'])) {
            $this->set_course_languages($this->_customdata['languages']);
        } else {
            return;
        }
        // die(var_dump($this->languages));
        $mform->addElement('select','courselang',get_string('course_language', 'local_course_templates'),array_merge(["All"],$this->languages),[]);

        // Element to be controlled from list above
        // print "<input type='hidden' id='course_parent_category_id' name='course_parent_category_id' />";
        $mform->addElement('hidden','course_parent_category_id','course_parent_category_id');
        $mform->addElement(
            'submit',
            'courselanguagelist_select',
            get_string('viewtemplates', 'local_course_templates')
        );
    }


    public function get_course_languages() {
        return $this->languages;
    }


    public function set_course_languages($languages) {
        $this->languages = $languages;

        return $this->languages;
    }
}
