<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * This file contains the definition for the class assignment
 *
 * This class provides all the functionality for the new assign module.
 *
 * @package   mod_assign
 * @copyright 2012 NetSpot {@link http://www.netspot.com.au}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Assignment submission statuses.
define('ASSIGN_SUBMISSION_STATUS_NEW', 'new');
define('ASSIGN_SUBMISSION_STATUS_REOPENED', 'reopened');
define('ASSIGN_SUBMISSION_STATUS_DRAFT', 'draft');
define('ASSIGN_SUBMISSION_STATUS_SUBMITTED', 'submitted');

// Search filters for grading page.
define('ASSIGN_FILTER_NONE', 'none');
define('ASSIGN_FILTER_SUBMITTED', 'submitted');
define('ASSIGN_FILTER_NOT_SUBMITTED', 'notsubmitted');
define('ASSIGN_FILTER_SINGLE_USER', 'singleuser');
define('ASSIGN_FILTER_REQUIRE_GRADING', 'requiregrading');
define('ASSIGN_FILTER_GRADED', 'graded');
define('ASSIGN_FILTER_GRANTED_EXTENSION', 'grantedextension');
define('ASSIGN_FILTER_DRAFT', 'draft');

// Marker filter for grading page.
define('ASSIGN_MARKER_FILTER_NO_MARKER', -1);

// Reopen attempt methods.
define('ASSIGN_ATTEMPT_REOPEN_METHOD_MANUAL', 'manual');
define('ASSIGN_ATTEMPT_REOPEN_METHOD_AUTOMATIC', 'automatic');
define('ASSIGN_ATTEMPT_REOPEN_METHOD_UNTILPASS', 'untilpass');

// Special value means allow unlimited attempts.
define('ASSIGN_UNLIMITED_ATTEMPTS', -1);

// Special value means no grade has been set.
define('ASSIGN_GRADE_NOT_SET', -1);

// Grading states.
define('ASSIGN_GRADING_STATUS_GRADED', 'graded');
define('ASSIGN_GRADING_STATUS_NOT_GRADED', 'notgraded');

// Marking workflow states.
define('ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED', 'notmarked');
define('ASSIGN_MARKING_WORKFLOW_STATE_INMARKING', 'inmarking');
define('ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW', 'readyforreview');
define('ASSIGN_MARKING_WORKFLOW_STATE_INREVIEW', 'inreview');
define('ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE', 'readyforrelease');
define('ASSIGN_MARKING_WORKFLOW_STATE_RELEASED', 'released');

/** ASSIGN_MAX_EVENT_LENGTH = 432000 ; 5 days maximum */
define("ASSIGN_MAX_EVENT_LENGTH", "432000");

// Name of file area for intro attachments.
define('ASSIGN_INTROATTACHMENT_FILEAREA', 'introattachment');

// Name of file area for activity attachments.
define('ASSIGN_ACTIVITYATTACHMENT_FILEAREA', 'activityattachment');

// Event types.
define('ASSIGN_EVENT_TYPE_DUE', 'due');
define('ASSIGN_EVENT_TYPE_GRADINGDUE', 'gradingdue');
define('ASSIGN_EVENT_TYPE_OPEN', 'open');
define('ASSIGN_EVENT_TYPE_CLOSE', 'close');
define('ASSIGN_EVENT_TYPE_EXTENSION', 'extension');

define('ASSIGN_MULTIMARKING_METHOD_MANUAL', 'manual');
define('ASSIGN_MULTIMARKING_METHOD_MAX', 'maximum');
define('ASSIGN_MULTIMARKING_METHOD_AVERAGE', 'average');
define('ASSIGN_MULTIMARKING_METHOD_FIRST', 'first');

define('ASSIGN_MULTIMARKING_AVERAGE_ROUND_NONE', 0);
define('ASSIGN_MULTIMARKING_AVERAGE_ROUND_NATURAL', 1);
define('ASSIGN_MULTIMARKING_AVERAGE_ROUND_DOWN', 2);
define('ASSIGN_MULTIMARKING_AVERAGE_ROUND_UP', 3);

define('ASSIGN_MULTIMARKING_ACTION_NONE', 'none');
define('ASSIGN_MULTIMARKING_ACTION_CALCULATE_MISSING', 'missing');
define('ASSIGN_MULTIMARKING_ACTION_RECALCULATE', 'recalculate');
define('ASSIGN_MULTIMARKING_ACTION_CLEAR', 'clear');

/**
 * @deprecated since Moodle 5.3 MDL-87709
 * @todo MDL-89401 Final deprecation in Moodle 7.0.
 * Replaced with ASSIGN_MULTIMARKING_DEFAULT_MAX_MARKERS
 */
define('ASSIGN_MULTIMARKING_MAX_MARKERS', 10);
define('ASSIGN_MULTIMARKING_DEFAULT_MAX_MARKERS', 10);
define('ASSIGN_MULTIMARKING_DEFAULT_MARKERS', 2);
define('ASSIGN_MULTIMARKING_DEFAULT_OPTIONAL_MARKERS', 0);

require_once($CFG->libdir . '/accesslib.php');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/repository/lib.php');
require_once($CFG->dirroot . '/mod/assign/mod_form.php');
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->dirroot . '/grade/grading/lib.php');
require_once($CFG->dirroot . '/mod/assign/feedbackplugin.php');
require_once($CFG->dirroot . '/mod/assign/submissionplugin.php');
require_once($CFG->dirroot . '/mod/assign/renderable.php');
require_once($CFG->dirroot . '/mod/assign/gradingtable.php');
require_once($CFG->libdir . '/portfolio/caller.php');

use core\deprecation;
use mod_assign\downloader;
use mod_assign\event\submission_removed;
use mod_assign\event\submission_status_updated;
use mod_assign\output\assign_header;
use mod_assign\output\assign_submission_status;
use mod_assign\output\grading_app;
use mod_assign\output\timelimit_panel;

/**
 * Standard base class for mod_assign (assignment types).
 *
 * @package   mod_assign
 * @copyright 2012 NetSpot {@link http://www.netspot.com.au}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign {

    /** @var stdClass the assignment record that contains the global settings for this assign instance */
    private $instance;

    /** @var array $var array an array containing per-user assignment records, each having calculated properties (e.g. dates) */
    private $userinstances = [];

    /** @var grade_item the grade_item record for this assign instance's primary grade item. */
    private $gradeitem;

    /** @var context the context of the course module for this assign instance
     *               (or just the course if we are creating a new one)
     */
    private $context;

    /** @var stdClass the course this assign instance belongs to */
    private $course;

    /** @var stdClass the admin config for all assign instances  */
    private $adminconfig;

    /** @var assign_renderer the custom renderer for this module */
    private $output;

    /** @var cm_info the course module for this assign instance */
    private $coursemodule;

    /** @var array cache for things like the coursemodule name or the scale menu -
     *             only lives for a single request.
     */
    private $cache;

    /** @var assign_submission_plugin[] list of the installed submission plugins */
    private $submissionplugins;

    /** @var assign_feedback_plugin[] list of the installed feedback plugins */
    private $feedbackplugins;

    /** @var string action to be used to return to this page
     *              (without repeating any form submissions etc).
     */
    private $returnaction = 'view';

    /** @var array params to be used to return to this page */
    private $returnparams = array();

    /** @var string modulename prevents excessive calls to get_string */
    private static $modulename = null;

    /** @var string modulenameplural prevents excessive calls to get_string */
    private static $modulenameplural = null;

    /** @var array of marking workflow states for the current user */
    private $markingworkflowstates = null;

    /** @var array of all marking workflow states */
    private $allmarkingworkflowstates = null;

    /** @var bool whether to exclude users with inactive enrolment */
    private $showonlyactiveenrol = null;

    /** @var string A key used to identify userlists created by this object. */
    private $useridlistid = null;

    /** @var array cached list of participants for this assignment. The cache key will be group, showactive and the context id */
    private $participants = array();

    /** @var array cached list of user groups when team submissions are enabled. The cache key will be the user. */
    private $usersubmissiongroups = array();

    /** @var array cached list of user groups. The cache key will be the user. */
    private $usergroups = array();

    /** @var array cached list of IDs of users who share group membership with the user. The cache key will be the user. */
    private $sharedgroupmembers = array();

    /**
     * @var stdClass The most recent team submission. Used to determine additional attempt numbers and whether
     * to update the gradebook.
     */
    private $mostrecentteamsubmission = null;

    /** @var array Array of error messages encountered during the execution of assignment related operations. */
    private $errors = array();

    /** @var mixed This var can vary between false for no overrides to a stdClass of the overrides for a group */
    private $overridedata;

    /** @var float grade value. */
    public $grade;

    /** @var array $usersearch The content that the current user is looking for. */
    protected array $usersearch = [];

    /**
     * @var bool $ismarking Are we marking, instead of grading?
     */
    protected bool $ismarking = false;

    /**
     * Constructor for the base assign class.
     *
     * Note: For $coursemodule you can supply a stdclass if you like, but it
     * will be more efficient to supply a cm_info object.
     *
     * @param mixed $coursemodulecontext context|null the course module context
     *                                   (or the course context if the coursemodule has not been
     *                                   created yet).
     * @param mixed $coursemodule the current course module if it was already loaded,
     *                            otherwise this class will load one from the context as required.
     * @param mixed $course the current course  if it was already loaded,
     *                      otherwise this class will load one from the context as required.
     */
    public function __construct($coursemodulecontext, $coursemodule, $course) {
        $this->context = $coursemodulecontext;
        $this->course = $course;

        // Ensure that $this->coursemodule is a cm_info object (or null).
        $this->coursemodule = cm_info::create($coursemodule);

        // Temporary cache only lives for a single request - used to reduce db lookups.
        $this->cache = array();

        $this->submissionplugins = $this->load_plugins('assignsubmission');
        $this->feedbackplugins = $this->load_plugins('assignfeedback');

        // Extra entropy is required for uniqid() to work on cygwin.
        $this->useridlistid = clean_param(uniqid('', true), PARAM_ALPHANUM);
    }

    /**
     * Set if we are marking instead of grading.
     *
     * @param bool $value True/False - are we marking?
     */
    public function set_is_marking(bool $value): void {
        $this->ismarking = $value;
    }

    /**
     * Check if we are in marking mode.
     *
     * @return bool
     */
    public function is_marking(): bool {
        return $this->ismarking;
    }

    /**
     * Set the action and parameters that can be used to return to the current page.
     *
     * @param string $action The action for the current page
     * @param array $params An array of name value pairs which form the parameters
     *                      to return to the current page.
     * @return void
     */
    public function register_return_link($action, $params) {
        global $PAGE;
        $params['action'] = $action;
        $cm = $this->get_course_module();
        if ($cm) {
            $currenturl = new moodle_url('/mod/assign/view.php', array('id' => $cm->id));
        } else {
            $currenturl = new moodle_url('/mod/assign/index.php', array('id' => $this->get_course()->id));
        }

        $currenturl->params($params);
        $PAGE->set_url($currenturl);
    }

    /**
     * Return an action that can be used to get back to the current page.
     *
     * @return string action
     */
    public function get_return_action() {
        global $PAGE;

        // Web services don't set a URL, we should avoid debugging when ussing the url object.
        if (!WS_SERVER) {
            $params = $PAGE->url->params();
        }

        if (!empty($params['action'])) {
            return $params['action'];
        }
        return '';
    }

    /**
     * Based on the current assignment settings should we display the intro.
     *
     * @return bool showintro
     */
    public function show_intro() {
        if ($this->get_instance()->alwaysshowdescription ||
                \core\di::get(\core\clock::class)->time() > $this->get_instance()->allowsubmissionsfromdate) {
            return true;
        }
        return false;
    }

    /**
     * Return a list of parameters that can be used to get back to the current page.
     *
     * @return array params
     */
    public function get_return_params() {
        global $PAGE;

        $params = array();
        if (!WS_SERVER) {
            $params = $PAGE->url->params();
        }
        unset($params['id']);
        unset($params['action']);
        return $params;
    }

    /**
     * Set the submitted form data.
     *
     * @param stdClass $data The form data (instance)
     */
    public function set_instance(stdClass $data) {
        $this->instance = $data;
    }

    /**
     * Set the context.
     *
     * @param context $context The new context
     */
    public function set_context(context $context) {
        $this->context = $context;
    }

    /**
     * Set the course data.
     *
     * @param stdClass $course The course data
     */
    public function set_course(stdClass $course) {
        $this->course = $course;
    }

    /**
     * Set usersearch to limit results when getting list of participants.
     *
     * @param int|null $userid User id to search for.
     * @param int|null $groupid Group id to limit resuts to specific group.
     * @param string $usersearch Search string to limit results.
     */
    public function set_usersearch(?int $userid, ?int $groupid, string $usersearch = ''): void {
        $usersearcharray = [];
        $usersearcharray['userid'] = $userid;
        $usersearcharray['groupid'] = $groupid;
        $usersearcharray['usersearch'] = $usersearch;
        $this->usersearch = $usersearcharray;
    }

    /**
     * Set error message.
     *
     * @param string $message The error message
     */
    protected function set_error_message(string $message) {
        $this->errors[] = $message;
    }

    /**
     * Get error messages.
     *
     * @return array The array of error messages
     */
    public function get_error_messages(): array {
        return $this->errors;
    }

    /**
     * Get list of feedback plugins installed.
     *
     * @return array
     */
    public function get_feedback_plugins() {
        return $this->feedbackplugins;
    }

    /**
     * Get list of submission plugins installed.
     *
     * @return array
     */
    public function get_submission_plugins() {
        return $this->submissionplugins;
    }

    /**
     * Is blind marking enabled and reveal identities not set yet?
     *
     * @return bool
     */
    public function is_blind_marking() {
        return $this->get_instance()->blindmarking && !$this->get_instance()->revealidentities;
    }

    /**
     * Is hidden grading enabled?
     *
     * This just checks the assignment settings. Remember to check
     * the user has the 'showhiddengrader' capability too
     *
     * @return bool
     */
    public function is_hidden_grader() {
        return $this->get_instance()->hidegrader;
    }

    /**
     * Does an assignment have submission(s) or grade(s) already?
     *
     * @return bool
     */
    public function has_submissions_or_grades() {
        $allgrades = $this->count_grades();
        $allsubmissions = $this->count_submissions();
        if (($allgrades == 0) && ($allsubmissions == 0)) {
            return false;
        }
        return true;
    }

    /**
     * Get a specific submission plugin by its type.
     *
     * @param string $subtype assignsubmission | assignfeedback
     * @param string $type
     * @return mixed assign_plugin|null
     */
    public function get_plugin_by_type($subtype, $type) {
        $shortsubtype = substr($subtype, strlen('assign'));
        $name = $shortsubtype . 'plugins';
        if ($name != 'feedbackplugins' && $name != 'submissionplugins') {
            return null;
        }
        $pluginlist = $this->$name;
        foreach ($pluginlist as $plugin) {
            if ($plugin->get_type() == $type) {
                return $plugin;
            }
        }
        return null;
    }

    /**
     * Get a feedback plugin by type.
     *
     * @param string $type - The type of plugin e.g comments
     * @return mixed assign_feedback_plugin|null
     */
    public function get_feedback_plugin_by_type($type) {
        return $this->get_plugin_by_type('assignfeedback', $type);
    }

    /**
     * Get a submission plugin by type.
     *
     * @param string $type - The type of plugin e.g comments
     * @return mixed assign_submission_plugin|null
     */
    public function get_submission_plugin_by_type($type) {
        return $this->get_plugin_by_type('assignsubmission', $type);
    }

    /**
     * Load the plugins from the sub folders under subtype.
     *
     * @param string $subtype - either submission or feedback
     * @return array - The sorted list of plugins
     */
    public function load_plugins($subtype) {
        global $CFG;
        $result = array();

        $names = core_component::get_plugin_list($subtype);

        foreach ($names as $name => $path) {
            if (file_exists($path . '/locallib.php')) {
                require_once($path . '/locallib.php');

                $shortsubtype = substr($subtype, strlen('assign'));
                $pluginclass = 'assign_' . $shortsubtype . '_' . $name;

                $plugin = new $pluginclass($this, $name);

                if ($plugin instanceof assign_plugin) {
                    $idx = $plugin->get_sort_order();
                    while (array_key_exists($idx, $result)) {
                        $idx +=1;
                    }
                    $result[$idx] = $plugin;
                }
            }
        }
        ksort($result);
        return $result;
    }

    /**
     * Display the assignment, used by view.php
     *
     * The assignment is displayed differently depending on your role,
     * the settings for the assignment and the status of the assignment.
     *
     * @param string $action The current action if any.
     * @param array $args Optional arguments to pass to the view (instead of getting them from GET and POST).
     * @return string - The page output.
     */
    public function view($action='', $args = array()) {
        global $PAGE;

        $o = '';
        $mform = null;
        $notices = array();
        $nextpageparams = array();

        if (!empty($this->get_course_module()->id)) {
            $nextpageparams['id'] = $this->get_course_module()->id;
        }

        // Handle form submissions first.
        if ($action == 'savesubmission') {
            $action = 'editsubmission';
            if ($this->process_save_submission($mform, $notices)) {
                $action = 'redirect';
                if ($this->can_grade()) {
                    $nextpageparams['action'] = 'grading';
                } else {
                    $nextpageparams['action'] = 'view';
                }
            }
        } else if ($action == 'editprevioussubmission') {
            $action = 'editsubmission';
            if ($this->process_copy_previous_attempt($notices)) {
                $action = 'redirect';
                $nextpageparams['action'] = 'editsubmission';
            }
        } else if ($action == 'lock') {
            $this->process_lock_submission();
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        } else if ($action == 'removesubmission') {
            $this->process_remove_submission();
            $action = 'redirect';
            if ($this->can_grade()) {
                $nextpageparams['action'] = 'grading';
            } else {
                $nextpageparams['action'] = 'view';
            }
        } else if ($action == 'addattempt') {
            $userid = false;
            if ($this->is_blind_marking()) {
                $blindid = optional_param('blindid', 0, PARAM_INT);
                $userid = $this->get_user_id_for_uniqueid($blindid);
            }
            // Userid is required, if not found by blindid.
            if (!$userid) {
                $userid = required_param('userid', PARAM_INT);
            }
            $this->process_add_attempt($userid);
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        } else if ($action == 'reverttodraft') {
            $this->process_revert_to_draft();
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        } else if ($action == 'unlock') {
            $this->process_unlock_submission();
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        } else if ($action == 'setbatchmarkingworkflowstate') {
            $this->process_set_batch_marking_workflow_state();
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        } else if ($action == 'setbatchmarkingallocation') {
            $this->process_set_batch_marking_allocation();
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        } else if ($action == 'confirmsubmit') {
            $action = 'submit';
            if ($this->process_submit_for_grading($mform, $notices)) {
                $action = 'redirect';
                $nextpageparams['action'] = 'view';
            } else if ($notices) {
                $action = 'viewsubmitforgradingerror';
            }
        } else if ($action == 'submitotherforgrading') {
            if ($this->process_submit_other_for_grading($mform, $notices)) {
                $action = 'redirect';
                $nextpageparams['action'] = 'grading';
            } else {
                $action = 'viewsubmitforgradingerror';
            }
        } else if ($action == 'gradingbatchoperation') {
            $action = $this->process_grading_batch_operation();
            if ($action == 'grading') {
                $action = 'redirect';
                $nextpageparams['action'] = 'grading';
            }
        } else if ($action == 'submitgrade') {
            if (optional_param('saveandshownext', null, PARAM_RAW)) {
                // Save and show next.
                $action = 'grade';
                if ($this->process_save_grade($mform)) {
                    $action = 'redirect';
                    $nextpageparams['action'] = 'grade';
                    $nextpageparams['rownum'] = optional_param('rownum', 0, PARAM_INT) + 1;
                    $nextpageparams['useridlistid'] = optional_param('useridlistid', $this->get_useridlist_key_id(), PARAM_ALPHANUM);
                }
            } else if (optional_param('nosaveandprevious', null, PARAM_RAW)) {
                $action = 'redirect';
                $nextpageparams['action'] = 'grade';
                $nextpageparams['rownum'] = optional_param('rownum', 0, PARAM_INT) - 1;
                $nextpageparams['useridlistid'] = optional_param('useridlistid', $this->get_useridlist_key_id(), PARAM_ALPHANUM);
            } else if (optional_param('nosaveandnext', null, PARAM_RAW)) {
                $action = 'redirect';
                $nextpageparams['action'] = 'grade';
                $nextpageparams['rownum'] = optional_param('rownum', 0, PARAM_INT) + 1;
                $nextpageparams['useridlistid'] = optional_param('useridlistid', $this->get_useridlist_key_id(), PARAM_ALPHANUM);
            } else if (optional_param('savegrade', null, PARAM_RAW)) {
                // Save changes button.
                $action = 'grade';
                if ($this->process_save_grade($mform)) {
                    $action = 'redirect';
                    $nextpageparams['action'] = 'savegradingresult';
                }
            } else {
                // Cancel button.
                $action = 'redirect';
                $nextpageparams['action'] = 'grading';
            }
        } else if ($action == 'quickgrade') {
            $PAGE->set_show_navigation_footer(false);
            $message = $this->process_save_quick_grades();
            $action = 'quickgradingresult';
        } else if ($action == 'saveextension') {
            $action = 'grantextension';
            if ($this->process_save_extension($mform)) {
                $action = 'redirect';
                $nextpageparams['action'] = 'grading';
            }
        } else if ($action == 'revealidentitiesconfirm') {
            $this->process_reveal_identities();
            $action = 'redirect';
            $nextpageparams['action'] = 'grading';
        }

        $returnparams = array('rownum'=>optional_param('rownum', 0, PARAM_INT),
                              'useridlistid' => optional_param('useridlistid', $this->get_useridlist_key_id(), PARAM_ALPHANUM));
        $this->register_return_link($action, $returnparams);

        // Include any page action as part of the body tag CSS id.
        if (!empty($action)) {
            $PAGE->set_pagetype('mod-assign-' . $action);
        }
        // Now show the right view page.
        if ($action == 'redirect') {
            $nextpageurl = new moodle_url('/mod/assign/view.php', $nextpageparams);
            $messages = '';
            $messagetype = \core\output\notification::NOTIFY_INFO;
            $errors = $this->get_error_messages();
            if (!empty($errors)) {
                $messages = html_writer::alist($errors, ['class' => 'mb-1 mt-1']);
                $messagetype = \core\output\notification::NOTIFY_ERROR;
            }
            redirect($nextpageurl, $messages, null, $messagetype);
            return;
        } else if ($action == 'savegradingresult') {
            $message = get_string('gradingchangessaved', 'assign');
            $o .= $this->view_savegrading_result($message);
        } else if ($action == 'quickgradingresult') {
            $mform = null;
            $o .= $this->view_quickgrading_result($message);
        } else if ($action == 'gradingpanel') {
            $o .= $this->view_single_grading_panel($args);
        } else if ($action == 'grade') {
            $o .= $this->view_single_grade_page($mform);
        } else if ($action == 'viewpluginassignfeedback') {
            $o .= $this->view_plugin_content('assignfeedback');
        } else if ($action == 'viewpluginassignsubmission') {
            $o .= $this->view_plugin_content('assignsubmission');
        } else if ($action == 'editsubmission') {
            $PAGE->set_show_navigation_footer(false);
            $PAGE->add_body_class('limitedwidth');
            $o .= $this->view_edit_submission_page($mform, $notices);
        } else if ($action == 'grader') {
            $PAGE->set_show_navigation_footer(false);
            $o .= $this->view_grader();
        } else if ($action == 'marker') {
            $PAGE->set_show_navigation_footer(false);
            $o .= $this->view_grader(true);
        } else if ($action == 'grading') {
            $o .= $this->view_grading_page();
        } else if ($action == 'downloadall') {
            $o .= $this->download_submissions();
        } else if ($action == 'submit') {
            $PAGE->set_show_navigation_footer(false);
            $PAGE->add_body_class('limitedwidth');
            $o .= $this->check_submit_for_grading($mform);
        } else if ($action == 'grantextension') {
            $PAGE->set_show_navigation_footer(false);
            $o .= $this->view_grant_extension($mform);
        } else if ($action == 'revealidentities') {
            $o .= $this->view_reveal_identities_confirm();
        } else if ($action == 'removesubmissionconfirm') {
            $PAGE->set_show_navigation_footer(false);
            $PAGE->add_body_class('limitedwidth');
            $o .= $this->view_remove_submission_confirm();
        } else if ($action == 'plugingradingbatchoperation') {
            $o .= $this->view_plugin_grading_batch_operation();
        } else if ($action == 'viewpluginpage') {
             $o .= $this->view_plugin_page();
        } else if ($action == 'viewbatchsetmarkingworkflowstate') {
             $o .= $this->view_batch_set_workflow_state();
        } else if ($action == 'viewbatchmarkingallocation') {
            $o .= $this->view_batch_markingallocation();
        } else if ($action == 'viewsubmitforgradingerror') {
            $o .= $this->view_notices(get_string('submitforgrading', 'assign'), $notices);
        } else if ($action == 'fixrescalednullgrades') {
            $o .= $this->view_fix_rescaled_null_grades();
        } else {
            $PAGE->add_body_class('limitedwidth');
            $o .= $this->view_submission_page();
        }

        return $o;
    }

    /**
     * Add this instance to the database.
     *
     * @param stdClass $formdata The data submitted from the form
     * @param bool $callplugins This is used to skip the plugin code
     *             when upgrading an old assignment to a new one (the plugins get called manually)
     * @return mixed false if an error occurs or the int id of the new instance
     */
    public function add_instance(stdClass $formdata, $callplugins) {
        global $DB;
        $adminconfig = $this->get_admin_config();

        $err = '';

        // Add the database record.
        $update = new stdClass();
        $update->name = $formdata->name;
        $now = \core\di::get(\core\clock::class)->time();
        $update->timemodified = $now;
        $update->timecreated = $now;
        $update->course = $formdata->course;
        $update->courseid = $formdata->course;
        $update->intro = $formdata->intro;
        $update->introformat = $formdata->introformat;
        $update->alwaysshowdescription = !empty($formdata->alwaysshowdescription);
        if (isset($formdata->activityeditor)) {
            $update->activity = $this->save_editor_draft_files($formdata);
            $update->activityformat = $formdata->activityeditor['format'];
        }
        if (isset($formdata->submissionattachments)) {
            $update->submissionattachments = $formdata->submissionattachments;
        }
        $update->submissiondrafts = $formdata->submissiondrafts;
        $update->requiresubmissionstatement = $formdata->requiresubmissionstatement;
        $update->sendnotifications = $formdata->sendnotifications;
        $update->sendlatenotifications = $formdata->sendlatenotifications;
        $update->sendstudentnotifications = $adminconfig->sendstudentnotifications;
        if (isset($formdata->sendstudentnotifications)) {
            $update->sendstudentnotifications = $formdata->sendstudentnotifications;
        }
        $update->duedate = $formdata->duedate;
        $update->cutoffdate = $formdata->cutoffdate;
        $update->gradingduedate = $formdata->gradingduedate;
        if (isset($formdata->timelimit)) {
            $update->timelimit = $formdata->timelimit;
        }
        $update->allowsubmissionsfromdate = $formdata->allowsubmissionsfromdate;
        $update->grade = $formdata->grade;
        $update->completionsubmit = !empty($formdata->completionsubmit);
        $update->teamsubmission = $formdata->teamsubmission;
        $update->requireallteammemberssubmit = $formdata->requireallteammemberssubmit;
        if (isset($formdata->teamsubmissiongroupingid)) {
            $update->teamsubmissiongroupingid = $formdata->teamsubmissiongroupingid;
        }
        $update->blindmarking = $formdata->blindmarking;
        if (isset($formdata->hidegrader)) {
            $update->hidegrader = $formdata->hidegrader;
        }
        $update->maxattempts = $formdata->maxattempts ?? 1;
        $update->attemptreopenmethod = $formdata->attemptreopenmethod ?? ASSIGN_ATTEMPT_REOPEN_METHOD_UNTILPASS;
        if (isset($formdata->preventsubmissionnotingroup)) {
            $update->preventsubmissionnotingroup = $formdata->preventsubmissionnotingroup;
        }
        $update->markingworkflow = $formdata->markingworkflow;
        $update->markingallocation = $formdata->markingallocation;
        if (empty($update->markingworkflow)) { // If marking workflow is disabled, make sure allocation is disabled.
            $update->markingallocation = 0;
        }
        if (isset($formdata->markinganonymous)) {
            // If marking workflow is disabled, or anonymous submissions is disabled then make sure marking anonymous is disabled.
            if (empty($update->markingworkflow) || empty($update->blindmarking)) {
                $update->markinganonymous = 0;
            } else {
                $update->markinganonymous = $formdata->markinganonymous;
            }
        }

        // Grade penalties.
        $update->gradepenalty = $formdata->gradepenalty ?? 0;

        // If we are using simple grading and we specify a markercount, update the multi marking values.
        if (property_exists($formdata, 'markercount') && property_exists($formdata, 'multimarkmethod')) {
            $update->markercount = $formdata->markercount;
            $update->optionalmarkercount = $formdata->optionalmarkercount ?? 0;
            if (($update->markercount + $update->optionalmarkercount) > 1) {
                $update->multimarkmethod = $formdata->multimarkmethod;
                if (property_exists($formdata, 'multimarkrounding')) {
                    $update->multimarkrounding = $formdata->multimarkrounding;
                }
            }
        } else {
            $update->markercount = 1;
            $update->optionalmarkercount = 0;
        }

        $returnid = $DB->insert_record('assign', $update);
        $this->instance = $DB->get_record('assign', array('id'=>$returnid), '*', MUST_EXIST);
        // Cache the course record.
        $this->course = $DB->get_record('course', array('id'=>$formdata->course), '*', MUST_EXIST);

        $this->save_intro_draft_files($formdata);
        $this->save_editor_draft_files($formdata);

        if ($callplugins) {
            // Call save_settings hook for submission plugins.
            foreach ($this->submissionplugins as $plugin) {
                if (!$this->update_plugin_instance($plugin, $formdata)) {
                    throw new \moodle_exception($plugin->get_error());
                    return false;
                }
            }
            foreach ($this->feedbackplugins as $plugin) {
                if (!$this->update_plugin_instance($plugin, $formdata)) {
                    throw new \moodle_exception($plugin->get_error());
                    return false;
                }
            }

            // In the case of upgrades the coursemodule has not been set,
            // so we need to wait before calling these two.
            $this->update_calendar($formdata->coursemodule);
            if (!empty($formdata->completionexpected)) {
                \core_completion\api::update_completion_date_event($formdata->coursemodule, 'assign', $this->instance,
                        $formdata->completionexpected);
            }
            $this->update_gradebook(false, $formdata->coursemodule);

        }

        $update = new stdClass();
        $update->id = $this->get_instance()->id;
        $update->nosubmissions = (!$this->is_any_submission_plugin_enabled()) ? 1: 0;
        $DB->update_record('assign', $update);

        return $returnid;
    }

    /**
     * Delete all grades from the gradebook for this assignment.
     *
     * @return bool
     */
    protected function delete_grades() {
        global $CFG;

        $result = grade_update('mod/assign',
                               $this->get_course()->id,
                               'mod',
                               'assign',
                               $this->get_instance()->id,
                               0,
                               null,
                               array('deleted'=>1));
        return $result == GRADE_UPDATE_OK;
    }

    /**
     * Delete this instance from the database.
     *
     * @return bool false if an error occurs
     */
    public function delete_instance() {
        global $DB;
        $result = true;

        foreach ($this->submissionplugins as $plugin) {
            if (!$plugin->delete_instance()) {
                throw new \moodle_exception($plugin->get_error());
                $result = false;
            }
        }
        foreach ($this->feedbackplugins as $plugin) {
            if (!$plugin->delete_instance()) {
                throw new \moodle_exception($plugin->get_error());
                $result = false;
            }
        }

        // Delete files associated with this assignment.
        $fs = get_file_storage();
        if (! $fs->delete_area_files($this->context->id) ) {
            $result = false;
        }

        // Delete all overrides.
        $manager = new mod_assign\override_manager($this->get_instance(), $this->context);
        $manager->delete_all_overrides();

        // Delete_records will throw an exception if it fails - so no need for error checking here.
        $DB->delete_records('assign_submission', array('assignment' => $this->get_instance()->id));
        $DB->delete_records('assign_grades', array('assignment' => $this->get_instance()->id));
        $DB->delete_records('assign_plugin_config', array('assignment' => $this->get_instance()->id));
        $DB->delete_records('assign_user_flags', array('assignment' => $this->get_instance()->id));
        $DB->delete_records('assign_user_mapping', array('assignment' => $this->get_instance()->id));
        $DB->delete_records('assign_allocated_marker', ['assignment' => $this->get_instance()->id]);
        $DB->delete_records('assign_mark', ['assignment' => $this->get_instance()->id]);

        // Delete items from the gradebook.
        if (! $this->delete_grades()) {
            $result = false;
        }

        // Delete the instance.
        // We must delete the module record after we delete the grade item.
        $DB->delete_records('assign', array('id'=>$this->get_instance()->id));

        return $result;
    }

    /**
     * Deletes a assign override from the database and clears any corresponding calendar events
     *
     * @deprecated since Moodle 5.3 MDL-86513 - use \mod_assign\override_manager::delete_overrides_by_id() instead
     * @todo MDL-87324 This will be removed in Moodle 6.0
     * @param int $overrideid The id of the override being deleted
     * @return bool true on success
     */
    #[\core\attribute\deprecated(
        replacement: '\mod_assign\override_manager::delete_overrides_by_id',
        since: '5.3',
        mdl: 'MDL-86513',
    )]
    public function delete_override($overrideid) {
        deprecation::emit_deprecation([self::class, __FUNCTION__]);

        $manager = new mod_assign\override_manager($this->get_instance(), $this->context);
        $manager->delete_overrides_by_id([$overrideid]);
        return true;
    }

    /**
     * Deletes all assign overrides from the database and clears any corresponding calendar events
     *
     * @deprecated since Moodle 5.3 MDL-86513 - use \mod_assign\override_manager::delete_all_overrides() instead
     * @todo MDL-87324 This will be removed in Moodle 6.0
     */
    #[\core\attribute\deprecated(
        replacement: '\mod_assign\override_manager::delete_all_overrides',
        since: '5.3',
        mdl: 'MDL-86513',
    )]
    public function delete_all_overrides() {
        deprecation::emit_deprecation([self::class, __FUNCTION__]);

        // Use override manager to delete all overrides.
        $manager = new mod_assign\override_manager($this->get_instance(), $this->context);
        $manager->delete_all_overrides();
    }

    /**
     * Updates the assign properties with override information for a user.
     *
     * Algorithm:  For each assign setting, if there is a matching user-specific override,
     *   then use that otherwise, if there are group-specific overrides, return the most
     *   lenient combination of them.  If neither applies, leave the assign setting unchanged.
     *
     * @param int $userid The userid.
     */
    public function update_effective_access($userid) {

        $override = $this->override_exists($userid);

        // Merge with assign defaults.
        $keys = array('duedate', 'cutoffdate', 'allowsubmissionsfromdate', 'timelimit');
        foreach ($keys as $key) {
            if (isset($override->{$key})) {
                $this->get_instance($userid)->{$key} = $override->{$key};
            }
        }

    }

    /**
     * Returns whether an assign has any overrides.
     *
     * @return true if any, false if not
     */
    public function has_overrides() {
        global $DB;

        $override = $DB->record_exists('assign_overrides', array('assignid' => $this->get_instance()->id));

        if ($override) {
            return true;
        }

        return false;
    }

    /**
     * Returns user override
     *
     * Algorithm:  For each assign setting, if there is a matching user-specific override,
     *   then use that otherwise, if there are group-specific overrides, use the one with the
     *   lowest sort order. If neither applies, leave the assign setting unchanged.
     *
     * @param int $userid The userid.
     * @return stdClass The override
     */
    public function override_exists($userid) {
        global $DB;

        // Gets an assoc array containing the keys for defined user overrides only.
        $getuseroverride = function($userid) use ($DB) {
            $useroverride = $DB->get_record('assign_overrides', ['assignid' => $this->get_instance()->id, 'userid' => $userid]);
            return $useroverride ? get_object_vars($useroverride) : [];
        };

        // Gets an assoc array containing the keys for defined group overrides only.
        $getgroupoverride = function($userid) use ($DB) {
            $groupings = groups_get_user_groups($this->get_instance()->course, $userid);

            if (empty($groupings[0])) {
                return [];
            }

            // Select all overrides that apply to the User's groups.
            list($extra, $params) = $DB->get_in_or_equal(array_values($groupings[0]));
            $sql = "SELECT * FROM {assign_overrides}
                    WHERE groupid $extra AND assignid = ? ORDER BY sortorder ASC";
            $params[] = $this->get_instance()->id;
            $groupoverride = $DB->get_record_sql($sql, $params, IGNORE_MULTIPLE);

            return $groupoverride ? get_object_vars($groupoverride) : [];
        };

        // Later arguments clobber earlier ones with array_merge. The two helper functions
        // return arrays containing keys for only the defined overrides. So we get the
        // desired behaviour as per the algorithm.
        return (object)array_merge(
            ['timelimit' => null, 'duedate' => null, 'cutoffdate' => null, 'allowsubmissionsfromdate' => null],
            $getgroupoverride($userid),
            $getuseroverride($userid)
        );
    }

    /**
     * Check if the given calendar_event is either a user or group override
     * event.
     *
     * @return bool
     */
    public function is_override_calendar_event(\calendar_event $event) {
        global $DB;

        if (!isset($event->modulename)) {
            return false;
        }

        if ($event->modulename != 'assign') {
            return false;
        }

        if (!isset($event->instance)) {
            return false;
        }

        if (!isset($event->userid) && !isset($event->groupid)) {
            return false;
        }

        $overrideparams = [
            'assignid' => $event->instance
        ];

        if (isset($event->groupid)) {
            $overrideparams['groupid'] = $event->groupid;
        } else if (isset($event->userid)) {
            $overrideparams['userid'] = $event->userid;
        }

        if ($DB->get_record('assign_overrides', $overrideparams)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * This function calculates the minimum and maximum cutoff values for the timestart of
     * the given event.
     *
     * It will return an array with two values, the first being the minimum cutoff value and
     * the second being the maximum cutoff value. Either or both values can be null, which
     * indicates there is no minimum or maximum, respectively.
     *
     * If a cutoff is required then the function must return an array containing the cutoff
     * timestamp and error string to display to the user if the cutoff value is violated.
     *
     * A minimum and maximum cutoff return value will look like:
     * [
     *     [1505704373, 'The due date must be after the sbumission start date'],
     *     [1506741172, 'The due date must be before the cutoff date']
     * ]
     *
     * If the event does not have a valid timestart range then [false, false] will
     * be returned.
     *
     * @param calendar_event $event The calendar event to get the time range for
     * @return array
     */
    function get_valid_calendar_event_timestart_range(\calendar_event $event) {
        $instance = $this->get_instance();
        $submissionsfromdate = $instance->allowsubmissionsfromdate;
        $cutoffdate = $instance->cutoffdate;
        $duedate = $instance->duedate;
        $gradingduedate = $instance->gradingduedate;
        $mindate = null;
        $maxdate = null;

        if ($event->eventtype == ASSIGN_EVENT_TYPE_DUE) {
            // This check is in here because due date events are currently
            // the only events that can be overridden, so we can save a DB
            // query if we don't bother checking other events.
            if ($this->is_override_calendar_event($event)) {
                // This is an override event so there is no valid timestart
                // range to set it to.
                return [false, false];
            }

            if ($submissionsfromdate) {
                $mindate = [
                    $submissionsfromdate,
                    get_string('duedatevalidation', 'assign'),
                ];
            }

            if ($cutoffdate) {
                $maxdate = [
                    $cutoffdate,
                    get_string('cutoffdatevalidation', 'assign'),
                ];
            }

            if ($gradingduedate) {
                // If we don't have a cutoff date or we've got a grading due date
                // that is earlier than the cutoff then we should use that as the
                // upper limit for the due date.
                if (!$cutoffdate || $gradingduedate < $cutoffdate) {
                    $maxdate = [
                        $gradingduedate,
                        get_string('gradingdueduedatevalidation', 'assign'),
                    ];
                }
            }
        } else if ($event->eventtype == ASSIGN_EVENT_TYPE_GRADINGDUE) {
            if ($duedate) {
                $mindate = [
                    $duedate,
                    get_string('gradingdueduedatevalidation', 'assign'),
                ];
            } else if ($submissionsfromdate) {
                $mindate = [
                    $submissionsfromdate,
                    get_string('gradingduefromdatevalidation', 'assign'),
                ];
            }
        }

        return [$mindate, $maxdate];
    }

    /**
     * Actual implementation of the reset course functionality, delete all the
     * assignment submissions for course $data->courseid.
     *
     * @param stdClass $data the data submitted from the reset course.
     * @return array status array
     */
    public function reset_userdata($data) {
        global $CFG, $DB;

        $componentstr = get_string('modulenameplural', 'assign');
        $status = [];

        $fs = get_file_storage();
        if (!empty($data->reset_assign_submissions)) {
            // Delete files associated with this assignment.
            foreach ($this->submissionplugins as $plugin) {
                $fileareas = [];
                $plugincomponent = $plugin->get_subtype() . '_' . $plugin->get_type();
                $fileareas = $plugin->get_file_areas();
                foreach ($fileareas as $filearea => $notused) {
                    $fs->delete_area_files($this->context->id, $plugincomponent, $filearea);
                }

                if (!$plugin->delete_instance()) {
                    $status[] = [
                        'component' => $componentstr,
                        'item' => get_string('deleteallsubmissions', 'assign'),
                        'error' => $plugin->get_error(),
                    ];
                }
            }

            foreach ($this->feedbackplugins as $plugin) {
                $fileareas = array();
                $plugincomponent = $plugin->get_subtype() . '_' . $plugin->get_type();
                $fileareas = $plugin->get_file_areas();
                foreach ($fileareas as $filearea => $notused) {
                    $fs->delete_area_files($this->context->id, $plugincomponent, $filearea);
                }

                if (!$plugin->delete_instance()) {
                    $status[] = [
                        'component' => $componentstr,
                        'item ' => get_string('deleteallsubmissions', 'assign'),
                        'error' => $plugin->get_error(),
                    ];
                }
            }

            $assignids = $DB->get_records('assign', ['course' => $data->courseid], '', 'id');
            list($sql, $params) = $DB->get_in_or_equal(array_keys($assignids));

            $DB->delete_records_select('assign_submission', "assignment $sql", $params);
            $DB->delete_records_select('assign_user_flags', "assignment $sql", $params);

            $status[] = [
                'component' => $componentstr,
                'item' => get_string('deleteallsubmissions', 'assign'),
                'error' => false,
            ];

            if (!empty($data->reset_gradebook_grades)) {
                $DB->delete_records_select('assign_grades', "assignment $sql", $params);
                $DB->delete_records_select('assign_mark', "assignment $sql", $params);
                $DB->delete_records_select('assign_allocated_marker', "assignment $sql", $params);
                // Remove all grades from gradebook.
                require_once($CFG->dirroot . '/mod/assign/lib.php');
                assign_reset_gradebook($data->courseid);
            }

            // Reset revealidentities for assign if blindmarking is enabled.
            if ($this->get_instance()->blindmarking) {
                $DB->set_field('assign', 'revealidentities', 0, ['id' => $this->get_instance()->id]);
            }
        }

        $purgeoverrides = false;

        // Remove user overrides.
        if (!empty($data->reset_assign_user_overrides)) {
            $DB->delete_records_select('assign_overrides',
                'assignid IN (SELECT id FROM {assign} WHERE course = ?) AND userid IS NOT NULL', [$data->courseid]);
            $status[] = [
                'component' => $componentstr,
                'item' => get_string('useroverrides', 'assign'),
                'error' => false,
            ];
            $purgeoverrides = true;
        }
        // Remove group overrides.
        if (!empty($data->reset_assign_group_overrides)) {
            $DB->delete_records_select('assign_overrides',
                'assignid IN (SELECT id FROM {assign} WHERE course = ?) AND groupid IS NOT NULL', [$data->courseid]);
            $status[] = [
                'component' => $componentstr,
                'item' => get_string('groupoverrides', 'assign'),
                'error' => false,
            ];
            $purgeoverrides = true;
        }

        // Updating dates - shift may be negative too.
        if ($data->timeshift) {
            $sql = "UPDATE {assign_overrides}
                       SET allowsubmissionsfromdate = allowsubmissionsfromdate + ?
                     WHERE assignid = ? AND allowsubmissionsfromdate <> 0";
            $DB->execute(
                $sql,
                [$data->timeshift, $this->get_instance()->id],
            );
            $sql = "UPDATE {assign_overrides}
                       SET duedate = duedate + ?
                     WHERE assignid = ? AND duedate <> 0";
            $DB->execute(
                $sql,
                [$data->timeshift, $this->get_instance()->id],
            );
            $sql = "UPDATE {assign_overrides}
                       SET cutoffdate = cutoffdate + ?
                     WHERE assignid =? AND cutoffdate <> 0";
            $DB->execute(
                $sql,
                [$data->timeshift, $this->get_instance()->id],
            );

            $purgeoverrides = true;

            // Any changes to the list of dates that needs to be rolled should be same during course restore and course reset.
            // See MDL-9367.
            shift_course_mod_dates('assign', [
                'allowsubmissionsfromdate',
                'duedate',
                'cutoffdate',
                'gradingduedate',
            ], $data->timeshift, $data->courseid, $this->get_instance()->id);

            $status[] = [
                'component' => $componentstr,
                'item' => get_string('date'),
                'error' => false,
            ];
        }

        if ($purgeoverrides) {
            cache::make('mod_assign', 'overrides')->purge();
        }

        return $status;
    }

    /**
     * Update the settings for a single plugin.
     *
     * @param assign_plugin $plugin The plugin to update
     * @param stdClass $formdata The form data
     * @return bool false if an error occurs
     */
    protected function update_plugin_instance(assign_plugin $plugin, stdClass $formdata) {
        if ($plugin->is_visible()) {
            $enabledname = $plugin->get_subtype() . '_' . $plugin->get_type() . '_enabled';
            if (!empty($formdata->$enabledname)) {
                $plugin->enable();
                if (!$plugin->save_settings($formdata)) {
                    throw new \moodle_exception($plugin->get_error());
                    return false;
                }
            } else {
                $plugin->disable();
            }
        }
        return true;
    }

    /**
     * Update the gradebook information for this assignment.
     *
     * @param bool $reset If true, will reset all grades in the gradbook for this assignment
     * @param int $coursemoduleid This is required because it might not exist in the database yet
     * @return bool
     */
    public function update_gradebook($reset, $coursemoduleid) {
        global $CFG;

        require_once($CFG->dirroot.'/mod/assign/lib.php');
        $assign = clone $this->get_instance();
        $assign->cmidnumber = $coursemoduleid;

        // Set assign gradebook feedback plugin status (enabled and visible).
        $assign->gradefeedbackenabled = $this->is_gradebook_feedback_enabled();

        $param = null;
        if ($reset) {
            $param = 'reset';
        }

        return assign_grade_item_update($assign, $param);
    }

    /**
     * Get the marking table page size
     *
     * @return integer
     */
    public function get_assign_perpage() {
        $perpage = (int) get_user_preferences('assign_perpage', 10);
        $adminconfig = $this->get_admin_config();
        $maxperpage = -1;
        if (isset($adminconfig->maxperpage)) {
            $maxperpage = $adminconfig->maxperpage;
        }
        if (isset($maxperpage) &&
            $maxperpage != -1 &&
            ($perpage == -1 || $perpage > $maxperpage)) {
            $perpage = $maxperpage;
        }
        return $perpage;
    }

    /**
     * Load and cache the admin config for this module.
     *
     * @return stdClass the plugin config
     */
    public function get_admin_config() {
        if ($this->adminconfig) {
            return $this->adminconfig;
        }
        $this->adminconfig = get_config('assign');
        return $this->adminconfig;
    }

    /**
     * Update the calendar entries for this assignment.
     *
     * @param int $coursemoduleid - Required to pass this in because it might
     *                              not exist in the database yet.
     * @return bool
     */
    public function update_calendar($coursemoduleid) {
        global $DB, $CFG;
        require_once($CFG->dirroot.'/calendar/lib.php');

        // Special case for add_instance as the coursemodule has not been set yet.
        $instance = $this->get_instance();

        // Start with creating the event.
        $event = new stdClass();
        $event->modulename  = 'assign';
        $event->courseid = $instance->course;
        $event->groupid = 0;
        $event->userid  = 0;
        $event->instance  = $instance->id;
        $event->type = CALENDAR_EVENT_TYPE_ACTION;

        // Convert the links to pluginfile. It is a bit hacky but at this stage the files
        // might not have been saved in the module area yet.
        $intro = $instance->intro;
        if ($draftid = file_get_submitted_draft_itemid('introeditor')) {
            $intro = file_rewrite_urls_to_pluginfile($intro, $draftid);
        }

        // We need to remove the links to files as the calendar is not ready
        // to support module events with file areas.
        $intro = strip_pluginfile_content($intro);
        if ($this->show_intro()) {
            $event->description = array(
                'text' => $intro,
                'format' => $instance->introformat
            );
        } else {
            $event->description = array(
                'text' => '',
                'format' => $instance->introformat
            );
        }

        $eventtype = ASSIGN_EVENT_TYPE_DUE;
        if ($instance->duedate) {
            $event->name = get_string('calendardue', 'assign', $instance->name);
            $event->eventtype = $eventtype;
            $event->timestart = $instance->duedate;
            $event->timesort = $instance->duedate;
            $select = "modulename = :modulename
                       AND instance = :instance
                       AND eventtype = :eventtype
                       AND groupid = 0
                       AND courseid <> 0";
            $params = array('modulename' => 'assign', 'instance' => $instance->id, 'eventtype' => $eventtype);
            $event->id = $DB->get_field_select('event', 'id', $select, $params);

            // Now process the event.
            if ($event->id) {
                $calendarevent = calendar_event::load($event->id);
                $calendarevent->update($event, false);
            } else {
                calendar_event::create($event, false);
            }
        } else {
            $DB->delete_records('event', array('modulename' => 'assign', 'instance' => $instance->id,
                'eventtype' => $eventtype));
        }

        $eventtype = ASSIGN_EVENT_TYPE_GRADINGDUE;
        if ($instance->gradingduedate) {
            $event->name = get_string('calendargradingdue', 'assign', $instance->name);
            $event->eventtype = $eventtype;
            $event->timestart = $instance->gradingduedate;
            $event->timesort = $instance->gradingduedate;
            $event->id = $DB->get_field('event', 'id', array('modulename' => 'assign',
                'instance' => $instance->id, 'eventtype' => $event->eventtype));

            // Now process the event.
            if ($event->id) {
                $calendarevent = calendar_event::load($event->id);
                $calendarevent->update($event, false);
            } else {
                calendar_event::create($event, false);
            }
        } else {
            $DB->delete_records('event', array('modulename' => 'assign', 'instance' => $instance->id,
                'eventtype' => $eventtype));
        }

        return true;
    }

    /**
     * Update this instance in the database.
     *
     * @param stdClass $formdata - the data submitted from the form
     * @return bool false if an error occurs
     */
    public function update_instance($formdata) {
        global $DB;
        $adminconfig = $this->get_admin_config();

        $update = new stdClass();
        $update->id = $formdata->instance;
        $update->name = $formdata->name;
        $update->timemodified = \core\di::get(\core\clock::class)->time();
        $update->course = $formdata->course;
        $update->intro = $formdata->intro;
        $update->introformat = $formdata->introformat;
        $update->alwaysshowdescription = !empty($formdata->alwaysshowdescription);
        if (isset($formdata->activityeditor)) {
            $update->activity = $this->save_editor_draft_files($formdata);
            $update->activityformat = $formdata->activityeditor['format'];
        }
        if (isset($formdata->submissionattachments)) {
            $update->submissionattachments = $formdata->submissionattachments;
        }
        $update->submissiondrafts = $formdata->submissiondrafts;
        $update->requiresubmissionstatement = $formdata->requiresubmissionstatement;
        $update->sendnotifications = $formdata->sendnotifications;
        $update->sendlatenotifications = $formdata->sendlatenotifications;
        $update->sendstudentnotifications = $adminconfig->sendstudentnotifications;
        if (isset($formdata->sendstudentnotifications)) {
            $update->sendstudentnotifications = $formdata->sendstudentnotifications;
        }
        $update->duedate = $formdata->duedate;
        $update->cutoffdate = $formdata->cutoffdate;
        if (isset($formdata->timelimit)) {
            $update->timelimit = $formdata->timelimit;
        }
        $update->gradingduedate = $formdata->gradingduedate;
        $update->allowsubmissionsfromdate = $formdata->allowsubmissionsfromdate;
        $update->grade = $formdata->grade;
        if (!empty($formdata->completionunlocked)) {
            $update->completionsubmit = !empty($formdata->completionsubmit);
        }
        $update->teamsubmission = $formdata->teamsubmission;
        $update->requireallteammemberssubmit = $formdata->requireallteammemberssubmit;
        if (isset($formdata->teamsubmissiongroupingid)) {
            $update->teamsubmissiongroupingid = $formdata->teamsubmissiongroupingid;
        }
        if (isset($formdata->hidegrader)) {
            $update->hidegrader = $formdata->hidegrader;
        }
        $update->blindmarking = $formdata->blindmarking;
        $update->maxattempts = $formdata->maxattempts ?? 1;
        $update->attemptreopenmethod = $formdata->attemptreopenmethod ?? ASSIGN_ATTEMPT_REOPEN_METHOD_UNTILPASS;
        if (isset($formdata->preventsubmissionnotingroup)) {
            $update->preventsubmissionnotingroup = $formdata->preventsubmissionnotingroup;
        }
        $update->markingworkflow = $formdata->markingworkflow;
        $update->markingallocation = $formdata->markingallocation;
        if (empty($update->markingworkflow)) { // If marking workflow is disabled, make sure allocation is disabled.
            $update->markingallocation = 0;
        }
        $update->markinganonymous = $formdata->markinganonymous;
        // If marking workflow is disabled, or blindmarking is disabled then make sure marking anonymous is disabled.
        if (empty($update->markingworkflow) || empty($update->blindmarking)) {
            $update->markinganonymous = 0;
        }

        // Grade penalties.
        $update->gradepenalty = $formdata->gradepenalty ?? 0;

        // If we are using simple grading and we specify a markercount, update the multi marking values.
        if (property_exists($formdata, 'markercount')) {
            $update->markercount = $formdata->markercount;
            $update->optionalmarkercount = $formdata->optionalmarkercount ?? 0;
            if ($update->markercount + $update->optionalmarkercount > 1) {
                $update->multimarkmethod = $formdata->multimarkmethod;
                $update->multimarkrounding = $formdata->multimarkrounding ?? null;
            }

            // Multi marking may need to update agreed grades based on selected action or changes in settings.
            $multimarkupdate = $this->resolve_multiple_marking_action(
                $formdata->multimarkupdate ?? '',
                $update->markercount,
                $update->optionalmarkercount,
            );
        } else {
            // If we don't specify a markercount, or we switched the grading type, return to defaults.
            $update->markercount = 1;
            $update->optionalmarkercount = 0;
            $update->multimarkmethod = null;
            $update->multimarkrounding = null;
            $multimarkupdate = ASSIGN_MULTIMARKING_ACTION_NONE;
        }

        $result = $DB->update_record('assign', $update);
        $this->instance = $DB->get_record('assign', array('id'=>$update->id), '*', MUST_EXIST);
        $this->userinstances = [];

        $this->save_intro_draft_files($formdata);

        // Load the assignment so the plugins have access to it.

        // Call save_settings hook for submission plugins.
        foreach ($this->submissionplugins as $plugin) {
            if (!$this->update_plugin_instance($plugin, $formdata)) {
                throw new \moodle_exception($plugin->get_error());
                return false;
            }
        }
        foreach ($this->feedbackplugins as $plugin) {
            if (!$this->update_plugin_instance($plugin, $formdata)) {
                throw new \moodle_exception($plugin->get_error());
                return false;
            }
        }

        $this->update_calendar($this->get_course_module()->id);
        $completionexpected = (!empty($formdata->completionexpected)) ? $formdata->completionexpected : null;
        \core_completion\api::update_completion_date_event($this->get_course_module()->id, 'assign', $this->instance,
                $completionexpected);
        $this->update_gradebook(false, $this->get_course_module()->id);

        $update = new stdClass();
        $update->id = $this->get_instance()->id;
        $update->nosubmissions = (!$this->is_any_submission_plugin_enabled()) ? 1: 0;
        $DB->update_record('assign', $update);

        if ($multimarkupdate !== ASSIGN_MULTIMARKING_ACTION_NONE) {
            $this->recalculate_agreed_grades($multimarkupdate);
        }

        // Check if we need to recalculate penalty for existing grades.
        if (!empty($formdata->recalculatepenalty) && $formdata->recalculatepenalty === 'yes') {
            $assign = clone $this->get_instance();
            $assign->cmidnumber = $this->get_course_module()->idnumber;
            assign_update_grades($assign);
        }

        return $result;
    }

    /**
     * Resolves the multiple marking update action.
     *
     * @param string $action The selected update action.
     * @param int $markercount The updated required marker count.
     * @param int $optionalmarkercount The updated option marker count.
     * @return string The resolved action.
     */
    protected function resolve_multiple_marking_action(string $action, int $markercount, int $optionalmarkercount): string {
        if ($action === '') {
            $action = ASSIGN_MULTIMARKING_ACTION_NONE;
        }

        // Changes to settings can also trigger actions.
        if ($action === ASSIGN_MULTIMARKING_ACTION_NONE) {
            // When the marker count is reduced we need to calculate agreed grades that can now be determined.
            $requiredmarkersreduced = $markercount < $this->required_marker_count();
            $optionalmarkersreduced = $optionalmarkercount < $this->optional_marker_count();
            if ($requiredmarkersreduced || $optionalmarkersreduced) {
                $action = ASSIGN_MULTIMARKING_ACTION_CALCULATE_MISSING;
            }
        }

        return $action;
    }

    /**
     * Save the attachments in the intro description.
     *
     * @param stdClass $formdata
     */
    protected function save_intro_draft_files($formdata) {
        if (isset($formdata->introattachments)) {
            file_save_draft_area_files($formdata->introattachments, $this->get_context()->id,
                                       'mod_assign', ASSIGN_INTROATTACHMENT_FILEAREA, 0);
        }
    }

    /**
     * Save the attachments in the editor description.
     *
     * @param stdClass $formdata
     */
    protected function save_editor_draft_files($formdata): string {
        $text = '';
        if (isset($formdata->activityeditor)) {
            $text = $formdata->activityeditor['text'];
            if (isset($formdata->activityeditor['itemid'])) {
                $text = file_save_draft_area_files($formdata->activityeditor['itemid'], $this->get_context()->id,
                    'mod_assign', ASSIGN_ACTIVITYATTACHMENT_FILEAREA,
                    0, array('subdirs' => true), $formdata->activityeditor['text']);
            }
        }
        return $text;
    }


    /**
     * Add elements in grading plugin form.
     *
     * @param mixed $grade stdClass|null
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @param int $userid - The userid we are grading
     * @return void
     */
    protected function add_plugin_grade_elements($grade, MoodleQuickForm $mform, stdClass $data, $userid) {
        foreach ($this->feedbackplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->get_form_elements_for_user($grade, $mform, $data, $userid);
            }
        }
    }



    /**
     * Add one plugins settings to edit plugin form.
     *
     * @param assign_plugin $plugin The plugin to add the settings from
     * @param MoodleQuickForm $mform The form to add the configuration settings to.
     *                               This form is modified directly (not returned).
     * @param array $pluginsenabled A list of form elements to be added to a group.
     *                              The new element is added to this array by this function.
     * @return void
     */
    protected function add_plugin_settings(assign_plugin $plugin, MoodleQuickForm $mform, & $pluginsenabled) {
        global $CFG;
        if ($plugin->is_visible() && !$plugin->is_configurable() && $plugin->is_enabled()) {
            $name = $plugin->get_subtype() . '_' . $plugin->get_type() . '_enabled';
            $pluginsenabled[] = $mform->createElement('hidden', $name, 1);
            $mform->setType($name, PARAM_BOOL);
            $plugin->get_settings($mform);
        } else if ($plugin->is_visible() && $plugin->is_configurable()) {
            $name = $plugin->get_subtype() . '_' . $plugin->get_type() . '_enabled';
            $label = $plugin->get_name();
            $pluginsenabled[] = $mform->createElement('checkbox', $name, '', $label);
            $helpicon = $this->get_renderer()->help_icon('enabled', $plugin->get_subtype() . '_' . $plugin->get_type());
            $pluginsenabled[] = $mform->createElement('static', '', '', $helpicon);

            $default = get_config($plugin->get_subtype() . '_' . $plugin->get_type(), 'default');
            if ($plugin->get_config('enabled') !== false) {
                $default = $plugin->is_enabled();
            }
            $mform->setDefault($plugin->get_subtype() . '_' . $plugin->get_type() . '_enabled', $default);

            $plugin->get_settings($mform);

        }
    }

    /**
     * Add settings to edit plugin form.
     *
     * @param MoodleQuickForm $mform The form to add the configuration settings to.
     *                               This form is modified directly (not returned).
     * @return void
     */
    public function add_all_plugin_settings(MoodleQuickForm $mform) {
        $mform->addElement('header', 'submissiontypes', get_string('submissiontypes', 'assign'));

        $submissionpluginsenabled = array();
        $group = $mform->addGroup(array(), 'submissionplugins', get_string('submissiontypes', 'assign'), array(' '), false);
        foreach ($this->submissionplugins as $plugin) {
            $this->add_plugin_settings($plugin, $mform, $submissionpluginsenabled);
        }
        $group->setElements($submissionpluginsenabled);

        $mform->addElement('header', 'feedbacktypes', get_string('feedbacktypes', 'assign'));
        $feedbackpluginsenabled = array();
        $group = $mform->addGroup(array(), 'feedbackplugins', get_string('feedbacktypes', 'assign'), array(' '), false);
        foreach ($this->feedbackplugins as $plugin) {
            $this->add_plugin_settings($plugin, $mform, $feedbackpluginsenabled);
        }
        $group->setElements($feedbackpluginsenabled);
        $mform->setExpanded('submissiontypes');
    }

    /**
     * Allow each plugin an opportunity to update the defaultvalues
     * passed in to the settings form (needed to set up draft areas for
     * editor and filemanager elements)
     *
     * @param array $defaultvalues
     */
    public function plugin_data_preprocessing(&$defaultvalues) {
        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_visible()) {
                $plugin->data_preprocessing($defaultvalues);
            }
        }
        foreach ($this->feedbackplugins as $plugin) {
            if ($plugin->is_visible()) {
                $plugin->data_preprocessing($defaultvalues);
            }
        }
    }

    /**
     * Allow each plugin to validiate the data from the assignments settings form.
     *
     * @param array $data as passed to mod_assign_mod_form::validation().
     * @param array $files as passed to mod_assign_mod_form::validation().
     * @return array and validation errors that should be displayed.
     */
    public function plugin_settings_validation(array $data, array $files): array {
        $errors = [];

        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_visible()) {
                $errors = array_merge($errors, $plugin->settings_validation($data, $files));
            }
        }

        foreach ($this->feedbackplugins as $plugin) {
            if ($plugin->is_visible()) {
                $errors = array_merge($errors, $plugin->settings_validation($data, $files));
            }
        }

        return $errors;
    }

    /**
     * Get the name of the current module.
     *
     * @return string the module name (Assignment)
     */
    protected function get_module_name() {
        if (isset(self::$modulename)) {
            return self::$modulename;
        }
        self::$modulename = get_string('modulename', 'assign');
        return self::$modulename;
    }

    /**
     * Get the plural name of the current module.
     *
     * @return string the module name plural (Assignments)
     */
    protected function get_module_name_plural() {
        if (isset(self::$modulenameplural)) {
            return self::$modulenameplural;
        }
        self::$modulenameplural = get_string('modulenameplural', 'assign');
        return self::$modulenameplural;
    }

    /**
     * Has this assignment been constructed from an instance?
     *
     * @return bool
     */
    public function has_instance() {
        return $this->instance || $this->get_course_module();
    }

    /**
     * Get the settings for the current instance of this assignment.
     *
     * @return stdClass The settings
     * @throws dml_exception
     */
    public function get_default_instance() {
        global $DB;
        if (!$this->instance && $this->get_course_module()) {
            $params = array('id' => $this->get_course_module()->instance);
            $this->instance = $DB->get_record('assign', $params, '*', MUST_EXIST);

            $this->userinstances = [];
        }
        return $this->instance;
    }

    /**
     * Get the settings for the current instance of this assignment
     * @param int|null $userid the id of the user to load the assign instance for.
     * @return stdClass The settings
     */
    public function get_instance(?int $userid = null): stdClass {
        global $USER;
        $userid = $userid ?? $USER->id;

        $this->instance = $this->get_default_instance();

        // If we have the user instance already, just return it.
        if (isset($this->userinstances[$userid])) {
            return $this->userinstances[$userid];
        }

        // Calculate properties which vary per user.
        $this->userinstances[$userid] = $this->calculate_properties($this->instance, $userid);
        return $this->userinstances[$userid];
    }

    /**
     * Calculates and updates various properties based on the specified user.
     *
     * @param stdClass $record the raw assign record.
     * @param int $userid the id of the user to calculate the properties for.
     * @return stdClass a new record having calculated properties.
     */
    private function calculate_properties(\stdClass $record, int $userid): \stdClass {
        $record = clone ($record);

        // Relative dates.
        if (!empty($record->duedate)) {
            $course = $this->get_course();
            $usercoursedates = course_get_course_dates_for_user_id($course, $userid);
            if ($usercoursedates['start']) {
                $userprops = ['duedate' => $record->duedate + $usercoursedates['startoffset']];
                $record = (object) array_merge((array) $record, (array) $userprops);
            }
        }
        return $record;
    }

    /**
     * Get the primary grade item for this assign instance.
     *
     * @return grade_item The grade_item record
     */
    public function get_grade_item() {
        if (!$this->has_grade_item()) {
            throw new coding_exception('Improper use of the assignment class. ' .
                                       'Cannot load the grade item.');
        }
        return $this->gradeitem;
    }

    /**
     * Does the primary grade item exist for this assign instance?
     *
     * It does not exist when the assignment has no grade and no feedback plugin writing to the
     * gradebook, because grade_update() does not create a grade item of type GRADE_TYPE_NONE.
     *
     * @return bool true if the grade item exists
     */
    protected function has_grade_item(): bool {
        if ($this->gradeitem) {
            return true;
        }
        $instance = $this->get_instance();
        $params = array('itemtype' => 'mod',
                        'itemmodule' => 'assign',
                        'iteminstance' => $instance->id,
                        'courseid' => $instance->course,
                        'itemnumber' => 0);
        $this->gradeitem = grade_item::fetch($params);
        return !empty($this->gradeitem);
    }

    /**
     * Get the context of the current course.
     *
     * @return mixed context|null The course context
     */
    public function get_course_context() {
        if (!$this->context && !$this->course) {
            throw new coding_exception('Improper use of the assignment class. ' .
                                       'Cannot load the course context.');
        }
        if ($this->context) {
            return $this->context->get_course_context();
        } else {
            return context_course::instance($this->course->id);
        }
    }


    /**
     * Get the current course module.
     *
     * @return cm_info|null The course module or null if not known
     */
    public function get_course_module() {
        if ($this->coursemodule) {
            return $this->coursemodule;
        }
        if (!$this->context) {
            return null;
        }

        if ($this->context->contextlevel == CONTEXT_MODULE) {
            $modinfo = get_fast_modinfo($this->get_course());
            $this->coursemodule = $modinfo->get_cm($this->context->instanceid);
            return $this->coursemodule;
        }
        return null;
    }

    /**
     * Get context module.
     *
     * @return context
     */
    public function get_context() {
        return $this->context;
    }

    /**
     * Get the current course.
     *
     * @return mixed stdClass|null The course
     */
    public function get_course() {
        global $DB;

        if ($this->course && is_object($this->course)) {
            return $this->course;
        }

        if (!$this->context) {
            return null;
        }
        $params = array('id' => $this->get_course_context()->instanceid);
        $this->course = $DB->get_record('course', $params, '*', MUST_EXIST);

        return $this->course;
    }

    /**
     * Count the number of intro attachments.
     *
     * @return int
     */
    protected function count_attachments() {

        $fs = get_file_storage();
        $files = $fs->get_area_files($this->get_context()->id, 'mod_assign', ASSIGN_INTROATTACHMENT_FILEAREA,
                        0, 'id', false);

        return count($files);
    }

    /**
     * Are there any intro attachments to display?
     *
     * @return boolean
     */
    protected function has_visible_attachments() {
        return ($this->count_attachments() > 0);
    }

    /**
     * Check if the intro attachments should be provided to the user.
     *
     * @param int $userid User id.
     * @return bool
     */
    public function should_provide_intro_attachments(int $userid): bool {
        $instance = $this->get_instance($userid);

        // Check if user has permission to view attachments regardless of assignment settings.
        if (has_capability('moodle/course:manageactivities', $this->get_context())) {
            return true;
        }

        // If assignment does not show intro, we never provide intro attachments.
        if (!$this->show_intro()) {
            return false;
        }

        // If intro attachments should only be shown when submission is started, check if there is an open submission.
        if (!empty($instance->submissionattachments) && !$this->submissions_open($userid, true)) {
            return false;
        }

        return true;
    }

    /**
     * Return a grade in user-friendly form, whether it's a scale or not.
     *
     * @param mixed $grade int|null
     * @param boolean $editing Are we allowing changes to this grade?
     * @param int $userid The user id the grade belongs to
     * @param int $modified Timestamp from when the grade was last modified
     * @param float $deductedmark The deducted mark if penalty is applied
     * @param int|null $markerid The allocated marker id if we are displaying a mark instead of an overall grade
     * @return string User-friendly representation of grade
     */
    public function display_grade($grade, $editing, $userid = 0, $modified = 0, float $deductedmark = 0, ?int $markerid = null) {
        global $DB, $PAGE;

        static $scalegrades = array();

        $o = '';
        $fieldname = ($markerid) ? 'quickmark_' . $userid . '_' . $markerid : 'quickgrade_' . $userid;
        $fieldtitle = ($markerid) ?
            get_string('usermark', 'assign') :
            get_string('usergrade', 'assign');

        if ($this->get_instance()->grade >= 0) {
            // Normal number.
            if ($editing && $this->get_instance()->grade > 0) {
                if ($grade < 0) {
                    $displaygrade = '';
                } else {
                    $displaygrade = format_float($grade, $this->get_grade_item()->get_decimals());
                }
                $o .= '<label class="visually-hidden" for="' . $fieldname . '">' . $fieldtitle . '</label>';
                $o .= '<input type="text"
                              id="' . $fieldname . '"
                              name="' . $fieldname . '"
                              value="' .  $displaygrade . '"
                              size="6"
                              maxlength="10"
                              class="quickgrade"/>';
                $o .= '&nbsp;/&nbsp;' . format_float($this->get_instance()->grade, $this->get_grade_item()->get_decimals());
            } else {
                if ($grade == -1 || $grade === null) {
                    $o .= '-';
                } else {
                    $item = $this->get_grade_item();
                    $o .= grade_format_gradevalue($grade, $item);
                    if ($item->get_displaytype() == GRADE_DISPLAY_TYPE_REAL) {
                        // If displaying the raw grade, also display the total value.
                        $o .= '&nbsp;/&nbsp;' . format_float($this->get_instance()->grade, $item->get_decimals());
                    }
                }
            }

            // Add penalty indicator, icon only.
            $penaltyindicator = '';
            if ($deductedmark > 0) {
                $gradegrade = new \grade_grade();
                $gradegrade->deductedmark = $deductedmark;
                $gradegrade->overridden = $userid > 0 ? $this->get_grade_item()->get_grade($userid)->overridden : 0;
                $penaltyindicator = \core_grades\penalty_manager::show_penalty_indicator($gradegrade);
            }

            return $penaltyindicator . $o;
        } else {
            // Scale.
            if (empty($this->cache['scale'])) {
                if ($scale = $DB->get_record('scale', array('id'=>-($this->get_instance()->grade)))) {
                    $this->cache['scale'] = make_menu_from_list($scale->scale);
                } else {
                    $o .= '-';
                    return $o;
                }
            }
            if ($editing) {
                $o .= '<label class="visually-hidden" for="' . $fieldname . '">' . $fieldtitle . '</label>';
                $o .= '<select name="' . $fieldname . '" class="quickgrade">';
                $o .= '<option value="-1">' . get_string('nograde') . '</option>';
                foreach ($this->cache['scale'] as $optionid => $option) {
                    $selected = '';
                    if ($grade == $optionid) {
                        $selected = 'selected="selected"';
                    }
                    $o .= '<option value="' . $optionid . '" ' . $selected . '>' . $option . '</option>';
                }
                $o .= '</select>';
                return $o;
            } else {
                $scaleid = (int)$grade;
                if (isset($this->cache['scale'][$scaleid])) {
                    $o .= $this->cache['scale'][$scaleid];
                    return $o;
                }
                $o .= '-';
                return $o;
            }
        }
    }

    /**
     * Get the submission status/grading status for all submissions in this assignment for the
     * given paticipants.
     *
     * These statuses match the available filters (requiregrading, submitted, notsubmitted, grantedextension).
     * If this is a group assignment, group info is also returned.
     *
     * @param array $participants an associative array where the key is the participant id and
     *                            the value is the participant record.
     * @return array an associative array where the key is the participant id and the value is
     *               the participant record.
     */
    private function get_submission_info_for_participants($participants) {
        global $DB;

        if (empty($participants)) {
            return $participants;
        }

        list($insql, $params) = $DB->get_in_or_equal(array_keys($participants), SQL_PARAMS_NAMED);

        $assignid = $this->get_instance()->id;
        $params['assignmentid1'] = $assignid;
        $params['assignmentid2'] = $assignid;
        $params['assignmentid3'] = $assignid;

        $fields = 'SELECT u.id, s.status, s.timemodified AS stime, g.timemodified AS gtime, g.grade, uf.extensionduedate';
        $from = ' FROM {user} u
                         LEFT JOIN {assign_submission} s
                                ON u.id = s.userid
                               AND s.assignment = :assignmentid1
                               AND s.latest = 1
                         LEFT JOIN {assign_grades} g
                                ON u.id = g.userid
                               AND g.assignment = :assignmentid2
                               AND g.attemptnumber = s.attemptnumber
                         LEFT JOIN {assign_user_flags} uf
                                ON u.id = uf.userid
                               AND uf.assignment = :assignmentid3
            ';
        $where = ' WHERE u.id ' . $insql;

        if (!empty($this->get_instance()->blindmarking)) {
            $from .= 'LEFT JOIN {assign_user_mapping} um
                             ON u.id = um.userid
                            AND um.assignment = :assignmentid4 ';
            $params['assignmentid4'] = $assignid;
            $fields .= ', um.id as recordid ';
        }

        $sql = "$fields $from $where";

        $records = $DB->get_records_sql($sql, $params);

        if ($this->get_instance()->teamsubmission) {
            // Get all groups.
            $allgroups = groups_get_all_groups($this->get_course()->id,
                                               array_keys($participants),
                                               $this->get_instance()->teamsubmissiongroupingid,
                                               'DISTINCT g.id, g.name');

        }
        foreach ($participants as $userid => $participant) {
            $participants[$userid]->fullname = $this->fullname($participant);
            $participants[$userid]->submitted = false;
            $participants[$userid]->requiregrading = false;
            $participants[$userid]->grantedextension = false;
            $participants[$userid]->submissionstatus = '';
        }

        foreach ($records as $userid => $submissioninfo) {
            // These filters are 100% the same as the ones in the grading table SQL.
            $submitted = false;
            $requiregrading = false;
            $grantedextension = false;
            $submissionstatus = !empty($submissioninfo->status) ? $submissioninfo->status : '';

            if (!empty($submissioninfo->stime) && $submissioninfo->status == ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
                $submitted = true;
            }

            if ($submitted && ($submissioninfo->stime >= $submissioninfo->gtime ||
                    empty($submissioninfo->gtime) ||
                    $submissioninfo->grade === null)) {
                $requiregrading = true;
            }

            if (!empty($submissioninfo->extensionduedate)) {
                $grantedextension = true;
            }

            $participants[$userid]->submitted = $submitted;
            $participants[$userid]->requiregrading = $requiregrading;
            $participants[$userid]->grantedextension = $grantedextension;
            $participants[$userid]->submissionstatus = $submissionstatus;
            if ($this->get_instance()->teamsubmission) {
                $group = $this->get_submission_group($userid);
                if ($group) {
                    $participants[$userid]->groupid = $group->id;
                    $participants[$userid]->groupname = $group->name;
                }
            }
        }
        return $participants;
    }

    /**
     * Get the submission status/grading status for all submissions in this assignment.
     * These statuses match the available filters (requiregrading, submitted, notsubmitted, grantedextension).
     * If this is a group assignment, group info is also returned.
     *
     * @param int $currentgroup
     * @param boolean $tablesort Apply current user table sorting preferences.
     * @return array List of user records with extra fields 'submitted', 'notsubmitted', 'requiregrading', 'grantedextension',
     *               'groupid', 'groupname'
     */
    public function list_participants_with_filter_status_and_group($currentgroup, $tablesort = false) {
        $participants = $this->list_participants($currentgroup, false, $tablesort);

        if (empty($participants)) {
            return $participants;
        } else {
            return $this->get_submission_info_for_participants($participants);
        }
    }

    /**
     * Return a valid order by segment for list_participants that matches
     * the sorting of the current grading table. Not every field is supported,
     * we are only concerned with a list of users so we can't search on anything
     * that is not part of the user information (like grading statud or last modified stuff).
     *
     * @return string Order by clause for list_participants
     */
    private function get_grading_sort_sql() {
        $usersort = flexible_table::get_sort_for_table('mod_assign_grading');
        // TODO Does not support custom user profile fields (MDL-70456).
        $userfieldsapi = \core_user\fields::for_identity($this->context, false)->with_userpic();
        $userfields = $userfieldsapi->get_required_fields();
        $orderfields = explode(',', $usersort);
        $validlist = [];

        foreach ($orderfields as $orderfield) {
            $orderfield = trim($orderfield);
            foreach ($userfields as $field) {
                $parts = explode(' ', $orderfield);
                if ($parts[0] == $field) {
                    // Prepend the user table prefix and count this as a valid order field.
                    array_push($validlist, 'u.' . $orderfield);
                }
            }
        }
        // Produce a final list.
        $result = implode(',', $validlist);
        if (empty($result)) {
            // Fall back ordering when none has been set.
            $result = 'u.lastname, u.firstname, u.id';
        }

        return $result;
    }

    /**
     * Returns array with sql code and parameters returning all ids of users who have submitted an assignment.
     *
     * @param int $group The group that the query is for.
     * @return array list($sql, $params)
     */
    protected function get_submitted_sql($group = 0) {
        // We need to guarentee unique table names.
        static $i = 0;
        $i++;
        $prefix = 'sa' . $i . '_';
        $params = [
            "{$prefix}assignment" => (int) $this->get_instance()->id,
            "{$prefix}status" => ASSIGN_SUBMISSION_STATUS_NEW,
        ];
        $capjoin = get_enrolled_with_capabilities_join($this->context, $prefix, '', $group, $this->show_only_active_users());
        $params += $capjoin->params;
        $sql = "SELECT {$prefix}s.userid
                  FROM {assign_submission} {$prefix}s
                  JOIN {user} {$prefix}u ON {$prefix}u.id = {$prefix}s.userid
                  $capjoin->joins
                 WHERE {$prefix}s.assignment = :{$prefix}assignment
                   AND {$prefix}s.status <> :{$prefix}status
                   AND $capjoin->wheres";
        return array($sql, $params);
    }

    /**
     * Load a list of users enrolled in the current course with the specified permission and group.
     * 0 for no group.
     * Apply any current sort filters from the grading table.
     *
     * @param int $currentgroup
     * @param bool $idsonly
     * @param bool $tablesort
     * @return array List of user records
     * @param bool|null $onlyactive Whether to show only active users.
     */
    public function list_participants($currentgroup, $idsonly, $tablesort = false, ?bool $onlyactive = null) {
        global $DB, $USER;

        // Get the last known sort order for the grading table.

        if (empty($currentgroup)) {
            $currentgroup = 0;
        }

        if ($onlyactive === null) {
            $onlyactive = $this->show_only_active_users();
        }

        $key = $this->context->id . '-' . $currentgroup . '-' . $onlyactive;
        if (!isset($this->participants[$key])) {
            list($esql, $params) = get_enrolled_sql($this->context, 'mod/assign:submit', $currentgroup, $onlyactive);
            list($ssql, $sparams) = $this->get_submitted_sql($currentgroup);
            $params += $sparams;

            $fields = 'u.*';
            $orderby = 'u.lastname, u.firstname, u.id';

            $additionaljoins = '';
            $additionalfilters = '';
            $instance = $this->get_instance();
            if (!empty($instance->blindmarking)) {
                $additionaljoins .= " LEFT JOIN {assign_user_mapping} um
                                  ON u.id = um.userid
                                 AND um.assignment = :assignmentid1
                           LEFT JOIN {assign_submission} s
                                  ON u.id = s.userid
                                 AND s.assignment = :assignmentid2
                                 AND s.latest = 1
                        ";
                $params['assignmentid1'] = (int) $instance->id;
                $params['assignmentid2'] = (int) $instance->id;
                $fields .= ', um.id as recordid ';

                // Sort by submission time first, then by um.id to sort reliably by the blind marking id.
                // Note, different DBs have different ordering of NULL values.
                // Therefore we coalesce the current time into the timecreated field, and the max possible integer into
                // the ID field.
                $now = \core\di::get(\core\clock::class)->time();
                if (empty($tablesort)) {
                    $orderby = "COALESCE(s.timecreated, " . $now . ") ASC, COALESCE(s.id, " . PHP_INT_MAX . ") ASC, um.id ASC";
                }
            }

            if (
                $this->ismarking ||
                (
                    $instance->markingworkflow &&
                    $instance->markingallocation &&
                    !has_capability('mod/assign:manageallocations', $this->get_context()) &&
                    has_capability('mod/assign:grade', $this->get_context())
                )
            ) {
                $additionaljoins .= ' LEFT JOIN {assign_allocated_marker} am
                                             ON u.id = am.student
                                            AND am.assignment = :assignmentid3';
                $additionalfilters .= " AND am.marker = :markerid AND (am.optional = 0 OR am.enabled = 1)";
                $params['assignmentid3'] = $instance->id;
                $params['markerid'] = $USER->id;
            }

            // A user wants to view a particular user rather than a set of users.
            if ($this->usersearch) {
                if (isset($this->usersearch['userid'])) {
                    $additionalfilters .= " AND u.id = :uid";
                    $params['uid'] = $this->usersearch['userid'];
                } else if ($this->usersearch['usersearch'] !== '') { // A user wants to view a subset of learners that match the search criteria.
                    [
                        'where' => $keywordswhere,
                        'params' => $keywordsparams,
                    ] = \core_user::get_users_search_sql($this->context, $this->usersearch['usersearch']);
                    $additionalfilters .= " AND $keywordswhere";
                    $params = array_merge($params, $keywordsparams);
                }
            }

            $sql = "SELECT $fields
                      FROM {user} u
                      JOIN ($esql UNION $ssql) je ON je.id = u.id
                           $additionaljoins
                     WHERE u.deleted = 0
                           $additionalfilters
                  ORDER BY $orderby";

            $users = $DB->get_records_sql($sql, $params);

            $cm = $this->get_course_module();
            $info = new \core_availability\info_module($cm);
            $users = $info->filter_user_list($users);

            $this->participants[$key] = $users;
        }

        if ($tablesort) {
            // Resort the user list according to the grading table sort and filter settings.
            $sortedfiltereduserids = $this->get_grading_userid_list(true, '');
            $sortedfilteredusers = [];
            foreach ($sortedfiltereduserids as $nextid) {
                $nextid = intval($nextid);
                if (isset($this->participants[$key][$nextid])) {
                    $sortedfilteredusers[$nextid] = $this->participants[$key][$nextid];
                }
            }
            $this->participants[$key] = $sortedfilteredusers;
        }

        if ($idsonly) {
            $idslist = array();
            foreach ($this->participants[$key] as $id => $user) {
                $idslist[$id] = new stdClass();
                $idslist[$id]->id = $id;
            }
            return $idslist;
        }
        return $this->participants[$key];
    }

    /**
     * Get the list of users enrolled in the current course with the specified groups.
     *
     * @param array $groupids The group identifiers that the query is for.
     * @return int The number of users enrolled in the course with the specified groups.
     */
    public function count_participants_by_groups(array $groupids): int {
        if (empty($groupids)) {
            return $this->count_participants(0);
        }

        return count(get_enrolled_users(
            context: $this->context,
            withcapability: 'mod/assign:submit',
            groupids: $groupids,
            onlyactive: $this->show_only_active_users(),
        ));
    }

    /**
     * Load a user if they are enrolled in the current course. Populated with submission
     * status for this assignment.
     *
     * @param int $userid
     * @return null|stdClass user record
     */
    public function get_participant($userid) {
        global $DB, $USER;

        if ($userid == $USER->id) {
            $participant = clone ($USER);
        } else {
            $participant = $DB->get_record('user', array('id' => $userid));
        }
        if (!$participant) {
            return null;
        }

        if (!is_enrolled($this->context, $participant, '', $this->show_only_active_users())) {
            return null;
        }

        $result = $this->get_submission_info_for_participants(array($participant->id => $participant));

        $submissioninfo = $result[$participant->id];
        if (!$submissioninfo->submitted && !has_capability('mod/assign:submit', $this->context, $userid)) {
            return null;
        }

        return $submissioninfo;
    }

    /**
     * Load a count of valid teams for this assignment.
     *
     * @param int $activitygroup Activity active group
     * @return int number of valid teams
     */
    public function count_teams($activitygroup = 0) {

        $count = 0;

        $participants = $this->list_participants($activitygroup, true);

        // If a team submission grouping id is provided all good as all returned groups
        // are the submission teams, but if no team submission grouping was specified
        // $groups will contain all participants groups.
        if ($this->get_instance()->teamsubmissiongroupingid) {

            // We restrict the users to the selected group ones.
            $groups = groups_get_all_groups($this->get_course()->id,
                                            array_keys($participants),
                                            $this->get_instance()->teamsubmissiongroupingid,
                                            'DISTINCT g.id, g.name');

            $count = count($groups);

            // When a specific group is selected we don't count the default group users.
            if ($activitygroup == 0) {
                if (empty($this->get_instance()->preventsubmissionnotingroup)) {
                    // See if there are any users in the default group.
                    $defaultusers = $this->get_submission_group_members(0, true);
                    if (count($defaultusers) > 0) {
                        $count += 1;
                    }
                }
            } else if ($activitygroup != 0 && empty($groups)) {
                // Set count to 1 if $groups returns empty.
                // It means the group is not part of $this->get_instance()->teamsubmissiongroupingid.
                $count = 1;
            }
        } else {
            // It is faster to loop around participants if no grouping was specified.
            $groups = array();
            foreach ($participants as $participant) {
                if ($group = $this->get_submission_group($participant->id)) {
                    $groups[$group->id] = true;
                } else if (empty($this->get_instance()->preventsubmissionnotingroup)) {
                    $groups[0] = true;
                }
            }

            $count = count($groups);
        }

        return $count;
    }

    /**
     * Load a count of active users enrolled in the current course with the specified permission and group.
     * 0 for no group.
     *
     * @param int $currentgroup
     * @return int number of matching users
     */
    public function count_participants($currentgroup) {
        return count($this->list_participants($currentgroup, true));
    }

    /**
     * Load a count of active users submissions in the current module that require grading, filtering by current group.
     * When no current group is specified, all submissions are counted.
     * Require grading means that the submission modification time is more recent than the
     * grading modification time and the status is SUBMITTED.
     * For assignments using team submission, this will always return 0.
     * Use count_submissions_need_grading_with_groups if you need to count team submissions.
     *
     * @param mixed $currentgroup int|null the group for counting (if null the function will determine it)
     * @return int number of matching submissions
     */
    public function count_submissions_need_grading($currentgroup = null) {
        global $DB;

        if ($this->get_instance()->teamsubmission) {
            // This does not make sense for group assignment because the submission is shared.
            // The behaviour of this method hasn't been changed but from Moodle 5.1, count_submissions_need_grading_with_groups
            // also counts group submissions.
            return 0;
        }

        if ($currentgroup === null) {
            $currentgroup = groups_get_activity_group($this->get_course_module(), true);
        }

        return $this->count_submissions_need_grading_with_groups($currentgroup ? [$currentgroup] : []);
    }

    /**
     * Count submissions in the current module that require grading, filtering by groups.
     *
     * Require grading means that the submission modification time is more recent than the
     * grading modification time and the status is SUBMITTED.
     *
     * @param array $groupids The group identifiers that the query is for.
     * @return int number of matching submissions
     */
    public function count_submissions_need_grading_with_groups(array $groupids = []): int {
        global $DB;

        $params = [
            'assignid' => $this->get_instance()->id,
            'submitted' => ASSIGN_SUBMISSION_STATUS_SUBMITTED,
        ];
        [$esql, $eparams] = get_enrolled_sql($this->get_context(), '', $groupids, true);
        $params += $eparams;
        $sqlscalegrade = $this->get_instance()->grade < 0 ? ' OR g.grade = ' . ASSIGN_GRADE_NOT_SET : '';
        $sql = '     FROM {assign_submission} s
                LEFT JOIN {assign_grades} g ON
                          s.assignment = g.assignment AND
                          s.userid = g.userid AND
                          g.attemptnumber = s.attemptnumber
                     JOIN (' . $esql . ') e ON e.id = s.userid
                    WHERE s.assignment = :assignid AND
                          s.status = :submitted AND
                          s.latest = 1 AND
                          s.timemodified IS NOT NULL AND
                          (s.timemodified >= g.timemodified OR g.timemodified IS NULL OR g.grade IS NULL ' . $sqlscalegrade . ')';

        if ($this->get_instance()->teamsubmission) {
            // For team submissions, only count the teams (instead of the participants).
            // First get the users that haven't been graded yet.
            $sql = 'SELECT s.userid ' . $sql;
            $notgraded = $DB->get_records_sql($sql, $params);

            if (empty($notgraded)) {
                return 0;
            }

            // Then get the groups that these users belong to.
            [$usql, $uparams] = $DB->get_in_or_equal(array_keys($notgraded), SQL_PARAMS_NAMED);
            $params = [
                'courseid' => $this->get_course()->id,
            ];
            $params += $uparams;
            $sql = 'SELECT COUNT(DISTINCT s1.groupid)
                      FROM {assign_submission} s1
                      JOIN (
                           SELECT DISTINCT gm.groupid
                             FROM {groups_members} gm
                             JOIN {groups} g ON g.id = gm.groupid AND g.courseid = :courseid
                            WHERE gm.userid ' . $usql . '
                           ) gr ON s1.groupid = gr.groupid
                     WHERE s1.userid = 0';
        } else {
            // For individual submissions, count the users that haven't been graded yet.
            $sql = 'SELECT COUNT(s.userid) ' . $sql;
        }

        return $DB->count_records_sql($sql, $params);
    }

    /**
     * Load a count of grades.
     *
     * @return int number of grades
     */
    public function count_grades() {
        global $DB;

        if (!$this->has_instance()) {
            return 0;
        }

        $currentgroup = groups_get_activity_group($this->get_course_module(), true);
        list($esql, $params) = get_enrolled_sql($this->get_context(), 'mod/assign:submit', $currentgroup, true);

        $params['assignid'] = $this->get_instance()->id;

        $sql = 'SELECT COUNT(g.userid)
                   FROM {assign_grades} g
                   JOIN(' . $esql . ') e ON e.id = g.userid
                   WHERE g.assignment = :assignid';

        return $DB->count_records_sql($sql, $params);
    }

    /**
     * Load a count of submissions.
     *
     * @param bool $includenew When true, also counts the submissions with status 'new'.
     * @return int number of submissions
     */
    public function count_submissions($includenew = false) {
        global $DB;

        if (!$this->has_instance()) {
            return 0;
        }

        $params = array();
        $sqlnew = '';

        if (!$includenew) {
            $sqlnew = ' AND s.status <> :status ';
            $params['status'] = ASSIGN_SUBMISSION_STATUS_NEW;
        }

        if ($this->get_instance()->teamsubmission) {
            // We cannot join on the enrolment tables for group submissions (no userid).
            $sql = 'SELECT COUNT(DISTINCT s.groupid)
                        FROM {assign_submission} s
                        WHERE
                            s.assignment = :assignid AND
                            s.timemodified IS NOT NULL AND
                            s.userid = :groupuserid' .
                            $sqlnew;

            $params['assignid'] = $this->get_instance()->id;
            $params['groupuserid'] = 0;
        } else {
            $currentgroup = groups_get_activity_group($this->get_course_module(), true);
            list($esql, $enrolparams) = get_enrolled_sql($this->get_context(), 'mod/assign:submit', $currentgroup, true);

            $params = array_merge($params, $enrolparams);
            $params['assignid'] = $this->get_instance()->id;

            $sql = 'SELECT COUNT(DISTINCT s.userid)
                       FROM {assign_submission} s
                       JOIN(' . $esql . ') e ON e.id = s.userid
                       WHERE
                            s.assignment = :assignid AND
                            s.timemodified IS NOT NULL ' .
                            $sqlnew;

        }

        return $DB->count_records_sql($sql, $params);
    }

    /**
     * Load a count of submissions with a specified status.
     *
     * @param string $status The submission status - should match one of the constants
     * @param mixed $currentgroup int|null the group for counting (if null the function will determine it)
     * @return int number of matching submissions
     */
    public function count_submissions_with_status($status, $currentgroup = null) {
        global $DB;

        if ($currentgroup === null) {
            $currentgroup = groups_get_activity_group($this->get_course_module(), true);
        }

        $groups = [];
        if ($this->get_instance()->teamsubmission) {
            if ($currentgroup != 0) {
                // If there is an active group we should only display the current group users groups.
                $participants = $this->list_participants($currentgroup, true);
                $groups = groups_get_all_groups(
                    $this->get_course()->id,
                    array_keys($participants),
                    $this->get_instance()->teamsubmissiongroupingid,
                    'DISTINCT g.id, g.name',
                );
                if (empty($groups)) {
                    // If $groups is empty it means it is not part of $this->get_instance()->teamsubmissiongroupingid.
                    // All submissions from students that do not belong to any of teamsubmissiongroupingid groups
                    // count towards groupid = 0. Setting to true as only '0' key matters.
                    $groups = [true];
                }
            }
        } else if ($currentgroup) {
            $groups = [$currentgroup => true];
        }

        return $this->count_submissions_with_status_and_groups($status, array_keys($groups));
    }

    /**
     * Load a count of submissions with a specified status, filtered by groups.
     *
     * @param string $status The submission status - should match one of the constants.
     * @param array $groupids The group identifiers for counting. Empty array means all groups.
     * @return int Number of matching submissions.
     */
    public function count_submissions_with_status_and_groups(string $status, array $groupids = []): int {
        global $DB;

        $tableprefix = ($this->get_instance()->teamsubmission || empty($groupids)) ? '' : 's.';
        $select = $tableprefix . 'assignment = :assignid AND
                  ' . $tableprefix . 'status = :submissionstatus AND
                  latest = 1 AND
                  timemodified IS NOT NULL';
        $params = [
            'assignid' => $this->get_instance()->id,
            'submissionstatus' => $status,
        ];

        if ($this->get_instance()->teamsubmission) {
            // Team submission will filter by groupid.
            $select .= " AND userid = 0 ";
            if (!empty($groupids)) {
                // If there are groups, we need to filter by them.
                [$gsql, $gparams] = $DB->get_in_or_equal($groupids, SQL_PARAMS_NAMED);
                $select .= " AND (groupid $gsql)";
                $params = array_merge($params, $gparams);
            }

            return $DB->count_records_select('assign_submission', $select, $params, 'COUNT(userid)');
        } else {
            // Individual submission: only count submissions from users currently enrolled in the course.
            // When $groupids is non-empty, it also filters by group membership.
            [$esql, $eparams] = get_enrolled_sql($this->get_context(), '', $groupids, false);
            $params += $eparams;
            $sql = "SELECT COUNT(DISTINCT s.userid)
                      FROM {assign_submission} s
                      JOIN ($esql) e ON e.id = s.userid
                     WHERE s.assignment = :assignid
                       AND s.status = :submissionstatus
                       AND s.latest = 1
                       AND s.timemodified IS NOT NULL";

            return $DB->count_records_sql($sql, $params);
        }
    }

    /**
     * Utility function to get the userid for every row in the grading table
     * so the order can be frozen while we iterate it.
     *
     * @param boolean $cached If true, the cached list from the session could be returned.
     * @param string $useridlistid String value used for caching the participant list.
     * @return array An array of userids
     */
    protected function get_grading_userid_list($cached = false, $useridlistid = '') {
        global $SESSION;

        if ($cached) {
            if (empty($useridlistid)) {
                $useridlistid = $this->get_useridlist_key_id();
            }
            $useridlistkey = $this->get_useridlist_key($useridlistid);
            if (empty($SESSION->mod_assign_useridlist[$useridlistkey])) {
                $SESSION->mod_assign_useridlist[$useridlistkey] = $this->get_grading_userid_list(false, '');
            }
            return $SESSION->mod_assign_useridlist[$useridlistkey];
        }
        $filter = get_user_preferences('assign_filter', '');
        $table = new assign_grading_table($this, 0, $filter, 0, false);

        $useridlist = $table->get_column_data('userid');

        return $useridlist;
    }

    /**
     * Is user id filtered by user filters and table preferences.
     *
     * @param int $userid User id that needs to be checked.
     * @return bool
     */
    public function is_userid_filtered($userid) {
        $users = $this->get_grading_userid_list();
        return in_array($userid, $users);
    }

    /**
     * Finds all assignment notifications that have yet to be mailed out, and mails them.
     *
     * Cron function to be run periodically according to the moodle cron.
     *
     * @return bool
     */
    public static function cron() {
        global $DB;

        // Only ever send a max of one days worth of updates.
        $timenow = \core\di::get(\core\clock::class)->time();
        $yesterday = $timenow - (24 * 3600);
        $task = \core\task\manager::get_scheduled_task(mod_assign\task\cron_task::class);
        $lastruntime = $task->get_last_run_time();

        // Collect all submissions that require mailing.
        // Submissions are included if all are true:
        //   - The assignment is visible in the gradebook.
        //   - No previous notification has been sent.
        //   - The grader was a real user, not an automated process.
        //   - The grade was updated in the past 24 hours.
        //   - If marking workflow is enabled, the workflow state is at 'released'.
        $sql = "SELECT g.id as gradeid, a.course, a.name, a.blindmarking, a.revealidentities, a.hidegrader,
                       g.*, g.timemodified as lastmodified, cm.id as cmid, um.id as recordid
                 FROM {assign} a
                 JOIN {assign_grades} g ON g.assignment = a.id
            LEFT JOIN {assign_user_flags} uf ON uf.assignment = a.id AND uf.userid = g.userid
                 JOIN {course_modules} cm ON cm.course = a.course AND cm.instance = a.id
                 JOIN {modules} md ON md.id = cm.module AND md.name = 'assign'
                 JOIN {grade_items} gri ON gri.iteminstance = a.id AND gri.courseid = a.course AND gri.itemmodule = md.name
            LEFT JOIN {assign_user_mapping} um ON g.id = um.userid AND um.assignment = a.id
                 WHERE (a.markingworkflow = 0 OR (a.markingworkflow = 1 AND uf.workflowstate = :wfreleased)) AND
                       g.grader > 0 AND uf.mailed = 0 AND gri.hidden = 0 AND
                       g.timemodified >= :yesterday AND g.timemodified <= :today
              ORDER BY a.course, cm.id";

        $params = array(
            'yesterday' => $yesterday,
            'today' => $timenow,
            'wfreleased' => ASSIGN_MARKING_WORKFLOW_STATE_RELEASED,
        );
        $submissions = $DB->get_records_sql($sql, $params);

        if (!empty($submissions)) {

            mtrace('Processing ' . count($submissions) . ' assignment submissions ...');

            // Preload courses we are going to need those.
            $courseids = array();
            foreach ($submissions as $submission) {
                $courseids[] = $submission->course;
            }

            // Filter out duplicates.
            $courseids = array_unique($courseids);
            $ctxselect = context_helper::get_preload_record_columns_sql('ctx');
            list($courseidsql, $params) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED);
            $sql = 'SELECT c.*, ' . $ctxselect .
                      ' FROM {course} c
                 LEFT JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = :contextlevel
                     WHERE c.id ' . $courseidsql;

            $params['contextlevel'] = CONTEXT_COURSE;
            $courses = $DB->get_records_sql($sql, $params);

            // Clean up... this could go on for a while.
            unset($courseids);
            unset($ctxselect);
            unset($courseidsql);
            unset($params);

            // Message students about new feedback.
            foreach ($submissions as $submission) {

                mtrace("Processing assignment submission $submission->id ...");

                // Do not cache user lookups - could be too many.
                if (!$user = $DB->get_record('user', array('id'=>$submission->userid))) {
                    mtrace('Could not find user ' . $submission->userid);
                    continue;
                }

                // Use a cache to prevent the same DB queries happening over and over.
                if (!array_key_exists($submission->course, $courses)) {
                    mtrace('Could not find course ' . $submission->course);
                    continue;
                }
                $course = $courses[$submission->course];
                if (isset($course->ctxid)) {
                    // Context has not yet been preloaded. Do so now.
                    context_helper::preload_from_record($course);
                }

                // Override the language and timezone of the "current" user, so that
                // mail is customised for the receiver.
                \core\cron::setup_user($user, $course);

                // Context lookups are already cached.
                $coursecontext = context_course::instance($course->id);
                if (!is_enrolled($coursecontext, $user->id)) {
                    $courseshortname = format_string($course->shortname,
                                                     true,
                                                     array('context' => $coursecontext));
                    mtrace(fullname($user) . ' not an active participant in ' . $courseshortname);
                    continue;
                }

                if (!$grader = $DB->get_record('user', array('id'=>$submission->grader))) {
                    mtrace('Could not find grader ' . $submission->grader);
                    continue;
                }

                $modinfo = get_fast_modinfo($course, $user->id);
                $cm = $modinfo->get_cm($submission->cmid);
                // Context lookups are already cached.
                $contextmodule = context_module::instance($cm->id);

                if (!$cm->uservisible) {
                    // Hold mail notification for assignments the user cannot access until later.
                    continue;
                }

                // Notify the student. Default to the non-anon version.
                $messagetype = 'feedbackavailable';
                // Message type needs 'anon' if "hidden grading" is enabled and the student
                // doesn't have permission to see the grader.
                if ($submission->hidegrader && !has_capability('mod/assign:showhiddengrader', $contextmodule, $user)) {
                    $messagetype = 'feedbackavailableanon';
                    // There's no point in having an "anonymous grader" if the notification email
                    // comes from them. Send the email from the noreply user instead.
                    $grader = core_user::get_noreply_user();
                }

                $eventtype = 'assign_notification';
                $updatetime = $submission->lastmodified;
                $modulename = get_string('modulename', 'assign');

                $uniqueid = 0;
                if ($submission->blindmarking && !$submission->revealidentities) {
                    if (empty($submission->recordid)) {
                        $uniqueid = self::get_uniqueid_for_user_static($submission->assignment, $grader->id);
                    } else {
                        $uniqueid = $submission->recordid;
                    }
                }
                $showusers = $submission->blindmarking && !$submission->revealidentities;
                self::send_assignment_notification($grader,
                                                   $user,
                                                   $messagetype,
                                                   $eventtype,
                                                   $updatetime,
                                                   $cm,
                                                   $contextmodule,
                                                   $course,
                                                   $modulename,
                                                   $submission->name,
                                                   $showusers,
                                                   $uniqueid);

                $flags = $DB->get_record('assign_user_flags', array('userid'=>$user->id, 'assignment'=>$submission->assignment));
                if ($flags) {
                    $flags->mailed = 1;
                    $DB->update_record('assign_user_flags', $flags);
                } else {
                    $flags = new stdClass();
                    $flags->userid = $user->id;
                    $flags->assignment = $submission->assignment;
                    $flags->mailed = 1;
                    $DB->insert_record('assign_user_flags', $flags);
                }

                mtrace('Done');
            }
            mtrace('Done processing ' . count($submissions) . ' assignment submissions');

            \core\cron::setup_user();

            // Free up memory just to be sure.
            unset($courses);
        }

        // Update calendar events to provide a description.
        $sql = 'SELECT id
                    FROM {assign}
                    WHERE
                        allowsubmissionsfromdate >= :lastruntime AND
                        allowsubmissionsfromdate <= :timenow AND
                        alwaysshowdescription = 0';
        $params = array('lastruntime' => $lastruntime, 'timenow' => $timenow);
        $newlyavailable = $DB->get_records_sql($sql, $params);
        foreach ($newlyavailable as $record) {
            $cm = get_coursemodule_from_instance('assign', $record->id, 0, false, MUST_EXIST);
            $context = context_module::instance($cm->id);

            $assignment = new assign($context, null, null);
            $assignment->update_calendar($cm->id);
        }

        return true;
    }

    /**
     * Mark in the database that this grade record should have an update notification sent by cron.
     *
     * @param stdClass $grade a grade record keyed on id
     * @param bool $mailedoverride when true, flag notification to be sent again.
     * @return bool true for success
     */
    public function notify_grade_modified($grade, $mailedoverride = false) {
        global $DB;

        $flags = $this->get_user_flags($grade->userid, true);
        if ($flags->mailed != 1 || $mailedoverride) {
            $flags->mailed = 0;
        }

        return $this->update_user_flags($flags);
    }

    /**
     * Update user flags for this user in this assignment.
     *
     * @param stdClass $flags a flags record keyed on id
     * @return bool true for success
     */
    public function update_user_flags($flags) {
        global $DB;
        if ($flags->userid <= 0 || $flags->assignment <= 0 || $flags->id <= 0) {
            return false;
        }

        $result = $DB->update_record('assign_user_flags', $flags);
        return $result;
    }

    /**
     * Update a grade in the grade table for the assignment and in the gradebook.
     *
     * @param stdClass $grade a grade record keyed on id
     * @param bool $reopenattempt If the attempt reopen method is manual, allow another attempt at this assignment.
     * @return bool true for success
     */
    public function update_grade($grade, $reopenattempt = false) {
        global $DB;

        $grade->timemodified = \core\di::get(\core\clock::class)->time();

        if ($grade->grade && $grade->grade != -1) {
            if ($this->get_instance()->grade > 0) {
                if (!is_numeric($grade->grade)) {
                    return false;
                } else if ($grade->grade > $this->get_instance()->grade) {
                    return false;
                } else if ($grade->grade < 0) {
                    return false;
                }
            } else {
                // This is a scale.
                if ($scale = $DB->get_record('scale', array('id' => -($this->get_instance()->grade)))) {
                    $scaleoptions = make_menu_from_list($scale->scale);
                    if (!array_key_exists((int) $grade->grade, $scaleoptions)) {
                        return false;
                    }
                }
            }
        }

        if (empty($grade->attemptnumber)) {
            // Set it to the default.
            $grade->attemptnumber = 0;
        }
        $DB->update_record('assign_grades', $grade);

        $submission = null;
        if ($this->get_instance()->teamsubmission) {
            if (isset($this->mostrecentteamsubmission)) {
                $submission = $this->mostrecentteamsubmission;
            } else {
                $submission = $this->get_group_submission($grade->userid, 0, false);
            }
        } else {
            $submission = $this->get_user_submission($grade->userid, false);
        }

        // Only push to gradebook if the update is for the most recent attempt.
        if ($submission && $submission->attemptnumber != $grade->attemptnumber) {
            return true;
        }

        if ($this->gradebook_item_update(null, $grade)) {
            \mod_assign\event\submission_graded::create_from_grade($this, $grade)->trigger();
        }

        // If the conditions are met, allow another attempt.
        if ($submission) {
            $isreopened = $this->reopen_submission_if_required($grade->userid,
                    $submission,
                    $reopenattempt);
            if ($isreopened) {
                $completion = new completion_info($this->get_course());
                if ($completion->is_enabled($this->get_course_module()) &&
                    $this->get_instance()->completionsubmit) {
                    $completion->update_state($this->get_course_module(), COMPLETION_INCOMPLETE, $grade->userid);
                }
            }
        }

        return true;
    }

    /**
     * Validate that the given mark is valid for the point grading of the assignment.
     * This basically checks that the mark given is not greater than the max grade, or less than zero.
     *
     * @param float $mark The mark to validate.
     * @param int $maxgradevalue The assignment's max grade value to compare against.
     * @return bool
     */
    protected function validate_point_mark(float $mark, int $maxgradevalue): bool {
        if ($mark > $maxgradevalue) {
            return false;
        } else if ($mark < 0) {
            return false;
        }
        return true;
    }

    /**
     * Validate that a given mark is valid for the assignment's grading scale.
     *
     * @param float $mark The mark to validate.
     * @param stdClass $scale The scale object used by the assignment.
     * @return bool
     */
    protected function validate_scale_mark(float $mark, stdClass $scale): bool {
        $scaleoptions = make_menu_from_list($scale->scale);
        if (!array_key_exists((int) $mark, $scaleoptions)) {
            return false;
        }
        return true;
    }

    /**
     * Validate that a mark workflow state is valid for the provided mark value.
     *
     * @param string|null $workflowstate The marking workflow state to validate.
     * @param float|null $mark Mark value.
     * @return bool
     */
    protected static function validate_mark_workflow_state(?string $workflowstate, ?float $mark) {
        $validstates = [
            ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED,
            ASSIGN_MARKING_WORKFLOW_STATE_INMARKING,
            ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW,
        ];
        if (!empty($workflowstate) && !in_array($workflowstate, $validstates)) {
            return false;
        }

        // Workflow can only be set to marking completed when there is a valid mark.
        if ($workflowstate === ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW) {
            if (!isset($mark) || $mark == -1) {
                return false;
            }
        }
        return true;
    }

    /**
     * Add or update an assign_mark record.
     *
     * @param stdClass $grade a grade record.
     * @param mixed $mark The mark awarded by this marker, for example, 55.2.
     * @param string|null $workflowstate The workflow state.
     * @return bool
     */
    public function update_mark(stdClass $grade, mixed $mark, ?string $workflowstate = null): bool {
        global $DB;

        if ($this->grading_disabled($grade->userid) || $this->grading_locked($grade->userid)) {
            return false;
        }

        $updateworkflowstate = isset($workflowstate);
        if ($workflowstate === '') {
            $workflowstate = null;
        }

        if ($mark === '') {
            $mark = null;
        }

        // Validate the mark, using the same logic as from update_grade().
        $gradevalue = $this->get_instance()->grade;

        // This uses a negative value here because when an assignment uses a grading scale instead of a point max
        // it stores this as the negative version of the scale's ID, in the assignment's `grade` column.
        // So, for example, if the assignment is using grading scale of ID 3, the assignment's `grade` column
        // would be -3. So to look up the scale here, we reverse it again to the positive.
        $scale = $DB->get_record('scale', ['id' => -$gradevalue]);
        if ($mark) {
            if ($gradevalue > 0 && !$this->validate_point_mark($mark, $gradevalue)) {
                return false;
            } else if ($scale && !$this->validate_scale_mark($mark, $scale)) {
                return false;
            }
        }

        $clearstale = $this->should_clear_stale_agreed_grade($grade);

        // Workflow can only be set to marking completed when there is a valid mark.
        if ($updateworkflowstate && !$this->validate_mark_workflow_state($workflowstate, $mark)) {
            $workflowstate = ASSIGN_MARKING_WORKFLOW_STATE_INMARKING;
        }

        if ($record = $this->get_mark($grade->id, $grade->grader)) {
            $markmodified = ($record->mark != $mark);
            $workflowstatemodified = $updateworkflowstate && $workflowstate != $record->workflowstate;
            if (!$workflowstatemodified && !$this->validate_mark_workflow_state($record->workflowstate, $mark)) {
                $workflowstate = ASSIGN_MARKING_WORKFLOW_STATE_INMARKING;
                $workflowstatemodified = true;
            }
            $record->mark = $mark;
            if ($workflowstatemodified) {
                $record->workflowstate = $workflowstate;
            }
            $record->timemodified = time();
            $DB->update_record('assign_mark', $record);
        } else {
            $markmodified = isset($mark) && $mark >= 0;
            $workflowstatemodified = $updateworkflowstate && !empty($workflowstate);
            $record = new stdClass();
            $record->assignment = $grade->assignment;
            $record->gradeid = $grade->id;
            $record->timecreated = $record->timemodified = time();
            $record->marker = $grade->grader;
            $record->mark = $mark;
            $record->workflowstate = $workflowstate;
            $record->id = $DB->insert_record('assign_mark', $record);
        }

        if ($markmodified || $workflowstatemodified) {
            \mod_assign\event\submission_marked::create_from_mark($this, $grade, $record)->trigger();
        }

        if ($workflowstatemodified) {
            $flags = $this->get_user_flags($grade->userid, true);
            $this->calculate_and_save_overall_workflow_state($grade, $flags, $flags->workflowstate);
        }

        if (!$markmodified && !$workflowstatemodified) {
            return false;
        }

        if (!$this->calculate_and_save_agreed_grade($grade, $clearstale)) {
            // Update grade timemodified as it's used to prevent stale form submissions.
            $timemodified = \core\di::get(\core\clock::class)->time();
            return $DB->set_field('assign_grades', 'timemodified', $timemodified, ['id' => $grade->id]);
        }
        return true;
    }

    /**
     * Calculate and update the agreed grade from marks.
     *
     * @param stdClass $grade Grade object used by the assignment.
     * @param bool $clearstale Whether to clear stale grades that cannot be determined.
     * @return bool true if agreed grade has been updated
     */
    public function calculate_and_save_agreed_grade(stdClass $grade, bool $clearstale): bool {
        if (!$this->is_using_multiple_marking()) {
            return false;
        }

        // Marker allocation per attempt isn't stored, so we can only calculate the latest attempt.
        $latest = $this->get_user_grade($grade->userid, false);
        if ($grade->attemptnumber != $latest->attemptnumber) {
            return false;
        }

        // Check if the conditions to determine an agreed grade are met.
        if (!$this->can_determine_agreed_grade($grade->id, $grade->userid)) {
            // Clear stale agreed grade calculations.
            if ($clearstale && isset($grade->grade) && $grade->grade != -1) {
                return $this->clear_agreed_grade($grade);
            }
            return false;
        }

        // Resolve current advanced grading instances.
        $this->resolve_advanced_grading_instances($grade);

        // Calculate the agreed grade based on the marks.
        // Placeholder until multi marking methods have their own class.
        $marks = $this->get_marks($grade->id, $grade->userid);
        switch ($this->get_instance()->multimarkmethod) {
            case 'maximum':
                return $this->calculate_and_update_grade_from_maximum_mark($grade, $marks);
            case 'average':
                return $this->calculate_and_update_grade_from_average_mark($grade, $marks);
        }

        // The manual method requires a manual intervention to set the grade, so nothing to do here.

        return false;
    }

    /**
     * Whether the conditions for determining an agreed grade from current marks are met.
     * Placeholder function until multi marking methods have their own class.
     *
     * @param int $gradeid
     * @param int $studentid
     * @return bool Whether a grade can be determined from the provided marks.
     */
    public function can_determine_agreed_grade(int $gradeid, int $studentid): bool {
        // We can only determine grades when all expected markers have finished marking.
        return $this->all_markers_marked($gradeid, $studentid);
    }

    /**
     * Determines whether stale agreed grades should be cleared.
     * Called before applying updates so it can evaluate the previous determine state.
     *
     * @param stdClass $grade Grade object for the student.
     * @return bool
     */
    protected function should_clear_stale_agreed_grade(stdClass $grade): bool {
        // Automatic clearing should only be applied to calculation methods.
        if ($this->get_instance()->multimarkmethod === ASSIGN_MULTIMARKING_METHOD_MANUAL) {
            return false;
        }

        // We don't want to clear manual or legacy agreed grades that don't meet current requirements.
        return $this->can_determine_agreed_grade($grade->id, $grade->userid);
    }

    /**
     * Returns whether all markers have marked.
     *
     * @param int $gradeid
     * @param int $studentid
     * @return bool Whether all markers have marked.
     */
    public function all_markers_marked(int $gradeid, int $studentid): bool {
        $markrecords = $this->get_mark_records($gradeid, $studentid);
        $markrecords = array_filter($markrecords, fn($mark) => $this->mark_is_marked($mark));
        return count($markrecords) >= $this->expected_marker_count($studentid);
    }

    /**
     * Updates agreed grade to the calculated value.
     *
     * @param stdClass $grade Grade object used by the assignment.
     * @param float|null $calculated Calculated grade value.
     * @param array $markers User IDs of markers considered for the agreed grade.
     * @param string $method Method used to calculate the agreed grade. Defaults to multimarkmethod.
     * @return bool true if agreed grade was updated.
     */
    protected function update_agreed_grade(stdClass $grade, ?float $calculated, array $markers, string $method = ''): bool {
        if (empty($method)) {
            $method = $this->get_instance()->multimarkmethod;
        }

        $grade->grade = $calculated;
        $grade->grader = -1;
        if ($updated = $this->update_grade($grade)) {
            \mod_assign\event\agreed_grade_calculated::create_from_grade($this, $grade, $method, $markers)->trigger();
        }

        return $updated;
    }

    /**
     * Clears agreed grade.
     *
     * @param stdClass $grade Grade object used by the assignment.
     * @return bool
     */
    protected function clear_agreed_grade(stdClass $grade): bool {
        $grade->grade = -1;
        $grade->grader = -1;
        return $this->update_grade($grade);
    }

    /**
     * Calculate and update the assignment grade to be the average of the marks received, taking into account rounding.
     *
     * @param stdClass $grade Grade object used by the assignment.
     * @param array $marks Array of marker marks to average, keyed by marker ID.
     * @return bool
     */
    protected function calculate_and_update_grade_from_average_mark(stdClass $grade, array $marks): bool {
        $value = array_sum($marks) / count($marks);
        // Do we need to round?
        if (is_float($value)) {
            if ($this->get_instance()->multimarkrounding == ASSIGN_MULTIMARKING_AVERAGE_ROUND_UP) {
                $value = ceil($value);
            } else if ($this->get_instance()->multimarkrounding == ASSIGN_MULTIMARKING_AVERAGE_ROUND_DOWN) {
                $value = floor($value);
            } else if ($this->get_instance()->multimarkrounding == ASSIGN_MULTIMARKING_AVERAGE_ROUND_NATURAL) {
                $value = round($value);
            }
            // If rounding is not one of those options - default to no rounding. So $value unchanged.
        }
        return $this->update_agreed_grade($grade, $value, array_keys($marks));
    }

    /**
     * Calculate and update the assignment grade to be the maximum mark received.
     *
     * @param stdClass $grade Grade object used by the assignment.
     * @param array $marks Array of marker marks, keyed by marker ID.
     * @return bool
     */
    protected function calculate_and_update_grade_from_maximum_mark(stdClass $grade, array $marks): bool {
        $value = grade_floatval(max($marks));
        return $this->update_agreed_grade($grade, $value, array_keys($marks));
    }

    /**
     * View the grant extension date page.
     *
     * Uses url parameters 'userid'
     * or from parameter 'selectedusers'
     *
     * @param moodleform $mform - Used for validation of the submitted data
     * @return string
     */
    protected function view_grant_extension($mform) {
        global $CFG;
        require_once($CFG->dirroot . '/mod/assign/extensionform.php');

        $o = '';

        $data = new stdClass();
        $data->id = $this->get_course_module()->id;

        $formparams = array(
            'instance' => $this->get_instance(),
            'assign' => $this
        );

        $users = optional_param('userid', 0, PARAM_INT);
        if (!$users) {
            if ($this->is_blind_marking()) {
                $blindid = optional_param('blindid', 0, PARAM_INT);
                $users = $this->get_user_id_for_uniqueid($blindid);
            }
            // We need users, if not found by blindid.
            if (!$users) {
                $users = required_param('selectedusers', PARAM_SEQUENCE);
            }
        }
        $userlist = explode(',', $users);

        $keys = array('duedate', 'cutoffdate', 'allowsubmissionsfromdate');
        $maxoverride = array('allowsubmissionsfromdate' => 0, 'duedate' => 0, 'cutoffdate' => 0);
        foreach ($userlist as $userid) {
            // To validate extension date with users overrides.
            $override = $this->override_exists($userid);
            foreach ($keys as $key) {
                if ($override->{$key}) {
                    if ($maxoverride[$key] < $override->{$key}) {
                        $maxoverride[$key] = $override->{$key};
                    }
                } else if ($maxoverride[$key] < $this->get_instance()->{$key}) {
                    $maxoverride[$key] = $this->get_instance()->{$key};
                }
            }
        }
        foreach ($keys as $key) {
            if ($maxoverride[$key]) {
                $this->get_instance()->{$key} = $maxoverride[$key];
            }
        }

        $formparams['userlist'] = $userlist;

        $data->selectedusers = $users;
        $data->userid = 0;

        if (empty($mform)) {
            $mform = new mod_assign_extension_form(null, $formparams);
        }
        $mform->set_data($data);
        $header = new assign_header($this->get_instance(),
                                    $this->get_context(),
                                    $this->show_intro(),
                                    $this->get_course_module()->id,
                                    get_string('grantextension', 'assign'));
        $o .= $this->get_renderer()->render($header);
        $o .= $this->get_renderer()->render(new assign_form('extensionform', $mform));
        $o .= $this->view_footer();
        return $o;
    }

    /**
     * Get a list of the users in the same group as this user.
     *
     * @param int $groupid The id of the group whose members we want or 0 for the default group
     * @param bool $onlyids Whether to retrieve only the user id's
     * @param bool $excludesuspended Whether to exclude suspended users
     * @return array The users (possibly id's only)
     */
    public function get_submission_group_members($groupid, $onlyids, $excludesuspended = false) {
        $members = array();
        if ($groupid != 0) {
            $allusers = $this->list_participants($groupid, $onlyids);
            foreach ($allusers as $user) {
                if ($this->get_submission_group($user->id)) {
                    $members[] = $user;
                }
            }
        } else {
            $allusers = $this->list_participants(null, $onlyids);
            foreach ($allusers as $user) {
                if ($this->get_submission_group($user->id) == null) {
                    $members[] = $user;
                }
            }
        }
        // Exclude suspended users, if user can't see them.
        if ($excludesuspended || !has_capability('moodle/course:viewsuspendedusers', $this->context)) {
            foreach ($members as $key => $member) {
                if (!$this->is_active_user($member->id)) {
                    unset($members[$key]);
                }
            }
        }

        return $members;
    }

    /**
     * Get a list of the users in the same group as this user that have not submitted the assignment.
     *
     * @param int $groupid The id of the group whose members we want or 0 for the default group
     * @param bool $onlyids Whether to retrieve only the user id's
     * @return array The users (possibly id's only)
     */
    public function get_submission_group_members_who_have_not_submitted($groupid, $onlyids) {
        $instance = $this->get_instance();
        if (!$instance->teamsubmission || !$instance->requireallteammemberssubmit) {
            return array();
        }
        $members = $this->get_submission_group_members($groupid, $onlyids);

        foreach ($members as $id => $member) {
            $submission = $this->get_user_submission($member->id, false);
            if ($submission && $submission->status == ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
                unset($members[$id]);
            } else {
                if ($this->is_blind_marking()) {
                    $members[$id]->alias = get_string('hiddenuser', 'assign') .
                                           $this->get_uniqueid_for_user($id);
                }
            }
        }
        return $members;
    }

    /**
     * Load the group submission object for a particular user, optionally creating it if required.
     *
     * @param int $userid The id of the user whose submission we want
     * @param int $groupid The id of the group for this user - may be 0 in which
     *                     case it is determined from the userid.
     * @param bool $create If set to true a new submission object will be created in the database
     *                     with the status set to "new".
     * @param int $attemptnumber - -1 means the latest attempt
     * @return stdClass|false The submission
     */
    public function get_group_submission($userid, $groupid, $create, $attemptnumber=-1) {
        global $DB;

        if ($groupid == 0) {
            $group = $this->get_submission_group($userid);
            if ($group) {
                $groupid = $group->id;
            }
        }

        // Now get the group submission.
        $params = array('assignment'=>$this->get_instance()->id, 'groupid'=>$groupid, 'userid'=>0);
        if ($attemptnumber >= 0) {
            $params['attemptnumber'] = $attemptnumber;
        }

        // Only return the row with the highest attemptnumber.
        $submission = null;
        $submissions = $DB->get_records('assign_submission', $params, 'attemptnumber DESC', '*', 0, 1);
        if ($submissions) {
            $submission = reset($submissions);
        }

        if ($submission) {
            if ($create) {
                $action = optional_param('action', '', PARAM_TEXT);
                if ($action == 'editsubmission') {
                    $starttimer = optional_param('begin', 0, PARAM_INT);
                    // Only start the timer if the user has clicked the 'Begin assignment' button.
                    if (empty($submission->timestarted) && $this->get_instance()->timelimit && $starttimer) {
                        $submission->timestarted = \core\di::get(\core\clock::class)->time();
                        $DB->update_record('assign_submission', $submission);
                    }
                }
            }
            return $submission;
        }
        if ($create) {
            $submission = new stdClass();
            $submission->assignment = $this->get_instance()->id;
            $submission->userid = 0;
            $submission->groupid = $groupid;
            $submission->timecreated = \core\di::get(\core\clock::class)->time();
            $submission->timemodified = $submission->timecreated;
            if ($attemptnumber >= 0) {
                $submission->attemptnumber = $attemptnumber;
            } else {
                $submission->attemptnumber = 0;
            }
            // Work out if this is the latest submission.
            $submission->latest = 0;
            $params = array('assignment'=>$this->get_instance()->id, 'groupid'=>$groupid, 'userid'=>0);
            if ($attemptnumber == -1) {
                // This is a new submission so it must be the latest.
                $submission->latest = 1;
            } else {
                // We need to work this out.
                $result = $DB->get_records('assign_submission', $params, 'attemptnumber DESC', 'attemptnumber', 0, 1);
                if ($result) {
                    $latestsubmission = reset($result);
                }
                if (!$latestsubmission || ($attemptnumber == $latestsubmission->attemptnumber)) {
                    $submission->latest = 1;
                }
            }
            $transaction = $DB->start_delegated_transaction();
            if ($submission->latest) {
                // This is the case when we need to set latest to 0 for all the other attempts.
                $DB->set_field('assign_submission', 'latest', 0, $params);
            }
            $submission->status = ASSIGN_SUBMISSION_STATUS_NEW;
            $sid = $DB->insert_record('assign_submission', $submission);
            $transaction->allow_commit();
            return $DB->get_record('assign_submission', array('id' => $sid));
        }
        return false;
    }

    /**
     * View a page rendered by a plugin.
     *
     * Uses url parameters 'pluginaction', 'pluginsubtype', 'plugin', and 'id'.
     *
     * @return string
     */
    protected function view_plugin_page() {
        global $USER;

        $o = '';

        $pluginsubtype = required_param('pluginsubtype', PARAM_ALPHA);
        $plugintype = required_param('plugin', PARAM_PLUGIN);
        $pluginaction = required_param('pluginaction', PARAM_ALPHA);

        $plugin = $this->get_plugin_by_type($pluginsubtype, $plugintype);
        if (!$plugin) {
            throw new \moodle_exception('invalidformdata', '');
            return;
        }

        $o .= $plugin->view_page($pluginaction);

        return $o;
    }


    /**
     * This is used for team assignments to get the group for the specified user.
     * If the user is a member of multiple or no groups this will return false
     *
     * @param int $userid The id of the user whose submission we want
     * @return mixed The group or false
     */
    public function get_submission_group($userid) {

        if (isset($this->usersubmissiongroups[$userid])) {
            return $this->usersubmissiongroups[$userid];
        }

        $groups = $this->get_all_groups($userid);
        if (count($groups) != 1) {
            $return = false;
        } else {
            $return = array_pop($groups);
        }

        // Cache the user submission group.
        $this->usersubmissiongroups[$userid] = $return;

        return $return;
    }

    /**
     * Gets all groups the user is a member of.
     *
     * @param int $userid Teh id of the user who's groups we are checking
     * @return array The group objects
     */
    public function get_all_groups($userid) {
        if (isset($this->usergroups[$userid])) {
            return $this->usergroups[$userid];
        }

        $grouping = $this->get_instance()->teamsubmissiongroupingid;
        $return = groups_get_all_groups($this->get_course()->id, $userid, $grouping, 'g.*', false, true);

        $this->usergroups[$userid] = $return;

        return $return;
    }


    /**
     * Display the submission that is used by a plugin.
     *
     * Uses url parameters 'sid', 'gid' and 'plugin'.
     *
     * @param string $pluginsubtype
     * @return string
     */
    protected function view_plugin_content($pluginsubtype) {
        $o = '';

        $submissionid = optional_param('sid', 0, PARAM_INT);
        $gradeid = optional_param('gid', 0, PARAM_INT);
        $plugintype = required_param('plugin', PARAM_PLUGIN);
        $item = null;
        if ($pluginsubtype == 'assignsubmission') {
            $plugin = $this->get_submission_plugin_by_type($plugintype);
            if ($submissionid <= 0) {
                throw new coding_exception('Submission id should not be 0');
            }
            $item = $this->get_submission($submissionid);

            // Check permissions.
            if (empty($item->userid)) {
                // Group submission.
                $this->require_view_group_submission($item->groupid);
            } else {
                $this->require_view_submission($item->userid);
            }
            $o .= $this->get_renderer()->render(new assign_header($this->get_instance(),
                                                              $this->get_context(),
                                                              $this->show_intro(),
                                                              $this->get_course_module()->id,
                                                              $plugin->get_name()));
            $o .= $this->get_renderer()->render(new assign_submission_plugin_submission($plugin,
                                                              $item,
                                                              assign_submission_plugin_submission::FULL,
                                                              $this->get_course_module()->id,
                                                              $this->get_return_action(),
                                                              $this->get_return_params()));

            // Trigger event for viewing a submission.
            \mod_assign\event\submission_viewed::create_from_submission($this, $item)->trigger();

        } else {
            $plugin = $this->get_feedback_plugin_by_type($plugintype);
            if ($gradeid <= 0) {
                throw new coding_exception('Grade id should not be 0');
            }
            $item = $this->get_grade($gradeid);
            // Check permissions.
            $this->require_view_submission($item->userid);
            $o .= $this->get_renderer()->render(new assign_header($this->get_instance(),
                                                              $this->get_context(),
                                                              $this->show_intro(),
                                                              $this->get_course_module()->id,
                                                              $plugin->get_name()));
            $o .= $this->get_renderer()->render(new assign_feedback_plugin_feedback($plugin,
                                                              $item,
                                                              assign_feedback_plugin_feedback::FULL,
                                                              $this->get_course_module()->id,
                                                              $this->get_return_action(),
                                                              $this->get_return_params()));

            // Trigger event for viewing feedback.
            \mod_assign\event\feedback_viewed::create_from_grade($this, $item)->trigger();
        }

        $o .= $this->view_return_links();

        $o .= $this->view_footer();

        return $o;
    }

    /**
     * Rewrite plugin file urls so they resolve correctly in an exported zip.
     *
     * @param string $text - The replacement text
     * @param stdClass $user - The user record
     * @param assign_plugin $plugin - The assignment plugin
     */
    public function download_rewrite_pluginfile_urls($text, $user, $plugin) {
        // The groupname prefix for the urls doesn't depend on the group mode of the assignment instance.
        // Rather, it should be determined by checking the group submission settings of the instance,
        // which is what download_submission() does when generating the file name prefixes.
        $groupname = '';
        if ($this->get_instance()->teamsubmission) {
            $submissiongroup = $this->get_submission_group($user->id);
            if ($submissiongroup) {
                $groupname = $submissiongroup->name . '-';
            } else {
                $groupname = get_string('defaultteam', 'assign') . '-';
            }
        }

        if ($this->is_blind_marking()) {
            $prefix = $groupname . get_string('participant', 'assign');
            $prefix = str_replace('_', ' ', $prefix);
            $prefix = clean_filename($prefix . '_' . $this->get_uniqueid_for_user($user->id) . '_');
        } else {
            $prefix = $groupname . fullname($user);
            $prefix = str_replace('_', ' ', $prefix);
            $prefix = clean_filename($prefix . '_' . $this->get_uniqueid_for_user($user->id) . '_');
        }

        // Only prefix files if downloadasfolders user preference is NOT set.
        if (!get_user_preferences('assign_downloadasfolders', 1)) {
            $subtype = $plugin->get_subtype();
            $type = $plugin->get_type();
            $prefix = $prefix . $subtype . '_' . $type . '_';
        } else {
            $prefix = "";
        }
        $result = str_replace('@@PLUGINFILE@@/', $prefix, $text);

        return $result;
    }

    /**
     * Render the content in editor that is often used by plugin.
     *
     * @param string $filearea
     * @param int $submissionid
     * @param string $plugintype
     * @param string $editor
     * @param string $component
     * @param bool $shortentext Whether to shorten the text content.
     * @return string
     */
    public function render_editor_content($filearea, $submissionid, $plugintype, $editor, $component, $shortentext = false) {
        global $CFG;

        $result = '';

        $plugin = $this->get_submission_plugin_by_type($plugintype);

        $text = $plugin->get_editor_text($editor, $submissionid);
        if ($shortentext) {
            $text = shorten_text($text, 140);
        }
        $format = $plugin->get_editor_format($editor, $submissionid);

        $finaltext = file_rewrite_pluginfile_urls($text,
                                                  'pluginfile.php',
                                                  $this->get_context()->id,
                                                  $component,
                                                  $filearea,
                                                  $submissionid);
        $params = array('overflowdiv' => true, 'context' => $this->get_context());
        $result .= format_text($finaltext, $format, $params);

        if ($CFG->enableportfolios && has_capability('mod/assign:exportownsubmission', $this->context)) {
            require_once($CFG->libdir . '/portfoliolib.php');

            $button = new portfolio_add_button();
            $portfolioparams = array('cmid' => $this->get_course_module()->id,
                                     'sid' => $submissionid,
                                     'plugin' => $plugintype,
                                     'editor' => $editor,
                                     'area'=>$filearea);
            $button->set_callback_options('assign_portfolio_caller', $portfolioparams, 'mod_assign');
            $fs = get_file_storage();

            if ($files = $fs->get_area_files($this->context->id,
                                             $component,
                                             $filearea,
                                             $submissionid,
                                             'timemodified',
                                             false)) {
                $button->set_formats(PORTFOLIO_FORMAT_RICHHTML);
            } else {
                $button->set_formats(PORTFOLIO_FORMAT_PLAINHTML);
            }
            $result .= $button->to_html(PORTFOLIO_ADD_TEXT_LINK);
        }
        return $result;
    }

    /**
     * Display a continue page after grading.
     *
     * @param string $message - The message to display.
     * @return string
     */
    protected function view_savegrading_result($message) {
        $o = '';
        $o .= $this->get_renderer()->render(new assign_header($this->get_instance(),
                                                      $this->get_context(),
                                                      $this->show_intro(),
                                                      $this->get_course_module()->id,
                                                      get_string('savegradingresult', 'assign')));
        $gradingresult = new assign_gradingmessage(get_string('savegradingresult', 'assign'),
                                                   $message,
                                                   $this->get_course_module()->id);
        $o .= $this->get_renderer()->render($gradingresult);
        $o .= $this->view_footer();
        return $o;
    }
    /**
     * Display a continue page after quickgrading.
     *
     * @param string $message - The message to display.
     * @return string
     */
    protected function view_quickgrading_result($message) {
        $o = '';
        $o .= $this->get_renderer()->render(new assign_header($this->get_instance(),
                                                      $this->get_context(),
                                                      $this->show_intro(),
                                                      $this->get_course_module()->id,
                                                      get_string('quickgradingresult', 'assign')));
        $gradingerror = in_array($message, $this->get_error_messages());
        $lastpage = optional_param('lastpage', null, PARAM_INT);
        $gradingresult = new assign_gradingmessage(get_string('quickgradingresult', 'assign'),
                                                   $message,
                                                   $this->get_course_module()->id,
                                                   $gradingerror,
                                                   $lastpage);
        $o .= $this->get_renderer()->render($gradingresult);
        $o .= $this->view_footer();
        return $o;
    }

    /**
     * Display the page footer.
     *
     * @return string
     */
    protected function view_footer() {
        // When viewing the footer during PHPUNIT tests a set_state error is thrown.
        if (!PHPUNIT_TEST) {
            return $this->get_renderer()->render_footer();
        }

        return '';
    }

    /**
     * Throw an error if the permissions to view this users' group submission are missing.
     *
     * @param int $groupid Group id.
     * @throws required_capability_exception
     */
    public function require_view_group_submission($groupid) {
        if (!$this->can_view_group_submission($groupid)) {
            throw new required_capability_exception($this->context, 'mod/assign:viewgrades', 'nopermission', '');
        }
    }

    /**
     * Throw an error if the permissions to view this users submission are missing.
     *
     * @throws required_capability_exception
     * @return none
     */
    public function require_view_submission($userid) {
        if (!$this->can_view_submission($userid)) {
            throw new required_capability_exception($this->context, 'mod/assign:viewgrades', 'nopermission', '');
        }
    }

    /**
     * Throw an error if the permissions to view grades in this assignment are missing.
     *
     * @throws required_capability_exception
     * @return none
     */
    public function require_view_grades() {
        if (!$this->can_view_grades()) {
            throw new required_capability_exception($this->context, 'mod/assign:viewgrades', 'nopermission', '');
        }
    }

    /**
     * Does this user have view grade or grade permission for this assignment?
     *
     * @param mixed $groupid int|null when is set to a value, use this group instead calculating it
     * @return bool
     */
    public function can_view_grades($groupid = null) {
        // Permissions check.
        if (!has_any_capability(array('mod/assign:viewgrades', 'mod/assign:grade'), $this->context)) {
            return false;
        }
        // Checks for the edge case when user belongs to no groups and groupmode is sep.
        if ($this->get_course_module()->effectivegroupmode == SEPARATEGROUPS) {
            if ($groupid === null) {
                $groupid = groups_get_activity_allowed_groups($this->get_course_module());
            }
            $groupflag = has_capability('moodle/site:accessallgroups', $this->get_context());
            $groupflag = $groupflag || !empty($groupid);
            return (bool)$groupflag;
        }
        return true;
    }

    /**
     * Does this user have grade permission for this assignment?
     *
     * @param int|stdClass $user The object or id of the user who will do the editing (default to current user).
     * @return bool
     */
    public function can_grade($user = null) {
        // Permissions check.
        if (!has_capability('mod/assign:grade', $this->context, $user)) {
            return false;
        }

        return true;
    }

    /**
     * Download a zip file of all assignment submissions.
     *
     * @param int[]|null $userids Array of user ids to download assignment submissions in a zip file
     * @return string - If an error occurs, this will contain the error page.
     */
    protected function download_submissions($userids = null) {
        $downloader = new downloader($this, $userids ?: null);
        if ($downloader->load_filelist()) {
            $downloader->download_zip();
        }
        // Show some notification if we have nothing to download.
        $cm = $this->get_course_module();
        $renderer = $this->get_renderer();
        $header = new assign_header(
            $this->get_instance(),
            $this->get_context(),
            '',
            $cm->id,
            get_string('downloadall', 'mod_assign')
        );
        $result = $renderer->render($header);
        $result .= $renderer->notification(get_string('nosubmission', 'mod_assign'));
        $url = new moodle_url('/mod/assign/view.php', ['id' => $cm->id, 'action' => 'grading']);
        $result .= $renderer->continue_button($url);
        $result .= $this->view_footer();
        return $result;
    }

    /**
     * Lazy load the page renderer and expose the renderer to plugins.
     *
     * @return assign_renderer
     */
    public function get_renderer() {
        global $PAGE;
        if ($this->output) {
            return $this->output;
        }
        $this->output = $PAGE->get_renderer('mod_assign', null, RENDERER_TARGET_GENERAL);
        return $this->output;
    }

    /**
     * Load the submission object for a particular user, optionally creating it if required.
     *
     * For team assignments there are 2 submissions - the student submission and the team submission
     * All files are associated with the team submission but the status of the students contribution is
     * recorded separately.
     *
     * @param int $userid The id of the user whose submission we want or 0 in which case USER->id is used
     * @param bool $create If set to true a new submission object will be created in the database with the status set to "new".
     * @param int $attemptnumber - -1 means the latest attempt
     * @return stdClass|false The submission
     */
    public function get_user_submission($userid, $create, $attemptnumber=-1) {
        global $DB, $USER;

        if (!$userid) {
            $userid = $USER->id;
        }
        // If the userid is not null then use userid.
        $params = array('assignment'=>$this->get_instance()->id, 'userid'=>$userid, 'groupid'=>0);
        if ($attemptnumber >= 0) {
            $params['attemptnumber'] = $attemptnumber;
        }

        // Only return the row with the highest attemptnumber.
        $submission = null;
        $submissions = $DB->get_records('assign_submission', $params, 'attemptnumber DESC', '*', 0, 1);
        if ($submissions) {
            $submission = reset($submissions);
        }

        if ($submission) {
            if ($create) {
                $action = optional_param('action', '', PARAM_TEXT);
                if ($action == 'editsubmission') {
                    $starttimer = optional_param('begin', 0, PARAM_INT);
                    // Only start the timer if the user has clicked the 'Begin assignment' button.
                    if (empty($submission->timestarted) && $this->get_instance()->timelimit && $starttimer) {
                        $submission->timestarted = \core\di::get(\core\clock::class)->time();
                        $DB->update_record('assign_submission', $submission);
                    }
                }
            }
            return $submission;
        }
        if ($create) {
            $submission = new stdClass();
            $submission->assignment   = $this->get_instance()->id;
            $submission->userid       = $userid;
            $submission->timecreated = \core\di::get(\core\clock::class)->time();
            $submission->timemodified = $submission->timecreated;
            $submission->status = ASSIGN_SUBMISSION_STATUS_NEW;
            if ($attemptnumber >= 0) {
                $submission->attemptnumber = $attemptnumber;
            } else {
                $submission->attemptnumber = 0;
            }
            // Work out if this is the latest submission.
            $submission->latest = 0;
            $params = array('assignment'=>$this->get_instance()->id, 'userid'=>$userid, 'groupid'=>0);
            if ($attemptnumber == -1) {
                // This is a new submission so it must be the latest.
                $submission->latest = 1;
            } else {
                // We need to work this out.
                $result = $DB->get_records('assign_submission', $params, 'attemptnumber DESC', 'attemptnumber', 0, 1);
                $latestsubmission = null;
                if ($result) {
                    $latestsubmission = reset($result);
                }
                if (empty($latestsubmission) || ($attemptnumber > $latestsubmission->attemptnumber)) {
                    $submission->latest = 1;
                }
            }
            $transaction = $DB->start_delegated_transaction();
            if ($submission->latest) {
                // This is the case when we need to set latest to 0 for all the other attempts.
                $DB->set_field('assign_submission', 'latest', 0, $params);
            }
            $sid = $DB->insert_record('assign_submission', $submission);
            $transaction->allow_commit();
            return $DB->get_record('assign_submission', array('id' => $sid));
        }
        return false;
    }

    /**
     * Load the submission object from it's id.
     *
     * @param int $submissionid The id of the submission we want
     * @return stdClass The submission
     */
    protected function get_submission($submissionid) {
        global $DB;

        $params = array('assignment'=>$this->get_instance()->id, 'id'=>$submissionid);
        return $DB->get_record('assign_submission', $params, '*', MUST_EXIST);
    }

    /**
     * This will retrieve a user flags object from the db optionally creating it if required.
     * The user flags was split from the user_grades table in 2.5.
     *
     * @param int $userid The user we are getting the flags for.
     * @param bool $create If true the flags record will be created if it does not exist
     * @return stdClass The flags record
     */
    public function get_user_flags($userid, $create) {
        global $DB, $USER;

        // If the userid is not null then use userid.
        if (!$userid) {
            $userid = $USER->id;
        }

        $params = array('assignment'=>$this->get_instance()->id, 'userid'=>$userid);

        $flags = $DB->get_record('assign_user_flags', $params);

        if ($flags) {
            return $flags;
        }
        if ($create) {
            $flags = new stdClass();
            $flags->assignment = $this->get_instance()->id;
            $flags->userid = $userid;
            $flags->locked = 0;
            $flags->extensionduedate = 0;
            $flags->workflowstate = '';
            $flags->allocatedmarker = 0;

            // The mailed flag can be one of 3 values: 0 is unsent, 1 is sent and 2 is do not send yet.
            // This is because students only want to be notified about certain types of update (grades and feedback).
            $flags->mailed = 2;

            $fid = $DB->insert_record('assign_user_flags', $flags);
            $flags->id = $fid;
            return $flags;
        }
        return false;
    }

    /**
     * This will retrieve a grade object from the db, optionally creating it if required.
     *
     * @param int $userid The user we are grading
     * @param bool $create If true the grade will be created if it does not exist
     * @param int $attemptnumber The attempt number to retrieve the grade for. -1 means the latest submission.
     * @return stdClass The grade record
     */
    public function get_user_grade($userid, $create, $attemptnumber=-1) {
        global $DB, $USER;

        // If the userid is not null then use userid.
        if (!$userid) {
            $userid = $USER->id;
        }
        $submission = null;

        $params = array('assignment'=>$this->get_instance()->id, 'userid'=>$userid);
        if ($attemptnumber < 0 || $create) {
            // Make sure this grade matches the latest submission attempt.
            if ($this->get_instance()->teamsubmission) {
                $submission = $this->get_group_submission($userid, 0, true, $attemptnumber);
            } else {
                $submission = $this->get_user_submission($userid, true, $attemptnumber);
            }
            if ($submission) {
                $attemptnumber = $submission->attemptnumber;
            }
        }

        if ($attemptnumber >= 0) {
            $params['attemptnumber'] = $attemptnumber;
        }

        $grades = $DB->get_records('assign_grades', $params, 'attemptnumber DESC', '*', 0, 1);

        if ($grades) {
            return reset($grades);
        }
        if ($create) {
            $grade = new stdClass();
            $grade->assignment   = $this->get_instance()->id;
            $grade->userid       = $userid;
            $grade->timecreated = \core\di::get(\core\clock::class)->time();
            // If we are "auto-creating" a grade - and there is a submission
            // the new grade should not have a more recent timemodified value
            // than the submission.
            if ($submission) {
                $grade->timemodified = $submission->timemodified;
            } else {
                $grade->timemodified = $grade->timecreated;
            }
            $grade->grade = -1;
            // Do not set the grader id here as it would be the admin users which is incorrect.
            $grade->grader = -1;
            if ($attemptnumber >= 0) {
                $grade->attemptnumber = $attemptnumber;
            }
            $grade->penalty = 0.0;

            $gid = $DB->insert_record('assign_grades', $grade);
            $grade->id = $gid;
            return $grade;
        }
        return false;
    }

    /**
     * Get the mark object (if it exists) that corresponds to the specified marker and grade.
     *
     * @param int $gradeid The assignment grade ID.
     * @param int $markerid The marker's user ID.
     * @param bool $createifmissing Create the mark record if it doesn't exist.
     * @return ?stdClass The assign_mark object or null if it doesn't exist.
     */
    public function get_mark(int $gradeid, int $markerid, bool $createifmissing = false): ?stdClass {
        global $DB;
        $record = $DB->get_record('assign_mark', ['gradeid' => $gradeid, 'marker' => $markerid]);
        // If there's no mark record for this marker yet, and we want to create it if missing, then insert it.
        // This can be when a comment is added before there is a mark added, for example.
        if (!$record && $createifmissing) {
            $grade = $this->get_grade($gradeid);
            $id = $DB->insert_record('assign_mark', [
                'assignment' => $grade->assignment,
                'gradeid' => $grade->id,
                'timecreated' => time(),
                'timemodified' => time(),
                'marker' => $markerid,
                'mark' => null,
            ]);
            $record = $DB->get_record('assign_mark', ['id' => $id]);
        }
        return ($record) ? $record : null;
    }

    /**
     * This will retrieve a grade object from the db.
     *
     * @param int $gradeid The id of the grade
     * @return stdClass The grade record
     */
    protected function get_grade($gradeid) {
        global $DB;

        $params = array('assignment'=>$this->get_instance()->id, 'id'=>$gradeid);
        return $DB->get_record('assign_grades', $params, '*', MUST_EXIST);
    }

    /**
     * Print the grading page for a single user submission.
     *
     * @param array $args Optional args array (better than pulling args from _GET and _POST)
     * @return string
     */
    protected function view_single_grading_panel($args) {
        global $DB, $CFG, $USER;

        $o = '';

        require_once($CFG->dirroot . '/mod/assign/gradeform.php');

        // Need submit permission to submit an assignment.
        require_capability('mod/assign:grade', $this->context);

        // If userid is passed - we are only grading a single student.
        $userid = $args['userid'];
        $attemptnumber = $args['attemptnumber'];
        $instance = $this->get_instance($userid);

        // Apply overrides.
        $this->update_effective_access($userid);

        $rownum = 0;
        $useridlist = array($userid);

        $last = true;
        // This variation on the url will link direct to this student, with no next/previous links.
        // The benefit is the url will be the same every time for this student, so Atto autosave drafts can match up.
        $returnparams = array('userid' => $userid, 'rownum' => 0, 'useridlistid' => 0);
        $this->register_return_link('grade', $returnparams);

        $user = $DB->get_record('user', array('id' => $userid));
        $submission = $this->get_user_submission($userid, false, $attemptnumber);
        $submissiongroup = null;
        $teamsubmission = null;
        $notsubmitted = array();
        if ($instance->teamsubmission) {
            $teamsubmission = $this->get_group_submission($userid, 0, false, $attemptnumber);
            $submissiongroup = $this->get_submission_group($userid);
            $groupid = 0;
            if ($submissiongroup) {
                $groupid = $submissiongroup->id;
            }
            $notsubmitted = $this->get_submission_group_members_who_have_not_submitted($groupid, false);

        }

        // Get the requested grade.
        $grade = $this->get_user_grade($userid, false, $attemptnumber);
        $flags = $this->get_user_flags($userid, false);
        if ($this->can_view_submission($userid)) {
            $submissionlocked = ($flags && $flags->locked);
            $extensionduedate = null;
            if ($flags) {
                $extensionduedate = $flags->extensionduedate;
            }
            $showedit = $this->submissions_open($userid) && ($this->is_any_submission_plugin_enabled());
            $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());
            $usergroups = $this->get_all_groups($user->id);

            $submissionstatus = new assign_submission_status_compact($instance->allowsubmissionsfromdate,
                                                                     $instance->alwaysshowdescription,
                                                                     $submission,
                                                                     $instance->teamsubmission,
                                                                     $teamsubmission,
                                                                     $submissiongroup,
                                                                     $notsubmitted,
                                                                     $this->is_any_submission_plugin_enabled(),
                                                                     $submissionlocked,
                                                                     $this->is_graded($userid),
                                                                     $instance->duedate,
                                                                     $instance->cutoffdate,
                                                                     $this->get_submission_plugins(),
                                                                     $this->get_return_action(),
                                                                     $this->get_return_params(),
                                                                     $this->get_course_module()->id,
                                                                     $this->get_course()->id,
                                                                     assign_submission_status::GRADER_VIEW,
                                                                     $showedit,
                                                                     false,
                                                                     $viewfullnames,
                                                                     $extensionduedate,
                                                                     $this->get_context(),
                                                                     $this->is_blind_marking(),
                                                                     '',
                                                                     $instance->attemptreopenmethod,
                                                                     $instance->maxattempts,
                                                                     $this->get_grading_status($userid),
                                                                     $instance->preventsubmissionnotingroup,
                                                                     $usergroups,
                                                                     $instance->timelimit);
            $o .= $this->get_renderer()->render($submissionstatus);
        }

        if ($grade) {
            $data = new stdClass();

            if (!empty($flags->workflowstate)) {
                $data->workflowstate = $flags->workflowstate;
            }

            if ($grade->grade !== null && $grade->grade >= 0) {
                $data->grade = format_float($grade->grade, $this->get_grade_item()->get_decimals());
            }

            if ($record = $this->get_mark($grade->id, $USER->id)) {
                $data->mark = format_float($record->mark, $this->get_grade_item()->get_decimals());
            }

            // If we are viewing the marker page, overwrite the value for the workflowstate select menu
            // to be from the mark, not the overall grade.
            if (!empty($args['marker'])) {
                $data->workflowstate = ($record) ? $record->workflowstate : null;
            }
        } else {
            $data = new stdClass();
            $data->grade = '';
            $data->mark = '';
        }

        // Warning if required.
        $allsubmissions = $this->get_all_submissions($userid);

        if ($attemptnumber != -1 && ($attemptnumber + 1) != count($allsubmissions)) {
            $data->ispreviousattempt = true;
            $params = array('attemptnumber' => $attemptnumber + 1,
                            'totalattempts' => count($allsubmissions));
            $message = get_string('editingpreviousfeedbackwarning', 'assign', $params);
            $o .= $this->get_renderer()->notification($message);
        }

        $pagination = array('rownum' => $rownum,
                            'useridlistid' => 0,
                            'last' => $last,
                            'userid' => $userid,
                            'attemptnumber' => $attemptnumber,
                            'gradingpanel' => true,
                            'marker' => $args['marker']);

        if (!empty($args['formdata'])) {
            $data = (array) $data;
            $data = (object) array_merge($data, $args['formdata']);
        }
        $formparams = array($this, $data, $pagination);
        $mform = new mod_assign_grade_form(null,
                                           $formparams,
                                           'post',
                                           '',
                                           array('class' => 'gradeform'));

        if (!empty($args['formdata'])) {
            // If we were passed form data - we want the form to check the data
            // and show errors.
            $mform->is_validated();
        }

        $o .= $this->get_renderer()->render(new assign_form('gradingform', $mform));

        if (count($allsubmissions) > 1) {
            $allgrades = $this->get_all_grades($userid);
            $history = new assign_attempt_history_chooser($allsubmissions,
                                                          $allgrades,
                                                          $this->get_course_module()->id,
                                                          $userid);

            $o .= $this->get_renderer()->render($history);
        }

        \mod_assign\event\grading_form_viewed::create_from_user($this, $user)->trigger();

        return $o;
    }

    /**
     * Print the grading page for a single user submission.
     *
     * @param moodleform $mform
     * @return string
     */
    protected function view_single_grade_page($mform) {
        global $DB, $CFG, $SESSION;

        $o = '';
        $instance = $this->get_instance();

        require_once($CFG->dirroot . '/mod/assign/gradeform.php');

        // Need submit permission to submit an assignment.
        require_capability('mod/assign:grade', $this->context);

        $header = new assign_header($instance,
                                    $this->get_context(),
                                    false,
                                    $this->get_course_module()->id,
                                    get_string('grading', 'assign'));
        $o .= $this->get_renderer()->render($header);

        // If userid is passed - we are only grading a single student.
        $rownum = optional_param('rownum', 0, PARAM_INT);
        $useridlistid = optional_param('useridlistid', $this->get_useridlist_key_id(), PARAM_ALPHANUM);
        $userid = optional_param('userid', 0, PARAM_INT);
        $attemptnumber = optional_param('attemptnumber', -1, PARAM_INT);

        if (!$userid) {
            $useridlist = $this->get_grading_userid_list(true, $useridlistid);
        } else {
            $rownum = 0;
            $useridlistid = 0;
            $useridlist = array($userid);
        }

        if ($rownum < 0 || $rownum > count($useridlist)) {
            throw new coding_exception('Row is out of bounds for the current grading table: ' . $rownum);
        }

        $last = false;
        $userid = $useridlist[$rownum];
        if ($rownum == count($useridlist) - 1) {
            $last = true;
        }
        // This variation on the url will link direct to this student, with no next/previous links.
        // The benefit is the url will be the same every time for this student, so Atto autosave drafts can match up.
        $returnparams = array('userid' => $userid, 'rownum' => 0, 'useridlistid' => 0);
        $this->register_return_link('grade', $returnparams);

        $user = $DB->get_record('user', array('id' => $userid));
        if ($user) {
            $this->update_effective_access($userid);
            $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());
            $usersummary = new assign_user_summary($user,
                                                   $this->get_course()->id,
                                                   $viewfullnames,
                                                   $this->is_blind_marking(),
                                                   $this->get_uniqueid_for_user($user->id),
                                                   // TODO Does not support custom user profile fields (MDL-70456).
                                                   \core_user\fields::get_identity_fields($this->get_context(), false),
                                                   !$this->is_active_user($userid));
            $o .= $this->get_renderer()->render($usersummary);
        }
        $submission = $this->get_user_submission($userid, false, $attemptnumber);
        $submissiongroup = null;
        $teamsubmission = null;
        $notsubmitted = array();
        if ($instance->teamsubmission) {
            $teamsubmission = $this->get_group_submission($userid, 0, false, $attemptnumber);
            $submissiongroup = $this->get_submission_group($userid);
            $groupid = 0;
            if ($submissiongroup) {
                $groupid = $submissiongroup->id;
            }
            $notsubmitted = $this->get_submission_group_members_who_have_not_submitted($groupid, false);

        }

        // Get the requested grade.
        $grade = $this->get_user_grade($userid, false, $attemptnumber);
        $flags = $this->get_user_flags($userid, false);
        if ($this->can_view_submission($userid)) {
            $submissionlocked = ($flags && $flags->locked);
            $extensionduedate = null;
            if ($flags) {
                $extensionduedate = $flags->extensionduedate;
            }
            $showedit = $this->submissions_open($userid) && ($this->is_any_submission_plugin_enabled());
            $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());
            $usergroups = $this->get_all_groups($user->id);
            $submissionstatus = new assign_submission_status($instance->allowsubmissionsfromdate,
                                                             $instance->alwaysshowdescription,
                                                             $submission,
                                                             $instance->teamsubmission,
                                                             $teamsubmission,
                                                             $submissiongroup,
                                                             $notsubmitted,
                                                             $this->is_any_submission_plugin_enabled(),
                                                             $submissionlocked,
                                                             $this->is_graded($userid),
                                                             $instance->duedate,
                                                             $instance->cutoffdate,
                                                             $this->get_submission_plugins(),
                                                             $this->get_return_action(),
                                                             $this->get_return_params(),
                                                             $this->get_course_module()->id,
                                                             $this->get_course()->id,
                                                             assign_submission_status::GRADER_VIEW,
                                                             $showedit,
                                                             false,
                                                             $viewfullnames,
                                                             $extensionduedate,
                                                             $this->get_context(),
                                                             $this->is_blind_marking(),
                                                             '',
                                                             $instance->attemptreopenmethod,
                                                             $instance->maxattempts,
                                                             $this->get_grading_status($userid),
                                                             $instance->preventsubmissionnotingroup,
                                                             $usergroups,
                                                             $instance->timelimit);
            $o .= $this->get_renderer()->render($submissionstatus);
        }

        if ($grade) {
            $data = new stdClass();
            if ($grade->grade !== null && $grade->grade >= 0) {
                $data->grade = format_float($grade->grade, $this->get_grade_item()->get_decimals());
            }
        } else {
            $data = new stdClass();
            $data->grade = '';
        }

        if (!empty($flags->workflowstate)) {
            $data->workflowstate = $flags->workflowstate;
        }
        if (!empty($flags->allocatedmarker)) {
            $data->allocatedmarker = $flags->allocatedmarker;
        }

        // Warning if required.
        $allsubmissions = $this->get_all_submissions($userid);

        if ($attemptnumber != -1 && ($attemptnumber + 1) != count($allsubmissions)) {
            $data->ispreviousattempt = true;
            $params = array('attemptnumber'=>$attemptnumber + 1,
                            'totalattempts'=>count($allsubmissions));
            $message = get_string('editingpreviousfeedbackwarning', 'assign', $params);
            $o .= $this->get_renderer()->notification($message);
        }

        // Now show the grading form.
        if (!$mform) {
            $pagination = array('rownum' => $rownum,
                                'useridlistid' => $useridlistid,
                                'last' => $last,
                                'userid' => $userid,
                                'attemptnumber' => $attemptnumber);
            $formparams = array($this, $data, $pagination);
            $mform = new mod_assign_grade_form(null,
                                               $formparams,
                                               'post',
                                               '',
                                               array('class'=>'gradeform'));
        }

        $o .= $this->get_renderer()->render(new assign_form('gradingform', $mform));

        if (count($allsubmissions) > 1 && $attemptnumber == -1) {
            $allgrades = $this->get_all_grades($userid);
            $history = new assign_attempt_history($allsubmissions,
                                                  $allgrades,
                                                  $this->get_submission_plugins(),
                                                  $this->get_feedback_plugins(),
                                                  $this->get_course_module()->id,
                                                  $this->get_return_action(),
                                                  $this->get_return_params(),
                                                  true,
                                                  $useridlistid,
                                                  $rownum);

            $o .= $this->get_renderer()->render($history);
        }

        \mod_assign\event\grading_form_viewed::create_from_user($this, $user)->trigger();

        $o .= $this->view_footer();
        return $o;
    }

    /**
     * Show a confirmation page to make sure they want to remove submission data.
     *
     * @return string
     */
    protected function view_remove_submission_confirm() {
        global $USER;

        $userid = optional_param('userid', 0, PARAM_INT);
        $blindid = optional_param('blindid', 0, PARAM_INT);

        // Construct the base URL parameters for the confirm and cancel actions.
        $urlparams = [
            'id' => $this->get_course_module()->id,
            'action' => 'removesubmission',
            'sesskey' => sesskey(),
        ];

        // Determine the correct user ID.
        if ($userid) {
            // Real user ID was explicitly provided.
            $urlparams['userid'] = $userid;
        } elseif ($this->is_blind_marking() && $blindid) {
            // Blind marking is in use. Resolve anonymized (blind) ID to the real user ID to obtain the user object later.
            $userid = $this->get_user_id_for_uniqueid($blindid);
            $urlparams['blindid'] = $blindid;
        } else {
            // Default to the currently logged-in user (e.g. user deleting their own submission scenario).
            $userid = $USER->id;
            $urlparams['userid'] = $userid;
        }

        if (!$this->can_edit_submission($userid, $USER->id)) {
            throw new \moodle_exception('nopermission');
        }
        $user = core_user::get_user($userid, '*', MUST_EXIST);

        $o = '';
        $header = new assign_header($this->get_instance(),
                                    $this->get_context(),
                                    false,
                                    $this->get_course_module()->id);
        $o .= $this->get_renderer()->render($header);

        $confirmurl = new moodle_url('/mod/assign/view.php', $urlparams);

        $urlparams = array('id' => $this->get_course_module()->id,
                           'action' => 'view');
        $cancelurl = new moodle_url('/mod/assign/view.php', $urlparams);

        if ($userid == $USER->id) {
            if ($this->is_time_limit_enabled($userid)) {
                $confirmstr = get_string('removesubmissionconfirmwithtimelimit', 'assign');
            } else {
                $confirmstr = get_string('removesubmissionconfirm', 'assign');
            }
        } else {
            if ($this->is_time_limit_enabled($userid)) {
                $confirmstr = get_string('removesubmissionconfirmforstudentwithtimelimit', 'assign', $this->fullname($user));
            } else {
                $confirmstr = get_string('removesubmissionconfirmforstudent', 'assign', $this->fullname($user));
            }
        }
        $o .= $this->get_renderer()->confirm($confirmstr,
                                             $confirmurl,
                                             $cancelurl);
        $o .= $this->view_footer();

        \mod_assign\event\remove_submission_form_viewed::create_from_user($this, $user)->trigger();

        return $o;
    }


    /**
     * Show a confirmation page to make sure they want to release student identities.
     *
     * @return string
     */
    protected function view_reveal_identities_confirm() {
        require_capability('mod/assign:revealidentities', $this->get_context());

        $o = '';
        $header = new assign_header($this->get_instance(),
                                    $this->get_context(),
                                    false,
                                    $this->get_course_module()->id);
        $o .= $this->get_renderer()->render($header);

        $urlparams = array('id'=>$this->get_course_module()->id,
                           'action'=>'revealidentitiesconfirm',
                           'sesskey'=>sesskey());
        $confirmurl = new moodle_url('/mod/assign/view.php', $urlparams);

        $urlparams = array('id'=>$this->get_course_module()->id,
                           'action'=>'grading');
        $cancelurl = new moodle_url('/mod/assign/view.php', $urlparams);

        $o .= $this->get_renderer()->confirm(get_string('revealidentitiesconfirm', 'assign'),
                                             $confirmurl,
                                             $cancelurl);
        $o .= $this->view_footer();

        \mod_assign\event\reveal_identities_confirmation_page_viewed::create_from_assign($this)->trigger();

        return $o;
    }

    /**
     * View a link to go back to the previous page. Uses url parameters returnaction and returnparams.
     *
     * @return string
     */
    protected function view_return_links() {
        $returnaction = optional_param('returnaction', '', PARAM_ALPHA);
        $returnparams = optional_param('returnparams', '', PARAM_TEXT);

        $params = array();
        $returnparams = str_replace('&amp;', '&', $returnparams);
        parse_str($returnparams, $params);
        $newparams = array('id' => $this->get_course_module()->id, 'action' => $returnaction);
        $params = array_merge($newparams, $params);

        $url = new moodle_url('/mod/assign/view.php', $params);
        return $this->get_renderer()->single_button($url, get_string('back'), 'get');
    }

    /**
     * View the grading table of all submissions for this assignment.
     *
     * @return string
     */
    protected function view_grading_table() {
        global $USER, $CFG, $SESSION, $PAGE, $OUTPUT;

        require_once($CFG->dirroot . '/mod/assign/quickgradingform.php');

        $submittedfilter = optional_param('status', null, PARAM_ALPHA);
        if (isset($submittedfilter)) {
            $validfilters = array_column($this->get_filters(), 'key');
            $validfilters = array_diff($validfilters, [ASSIGN_FILTER_NONE]); // The 'none' filter is not a real filter.
            if ($submittedfilter === '' || in_array($submittedfilter, $validfilters)) {
                set_user_preference('assign_filter', $submittedfilter);
            }
        }

        $submittedquickgrading = optional_param('quickgrading', null, PARAM_BOOL);
        if (isset($submittedquickgrading)) {
            set_user_preference('assign_quickgrading', $submittedquickgrading);
        }

        $submitteddownloadasfolders = optional_param('downloadasfolders', null, PARAM_BOOL);
        if (isset($submitteddownloadasfolders)) {
            set_user_preference('assign_downloadasfolders', $submitteddownloadasfolders);
        }

        $submittedperpage = optional_param('perpage', null, PARAM_INT);
        if (isset($submittedperpage)) {
            set_user_preference('assign_perpage', $submittedperpage);
        }

        $o = '';
        $cmid = $this->get_course_module()->id;

        $gradingmanager = get_grading_manager($this->get_context(), 'mod_assign', 'submissions');

        $perpage = $this->get_assign_perpage();
        $filter = get_user_preferences('assign_filter', '');

        // Retrieve the 'workflowfilter' parameter, or set it to null if not provided.
        $workflowfilter = optional_param('workflowfilter', null, PARAM_ALPHA);
        // Check if the parameter is not null and if it exists in the list of valid workflow filters.
        if ($workflowfilter !== null && array_key_exists($workflowfilter, $this->get_marking_workflow_filters())) {
            // Save the valid 'workflowfilter' value as a user preference.
            set_user_preference('assign_workflowfilter', $workflowfilter);
        }

        // Retrieve the 'markingallocationfilter' parameter, or set it to null if not provided.
        $markingallocationfilter = optional_param('markingallocationfilter', null, PARAM_ALPHANUMEXT);
        // Check if the parameter is not null and if it exists in the list of valid marking allocation filters.
        if ($markingallocationfilter !== null &&
                array_key_exists($markingallocationfilter, $this->get_marking_allocation_filters())) {
            // Save the valid 'markingallocationfilter' value as a user preference.
            set_user_preference('assign_markerfilter', $markingallocationfilter);
        }

        // Retrieve the 'suspendedparticipantsfilter' parameter, or set it to null if not provided.
        $suspendedparticipantsfilter = optional_param('suspendedparticipantsfilter', null, PARAM_BOOL);
        if ($suspendedparticipantsfilter !== null &&
                has_capability('moodle/course:viewsuspendedusers', $this->get_context())) {
            // Save the 'suspendedparticipantsfilter' value as a user preference.
            set_user_preference('grade_report_showonlyactiveenrol', !$suspendedparticipantsfilter);
        }

        $markerallocation = $this->get_instance()->markingworkflow && $this->get_instance()->markingallocation;
        $showquickgrading = (!$this->is_using_advanced_grading() && $this->can_grade()) ||
            ($markerallocation && has_capability('mod/assign:manageallocations', $this->get_context()));
        $quickgrading = get_user_preferences('assign_quickgrading', false);

        $markingallocation = $this->get_instance()->markingworkflow &&
            $this->get_instance()->markingallocation &&
            has_capability('mod/assign:manageallocations', $this->context);

        $markingworkflow = $this->get_instance()->markingworkflow;

        // Load the table of submissions, to be printed further down.
        $usequickgrading = $showquickgrading && $quickgrading;
        $gradingtable = new assign_grading_table($this, $perpage, $filter, 0, $usequickgrading);
        $gradingtable->responsive = false;
        $table = $this->get_renderer()->render($gradingtable);
        // This initialises the selected first/last initials for the action menu.
        $gradingtable->initialbars(true);
        $buttons = new \mod_assign\output\grading_actionmenu(
            cmid: $this->get_course_module()->id,
            assign: $this,
            userinitials: [
                'firstname' => $gradingtable->get_initial_first(),
                'lastname' => $gradingtable->get_initial_last(),
            ]
        );
        $actionformtext = $this->get_renderer()->render($buttons);
        $currenturl = new moodle_url('/mod/assign/view.php', ['id' => $this->get_course_module()->id, 'action' => 'grading']);
        $PAGE->activityheader->set_attrs(['hidecompletion' => true]);

        $PAGE->requires->js_call_amd('mod_assign/user', 'init', [$currenturl->out(false)]);

        // Conditionally add the group JS if we have groups enabled.
        if (groups_get_activity_groupmode($this->get_course_module(), $this->get_course())) {
            $PAGE->requires->js_call_amd('core_course/actionbar/group', 'init', [$currenturl->out(false), $cmid]);
        }

        $header = new assign_header($this->get_instance(),
                                    $this->get_context(),
                                    false,
                                    $this->get_course_module()->id,
                                    get_string('gradeitem:submissions', 'assign'),
                                    '',
                                    '',
                                    $currenturl);
        $o .= $this->get_renderer()->render($header);

        $o .= $actionformtext;

        if ($this->is_blind_marking() && has_capability('mod/assign:viewblinddetails', $this->get_context())) {
            if ($this->is_marking_anonymous()) {
                $o .= $this->get_renderer()->notification(get_string('blindmarkingenabledwarning', 'assign'), 'notifymessage');
            } else {
                $o .= $this->get_renderer()->notification(get_string('blindmarkingnogradewarning', 'assign'), 'notifymessage');
            }
        }

        if ($this->is_using_multiple_marking() && $this->has_unfinished_marks($USER->id)) {
            $o .= $this->get_renderer()->notification(get_string('markinginprogresswarning', 'assign'), 'warning');
        }

        // Print the table of submissions.
        $footerdata = [
            'perpage' => $gradingtable->get_paging_selector(),
            'pagingbar' => $gradingtable->get_paging_bar(),
            'hassubmit' => $usequickgrading,
            'sendstudentnotifications' => $this->get_instance()->sendstudentnotifications,
        ];
        $footer = new core\output\sticky_footer($OUTPUT->render_from_template('mod_assign/grading_sticky_footer', $footerdata));

        if ($usequickgrading) {
            $page = optional_param('page', null, PARAM_INT);
            $PAGE->requires->js_call_amd('mod_assign/quick_grading', 'init', []);
            $quickformparams = [
                'cm' => $this->get_course_module()->id,
                'gradingtable' => $table,
                'page' => $page,
                'footer' => $this->get_renderer()->render($footer),
            ];
            $quickgradingform = new mod_assign_quick_grading_form(null, $quickformparams);

            $o .= $this->get_renderer()->render(new assign_form('quickgradingform', $quickgradingform));
        } else {
            $o .= $table;
            $o .= $this->get_renderer()->render($footer);
        }

        if ($this->can_grade()) {
            // We need to store the order of uses in the table as the person may wish to grade them.
            // This is done based on the row number of the user.
            // Pagination has be added before this because calling get_column_data will reset the pagination.
            $useridlist = $gradingtable->get_column_data('userid');
            $SESSION->mod_assign_useridlist[$this->get_useridlist_key()] = $useridlist;
        }

        $currentgroup = groups_get_activity_group($this->get_course_module(), true);
        $users = array_keys($this->list_participants($currentgroup, true));
        if (count($users) != 0 && $this->can_grade()) {
            $jsparams = [];
            $jsparams['message'] = !empty($CFG->messaging)
                && has_all_capabilities(['moodle/site:sendmessage', 'moodle/course:bulkmessaging'], $this->context);
            $jsparams['submissiondrafts'] = !empty($this->get_instance()->submissiondrafts);
            $jsparams['removesubmission'] = has_capability('mod/assign:editothersubmission', $this->context);
            $jsparams['extend'] = $this->get_instance()->duedate && has_capability('mod/assign:grantextension', $this->context);

            $multipleattemptsallowed = $this->get_instance()->maxattempts > 1
                || $this->get_instance()->maxattempts == ASSIGN_UNLIMITED_ATTEMPTS;
            $jsparams['grantattempt'] =
                $multipleattemptsallowed && $this->get_instance()->attemptreopenmethod == ASSIGN_ATTEMPT_REOPEN_METHOD_MANUAL;

            $jsparams['pluginoperations'] = [];
            foreach ($this->get_feedback_plugins() as $plugin) {
                if ($plugin->is_visible() && $plugin->is_enabled()) {
                    foreach ($plugin->get_grading_batch_operation_details() as $operation) {
                        $jsparams['pluginoperations'][] = [
                            'key' => 'plugingradingbatchoperation_' . $plugin->get_type() . '_' . $operation->key,
                            'label' => $operation->label,
                            'icon' => $operation->icon,
                            'confirmationtitle' => $operation->confirmationtitle,
                            'confirmationquestion' => $operation->confirmationquestion,
                            'confirmationyes' => $operation->confirmationyes ?? get_string('savechanges'),
                        ];
                    }
                }
            }

            $jsparams['workflowstate'] = !empty($this->get_instance()->markingworkflow);
            $jsparams['markingallocation'] = !empty($this->get_instance()->markingallocation);
            $jsparams['cmid'] = $this->get_course_module()->id;
            $jsparams['sesskey'] = sesskey();
            $jsparams['supportssubmissions'] = $this->is_any_submission_plugin_enabled();
            $jsparams['hassubmissions'] = $this->count_submissions() > 0;
            $PAGE->requires->js_call_amd('mod_assign/bulkactions/grading/bulk_actions', 'init', [$jsparams]);
        }

        return $o;
    }

    /**
     * View entire grader app.
     *
     * @param bool $marker True if we're adding a mark (when muliple markers
     * are enabled), false if we're adding a grade.
     * @return string
     */
    protected function view_grader($marker = false) {
        global $USER, $PAGE;

        $o = '';
        // Need submit permission to submit an assignment.
        $this->require_view_grades();

        $PAGE->set_pagelayout('embedded');

        $PAGE->activityheader->disable();

        $courseshortname = $this->get_context()->get_course_context()->get_context_name(false, true);
        $args = [
            'contextname' => $this->get_context()->get_context_name(false, true),
            'subpage' => get_string('grading', 'assign')
        ];
        $title = get_string('subpagetitle', 'assign', $args);
        $title = $courseshortname . ': ' . $title;
        $PAGE->set_title($title);

        $o .= $this->get_renderer()->header();

        $userid = optional_param('userid', 0, PARAM_INT);
        $blindid = optional_param('blindid', 0, PARAM_INT);

        if ($this->is_blind_marking() && !$userid && $blindid) {
            $userid = $this->get_user_id_for_uniqueid($blindid);
        }

        // Instantiate table object to apply table preferences.
        $gradingtable = new assign_grading_table($this, 10, '', 0, false);
        $gradingtable->setup();

        $currentgroup = groups_get_activity_group($this->get_course_module(), true);
        $framegrader = new grading_app($userid, $currentgroup, $this, $marker);

        $this->update_effective_access($userid);

        $o .= $this->get_renderer()->render($framegrader);

        $o .= $this->view_footer();

        \mod_assign\event\grading_table_viewed::create_from_assign($this)->trigger();

        return $o;
    }
    /**
     * View entire grading page.
     *
     * @return string
     */
    protected function view_grading_page() {
        global $CFG, $PAGE;

        // Ensure that the 'Submissions' navigation node is highlighted as 'active' in the secondary navigation.
        $PAGE->set_secondary_active_tab('mod_assign_submissions');

        $o = '';
        // Need submit permission to submit an assignment.
        $this->require_view_grades();
        require_once($CFG->dirroot . '/mod/assign/gradeform.php');

        $this->add_grade_notices();

        // Only load this if it is.
        $o .= $this->view_grading_table();

        $o .= $this->view_footer();

        \mod_assign\event\grading_table_viewed::create_from_assign($this)->trigger();

        return $o;
    }

    /**
     * Capture the output of the plagiarism plugins disclosures and return it as a string.
     *
     * @return string
     */
    protected function plagiarism_print_disclosure() {
        global $CFG;
        $o = '';

        if (!empty($CFG->enableplagiarism)) {
            require_once($CFG->libdir . '/plagiarismlib.php');

            $o .= plagiarism_print_disclosure($this->get_course_module()->id);
        }

        return $o;
    }

    /**
     * Message for students when assignment submissions have been closed.
     *
     * @param string $title The page title
     * @param array $notices The array of notices to show.
     * @return string
     */
    protected function view_notices($title, $notices) {
        global $CFG;

        $o = '';

        $header = new assign_header($this->get_instance(),
                                    $this->get_context(),
                                    $this->show_intro(),
                                    $this->get_course_module()->id,
                                    $title);
        $o .= $this->get_renderer()->render($header);

        foreach ($notices as $notice) {
            $o .= $this->get_renderer()->notification($notice);
        }

        $url = new moodle_url('/mod/assign/view.php', array('id'=>$this->get_course_module()->id, 'action'=>'view'));
        $o .= $this->get_renderer()->continue_button($url);

        $o .= $this->view_footer();

        return $o;
    }

    /**
     * Get the name for a user - hiding their real name if blind marking is on.
     *
     * @param stdClass $user The user record as required by fullname()
     * @return string The name.
     */
    public function fullname($user) {
        if ($this->is_blind_marking()) {
            $hasviewblind = has_capability('mod/assign:viewblinddetails', $this->get_context());
            if (empty($user->recordid)) {
                $uniqueid = $this->get_uniqueid_for_user($user->id);
            } else {
                $uniqueid = $user->recordid;
            }
            if ($hasviewblind) {
                return get_string('participant', 'assign') . ' ' . $uniqueid . ' (' .
                        fullname($user, has_capability('moodle/site:viewfullnames', $this->get_context())) . ')';
            } else {
                return get_string('participant', 'assign') . ' ' . $uniqueid;
            }
        } else {
            return fullname($user, has_capability('moodle/site:viewfullnames', $this->get_context()));
        }
    }

    /**
     * View edit submissions page.
     *
     * @param moodleform $mform
     * @param array $notices A list of notices to display at the top of the
     *                       edit submission form (e.g. from plugins).
     * @return string The page output.
     */
    protected function view_edit_submission_page($mform, $notices) {
        global $CFG, $USER, $DB, $PAGE, $OUTPUT;

        $o = '';
        require_once($CFG->dirroot . '/mod/assign/submission_form.php');
        // Need submit permission to submit an assignment.
        $userid = optional_param('userid', 0, PARAM_INT);
        $blindid = optional_param('blindid', 0, PARAM_INT);

        if ($this->is_blind_marking() && !$userid && $blindid) {
            $userid = $this->get_user_id_for_uniqueid($blindid);
        }
        // If no userid specified, default to current user.
        if (!$userid) {
            $userid = $USER->id;
        }

        $user = $DB->get_record('user', array('id'=>$userid), '*', MUST_EXIST);
        $timelimitenabled = get_config('assign', 'enabletimelimit');

        // This variation on the url will link direct to this student.
        // The benefit is the url will be the same every time for this student, so Atto autosave drafts can match up.
        $returnparams = array('userid' => $userid, 'rownum' => 0, 'useridlistid' => 0);
        $this->register_return_link('editsubmission', $returnparams);

        if ($userid == $USER->id) {
            if (!$this->can_edit_submission($userid, $USER->id)) {
                throw new \moodle_exception('nopermission');
            }
            // User is editing their own submission.
            require_capability('mod/assign:submit', $this->context);
            $title = get_string('editsubmission', 'assign');
        } else {
            // User is editing another user's submission.
            if (!$this->can_edit_submission($userid, $USER->id)) {
                throw new \moodle_exception('nopermission');
            }

            $name = $this->fullname($user);
            $title = get_string('editsubmissionother', 'assign', $name);
        }

        if (!$this->submissions_open($userid)) {
            $message = array(get_string('submissionsclosed', 'assign'));
            return $this->view_notices($title, $message);
        }

        $postfix = '';
        if ($this->has_visible_attachments()) {
            $postfix = $this->render_area_files('mod_assign', ASSIGN_INTROATTACHMENT_FILEAREA, 0);
        }

        $data = new stdClass();
        $data->userid = $userid;
        if (!$mform) {
            $mform = new mod_assign_submission_form(null, array($this, $data));
        }

        if ($this->get_instance()->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, false);
        } else {
            $submission = $this->get_user_submission($userid, false);
        }

        if ($timelimitenabled && !empty($submission->timestarted) && $this->get_instance()->timelimit) {
            $navbc = $this->get_timelimit_panel($submission);
            $regions = $PAGE->blocks->get_regions();
            $bc = new \block_contents();
            $bc->attributes['id'] = 'mod_assign_timelimit_block';
            $bc->attributes['role'] = 'navigation';
            $bc->attributes['aria-labelledby'] = 'mod_assign_timelimit_block_title';
            $bc->title = get_string('assigntimeleft', 'assign');
            $bc->content = $navbc;
            $PAGE->blocks->add_fake_block($bc, reset($regions));
        }

        $o .= $this->get_renderer()->render(
            new assign_header($this->get_instance(),
                              $this->get_context(),
                              $this->show_intro(),
                              $this->get_course_module()->id,
                              $title,
                              '',
                              $postfix,
                              null,
                              true
            )
        );

        // Show plagiarism disclosure for any user submitter.
        $o .= $this->plagiarism_print_disclosure();

        foreach ($notices as $notice) {
            $o .= $this->get_renderer()->notification($notice);
        }

        if (
            $submission->status == ASSIGN_SUBMISSION_STATUS_NEW && $this->get_instance()->timelimit &&
            empty($submission->timestarted)
        ) {
            // Timed assignment should always get a confirmation that the user wants to start it.
            $confirmation = new \confirm_action(
                get_string('confirmstart', 'assign', format_time($this->get_instance()->timelimit)),
                null,
                get_string('beginassignment', 'assign')
            );
            // The 'begin' flag indicates that the user is starting a timed assignment.
            $urlparams = ['id' => $this->get_course_module()->id, 'action' => 'editsubmission', 'begin' => 1];
            $beginbutton = new \action_link(
                new moodle_url('/mod/assign/view.php', $urlparams),
                get_string('beginassignment', 'assign'),
                $confirmation,
                ['class' => 'btn btn-primary']
            );

            $o .= $OUTPUT->render($beginbutton);
        } else {
            $o .= $this->get_renderer()->render(new assign_form('editsubmissionform', $mform));
        }

        $o .= $this->view_footer();

        \mod_assign\event\submission_form_viewed::create_from_user($this, $user)->trigger();

        return $o;
    }

    /**
     * Get the time limit panel object for this submission attempt.
     *
     * @param stdClass $submission assign submission.
     * @return string the panel output.
     */
    public function get_timelimit_panel(stdClass $submission): string {
        global $USER;

        // Apply overrides.
        $this->update_effective_access($USER->id);
        $panel = new timelimit_panel($submission, $this->get_instance());
        return $this->get_renderer()->render($panel);
    }

    /**
     * See if this assignment has a grade yet.
     *
     * @param int $userid
     * @return bool
     */
    protected function is_graded($userid) {
        $grade = $this->get_user_grade($userid, false);
        if ($grade) {
            return ($grade->grade !== null && $grade->grade >= 0);
        }
        return false;
    }

    /**
     * Perform an access check to see if the current $USER can edit this group submission.
     *
     * @param int $groupid
     * @return bool
     */
    public function can_edit_group_submission($groupid) {
        global $USER;

        $members = $this->get_submission_group_members($groupid, true);
        foreach ($members as $member) {
            // If we can edit any members submission, we can edit the submission for the group.
            if ($this->can_edit_submission($member->id)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Perform an access check to see if the current $USER can view this group submission.
     *
     * @param int $groupid
     * @return bool
     */
    public function can_view_group_submission($groupid) {
        global $USER;

        $members = $this->get_submission_group_members($groupid, true);
        foreach ($members as $member) {
            // If we can view any members submission, we can view the submission for the group.
            if ($this->can_view_submission($member->id)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Perform an access check to see if the current $USER can view this users submission.
     *
     * @param int $userid
     * @return bool
     */
    public function can_view_submission($userid) {
        global $USER;

        if (!$this->is_active_user($userid) && !has_capability('moodle/course:viewsuspendedusers', $this->context)) {
            return false;
        }
        if (!is_enrolled($this->get_course_context(), $userid)) {
            return false;
        }
        if (has_any_capability(array('mod/assign:viewgrades', 'mod/assign:grade'), $this->context)) {
            return true;
        }
        if ($userid == $USER->id) {
            return true;
        }
        return false;
    }

    /**
     * Allows the plugin to show a batch grading operation page.
     * You should confirm sesskey before calling this function.
     *
     * @return none
     */
    protected function view_plugin_grading_batch_operation() {
        require_capability('mod/assign:grade', $this->context);
        $prefix = 'plugingradingbatchoperation_';

        $operation = required_param('operation', PARAM_ALPHAEXT);

        $tail = substr($operation, strlen($prefix));
        list($plugintype, $action) = explode('_', $tail, 2);

        $plugin = $this->get_feedback_plugin_by_type($plugintype);
        if ($plugin) {
            $users = required_param('selectedusers', PARAM_SEQUENCE);
            $userlist = explode(',', $users);
            echo $plugin->grading_batch_operation($action, $userlist);
            return;
        }

        throw new \moodle_exception('invalidformdata', '');
    }

    /**
     * Ask the user to confirm they want to perform this batch operation
     *
     * @return string - the page to view after processing these actions
     */
    protected function process_grading_batch_operation() {
        require_sesskey();

        $operation = required_param('operation', PARAM_ALPHAEXT);
        $selectedusers = required_param('selectedusers', PARAM_SEQUENCE);

        // Get the list of users.
        $userlist = explode(',', $selectedusers);

        $prefix = 'plugingradingbatchoperation_';

        if ($operation == 'grantextension') {
            return 'grantextension';
        } else if ($operation == 'setmarkingworkflowstate') {
            return 'viewbatchsetmarkingworkflowstate';
        } else if ($operation == 'setmarkingallocation') {
            return 'viewbatchmarkingallocation';
        } else if (strpos($operation, $prefix) === 0) {
            $tail = substr($operation, strlen($prefix));
            list($plugintype, $action) = explode('_', $tail, 2);

            $plugin = $this->get_feedback_plugin_by_type($plugintype);
            if ($plugin) {
                return 'plugingradingbatchoperation';
            }
        }

        if ($operation == 'downloadselected') {
            $this->download_submissions($userlist);
        } else {
            foreach ($userlist as $userid) {
                if ($operation == 'lock') {
                    $this->process_lock_submission($userid);
                } else if ($operation == 'unlock') {
                    $this->process_unlock_submission($userid);
                } else if ($operation == 'reverttodraft') {
                    $this->process_revert_to_draft($userid);
                } else if ($operation == 'removesubmission') {
                    $this->process_remove_submission($userid);
                } else if ($operation == 'addattempt') {
                    if (!$this->get_instance()->teamsubmission) {
                        $this->process_add_attempt($userid);
                    }
                }
            }
        }
        if ($this->get_instance()->teamsubmission && $operation == 'addattempt') {
            // This needs to be handled separately so that each team submission is only re-opened one time.
            $this->process_add_attempt_group($userlist);
        }

        return 'grading';
    }

    /**
     * Shows a form that allows the workflow state for selected submissions to be changed.
     * You should confirm sesskey before calling this function.
     *
     * @return string - the page to view after processing these actions
     */
    protected function view_batch_set_workflow_state() {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/assign/batchsetmarkingworkflowstateform.php');

        $o = '';

        $users = required_param('selectedusers', PARAM_SEQUENCE);
        $userlist = explode(',', $users);

        $formdata = array('id' => $this->get_course_module()->id,
                          'selectedusers' => $users);

        $usershtml = '';

        $usercount = 0;
        // TODO Does not support custom user profile fields (MDL-70456).
        $extrauserfields = \core_user\fields::get_identity_fields($this->get_context(), false);
        $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());
        foreach ($userlist as $userid) {
            if ($usercount >= 5) {
                $usershtml .= get_string('moreusers', 'assign', count($userlist) - 5);
                break;
            }
            $user = $DB->get_record('user', array('id'=>$userid), '*', MUST_EXIST);

            $usershtml .= $this->get_renderer()->render(new assign_user_summary($user,
                                                                $this->get_course()->id,
                                                                $viewfullnames,
                                                                $this->is_blind_marking(),
                                                                $this->get_uniqueid_for_user($user->id),
                                                                $extrauserfields,
                                                                !$this->is_active_user($userid)));
            $usercount += 1;
        }

        $formparams = array(
            'userscount' => count($userlist),
            'usershtml' => $usershtml,
            'markingworkflowstates' => $this->get_marking_workflow_states_for_current_user(),
            'assignment' => $this,
        );

        $mform = new mod_assign_batch_set_marking_workflow_state_form(null, $formparams);
        $mform->set_data($formdata);    // Initialises the hidden elements.
        $header = new assign_header($this->get_instance(),
            $this->get_context(),
            $this->show_intro(),
            $this->get_course_module()->id,
            get_string('setmarkingworkflowstate', 'assign'));
        $o .= $this->get_renderer()->render($header);
        $o .= $this->get_renderer()->render(new assign_form('setworkflowstate', $mform));
        $o .= $this->view_footer();

        \mod_assign\event\batch_set_workflow_state_viewed::create_from_assign($this)->trigger();

        return $o;
    }

    /**
     * Shows a form that allows the allocated marker for selected submissions to be changed.
     * You should confirm sesskey before calling this function.
     *
     * @return string - the page to view after processing these actions
     */
    public function view_batch_markingallocation() {
        global $CFG, $DB;

        require_capability('mod/assign:manageallocations', $this->context);

        // Include batch marking allocation form.
        require_once($CFG->dirroot . '/mod/assign/batchsetallocatedmarkerform.php');

        $o = '';

        $users = required_param('selectedusers', PARAM_SEQUENCE);
        $userlist = explode(',', $users);

        $formdata = array('id' => $this->get_course_module()->id,
                          'selectedusers' => $users);

        $usershtml = '';

        $usercount = 0;
        // TODO Does not support custom user profile fields (MDL-70456).
        $extrauserfields = \core_user\fields::get_identity_fields($this->get_context(), false);
        $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());
        foreach ($userlist as $userid) {
            if ($usercount >= 5) {
                $usershtml .= get_string('moreusers', 'assign', count($userlist) - 5);
                break;
            }
            $user = $DB->get_record('user', array('id'=>$userid), '*', MUST_EXIST);

            $usershtml .= $this->get_renderer()->render(new assign_user_summary($user,
                $this->get_course()->id,
                $viewfullnames,
                $this->is_blind_marking(),
                $this->get_uniqueid_for_user($user->id),
                $extrauserfields,
                !$this->is_active_user($userid)));
            $usercount += 1;
        }

        $formparams = array(
            'userscount' => count($userlist),
            'usershtml' => $usershtml,
        );

        list($sort, $params) = users_order_by_sql('u');
        // Only enrolled users could be assigned as potential markers.
        $markers = get_enrolled_users($this->get_context(), 'mod/assign:grade', 0, 'u.*', $sort);
        $markerlist = array();
        foreach ($markers as $marker) {
            $markerlist[$marker->id] = fullname($marker);
        }

        $formparams['markers'] = $markerlist;
        $formparams['markercount'] = $this->required_marker_count();
        $formparams['optionalmarkercount'] = $this->optional_marker_count();
        $formparams['agreedgrades'] = $this->has_agreed_grade($userlist);
        $formparams['context'] = $this->get_context();

        $mform = new mod_assign_batch_set_allocatedmarker_form(null, $formparams);
        $mform->set_data($formdata);    // Initialises the hidden elements.
        $header = new assign_header($this->get_instance(),
            $this->get_context(),
            $this->show_intro(),
            $this->get_course_module()->id,
            get_string('setmarkingallocation', 'assign'));
        $o .= $this->get_renderer()->render($header);
        $o .= $this->get_renderer()->render(new assign_form('setworkflowstate', $mform));
        $o .= $this->view_footer();

        \mod_assign\event\batch_set_marker_allocation_viewed::create_from_assign($this)->trigger();

        return $o;
    }

    /**
     * Ask the user to confirm they want to submit their work for grading.
     *
     * @param moodleform $mform - null unless form validation has failed
     * @return string
     */
    protected function check_submit_for_grading($mform) {
        global $USER, $CFG;

        require_once($CFG->dirroot . '/mod/assign/submissionconfirmform.php');

        // Check that all of the submission plugins are ready for this submission.
        // Also check whether there is something to be submitted as well against atleast one.
        $notifications = array();
        $submission = $this->get_user_submission($USER->id, false);
        if ($this->get_instance()->teamsubmission) {
            $submission = $this->get_group_submission($USER->id, 0, false);
        }

        $plugins = $this->get_submission_plugins();
        $hassubmission = false;
        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $check = $plugin->precheck_submission($submission);
                if ($check !== true) {
                    $notifications[] = $check;
                }

                if (is_object($submission) && !$plugin->is_empty($submission)) {
                    $hassubmission = true;
                }
            }
        }

        // If there are no submissions and no existing notifications to be displayed the stop.
        if (!$hassubmission && !$notifications) {
            $notifications[] = get_string('addsubmission_help', 'assign');
        }

        $data = new stdClass();
        $adminconfig = $this->get_admin_config();
        $requiresubmissionstatement = $this->get_instance()->requiresubmissionstatement;
        $submissionstatement = '';

        if ($requiresubmissionstatement) {
            $submissionstatement = $this->get_submissionstatement($adminconfig, $this->get_instance(), $this->get_context());
        }

        // If we get back an empty submission statement, we have to set $requiredsubmisisonstatement to false to prevent
        // that the submission statement checkbox will be displayed.
        if (empty($submissionstatement)) {
            $requiresubmissionstatement = false;
        }

        if ($mform == null) {
            $mform = new mod_assign_confirm_submission_form(null, array($requiresubmissionstatement,
                                                                        $submissionstatement,
                                                                        $this->get_course_module()->id,
                                                                        $data));
        }
        $o = '';
        $o .= $this->get_renderer()->render(new assign_header($this->get_instance(),
                                                              $this->get_context(),
                                                              $this->show_intro(),
                                                              $this->get_course_module()->id,
                                                              get_string('confirmsubmissionheading', 'assign')));
        $submitforgradingpage = new assign_submit_for_grading_page($notifications,
                                                                   $this->get_course_module()->id,
                                                                   $mform);
        $o .= $this->get_renderer()->render($submitforgradingpage);
        $o .= $this->view_footer();

        \mod_assign\event\submission_confirmation_form_viewed::create_from_assign($this)->trigger();

        return $o;
    }

    /**
     * Creates an assign_submission_status renderable.
     *
     * @param stdClass $user the user to get the report for
     * @param bool $showlinks return plain text or links to the profile
     * @return assign_submission_status renderable object
     */
    public function get_assign_submission_status_renderable($user, $showlinks) {
        global $PAGE;

        $instance = $this->get_instance();
        $flags = $this->get_user_flags($user->id, false);
        $submission = $this->get_user_submission($user->id, false);

        $teamsubmission = null;
        $submissiongroup = null;
        $notsubmitted = array();
        if ($instance->teamsubmission) {
            $teamsubmission = $this->get_group_submission($user->id, 0, false);
            $submissiongroup = $this->get_submission_group($user->id);
            $groupid = 0;
            if ($submissiongroup) {
                $groupid = $submissiongroup->id;
            }
            $notsubmitted = $this->get_submission_group_members_who_have_not_submitted($groupid, false);
        }

        $showedit = $showlinks &&
                    ($this->is_any_submission_plugin_enabled()) &&
                    $this->can_edit_submission($user->id);

        $submissionlocked = ($flags && $flags->locked);

        // Grading criteria preview.
        $gradingmanager = get_grading_manager($this->context, 'mod_assign', 'submissions');
        $gradingcontrollerpreview = '';
        if ($gradingmethod = $gradingmanager->get_active_method()) {
            $controller = $gradingmanager->get_controller($gradingmethod);
            if ($controller->is_form_defined()) {
                $gradingcontrollerpreview = $controller->render_preview($PAGE);
            }
        }

        $showsubmit = ($showlinks && $this->submissions_open($user->id));
        $showsubmit = ($showsubmit && $this->show_submit_button($submission, $teamsubmission, $user->id));

        $extensionduedate = null;
        if ($flags) {
            $extensionduedate = $flags->extensionduedate;
        }
        $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());

        $gradingstatus = $this->get_grading_status($user->id);
        $usergroups = $this->get_all_groups($user->id);
        $submissionstatus = new assign_submission_status($instance->allowsubmissionsfromdate,
                                                          $instance->alwaysshowdescription,
                                                          $submission,
                                                          $instance->teamsubmission,
                                                          $teamsubmission,
                                                          $submissiongroup,
                                                          $notsubmitted,
                                                          $this->is_any_submission_plugin_enabled(),
                                                          $submissionlocked,
                                                          $this->is_graded($user->id),
                                                          $instance->duedate,
                                                          $instance->cutoffdate,
                                                          $this->get_submission_plugins(),
                                                          $this->get_return_action(),
                                                          $this->get_return_params(),
                                                          $this->get_course_module()->id,
                                                          $this->get_course()->id,
                                                          assign_submission_status::STUDENT_VIEW,
                                                          $showedit,
                                                          $showsubmit,
                                                          $viewfullnames,
                                                          $extensionduedate,
                                                          $this->get_context(),
                                                          $this->is_blind_marking(),
                                                          $gradingcontrollerpreview,
                                                          $instance->attemptreopenmethod,
                                                          $instance->maxattempts,
                                                          $gradingstatus,
                                                          $instance->preventsubmissionnotingroup,
                                                          $usergroups,
                                                          $instance->timelimit);
        return $submissionstatus;
    }


    /**
     * Creates an assign_feedback_status renderable.
     *
     * @param stdClass $user the user to get the report for
     * @return assign_feedback_status renderable object
     */
    public function get_assign_feedback_status_renderable($user) {
        global $CFG, $DB, $PAGE;

        require_once($CFG->libdir.'/gradelib.php');
        require_once($CFG->dirroot.'/grade/grading/lib.php');

        $instance = $this->get_instance();
        $grade = $this->get_user_grade($user->id, false);
        $gradingstatus = $this->get_grading_status($user->id);

        $gradinginfo = grade_get_grades($this->get_course()->id,
                                    'mod',
                                    'assign',
                                    $instance->id,
                                    $user->id);

        $gradingitem = null;
        $gradebookgrade = null;
        if (isset($gradinginfo->items[0])) {
            $gradingitem = $gradinginfo->items[0];
            $gradebookgrade = $gradingitem->grades[$user->id];
        }

        // Check to see if all feedback plugins are empty.
        $emptyplugins = true;
        if ($grade) {
            foreach ($this->get_feedback_plugins() as $plugin) {
                if ($plugin->is_visible() && $plugin->is_enabled()) {
                    if (!$plugin->is_empty($grade)) {
                        $emptyplugins = false;
                    }
                }
            }
        }

        if ($this->get_instance()->markingworkflow && $gradingstatus != ASSIGN_MARKING_WORKFLOW_STATE_RELEASED) {
            $emptyplugins = true; // Don't show feedback plugins until released either.
        }

        $cangrade = has_capability('mod/assign:grade', $this->get_context());
        $hasgrade = $this->get_instance()->grade != GRADE_TYPE_NONE &&
                        !is_null($gradebookgrade) && !is_null($gradebookgrade->grade);
        $gradevisible = $cangrade || $this->get_instance()->grade == GRADE_TYPE_NONE ||
                        (!is_null($gradebookgrade) && !$gradebookgrade->hidden);
        // If there is a visible grade, show the summary.
        if (($hasgrade || !$emptyplugins) && $gradevisible) {

            $gradefordisplay = null;
            $gradeddate = null;
            $grader = null;
            $markerusers = [];
            $markeruserids = [];

            $gradingcontrollergrade = '';
            if ($hasgrade) {
                if ($controller = $this->get_grading_controller($user->id)) {
                    $gradingcontrollergrade = $controller->render_grade(
                        $PAGE,
                        $grade->id,
                        $gradingitem,
                        '',
                        $cangrade
                    );
                    // Display the penalty indicator next to the penalized grade, if applicable.
                    $penaltyindicator = \core_grades\penalty_manager::show_penalty_indicator(
                        new \grade_grade([
                            'deductedmark' => $gradebookgrade->deductedmark ?? 0,
                            'overridden' => $gradebookgrade->overridden ?? 0,
                        ], false)
                    );

                    $gradefordisplay = $penaltyindicator . $gradebookgrade->str_long_grade;
                } else {
                    // This grade info is the grade from gradebook.
                    // We need user id to determine if the grade is overridden or not.
                    $gradefordisplay = $this->display_grade(
                        $gradebookgrade->grade,
                        false,
                        $user->id,
                        0,
                        $gradebookgrade->deductedmark
                    );
                }
                $gradeddate = $gradebookgrade->dategraded;

                // Show the grader's identity if 'Hide Grader' is disabled or has the 'Show Hidden Grader' capability.
                if (has_capability('mod/assign:showhiddengrader', $this->context) || !$this->is_hidden_grader()) {
                    // Only display the grader if it is in the right state.
                    if (in_array($gradingstatus, [ASSIGN_GRADING_STATUS_GRADED, ASSIGN_MARKING_WORKFLOW_STATE_RELEASED])) {
                        if (
                            isset($grade->grader) &&
                            $grade->grader > 0 &&
                            $grade->grader != $user->id &&
                            has_capability('mod/assign:grade', $this->get_context(), $grade->grader)
                        ) {
                            $grader = $DB->get_record('user', array('id' => $grade->grader));
                            if ($grader) {
                                $markeruserids[$grader->id] = true;
                            }
                        } else if (isset($gradebookgrade->usermodified)
                            && $gradebookgrade->usermodified > 0
                            && $gradebookgrade->usermodified != $user->id
                            && has_capability('mod/assign:grade', $this->get_context(), $gradebookgrade->usermodified)) {
                            // Grader not provided. Check that usermodified is a user who can grade.
                            // Case 1: When an assignment is reopened an empty assign_grade is created so the feedback
                            // plugin can know which attempt it's referring to. In this case, usermodifed is a student.
                            // Case 2: When an assignment's grade is overrided via the gradebook, usermodified is a grader.
                            $grader = $DB->get_record('user', array('id' => $gradebookgrade->usermodified));
                            if ($grader) {
                                $markeruserids[$grader->id] = true;
                            }
                        }
                        // Fetch any individual marker users from assign_mark records.
                        $markrecords = $DB->get_records('assign_mark', ['gradeid' => $grade->id], 'id', 'id,marker');
                        foreach ($markrecords as $markrecord) {
                            if (
                                $markrecord->marker > 0 &&
                                $markrecord->marker != $user->id &&
                                has_capability('mod/assign:grade', $this->get_context(), $markrecord->marker) &&
                                !isset($markeruserids[$markrecord->marker])
                            ) {
                                $marker = $DB->get_record('user', ['id' => $markrecord->marker]);
                                if ($marker) {
                                    $markerusers[] = $marker;
                                    $markeruserids[$marker->id] = true;
                                }
                            }
                        }
                    }
                }
            }

            $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());

            if ($grade) {
                \mod_assign\event\feedback_viewed::create_from_grade($this, $grade)->trigger();
            }
            $feedbackstatus = new assign_feedback_status(
                $gradefordisplay,
                $gradeddate,
                $grader,
                $this->get_feedback_plugins(),
                $grade,
                $this->get_course_module()->id,
                $this->get_return_action(),
                $this->get_return_params(),
                $viewfullnames,
                $gradingcontrollergrade,
                $markerusers
            );

            return $feedbackstatus;
        }
        return;
    }

    /**
     * Creates an assign_attempt_history renderable.
     *
     * @param stdClass $user the user to get the report for
     * @return assign_attempt_history renderable object
     */
    public function get_assign_attempt_history_renderable($user) {

        $allsubmissions = $this->get_all_submissions($user->id);
        $allgrades = $this->get_all_grades($user->id);

        $history = new assign_attempt_history($allsubmissions,
                                              $allgrades,
                                              $this->get_submission_plugins(),
                                              $this->get_feedback_plugins(),
                                              $this->get_course_module()->id,
                                              $this->get_return_action(),
                                              $this->get_return_params(),
                                              false,
                                              0,
                                              0);
        return $history;
    }

    /**
     * Print 2 tables of information with no action links -
     * the submission summary and the grading summary.
     *
     * @param stdClass $user the user to print the report for
     * @param bool $showlinks - Return plain text or links to the profile
     * @return string - the html summary
     */
    public function view_student_summary($user, $showlinks) {

        $o = '';

        if ($this->can_view_submission($user->id)) {
            if (has_capability('mod/assign:viewownsubmissionsummary', $this->get_context(), $user, false)) {
                // The user can view the submission summary.
                $submissionstatus = $this->get_assign_submission_status_renderable($user, $showlinks);
                $o .= $this->get_renderer()->render($submissionstatus);
            }

            // If there is a visible grade, show the feedback.
            $feedbackstatus = $this->get_assign_feedback_status_renderable($user);
            if ($feedbackstatus) {
                $o .= $this->get_renderer()->render($feedbackstatus);
            }

            // If there is more than one submission, show the history.
            $history = $this->get_assign_attempt_history_renderable($user);
            if (count($history->submissions) > 1) {
                $o .= $this->get_renderer()->render($history);
            }
        }
        return $o;
    }

    /**
     * Returns true if the submit subsission button should be shown to the user.
     *
     * @param stdClass $submission The users own submission record.
     * @param stdClass $teamsubmission The users team submission record if there is one
     * @param int $userid The user
     * @return bool
     */
    protected function show_submit_button($submission = null, $teamsubmission = null, $userid = null) {
        if (!has_capability('mod/assign:submit', $this->get_context(), $userid, false)) {
            // The user does not have the capability to submit.
            return false;
        }
        if ($teamsubmission) {
            if ($teamsubmission->status === ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
                // The assignment submission has been completed.
                return false;
            } else if ($this->submission_empty($teamsubmission)) {
                // There is nothing to submit yet.
                return false;
            } else if ($submission && $submission->status === ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
                // The user has already clicked the submit button on the team submission.
                return false;
            } else if (
                !empty($this->get_instance()->preventsubmissionnotingroup)
                && $this->get_submission_group($userid) == false
            ) {
                return false;
            }
        } else if ($submission) {
            if ($submission->status === ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
                // The assignment submission has been completed.
                return false;
            } else if ($this->submission_empty($submission)) {
                // There is nothing to submit.
                return false;
            }
        } else {
            // We've not got a valid submission or team submission.
            return false;
        }
        // Last check is that this instance allows drafts.
        return $this->get_instance()->submissiondrafts;
    }

    /**
     * Get the grades for all previous attempts.
     * For each grade - the grader is a full user record,
     * and gradefordisplay is added (rendered from grading manager).
     *
     * @param int $userid If not set, $USER->id will be used.
     * @return array $grades All grade records for this user.
     */
    protected function get_all_grades($userid) {
        global $DB, $USER, $PAGE;

        // If the userid is not null then use userid.
        if (!$userid) {
            $userid = $USER->id;
        }

        $params = array('assignment'=>$this->get_instance()->id, 'userid'=>$userid);

        $grades = $DB->get_records('assign_grades', $params, 'attemptnumber ASC');

        $gradercache = array();
        $cangrade = has_capability('mod/assign:grade', $this->get_context());

        // Show the grader's identity if 'Hide Grader' is disabled or has the 'Show Hidden Grader' capability.
        $showgradername = (
            has_capability('mod/assign:showhiddengrader', $this->context, $userid) or
            !$this->is_hidden_grader()
        );

        // Need gradingitem and advanced grading controller.
        $controller = $this->get_grading_controller($userid);

        $gradinginfo = grade_get_grades($this->get_course()->id,
                                        'mod',
                                        'assign',
                                        $this->get_instance()->id,
                                        $userid);

        $gradingitem = null;
        if (isset($gradinginfo->items[0])) {
            $gradingitem = $gradinginfo->items[0];
        }

        // The grade item does not exist when the assignment has no grade and no feedback plugin
        // writing to the gradebook, in which case there is nothing to read from the gradebook.
        $gradeitem = $this->has_grade_item() ? $this->get_grade_item() : null;
        $usergrade = $gradeitem ? $gradeitem->get_grade($userid, false) : null;

        foreach ($grades as $grade) {
            // First lookup the grader info.
            if (!$showgradername) {
                $grade->grader = null;
            } else if (isset($gradercache[$grade->grader])) {
                $grade->grader = $gradercache[$grade->grader];
            } else if ($grade->grader > 0) {
                // Not in cache - need to load the grader record.
                $grade->grader = $DB->get_record('user', array('id'=>$grade->grader));
                if ($grade->grader) {
                    $gradercache[$grade->grader->id] = $grade->grader;
                }
            }

            // The assign grade for each attempt is not stored in the gradebook.
            // We need to calculate them from assign_grade records.
            [$penalisedgrade, $deductedmark] = $this->calculate_penalised_grade($grade, $usergrade);

            // Now get the gradefordisplay.
            if ($controller) {
                // Display the penalty indicator next to the penalized grade, if applicable.
                $penaltyindicator = \core_grades\penalty_manager::show_penalty_indicator(
                    new \grade_grade([
                        'deductedmark' => $deductedmark,
                        'overridden' => $userid > 0 && $gradeitem ? $gradeitem->get_grade($userid)->overridden : 0,
                    ], false)
                );
                $decimals = $gradeitem ? $gradeitem->get_decimals() : 0;
                $gradeoutput = $penaltyindicator . format_float($penalisedgrade, $decimals);

                $grade->gradefordisplay = $controller->render_grade($PAGE, $grade->id, $gradingitem, $gradeoutput, $cangrade);
            } else {
                // We do not need user id here as the overriden grade should not affect the previous attempts.
                $grade->gradefordisplay = $this->display_grade($penalisedgrade, false, 0, 0, $deductedmark);
            }

        }

        return $grades;
    }

    /**
     * Calculate penalised grade and deducted mark.
     *
     * @param stdClass $grade The grade object
     * @param grade_grade|null $usergraderecord Optional pre-fetched grade_grade for the user.
     * @return array [$penalisedgrade, $deductedmark] the penalised grade and the deducted mark
     */
    public function calculate_penalised_grade(stdClass $grade, ?\grade_grade $usergraderecord = null): array {
        $penalisedgrade = $grade->grade;
        $deductedmark = 0;

        // No calculation needed if the grade is null or negative.
        if (is_null($penalisedgrade) || $penalisedgrade < 0) {
            return [$penalisedgrade, $deductedmark];
        }

        if ($grade->penalty > 0) {
            $deductedmark = $grade->grade * $grade->penalty / 100;
            $penalisedgrade = $grade->grade - $deductedmark;
        }

        // No grade item means no grade in the gradebook, so there are no factors to apply.
        if (!$this->has_grade_item()) {
            return [$penalisedgrade, $deductedmark];
        }

        $gradeitem = $this->get_grade_item();
        if ($usergraderecord === null) {
            $usergraderecord = $gradeitem->get_grade($grade->userid, false);
        }

        // Check whether this student's grade still requires the legacy penalty calculation.
        // A course-level freeze can contain both legacy and correctly calculated grades.
        $requireslegacypenalty = $usergraderecord
            && \core_grades\penalty_manager::is_frozen_for_legacy_penalty($this->get_course()->id)
            && \core_grades\penalty_manager::requires_legacy_penalty_calculation(
                $usergraderecord,
                \core_grades\penalty_manager::get_authoritative_user_grades($gradeitem),
                $gradeitem
            );

        if (!$requireslegacypenalty) {
            // Apply the grade-item factors so the returned grade matches the
            // final grade stored in the gradebook.
            $penalisedgrade = \core_grades\penalty_manager::apply_grade_item_factors(
                $penalisedgrade,
                $gradeitem,
                $usergraderecord
            );
        }
        return [$penalisedgrade, $deductedmark];
    }

    /**
     * Get the submissions for all previous attempts.
     *
     * @param int $userid If not set, $USER->id will be used.
     * @return array $submissions All submission records for this user (or group).
     */
    public function get_all_submissions($userid) {
        global $DB, $USER;

        // If the userid is not null then use userid.
        if (!$userid) {
            $userid = $USER->id;
        }

        $params = array();

        if ($this->get_instance()->teamsubmission) {
            $groupid = 0;
            $group = $this->get_submission_group($userid);
            if ($group) {
                $groupid = $group->id;
            }

            // Params to get the group submissions.
            $params = array('assignment'=>$this->get_instance()->id, 'groupid'=>$groupid, 'userid'=>0);
        } else {
            // Params to get the user submissions.
            $params = array('assignment'=>$this->get_instance()->id, 'userid'=>$userid);
        }

        // Return the submissions ordered by attempt.
        $submissions = $DB->get_records('assign_submission', $params, 'attemptnumber ASC');

        return $submissions;
    }

    /**
     * Creates an assign_grading_summary renderable.
     *
     * @param mixed $activitygroup int|null the group for calculating the grading summary (if null the function will determine it)
     * @return assign_grading_summary renderable object
     */
    public function get_assign_grading_summary_renderable($activitygroup = null) {

        $instance = $this->get_default_instance(); // Grading summary requires the raw dates, regardless of relativedates mode.
        $cm = $this->get_course_module();
        $course = $this->get_course();

        $draft = ASSIGN_SUBMISSION_STATUS_DRAFT;
        $submitted = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        $isvisible = $cm->visible;

        if ($activitygroup === null) {
            $activitygroup = groups_get_activity_group($cm);
        }

        if ($instance->teamsubmission) {
            $warnofungroupedusers = assign_grading_summary::WARN_GROUPS_NO;
            $defaultteammembers = $this->get_submission_group_members(0, true);
            if (count($defaultteammembers) > 0) {
                if ($instance->preventsubmissionnotingroup) {
                    $warnofungroupedusers = assign_grading_summary::WARN_GROUPS_REQUIRED;
                } else {
                    $warnofungroupedusers = assign_grading_summary::WARN_GROUPS_OPTIONAL;
                }
            }

            $summary = new assign_grading_summary(
                $this->count_teams($activitygroup),
                $instance->submissiondrafts,
                $this->count_submissions_with_status($draft, $activitygroup),
                $this->is_any_submission_plugin_enabled(),
                $this->count_submissions_with_status($submitted, $activitygroup),
                $this->get_cutoffdate($activitygroup),
                $this->get_duedate($activitygroup),
                $this->get_timelimit($activitygroup),
                $this->get_course_module()->id,
                $this->count_submissions_need_grading($activitygroup),
                $instance->teamsubmission,
                $warnofungroupedusers,
                $course->relativedatesmode,
                $course->startdate,
                $this->can_grade(),
                $isvisible,
                $this->get_course_module()
            );
        } else {
            // The active group has already been updated in groups_print_activity_menu().
            $countparticipants = $this->count_participants($activitygroup);
            $summary = new assign_grading_summary(
                $countparticipants,
                $instance->submissiondrafts,
                $this->count_submissions_with_status($draft, $activitygroup),
                $this->is_any_submission_plugin_enabled(),
                $this->count_submissions_with_status($submitted, $activitygroup),
                $this->get_cutoffdate($activitygroup),
                $this->get_duedate($activitygroup),
                $this->get_timelimit($activitygroup),
                $this->get_course_module()->id,
                $this->count_submissions_need_grading($activitygroup),
                $instance->teamsubmission,
                assign_grading_summary::WARN_GROUPS_NO,
                $course->relativedatesmode,
                $course->startdate,
                $this->can_grade(),
                $isvisible,
                $this->get_course_module()
            );
        }

        return $summary;
    }

    /**
     * Helper function to allow up to fetch the group overrides via one query as opposed to many calls.
     *
     * @param int $activitygroup The group we want to check the overrides of
     * @return mixed Can return either a fetched DB object, local object or false
     */
    private function get_override_data(int $activitygroup) {
        global $DB;

        $instanceid = $this->get_instance()->id;
        $cachekey = "$instanceid-$activitygroup";
        if (isset($this->overridedata[$cachekey])) {
            return $this->overridedata[$cachekey];
        }

        $params = ['groupid' => $activitygroup, 'assignid' => $instanceid];
        $this->overridedata[$cachekey] = $DB->get_record('assign_overrides', $params);
        return $this->overridedata[$cachekey];
    }

    /**
     * Return group override duedate.
     *
     * @param int $activitygroup Activity active group
     * @return int $duedate
     */
    private function get_duedate($activitygroup = null) {
        if ($activitygroup === null) {
            $activitygroup = groups_get_activity_group($this->get_course_module());
        }
        if ($this->can_view_grades() && !empty($activitygroup)) {
            $groupoverride = $this->get_override_data($activitygroup);
            if (!empty($groupoverride->duedate)) {
                return $groupoverride->duedate;
            }
        }
        return $this->get_instance()->duedate;
    }

    /**
     * Return group override timelimit.
     *
     * @param null|int $activitygroup Activity active group
     * @return int $timelimit
     */
    private function get_timelimit(?int $activitygroup = null): int {
        if ($activitygroup === null) {
            $activitygroup = groups_get_activity_group($this->get_course_module());
        }
        if ($this->can_view_grades() && !empty($activitygroup)) {
            $groupoverride = $this->get_override_data($activitygroup);
            if (!empty($groupoverride->timelimit)) {
                return $groupoverride->timelimit;
            }
        }
        return $this->get_instance()->timelimit;
    }

    /**
     * Return group override cutoffdate.
     *
     * @param null|int $activitygroup Activity active group
     * @return int $cutoffdate
     */
    private function get_cutoffdate(?int $activitygroup = null): int {
        if ($activitygroup === null) {
            $activitygroup = groups_get_activity_group($this->get_course_module());
        }
        if ($this->can_view_grades() && !empty($activitygroup)) {
            $groupoverride = $this->get_override_data($activitygroup);
            if (!empty($groupoverride->cutoffdate)) {
                return $groupoverride->cutoffdate;
            }
        }
        return $this->get_instance()->cutoffdate;
    }

    /**
     * View submissions page (contains details of current submission).
     *
     * @return string
     */
    protected function view_submission_page() {
        global $CFG, $DB, $USER, $PAGE;

        $instance = $this->get_instance();

        $this->add_grade_notices();

        $o = '';

        $postfix = '';
        if ($this->has_visible_attachments() && (!$this->get_instance($USER->id)->submissionattachments)) {
            $postfix = $this->render_area_files('mod_assign', ASSIGN_INTROATTACHMENT_FILEAREA, 0);
        }

        $o .= $this->get_renderer()->render(new assign_header($instance,
                                                      $this->get_context(),
                                                      $this->show_intro(),
                                                      $this->get_course_module()->id,
                                                      '', '', $postfix));

        // Display plugin specific headers.
        $plugins = array_merge($this->get_submission_plugins(), $this->get_feedback_plugins());
        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $o .= $this->get_renderer()->render(new assign_plugin_header($plugin));
            }
        }

        if ($this->can_view_grades()) {
            $markingworkflow =
                property_exists($this->get_instance(), 'markingworkflow') &&
                $this->get_instance()->markingworkflow == '1' &&
                $this->is_user_allocated_marker($USER->id);
            $actionbuttons = new \mod_assign\output\actionmenu($this->get_course_module()->id, $markingworkflow);
            $o .= $this->get_renderer()->submission_actionmenu($actionbuttons);

            $summary = $this->get_assign_grading_summary_renderable();
            $o .= $this->get_renderer()->render($summary);
        }

        if ($this->can_view_submission($USER->id)) {
            $o .= $this->view_submission_action_bar($instance, $USER);
            $o .= $this->view_student_summary($USER, true);
        }

        $o .= $this->view_footer();

        \mod_assign\event\submission_status_viewed::create_from_assign($this)->trigger();

        return $o;
    }

    /**
     * The action bar displayed in the submissions page.
     *
     * @param stdClass $instance The settings for the current instance of this assignment
     * @param stdClass $user The user to print the action bar for
     * @return string
     */
    public function view_submission_action_bar(stdClass $instance, stdClass $user): string {
        $submission = $this->get_user_submission($user->id, false);
        // Figure out if we are team or solitary submission.
        $teamsubmission = null;
        if ($instance->teamsubmission) {
            $teamsubmission = $this->get_group_submission($user->id, 0, false);
        }

        $showsubmit = ($this->submissions_open($user->id)
            && $this->show_submit_button($submission, $teamsubmission, $user->id));
        $showedit = ($this->is_any_submission_plugin_enabled()) && $this->can_edit_submission($user->id);

        // The method get_group_submission() says that it returns a stdClass, but it can return false >_>.
        if ($teamsubmission === false) {
            $teamsubmission = new stdClass();
        }
        // Same goes for get_user_submission().
        if ($submission === false) {
            $submission = new stdClass();
        }
        $actionbuttons = new \mod_assign\output\user_submission_actionmenu(
            $this->get_course_module()->id,
            $showsubmit,
            $showedit,
            $submission,
            $teamsubmission,
            $instance->timelimit
        );

        return $this->get_renderer()->render($actionbuttons);
    }

    /**
     * Convert the final raw grade(s) in the grading table for the gradebook.
     *
     * @param stdClass $grade
     * @return array
     */
    protected function convert_grade_for_gradebook(stdClass $grade) {
        $gradebookgrade = array();
        if ($grade->grade >= 0) {
            $gradebookgrade['rawgrade'] = $grade->grade;
        }
        // Allow "no grade" to be chosen.
        if ($grade->grade == -1) {
            $gradebookgrade['rawgrade'] = NULL;
        }
        $gradebookgrade['userid'] = $grade->userid;
        $gradebookgrade['usermodified'] = $grade->grader;
        $gradebookgrade['datesubmitted'] = null;
        $gradebookgrade['dategraded'] = $grade->timemodified;
        if (isset($grade->feedbackformat)) {
            $gradebookgrade['feedbackformat'] = $grade->feedbackformat;
        }
        if (isset($grade->feedbacktext)) {
            $gradebookgrade['feedback'] = $grade->feedbacktext;
        }
        if (isset($grade->feedbackfiles)) {
            $gradebookgrade['feedbackfiles'] = $grade->feedbackfiles;
        }

        return $gradebookgrade;
    }

    /**
     * Convert submission details for the gradebook.
     *
     * @param stdClass $submission
     * @return array
     */
    protected function convert_submission_for_gradebook(stdClass $submission) {
        $gradebookgrade = array();

        $gradebookgrade['userid'] = $submission->userid;
        $gradebookgrade['usermodified'] = $submission->userid;
        $gradebookgrade['datesubmitted'] = $submission->timemodified;

        return $gradebookgrade;
    }

    /**
     * Update grades in the gradebook.
     *
     * @param mixed $submission stdClass|null
     * @param mixed $grade stdClass|null
     * @return bool
     */
    protected function gradebook_item_update($submission=null, $grade=null) {
        global $CFG;

        require_once($CFG->dirroot.'/mod/assign/lib.php');
        // Do not push grade to gradebook if blind marking is active as
        // the gradebook would reveal the students.
        if ($this->is_blind_marking() && !$this->is_marking_anonymous()) {
            return false;
        }

        // If marking workflow is enabled and grade is not released then remove any grade that may exist in the gradebook.
        if ($this->get_instance()->markingworkflow && !empty($grade) &&
                $this->get_grading_status($grade->userid) != ASSIGN_MARKING_WORKFLOW_STATE_RELEASED) {
            // Remove the grade (if it exists) from the gradebook as it is not 'final'.
            $grade->grade = -1;
            $grade->feedbacktext = '';
            $grade->feebackfiles = [];
        }

        if ($submission != null) {
            if ($submission->userid == 0) {
                // This is a group submission update.
                $team = groups_get_members($submission->groupid, 'u.id');

                foreach ($team as $member) {
                    $membersubmission = clone $submission;
                    $membersubmission->groupid = 0;
                    $membersubmission->userid = $member->id;
                    $this->gradebook_item_update($membersubmission, null);
                }
                return;
            }

            $gradebookgrade = $this->convert_submission_for_gradebook($submission);

        } else {
            $gradebookgrade = $this->convert_grade_for_gradebook($grade);
        }
        // Grading is disabled (locked/overridden in the gradebook), return. Don't also check the
        // workflow state here: by this point it may have just been set to released (see above), and
        // re-checking it against the current user's capability could block the very push that
        // releasing is meant to trigger.
        if ($this->grading_disabled($gradebookgrade['userid'], false)) {
            return false;
        }
        $assign = clone $this->get_instance();
        $assign->cmidnumber = $this->get_course_module()->idnumber;
        // Set assign gradebook feedback plugin status (enabled and visible).
        $assign->gradefeedbackenabled = $this->is_gradebook_feedback_enabled();
        return assign_grade_item_update($assign, $gradebookgrade) == GRADE_UPDATE_OK;
    }

    /**
     * Update team submission.
     *
     * @param stdClass $submission
     * @param int $userid
     * @param bool $updatetime
     * @return bool
     */
    protected function update_team_submission(stdClass $submission, $userid, $updatetime) {
        global $DB;

        if ($updatetime) {
            $submission->timemodified = \core\di::get(\core\clock::class)->time();
        }

        // First update the submission for the current user.
        $mysubmission = $this->get_user_submission($userid, true, $submission->attemptnumber);
        $mysubmission->status = $submission->status;

        $this->update_submission($mysubmission, 0, $updatetime, false);

        // Now check the team settings to see if this assignment qualifies as submitted or draft.
        $team = $this->get_submission_group_members($submission->groupid, true);

        $allsubmitted = true;
        $anysubmitted = false;
        $result = true;
        if (!in_array($submission->status, [ASSIGN_SUBMISSION_STATUS_NEW, ASSIGN_SUBMISSION_STATUS_REOPENED])) {
            foreach ($team as $member) {
                $membersubmission = $this->get_user_submission($member->id, false, $submission->attemptnumber);

                // If no submission found for team member and member is active then everyone has not submitted.
                if (!$membersubmission || $membersubmission->status != ASSIGN_SUBMISSION_STATUS_SUBMITTED
                        && ($this->is_active_user($member->id))) {
                    $allsubmitted = false;
                    if ($anysubmitted) {
                        break;
                    }
                } else {
                    $anysubmitted = true;
                }
            }
            if ($this->get_instance()->requireallteammemberssubmit) {
                if ($allsubmitted) {
                    $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
                } else {
                    $submission->status = ASSIGN_SUBMISSION_STATUS_DRAFT;
                }
                $result = $DB->update_record('assign_submission', $submission);
            } else {
                if ($anysubmitted) {
                    $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
                } else {
                    $submission->status = ASSIGN_SUBMISSION_STATUS_DRAFT;
                }
                $result = $DB->update_record('assign_submission', $submission);
            }
        } else {
            // Set the group submission to reopened.
            foreach ($team as $member) {
                $membersubmission = $this->get_user_submission($member->id, true, $submission->attemptnumber);
                $membersubmission->status = $submission->status;
                $result = $DB->update_record('assign_submission', $membersubmission) && $result;
            }
            $result = $DB->update_record('assign_submission', $submission) && $result;
        }

        $this->gradebook_item_update($submission);
        return $result;
    }

    /**
     * Update grades in the gradebook based on submission time.
     *
     * @param stdClass $submission
     * @param int $userid
     * @param bool $updatetime
     * @param bool $teamsubmission
     * @return bool
     */
    protected function update_submission(stdClass $submission, $userid, $updatetime, $teamsubmission) {
        global $DB;

        if ($teamsubmission) {
            return $this->update_team_submission($submission, $userid, $updatetime);
        }

        if ($updatetime) {
            $submission->timemodified = \core\di::get(\core\clock::class)->time();
        }
        $result= $DB->update_record('assign_submission', $submission);
        if ($result) {
            $this->gradebook_item_update($submission);
        }
        return $result;
    }

    /**
     * Is this assignment open for submissions?
     *
     * Check the due date,
     * prevent late submissions,
     * has this person already submitted,
     * is the assignment locked?
     *
     * @param int $userid - Optional userid so we can see if a different user can submit
     * @param bool $skipenrolled - Skip enrollment checks (because they have been done already)
     * @param stdClass $submission - Pre-fetched submission record (or false to fetch it)
     * @param stdClass $flags - Pre-fetched user flags record (or false to fetch it)
     * @param stdClass $gradinginfo - Pre-fetched user gradinginfo record (or false to fetch it)
     * @return bool
     */
    public function submissions_open($userid = 0,
                                     $skipenrolled = false,
                                     $submission = false,
                                     $flags = false,
                                     $gradinginfo = false) {
        global $USER;

        if (!$userid) {
            $userid = $USER->id;
        }

        // Include overrides for current user into consideration.
        $this->update_effective_access($userid);

        $time = \core\di::get(\core\clock::class)->time();
        $dateopen = true;
        $finaldate = false;
        $instance = $this->get_instance($userid);
        if ($instance->cutoffdate) {
            $finaldate = $instance->cutoffdate;
        }

        if ($flags === false) {
            $flags = $this->get_user_flags($userid, false);
        }
        if ($flags && $flags->locked) {
            return false;
        }

        // User extensions.
        if ($finaldate) {
            if ($flags && $flags->extensionduedate) {
                // Extension can be before cut off date.
                if ($flags->extensionduedate > $finaldate) {
                    $finaldate = $flags->extensionduedate;
                }
            }
        }

        if ($finaldate) {
            $dateopen = ($instance->allowsubmissionsfromdate <= $time && $time <= $finaldate);
        } else {
            $dateopen = ($instance->allowsubmissionsfromdate <= $time);
        }

        if (!$dateopen) {
            return false;
        }

        // Now check if this user has already submitted etc.
        if (!$skipenrolled && !is_enrolled($this->get_course_context(), $userid)) {
            return false;
        }
        // Note you can pass null for submission and it will not be fetched.
        if ($submission === false) {
            if ($instance->teamsubmission) {
                $submission = $this->get_group_submission($userid, 0, false);
            } else {
                $submission = $this->get_user_submission($userid, false);
            }
        }
        if ($submission) {

            if ($instance->submissiondrafts && $submission->status == ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
                // Drafts are tracked and the student has submitted the assignment.
                return false;
            }
        }

        // See if this user grade is locked in the gradebook.
        if ($gradinginfo === false) {
            $gradinginfo = grade_get_grades(
                $this->get_course()->id,
                'mod',
                'assign',
                $instance->id,
                [$userid],
            );
        }
        if ($gradinginfo &&
                isset($gradinginfo->items[0]->grades[$userid]) &&
                $gradinginfo->items[0]->grades[$userid]->locked) {
            return false;
        }

        return true;
    }

    /**
     * Render the files in file area.
     *
     * @param string $component
     * @param string $area
     * @param int $submissionid
     * @return string
     */
    public function render_area_files($component, $area, $submissionid) {
        global $USER;

        return $this->get_renderer()->assign_files($this->context, $submissionid, $area, $component,
                                                   $this->course, $this->coursemodule);

    }

    /**
     * Capability check to make sure this grader can edit this submission.
     *
     * @param int $userid - The user whose submission is to be edited
     * @param int $graderid (optional) - The user who will do the editing (default to $USER->id).
     * @return bool
     */
    public function can_edit_submission($userid, $graderid = 0) {
        global $USER;

        if (empty($graderid)) {
            $graderid = $USER->id;
        }

        $instance = $this->get_instance();
        if ($userid == $graderid &&
            $instance->teamsubmission &&
            $instance->preventsubmissionnotingroup &&
            $this->get_submission_group($userid) == false) {
            return false;
        }

        if ($userid == $graderid) {
            if (
                $this->submissions_open($userid)
                && has_capability('mod/assign:submit', $this->context, $graderid, false)
            ) {
                // User can edit their own submission.
                return true;
            } else {
                // We need to return here because editothersubmission should never apply to a users own submission.
                return false;
            }
        }

        if (!has_capability('mod/assign:editothersubmission', $this->context, $graderid)) {
            return false;
        }

        $cm = $this->get_course_module();
        if (groups_get_activity_groupmode($cm) == SEPARATEGROUPS &&
                !has_capability('moodle/site:accessallgroups', $this->context, $graderid)) {
            $sharedgroupmembers = $this->get_shared_group_members($cm, $graderid);
            return in_array($userid, $sharedgroupmembers);
        }
        return true;
    }

    /**
     * Returns IDs of the users who share group membership with the specified user.
     *
     * @param stdClass|cm_info $cm Course-module
     * @param int $userid User ID
     * @return array An array of ID of users.
     */
    public function get_shared_group_members($cm, $userid) {
        if (!isset($this->sharedgroupmembers[$userid])) {
            $this->sharedgroupmembers[$userid] = array();
            if ($members = groups_get_activity_shared_group_members($cm, $userid)) {
                $this->sharedgroupmembers[$userid] = array_keys($members);
            }
        }

        return $this->sharedgroupmembers[$userid];
    }

    /**
     * Returns a list of teachers that should be grading given submission.
     *
     * @param int $userid The submission to grade
     * @return array
     */
    protected function get_graders($userid) {
        // Potential graders should be active users only.
        $potentialgraders = get_enrolled_users($this->context, "mod/assign:grade", null, 'u.*', null, null, null, true);

        $graders = array();
        if (groups_get_activity_groupmode($this->get_course_module()) == SEPARATEGROUPS) {
            if ($groups = groups_get_all_groups($this->get_course()->id, $userid, $this->get_course_module()->groupingid)) {
                foreach ($groups as $group) {
                    foreach ($potentialgraders as $grader) {
                        if ($grader->id == $userid) {
                            // Do not send self.
                            continue;
                        }
                        if (groups_is_member($group->id, $grader->id)) {
                            $graders[$grader->id] = $grader;
                        }
                    }
                }
            } else {
                // User not in group, try to find graders without group.
                foreach ($potentialgraders as $grader) {
                    if ($grader->id == $userid) {
                        // Do not send self.
                        continue;
                    }
                    if (!groups_has_membership($this->get_course_module(), $grader->id)) {
                        $graders[$grader->id] = $grader;
                    }
                }
            }
        } else {
            foreach ($potentialgraders as $grader) {
                if ($grader->id == $userid) {
                    // Do not send self.
                    continue;
                }
                // Must be enrolled.
                if (is_enrolled($this->get_course_context(), $grader->id)) {
                    $graders[$grader->id] = $grader;
                }
            }
        }
        return $graders;
    }

    /**
     * Returns a list of users that should receive notification about given submission.
     *
     * @param int $userid The submission to grade
     * @return array
     */
    protected function get_notifiable_users($userid) {
        // Potential users should be active users only.
        $potentialusers = get_enrolled_users($this->context, "mod/assign:receivegradernotifications",
                                             null, 'u.*', null, null, null, true);

        $notifiableusers = array();
        if (groups_get_activity_groupmode($this->get_course_module()) == SEPARATEGROUPS) {
            if ($groups = groups_get_all_groups($this->get_course()->id, $userid, $this->get_course_module()->groupingid)) {
                foreach ($groups as $group) {
                    foreach ($potentialusers as $potentialuser) {
                        if ($potentialuser->id == $userid) {
                            // Do not send self.
                            continue;
                        }
                        if (groups_is_member($group->id, $potentialuser->id)) {
                            $notifiableusers[$potentialuser->id] = $potentialuser;
                        }
                    }
                }
            } else {
                // User not in group, try to find graders without group.
                foreach ($potentialusers as $potentialuser) {
                    if ($potentialuser->id == $userid) {
                        // Do not send self.
                        continue;
                    }
                    if (!groups_has_membership($this->get_course_module(), $potentialuser->id)) {
                        $notifiableusers[$potentialuser->id] = $potentialuser;
                    }
                }
            }
        } else {
            foreach ($potentialusers as $potentialuser) {
                if ($potentialuser->id == $userid) {
                    // Do not send self.
                    continue;
                }
                // Must be enrolled.
                if (is_enrolled($this->get_course_context(), $potentialuser->id)) {
                    $notifiableusers[$potentialuser->id] = $potentialuser;
                }
            }
        }
        return $notifiableusers;
    }

    /**
     * Message someone about something (static so it can be called from cron).
     *
     * @param stdClass $userfrom
     * @param stdClass $userto
     * @param string $messagetype
     * @param string $eventtype
     * @param int $updatetime
     * @param stdClass $coursemodule
     * @param context $context
     * @param stdClass $course
     * @param string $modulename - no longer used.
     * @param string $assignmentname
     * @param bool $blindmarking
     * @param int $uniqueidforuser
     * @param array $extrainfo extra values to pass to any language strings or templates used in preparing the message.
     * @return void
     */
    public static function send_assignment_notification($userfrom,
                                                        $userto,
                                                        $messagetype,
                                                        $eventtype,
                                                        $updatetime,
                                                        $coursemodule,
                                                        $context,
                                                        $course,
                                                        $modulename,
                                                        $assignmentname,
                                                        $blindmarking,
                                                        $uniqueidforuser,
                                                        $extrainfo = []) {
        global $CFG, $PAGE;

        // We put more data into info that is used by the default language strings,
        // so that there is more flexibility for organisations that want to use
        // Language Customisation to customise the messages.

        // Information about the sender - normally the user who performed the action.
        $info = new stdClass();
        if ($blindmarking) {
            $userfrom = clone($userfrom);
            $info->username = get_string('participant', 'assign') . ' ' . $uniqueidforuser;
            $userfrom->firstname = get_string('participant', 'assign');
            $userfrom->lastname = $uniqueidforuser;
            $userfrom->email = $CFG->noreplyaddress;
        } else {
            $info->username = core_user::get_fullname($userfrom, $context, ['override' => true]);
        }

        // Information about the recipient (for greeting, etc.).
        $info->recipentname = core_user::get_fullname($userto, $context, ['override' => true]);

        // Information about the assignment.
        $info->assignment = format_string($assignmentname, true, ['context' => $context]);
        $info->url = $CFG->wwwroot . '/mod/assign/view.php?id=' . $coursemodule->id;
        // Note: URLs here avoid the & character to avoid escaping issues between text and HTML messages.
        $info->assignmentlink  = '<a href="' . $info->url . '">' . s($info->assignment) . ' report</a>';
        $info->assigncmid = $coursemodule->id;

        // Information about the course.
        $info->courseshortname = format_string($course->shortname, true, ['context' => $context]);
        $info->coursefullname = format_string($course->fullname, true, ['context' => $context]);
        // Note: URLs here avoid the & character to avoid escaping issues between text and HTML messages.
        $info->courseurl = $CFG->wwwroot . '/course/view.php?id=' . $course->id;
        $info->courseassignsurl = $CFG->wwwroot . '/mod/assign/index.php?id=' . $course->id;

        // Time of the action.
        $info->timeupdated = userdate($updatetime);

        // Other data passed in.
        $info = (object) array_merge((array) $info, $extrainfo);

        // Since format_string returns text with HTML characters escaped,
        // we need to un-escape before including in the plain text email and subject line.
        // (Test with a course or assignment called "Escaping & unescaping" to understand).
        $plaintextinfo = clone $info;
        $plaintextinfo->assignment = html_entity_decode($info->assignment);
        $plaintextinfo->courseshortname = html_entity_decode($info->courseshortname);
        $plaintextinfo->coursefullname = html_entity_decode($info->coursefullname);

        // Prepare the message subject and bodies.
        $postsubject = get_string($messagetype . 'small', 'assign', $plaintextinfo);
        $smsmessage = get_string($messagetype . 'sms', 'assign', $plaintextinfo);

        $renderer = $PAGE->get_renderer('mod_assign');
        $context = clone $plaintextinfo;
        $context->messagetext = get_string($messagetype . 'text', 'assign', $plaintextinfo);
        // Mustache strips off all training whitespace, but we want a newline at the end.
        $posttext = $renderer->render_from_template(
            'mod_assign/messages/notification_text', $context) . "\n";

        $posthtml = '';
        if ($userto->mailformat == 1) {
            $context = clone $info;
            $context->messagehtml = get_string($messagetype . 'html', 'assign', $info);
            $posthtml = $renderer->render_from_template(
                'mod_assign/messages/notification_html', $context);
        }

        // Build the message object.
        $eventdata = new \core\message\message();
        $eventdata->courseid         = $course->id;
        $eventdata->modulename       = 'assign';
        $eventdata->userfrom         = $userfrom;
        $eventdata->userto           = $userto;
        $eventdata->subject          = $postsubject;
        $eventdata->fullmessage      = $posttext;
        $eventdata->fullmessageformat = FORMAT_PLAIN;
        $eventdata->fullmessagehtml  = $posthtml;
        $eventdata->fullmessagesms   = $smsmessage;
        $eventdata->smallmessage     = $postsubject;

        $eventdata->name            = $eventtype;
        $eventdata->component       = 'mod_assign';
        $eventdata->notification    = 1;
        $eventdata->contexturl      = $info->url;
        $eventdata->contexturlname  = $info->assignment;
        $customdata = [
            'cmid' => $coursemodule->id,
            'instance' => $coursemodule->instance,
            'messagetype' => $messagetype,
            'blindmarking' => $blindmarking,
            'uniqueidforuser' => $uniqueidforuser,
        ];
        // Check if the userfrom is real and visible.
        if (!empty($userfrom->id) && core_user::is_real_user($userfrom->id)) {
            $userpicture = new user_picture($userfrom);
            $userpicture->size = 1; // Use f1 size.
            $userpicture->includetoken = $userto->id; // Generate an out-of-session token for the user receiving the message.
            $customdata['notificationiconurl'] = $userpicture->get_url($PAGE)->out(false);
        }
        $eventdata->customdata = $customdata;

        message_send($eventdata);
    }

    /**
     * Message someone about something.
     *
     * @param stdClass $userfrom
     * @param stdClass $userto
     * @param string $messagetype
     * @param string $eventtype
     * @param int $updatetime
     * @param array $extrainfo extra values to pass to any language strings or templates used in preparing the message.
     * @return void
     */
    public function send_notification($userfrom, $userto, $messagetype, $eventtype, $updatetime, $extrainfo = []) {
        global $USER;
        $userid = core_user::is_real_user($userfrom->id) ? $userfrom->id : $USER->id;
        $uniqueid = $this->get_uniqueid_for_user($userid);
        $oldforcelang = force_current_language($userto->lang);
        self::send_assignment_notification($userfrom,
                                           $userto,
                                           $messagetype,
                                           $eventtype,
                                           $updatetime,
                                           $this->get_course_module(),
                                           $this->get_context(),
                                           $this->get_course(),
                                           $this->get_module_name(),
                                           $this->get_instance()->name,
                                           $this->is_blind_marking(),
                                           $uniqueid,
                                           $extrainfo);
        force_current_language($oldforcelang);
    }

    /**
     * Notify student upon successful submission copy.
     *
     * @param stdClass $submission
     * @return void
     */
    protected function notify_student_submission_copied(stdClass $submission) {
        global $DB, $USER;

        $adminconfig = $this->get_admin_config();
        // Use the same setting for this - no need for another one.
        if (empty($adminconfig->submissionreceipts)) {
            // No need to do anything.
            return;
        }
        if ($submission->userid) {
            $user = $DB->get_record('user', array('id'=>$submission->userid), '*', MUST_EXIST);
        } else {
            $user = $USER;
        }
        $this->send_notification($user,
                                 $user,
                                 'submissioncopied',
                                 'assign_notification',
                                 $submission->timemodified);
    }
    /**
     * Notify student upon successful submission.
     *
     * @param stdClass $submission
     * @return void
     */
    protected function notify_student_submission_receipt(stdClass $submission) {
        global $DB, $USER;

        $adminconfig = $this->get_admin_config();
        if (empty($adminconfig->submissionreceipts)) {
            // No need to do anything.
            return;
        }
        if ($submission->userid) {
            $user = $DB->get_record('user', array('id'=>$submission->userid), '*', MUST_EXIST);
        } else {
            $user = $USER;
        }
        // Prepare extra data for submission receipt notification.
        $oldforcelang = force_current_language($user->lang);
        $extrainfo = $this->get_submission_summaries_for_messages($submission);
        force_current_language($oldforcelang);
        if ($submission->userid == $USER->id) {
            $this->send_notification(core_user::get_noreply_user(),
                                     $user,
                                     'submissionreceipt',
                                     'assign_notification',
                                     $submission->timemodified,
                                     $extrainfo);
        } else {
            $this->send_notification($USER,
                                     $user,
                                     'submissionreceiptother',
                                     'assign_notification',
                                     $submission->timemodified,
                                     $extrainfo);
        }
    }

    /**
     * Produce a summary of a submission that can be used in messages.
     *
     * This function iterates through all enabled submission plugins and calls their
     * `get_submission_summary` method (if implemented). It aggregates the results
     * into a formatted summary string.
     *
     * @param stdClass $submission the submission the message is about. Row from assign_submission table.
     * @return string[] with two elements:
     *      'submissionsummarytext' => a plain text summary,
     *      'submissionsummaryhtml' => an HTML summary.
     */
    protected function get_submission_summaries_for_messages(stdClass $submission): array {
        $textsummaries = [];
        $htmlsummaries = [];
        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                [$textsummary, $htmlsummary] = $plugin->submission_summary_for_messages($submission);
                if ($textsummary) {
                    $textsummaries[] = $textsummary;
                }
                if ($htmlsummary) {
                    $htmlsummaries[] = $htmlsummary;
                }
            }
        }

        $textsummary = '';
        if ($textsummaries) {
            $textsummary = get_string('submissioncontains', 'assign') . "\n\n" .
                implode("\n", $textsummaries);
        }

        $htmlsummary = '';
        if ($htmlsummaries) {
            $htmlsummary = html_writer::tag('h2', get_string('submissioncontains', 'assign')) .
                implode('', $htmlsummaries);
        }

        return [
            'submissionsummarytext' => $textsummary,
            'submissionsummaryhtml' => $htmlsummary,
        ];
    }

    /**
     * Send notifications to graders upon student submissions.
     *
     * @param stdClass $submission
     * @return void
     */
    protected function notify_graders(stdClass $submission) {
        global $DB, $USER;

        $instance = $this->get_instance();

        $late = $instance->duedate && ($instance->duedate < \core\di::get(\core\clock::class)->time());

        if (!$instance->sendnotifications && !($late && $instance->sendlatenotifications)) {
            // No need to do anything.
            return;
        }

        if ($submission->userid) {
            $user = $DB->get_record('user', array('id'=>$submission->userid), '*', MUST_EXIST);
        } else {
            $user = $USER;
        }

        if ($notifyusers = $this->get_notifiable_users($user->id)) {
            foreach ($notifyusers as $notifyuser) {
                $this->send_notification($user,
                                         $notifyuser,
                                         'gradersubmissionupdated',
                                         'assign_notification',
                                         $submission->timemodified);
            }
        }
    }

    /**
     * Submit a submission for grading.
     *
     * This method does all the normal checks, then calls {@see submit_submission()}
     * to actually update the submission in the database, and trigger all the necessary
     * actions.
     *
     * @param stdClass $data - The form data
     * @param array $notices - Not actually used. Was meant to be pass-by-reference to return errors,
     *    but was not passed by reference, and changing this now causes errors because PHP.
     * @return bool Return false if the submission was not submitted.
     */
    public function submit_for_grading($data, $notices) {
        global $USER;

        $userid = $USER->id;
        if (!empty($data->userid)) {
            $userid = $data->userid;
        }
        // Need submit permission to submit an assignment.
        if ($userid == $USER->id) {
            require_capability('mod/assign:submit', $this->context);
        } else {
            if (!$this->can_edit_submission($userid, $USER->id)) {
                throw new \moodle_exception('nopermission');
            }
        }

        $instance = $this->get_instance();

        if ($instance->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, true);
        } else {
            $submission = $this->get_user_submission($userid, true);
        }

        if (!$this->submissions_open($userid)) {
            return false;
        }

        $adminconfig = $this->get_admin_config();

        $submissionstatement = '';
        if ($instance->requiresubmissionstatement) {
            $submissionstatement = $this->get_submissionstatement($adminconfig, $instance, $this->context);
        }

        if (!empty($submissionstatement) && $instance->requiresubmissionstatement
                && empty($data->submissionstatement) && $USER->id == $userid) {
            return false;
        }

        if ($submission->status != ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
            if (!empty($data->submissionstatement) && $USER->id == $userid) {
                \mod_assign\event\statement_accepted::create_from_submission($this, $submission)->trigger();
            }

            $this->submit_submission($submission, $userid);

            return true;
        }
        return false;
    }

    /**
     * Actually submit a submission - do all necessary DB updates, send notifications, log etc.
     *
     * This method does not do any checks and is intended only for backend use. When the user
     * submits from the interface, {@see submit_for_grading} should be called.
     *
     * @param stdClass $submission the submission.
     * @param int $userid the user submitting (only an issue for group submissions).
     */
    public function submit_submission(stdClass $submission, int $userid): void {
        $instance = $this->get_instance();

        // Give each submission plugin a chance to process the submission.
        $plugins = $this->get_submission_plugins();
        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->submit_for_grading($submission);
            }
        }

        $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        $this->update_submission($submission, $userid, true, $instance->teamsubmission);
        $completion = new completion_info($this->get_course());
        if ($completion->is_enabled($this->get_course_module()) && $instance->completionsubmit) {
            $this->update_activity_completion_records($instance->teamsubmission,
                $instance->requireallteammemberssubmit,
                $submission,
                $userid,
                COMPLETION_COMPLETE,
                $completion);
        }

        $this->notify_graders($submission);
        $this->notify_student_submission_receipt($submission);

        \mod_assign\event\assessable_submitted::create_from_submission($this, $submission, false)->trigger();
    }

    /**
     * A students submission is submitted for grading by a teacher.
     *
     * @param moodleform|null $mform If validation failed when submitting this form - this is the moodleform.
     *               It can be null.
     * @param array $notices Receives error messages to display on an error condition.
     * @return bool
     */
    protected function process_submit_other_for_grading($mform, &$notices) {
        global $USER, $CFG;

        require_sesskey();

        $userid = optional_param('userid', 0, PARAM_INT);
        $blindid = optional_param('blindid', 0, PARAM_INT);

        if ($this->is_blind_marking() && !$userid && $blindid) {
            $userid = $this->get_user_id_for_uniqueid($blindid);
        }

        // If no userid specified, default to current user.
        if (!$userid) {
            $userid = $USER->id;
        }

        if (!$this->submissions_open($userid)) {
            $notices[] = get_string('submissionsclosed', 'assign');
            return false;
        }
        $data = new stdClass();
        $data->userid = $userid;
        return $this->submit_for_grading($data, $notices);
    }

    /**
     * Assignment submission is processed before grading.
     *
     * @param moodleform|null $mform If validation failed when submitting this form - this is the moodleform.
     *               It can be null.
     * @param array $notices Receives error messages to display on an error condition.
     * @return bool Return false if the validation fails. This affects which page is displayed next.
     */
    protected function process_submit_for_grading($mform, &$notices) {
        global $CFG;

        require_once($CFG->dirroot . '/mod/assign/submissionconfirmform.php');
        require_sesskey();

        if (!$this->submissions_open()) {
            $notices[] = get_string('submissionsclosed', 'assign');
            return false;
        }

        $data = new stdClass();
        $adminconfig = $this->get_admin_config();
        $requiresubmissionstatement = $this->get_instance()->requiresubmissionstatement;

        $submissionstatement = '';
        if ($requiresubmissionstatement) {
            $submissionstatement = $this->get_submissionstatement($adminconfig, $this->get_instance(), $this->get_context());
        }

        // If we get back an empty submission statement, we have to set $requiredsubmisisonstatement to false to prevent
        // that the submission statement checkbox will be displayed.
        if (empty($submissionstatement)) {
            $requiresubmissionstatement = false;
        }

        if ($mform == null) {
            $mform = new mod_assign_confirm_submission_form(null, array($requiresubmissionstatement,
                                                                    $submissionstatement,
                                                                    $this->get_course_module()->id,
                                                                    $data));
        }

        $data = $mform->get_data();
        if (!$mform->is_cancelled()) {
            if ($mform->get_data() == false) {
                return false;
            }
            return $this->submit_for_grading($data, $notices);
        }
        return true;
    }

    /**
     * Save the extension date for a single user.
     *
     * @param int $userid The user id
     * @param mixed $extensionduedate Either an integer date or null
     * @return boolean
     */
    public function save_user_extension($userid, $extensionduedate) {
        global $DB, $CFG;
        require_once($CFG->dirroot.'/calendar/lib.php');

        // Need submit permission to submit an assignment.
        require_capability('mod/assign:grantextension', $this->context);

        if (!is_enrolled($this->get_course_context(), $userid)) {
            return false;
        }
        if (!has_capability('mod/assign:submit', $this->context, $userid)) {
            return false;
        }

        if ($this->get_instance()->duedate && $extensionduedate) {
            if ($this->get_instance()->duedate > $extensionduedate) {
                return false;
            }
        }
        if ($this->get_instance()->allowsubmissionsfromdate && $extensionduedate) {
            if ($this->get_instance()->allowsubmissionsfromdate > $extensionduedate) {
                return false;
            }
        }

        $flags = $this->get_user_flags($userid, true);
        $flags->extensionduedate = $extensionduedate;

        $result = $this->update_user_flags($flags);

        if ($result) {
            \mod_assign\event\extension_granted::create_from_assign($this, $userid)->trigger();

            $cm = $this->get_course_module();
            $instance = $this->get_instance();

            if ($extensionduedate) {
                $event = $DB->get_record('event', [
                    'userid' => $userid,
                    'eventtype' => ASSIGN_EVENT_TYPE_EXTENSION,
                    'modulename' => 'assign',
                    'instance' => $instance->id,
                ]);

                if ($event) {
                    $event->timestart = $extensionduedate;
                    $DB->update_record('event', $event);
                } else {
                    $event = new stdClass();
                    $event->type          = CALENDAR_EVENT_TYPE_ACTION;
                    $event->name          = get_string('calendarextension', 'assign', $instance->name);
                    $event->description   = format_module_intro('assign', $instance, $cm->id);
                    $event->format        = FORMAT_HTML;
                    $event->courseid      = 0;
                    $event->groupid       = 0;
                    $event->userid        = $userid;
                    $event->modulename    = 'assign';
                    $event->instance      = $instance->id;
                    $event->timestart     = $extensionduedate;
                    $event->timeduration  = 0;
                    $event->visible       = instance_is_visible('assign', $instance);
                    $event->eventtype     = ASSIGN_EVENT_TYPE_EXTENSION;
                    $event->priority      = null;

                    calendar_event::create($event, false);
                }
            } else {
                $DB->delete_records('event', [
                  'userid' => $userid,
                  'eventtype' => ASSIGN_EVENT_TYPE_EXTENSION,
                  'modulename' => 'assign',
                  'instance' => $instance->id,
                ]);
            }
        }
        return $result;
    }

    /**
     * Save extension date.
     *
     * @param moodleform $mform The submitted form
     * @return boolean
     */
    protected function process_save_extension(& $mform) {
        global $DB, $CFG;

        // Include extension form.
        require_once($CFG->dirroot . '/mod/assign/extensionform.php');
        require_sesskey();

        $users = optional_param('userid', 0, PARAM_INT);
        if (!$users) {
            $users = required_param('selectedusers', PARAM_SEQUENCE);
        }
        $userlist = explode(',', $users);

        $keys = array('duedate', 'cutoffdate', 'allowsubmissionsfromdate');
        $maxoverride = array('allowsubmissionsfromdate' => 0, 'duedate' => 0, 'cutoffdate' => 0);
        foreach ($userlist as $userid) {
            // To validate extension date with users overrides.
            $override = $this->override_exists($userid);
            foreach ($keys as $key) {
                if ($override->{$key}) {
                    if ($maxoverride[$key] < $override->{$key}) {
                        $maxoverride[$key] = $override->{$key};
                    }
                } else if ($maxoverride[$key] < $this->get_instance()->{$key}) {
                    $maxoverride[$key] = $this->get_instance()->{$key};
                }
            }
        }
        foreach ($keys as $key) {
            if ($maxoverride[$key]) {
                $this->get_instance()->{$key} = $maxoverride[$key];
            }
        }

        $formparams = array(
            'instance' => $this->get_instance(),
            'assign' => $this,
            'userlist' => $userlist
        );

        $mform = new mod_assign_extension_form(null, $formparams);

        if ($mform->is_cancelled()) {
            return true;
        }

        if ($formdata = $mform->get_data()) {
            if (!empty($formdata->selectedusers)) {
                $users = explode(',', $formdata->selectedusers);
                $result = true;
                foreach ($users as $userid) {
                    $user = $DB->get_record('user', array('id' => $userid), '*', MUST_EXIST);
                    $result = $this->save_user_extension($user->id, $formdata->extensionduedate) && $result;
                }
                return $result;
            }
            if (!empty($formdata->userid)) {
                $user = $DB->get_record('user', array('id' => $formdata->userid), '*', MUST_EXIST);
                return $this->save_user_extension($user->id, $formdata->extensionduedate);
            }
        }

        return false;
    }

    /**
     * Save quick grades.
     *
     * @return string The result of the save operation
     */
    protected function process_save_quick_grades() {
        global $USER, $DB, $CFG;

        // Need grade permission.
        require_capability('mod/assign:grade', $this->context);
        require_sesskey();

        // Make sure values from advanced grading cannot be modified.
        $advancedgrading = $this->is_using_advanced_grading();

        $users = array();
        // First check all the last modified values.
        $currentgroup = groups_get_activity_group($this->get_course_module(), true);
        $participants = $this->list_participants($currentgroup, true);

        // Gets a list of possible users and look for values based upon that.
        foreach ($participants as $userid => $unused) {
            $modified = optional_param('grademodified_' . $userid, -1, PARAM_INT);
            $attemptnumber = optional_param('gradeattempt_' . $userid, -1, PARAM_INT);
            // Gather the userid, updated grade and last modified value.
            $record = new stdClass();
            $record->userid = $userid;
            if ($modified >= 0) {
                $record->grade = unformat_float(optional_param('quickgrade_' . $record->userid, -1, PARAM_TEXT));
                $record->workflowstate = optional_param('quickgrade_' . $record->userid.'_workflowstate', false, PARAM_ALPHA);

                // Users can only update their own marks in the quick grading table.
                $record->mark = unformat_float(optional_param('quickmark_' . $record->userid . '_' . $USER->id, null, PARAM_TEXT));

                // Get the allocated markers.
                $allocatedmarkerparam = 'quickgrade_' . $userid . '_allocatedmarker';
                $record->allocatedmarkers = optional_param_array($allocatedmarkerparam, [], PARAM_INT);
                $record->enabledmarkers = optional_param_array($allocatedmarkerparam . 'enabled', [], PARAM_BOOL);
                $record->modifiedallocations = $this->get_modified_marker_allocation(
                    $userid,
                    $record->allocatedmarkers,
                    $record->enabledmarkers,
                );
            } else {
                // This user was not in the grading table.
                continue;
            }
            $record->attemptnumber = $attemptnumber;
            $record->lastmodified = $modified;
            $record->gradinginfo = grade_get_grades($this->get_course()->id,
                                                    'mod',
                                                    'assign',
                                                    $this->get_instance()->id,
                                                    array($userid));
            $users[$userid] = $record;
        }

        if (empty($users)) {
            $message = get_string('nousersselected', 'assign');
            $this->set_error_message($message);
            return $message;
        }

        list($userids, $params) = $DB->get_in_or_equal(array_keys($users), SQL_PARAMS_NAMED);
        $params['assignid1'] = $this->get_instance()->id;
        $params['assignid2'] = $this->get_instance()->id;

        // Check them all for currency.
        $grademaxattempt = 'SELECT s.userid, s.attemptnumber AS maxattempt
                              FROM {assign_submission} s
                             WHERE s.assignment = :assignid1 AND s.latest = 1';

        $sql = 'SELECT u.id AS userid, g.grade AS grade, g.timemodified AS lastmodified,
                       uf.workflowstate, gmx.maxattempt AS attemptnumber
                  FROM {user} u
             LEFT JOIN ( ' . $grademaxattempt . ' ) gmx ON u.id = gmx.userid
             LEFT JOIN {assign_grades} g ON
                       u.id = g.userid AND
                       g.assignment = :assignid2 AND
                       g.attemptnumber = gmx.maxattempt
             LEFT JOIN {assign_user_flags} uf ON uf.assignment = g.assignment AND uf.userid = g.userid
                 WHERE u.id ' . $userids;
        $currentgrades = $DB->get_recordset_sql($sql, $params);

        $modifiedusers = array();
        $precision = $this->get_grade_item()->get_decimals();
        foreach ($currentgrades as $current) {
            $modified = $users[(int)$current->userid];
            $grade = $this->get_user_grade($modified->userid, false);
            // Check to see if the grade column was even visible.
            $gradecolpresent = optional_param('quickgrade_' . $modified->userid, false, PARAM_INT) !== false;
            $markcolpresent = optional_param('quickmark_' . $modified->userid . '_' . $USER->id, false, PARAM_INT) !== false;

            // Check to see if the outcomes were modified.
            if ($CFG->enableoutcomes) {
                foreach ($modified->gradinginfo->outcomes as $outcomeid => $outcome) {
                    $oldoutcome = $outcome->grades[$modified->userid]->grade;
                    $paramname = 'outcome_' . $outcomeid . '_' . $modified->userid;
                    $newoutcome = optional_param($paramname, -1, PARAM_FLOAT);
                    // Check to see if the outcome column was even visible.
                    $outcomecolpresent = optional_param($paramname, false, PARAM_FLOAT) !== false;
                    if ($outcomecolpresent && ($oldoutcome != $newoutcome)) {
                        // Can't check modified time for outcomes because it is not reported.
                        $modified->updategrade = true;
                        $modifiedusers[$modified->userid] = $modified;
                        continue;
                    }
                }
            }

            // Let plugins participate.
            foreach ($this->feedbackplugins as $plugin) {
                if ($plugin->is_visible() && $plugin->is_enabled() && $plugin->supports_quickgrading()) {
                    // The plugins must handle is_quickgrading_modified correctly - ie
                    // handle hidden columns.
                    if ($plugin->is_quickgrading_modified($modified->userid, $grade)) {
                        if ((int)$current->lastmodified > (int)$modified->lastmodified) {
                            $message = get_string('errorrecordmodified', 'assign');
                            $this->set_error_message($message);
                            return $message;
                        } else {
                            $modified->updategrade = true;
                            $modifiedusers[$modified->userid] = $modified;
                            continue;
                        }
                    }
                }
            }

            if (($current->grade < 0 || $current->grade === null) &&
                ($modified->grade < 0 || $modified->grade === null)) {
                // Different ways to indicate no grade.
                $modified->grade = $current->grade; // Keep existing grade.
            }
            // Treat 0 and null as different values.
            if ($current->grade !== null) {
                // The default values for modified in the table use grade item precision.
                $current->grade = round(floatval($current->grade), $precision);
            }

            $cangrade = $gradecolpresent && !$advancedgrading;
            $modified->gradechanged = $cangrade && grade_floats_different($current->grade, $modified->grade);

            $modified->workflowstatechanged = $this->get_instance()->markingworkflow &&
                                              ($modified->workflowstate !== false) &&
                                              ($current->workflowstate != $modified->workflowstate) &&
                                              array_key_exists($modified->workflowstate, $this->get_marking_workflow_filters());

            $markerallocationenabled = $this->get_instance()->markingworkflow && $this->get_instance()->markingallocation;
            $modified->markerallocationchanged = $markerallocationenabled && !empty($modified->modifiedallocations);

            $modified->markchanged = false;
            $canmark = $markerallocationenabled && $markcolpresent && !$advancedgrading;
            if ($canmark && $this->is_user_allocated_marker($USER->id, $modified->userid)) {
                $currentmark = $grade ? $this->get_mark($grade->id, $USER->id) : null;
                $current->mark = ($currentmark && isset($currentmark->mark))
                    ? round(floatval($currentmark->mark), $precision)
                    : null;
                $modified->markchanged = grade_floats_different($current->mark, $modified->mark);
            }

            if (
                $modified->gradechanged ||
                $modified->workflowstatechanged ||
                $modified->markerallocationchanged ||
                $modified->markchanged
            ) {
                // Grade changed.
                if ($this->grading_disabled($modified->userid)) {
                    continue;
                }
                $badmodified = (int)$current->lastmodified > (int)$modified->lastmodified;
                $badattempt = (int)$current->attemptnumber != (int)$modified->attemptnumber;
                $badpositions = !$this->validate_marker_positions($modified->allocatedmarkers, $modified->enabledmarkers);
                if ($badmodified || $badattempt || $badpositions) {
                    // Error - record has been modified since viewing the page.
                    $message = get_string('errorrecordmodified', 'assign');
                    $this->set_error_message($message);
                    return $message;
                } else {
                    $modifiedusers[$modified->userid] = $modified;
                }
            }

        }
        $currentgrades->close();

        $adminconfig = $this->get_admin_config();
        $gradebookplugin = $adminconfig->feedback_plugin_for_gradebook;

        // Ok - ready to process the updates.
        foreach ($modifiedusers as $userid => $modified) {

            $grade = $this->get_user_grade($userid, true);
            $flags = $this->get_user_flags($userid, true);
            // The grade column may not have been present in the submitted form (e.g. it is read-only
            // once released), in which case the existing grade must be left untouched.
            $gradecolpresent = optional_param('quickgrade_' . $userid, false, PARAM_INT) !== false;
            if ($gradecolpresent && !$advancedgrading && !$this->grading_locked($userid)) {
                $grade->grade = grade_floatval(unformat_float($modified->grade));
            }
            $grade->grader = $USER->id;

            // Save plugins data.
            foreach ($this->feedbackplugins as $plugin) {
                if ($plugin->is_visible() && $plugin->is_enabled() && $plugin->supports_quickgrading()) {
                    $plugin->save_quickgrading_changes($userid, $grade);
                    if (('assignfeedback_' . $plugin->get_type()) == $gradebookplugin) {
                        // This is the feedback plugin chose to push comments to the gradebook.
                        $grade->feedbacktext = $plugin->text_for_gradebook($grade);
                        $grade->feedbackformat = $plugin->format_for_gradebook($grade);
                        $grade->feedbackfiles = $plugin->files_for_gradebook($grade);
                    }
                }
            }

            // Update grade needs to be called when there's anything that can change the gradebook.
            $updategrade = !empty($modified->updategrade) || $modified->gradechanged || $modified->workflowstatechanged;
            $gradingrestricted = $updategrade ? $this->grading_restricted($grade->id, $grade->userid) : false;

            if ($modified->workflowstatechanged && !$gradingrestricted) {
                $flags->workflowstate = $modified->workflowstate;
                if ($this->update_user_flags($flags)) {
                    $user = $DB->get_record('user', array('id' => $userid), '*', MUST_EXIST);
                    \mod_assign\event\workflow_state_updated::create_from_user($this, $user, $flags->workflowstate)->trigger();
                }
            }

            if ($updategrade && !$gradingrestricted) {
                $this->update_grade($grade);
            }

            // Update mark from user.
            if ($modified->markchanged) {
                $this->update_mark($grade, $modified->mark);
            }

            // Update allocated markers. Processed after update grade and mark for consistency.
            if ($modified->markerallocationchanged) {
                $this->update_marker_allocations($modified->userid, $modified->modifiedallocations);
            }

            // Allow teachers to skip sending notifications.
            if (optional_param('sendstudentnotifications', true, PARAM_BOOL)) {
                $this->notify_grade_modified($grade, true);
            }

            // Save outcomes.
            if ($CFG->enableoutcomes) {
                $data = array();
                foreach ($modified->gradinginfo->outcomes as $outcomeid => $outcome) {
                    $oldoutcome = $outcome->grades[$modified->userid]->grade;
                    $paramname = 'outcome_' . $outcomeid . '_' . $modified->userid;
                    // This will be false if the input was not in the quickgrading
                    // form (e.g. column hidden).
                    $newoutcome = optional_param($paramname, false, PARAM_INT);
                    if ($newoutcome !== false && ($oldoutcome != $newoutcome)) {
                        $data[$outcomeid] = $newoutcome;
                    }
                }
                if (count($data) > 0) {
                    grade_update_outcomes('mod/assign',
                                          $this->course->id,
                                          'mod',
                                          'assign',
                                          $this->get_instance()->id,
                                          $userid,
                                          $data);
                }
            }
        }

        return get_string('quickgradingchangessaved', 'assign');
    }

    /**
     * Validates whether submitted marker positions match current marker configuration.
     * This is used to detect forms that were loaded before marker count changes.
     *
     * @param array $submittedmarkers The allocated marker IDs in the submission, keyed by position.
     * @param array $submittedenabledmarkers The enabled status for optional markers in the submission, keyed by position.
     * @return bool True if the submitted positions are valid, otherwise false.
     */
    public function validate_marker_positions(array $submittedmarkers, array $submittedenabledmarkers): bool {
        $totalmarkercount = $this->total_marker_count();
        $requiredmarkercount = $this->required_marker_count();

        foreach ($submittedmarkers as $position => $markerid) {
            // Allow stale submissions that only touch valid positions.
            if (empty($markerid)) {
                continue;
            }

            // Markers cannot be allocated to invalid positions.
            if ($position > $totalmarkercount) {
                return false;
            }

            // All allocated optional markers must have an enabled status.
            if ($position > $requiredmarkercount && !array_key_exists($position, $submittedenabledmarkers)) {
                return false;
            }
        }

        foreach ($submittedenabledmarkers as $position => $enabled) {
            // Enabled status must always line up with optional positions.
            if ($position <= $requiredmarkercount) {
                return false;
            }

            // Markers cannot be enabled in invalid positions.
            if ($position > $totalmarkercount && $enabled) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get marker allocations that have been modified in the submission.
     *
     * @param int $studentid ID of the student user record.
     * @param array $markerids The allocated markers in the submission, keyed by position.
     * @param array $enabledstatus The enabled status for optional markers in the submission, keyed by position.
     * @return array Modified marker allocations keyed by position, with values [markerid, enabled].
     */
    public function get_modified_marker_allocation(int $studentid, array $markerids, array $enabledstatus): array {
        if (!$this->get_instance()->markingworkflow || !$this->get_instance()->markingallocation) {
            return [];
        }

        $currentmarkers = $this->get_marker_allocations($studentid);
        $changed = [];

        $positions = array_unique(array_merge(
            array_keys($currentmarkers),
            array_keys($markerids),
            array_keys($enabledstatus)
        ));
        sort($positions);

        foreach ($positions as $pos) {
            $markerid = isset($markerids[$pos]) ? (int)$markerids[$pos] : 0;
            $enabled = isset($enabledstatus[$pos]) ? (int)$enabledstatus[$pos] : null;

            $current = $currentmarkers[$pos] ?? null;
            $currentmarkerid = $current->marker ?? 0;
            $currentenabled = $current->enabled ?? null;

            // Empty values for markerid and enabled are functionally equivalent.
            if ($markerid != $currentmarkerid || $enabled != $currentenabled) {
                $optional = $this->is_marker_optional($pos) ? (int)$enabled : null;
                $changed[$pos] = [$markerid, $optional];
            }
        }

        return $changed;
    }

    /**
     * Update the markers allocated to a student's assignment.
     *
     * @deprecated since Moodle 5.3 MDL-87709
     * @todo MDL-89401 Final deprecation in Moodle 7.0.
     * @param int $studentid ID of the student user record
    * @param array $markerids Array of user IDs for the markers
     * @return void
     */
    #[\core\attribute\deprecated(
        replacement: 'assign::update_marker_allocations()',
        since: '5.3',
        reason: 'Use update_marker_allocations() instead.',
        mdl: 'MDL-87709'
    )]
    public function update_allocated_markers(int $studentid, array $markerids): void {
        global $DB;

        deprecation::emit_deprecation([self::class, __FUNCTION__]);

        // We cannot process this if any of the markerids are already allocated as optional markers.
        $optionalmarkers = $DB->get_records('assign_allocated_marker', [
            'student' => $studentid,
            'assignment' => $this->get_instance()->id,
            'optional' => 1,
        ]);
        $optionalmarkerids = array_filter(array_column($optionalmarkers, 'marker'));
        if (array_intersect($markerids, $optionalmarkerids)) {
            return;
        }

        $grade = $this->get_user_grade($studentid, false);
        $clearstale = $grade ? $this->should_clear_stale_agreed_grade($grade) : false;

        // First, remove all required markers allocated to this student and assignment.
        // This leaves the marks in place orphaned, so they can be brought back if the marker is re-allocated.
        $DB->delete_records('assign_allocated_marker', [
            'student' => $studentid,
            'assignment' => $this->get_instance()->id,
            'optional' => 0,
        ]);

        // Store array of markers to make sure we don't try to add the same marker twice.
        $markers = [];

        // Filter out empty markers.
        $markerids = array_filter($markerids);

        // Then loop through the requested markers and assign them to the student/assignment.
        $markercount = 0;
        foreach ($markerids as $markerid) {
            if (in_array($markerid, $markers)) {
                continue;
            }

            $markercount++;
            if ($markercount > $this->required_marker_count()) {
                // Optional markers are not supported.
                return;
            }

            $markers[] = $markerid;
            $record = new stdClass();
            $record->student = $studentid;
            $record->assignment = $this->get_instance()->id;
            $record->marker = $markerid;
            $DB->insert_record('assign_allocated_marker', $record);

            $student = $DB->get_record('user', ['id' => $studentid], '*', MUST_EXIST);
            $marker = $DB->get_record('user', ['id' => $markerid], '*', MUST_EXIST);
            \mod_assign\event\marker_updated::create_from_marker($this, $student, $marker)->trigger();
        }

        // Recalculate the workflow state and agreed grade if required.
        if ($grade) {
            $flags = $this->get_user_flags($grade->userid, true);
            $this->calculate_and_save_overall_workflow_state($grade, $flags, $flags->workflowstate);
        }

        if ($grade && !$this->calculate_and_save_agreed_grade($grade, $clearstale)) {
            // Update grade timemodified as it's used to prevent stale form submissions.
            $timemodified = \core\di::get(\core\clock::class)->time();
            $DB->set_field('assign_grades', 'timemodified', $timemodified, ['id' => $grade->id]);
        }
    }

    /**
     * Update the markers allocated to a student's assignment.
     *
     * @param int $studentid ID of the student user record.
     * @param array $modifiedallocations Modified marker allocations keyed by position, with values [markerid, enabled].
     * @return void
     */
    public function update_marker_allocations(int $studentid, array $modifiedallocations): void {
        global $DB;

        $student = $DB->get_record('user', ['id' => $studentid], '*', MUST_EXIST);
        $flags = $this->get_user_flags($studentid, true);
        $workflowstate = $flags->workflowstate ?? '';
        $previousmarkers = $this->get_marker_allocations($studentid);

        $grade = $this->get_user_grade($studentid, false);
        $clearstale = $grade ? $this->should_clear_stale_agreed_grade($grade) : false;

        // Determine the required updates.
        $markers = [];
        $updates = [];
        for ($pos = 1; $pos <= $this->total_marker_count(); $pos++) {
            $modifiedallocation = $modifiedallocations[$pos] ?? null;
            $previousmarker = $previousmarkers[$pos] ?? null;
            $optional = $this->is_marker_optional($pos);
            if (!$modifiedallocation || !$this->can_allocate_marker($studentid, $pos, $workflowstate, $previousmarker)) {
                $previousmarkerid = $previousmarker->marker ?? null;
                if ($previousmarkerid && isset($markers[$previousmarkerid])) {
                    // If this is a duplicate marker the position is changing and the marker needs to be cleared.
                    // The marker is being kept, so we only need to check the capability to manage optional markers.
                    if ($optional && !has_capability('mod/assign:manageoptionalallocations', $this->get_context())) {
                        // The allocation is invalid, do not update anything.
                        return;
                    } else {
                        // Clear the previous allocation.
                        $updates[$pos] = [0, $previousmarker->enabled];
                    }
                } else if ($previousmarkerid) {
                    $markers[$previousmarkerid] = $pos;
                }
                continue;
            }

            $markerid = (int)$modifiedallocation[0];
            $enabled = $optional ? ($modifiedallocation[1] ?? 0) : null;

            // We don't want to store disabled optional markers.
            if ($markerid && $optional && !$enabled) {
                $markerid = 0;
            }

            // Ignore duplicate markers.
            if ($markerid && isset($markers[$markerid])) {
                $markerid = 0;
            }

            if ($markerid) {
                $markers[$markerid] = $pos;
            }

            $updates[$pos] = [$markerid, $enabled];

            // Enabling an optional marker should always clear stale agreed grades.
            if ($optional && $enabled && (!$previousmarker || empty($previousmarker->enabled))) {
                $clearstale = true;
            }
        }

        // Apply the required updates.
        foreach ($updates as $pos => [$markerid, $enabled]) {
            $this->update_allocated_marker($student, $pos, $previousmarkers[$pos] ?? null, $markerid, $enabled);
        }

        // Recalculate the workflow state and agreed grade if required.
        if ($grade) {
            $flags = $this->get_user_flags($grade->userid, true);
            $this->calculate_and_save_overall_workflow_state($grade, $flags, $flags->workflowstate);

            // Also resolve current advanced grading instances.
            $this->resolve_advanced_grading_instances($grade);
        }

        if ($grade && !$this->calculate_and_save_agreed_grade($grade, $clearstale)) {
            // Update grade timemodified as it's used to prevent stale form submissions.
            $timemodified = \core\di::get(\core\clock::class)->time();
            $DB->set_field('assign_grades', 'timemodified', $timemodified, ['id' => $grade->id]);
        }
    }

    /**
     * Resolves the number and state of current advanced grading instances based on the current
     * marking configuration. It handles the advanced grading data that is displayed to the user.
     *
     * This should only be called when a grade is calculated or marker allocation changes.
     *
     * @param stdClass $grade The grade record for the advanced grading instances.
     */
    protected function resolve_advanced_grading_instances(stdClass $grade): void {
        $controller = $this->get_grading_controller();
        if (!isset($controller) || !$this->is_using_multiple_marking()) {
            return;
        }

        // Include instances marked for regrading so they aren't replaced by older archived instances.
        $instances = $controller->get_current_instances($grade->id);

        // Current instances should only represent marks from allocated markers.
        $markrecords = $this->get_mark_records($grade->id, $grade->userid);
        $markerinstances = [];
        foreach ($instances as $instance) {
            $raterid = $instance->get_data('raterid');

            // Archive all instances from raters who are not allocated markers. This can occur when
            // assignments are graded before enabling multiple markers or markers are unallocated.
            if (!isset($raterid) || !array_key_exists($raterid, $markrecords)) {
                $instance->archive();
                continue;
            }

            // Handle duplicates from the same marker. This shouldn't occur naturally.
            if (isset($markerinstances[$raterid])) {
                $prev = $markerinstances[$raterid];
                $modified = $instance->get_data('timemodified');
                $prevmodified = $prev->get_data('timemodified');

                if (
                    $modified > $prevmodified ||
                    ($modified == $prevmodified && $instance->get_data('id') > $prev->get_data('id'))
                ) {
                    $prev->archive();
                } else {
                    $instance->archive();
                    continue;
                }
            }

            $markerinstances[$raterid] = $instance;
        }

        // All markers with marks should have a current advanced grading instance.
        foreach ($markrecords as $markerid => $markrecord) {
            if (isset($markerinstances[$markerid]) || !isset($markrecord->mark)) {
                continue;
            }

            // Try and find an archived instance. This can occur when markers are re-allocated.
            $controller->restore_previous_instance($markerid, $grade->id);
        }
    }

    /**
     * Update a marker allocation for a student's assignment.
     *
     * This method should only be called from update_marker_allocations().
     *
     * @param stdClass $student Student record.
     * @param int $position Marker number.
     * @param stdClass|null $previousmarker Previous allocated marker record.
     * @param int $markerid Allocated marker ID.
     * @param bool|null $enabled Allocated marker enabled status.
     * @return void
     */
    private function update_allocated_marker(
        stdClass $student,
        int $position,
        ?stdClass $previousmarker,
        int $markerid,
        ?bool $enabled
    ): void {
        global $DB;

        $optional = $this->is_marker_optional($position);
        if ($previousmarker && !$markerid && !$enabled) {
            // Remove empty allocations.
            $DB->delete_records('assign_allocated_marker', ['id' => $previousmarker->id]);
            $record = clone $previousmarker;
            $record->marker = 0;
            $record->enabled = 0;
        } else if ($previousmarker) {
            // Update allocated marker.
            $record = clone $previousmarker;
            $record->marker = $markerid;
            $record->optional = $optional;
            $record->enabled = $enabled;
            $DB->update_record('assign_allocated_marker', $record);
        } else if ($markerid || $enabled) {
            $record = new stdClass();
            $record->student = $student->id;
            $record->assignment = $this->get_instance()->id;
            $record->marker = $markerid;
            $record->optional = $optional;
            $record->enabled = $enabled;
            $record->id = $DB->insert_record('assign_allocated_marker', $record);
        }

        // Trigger events.
        if (isset($enabled) && $enabled != ($previousmarker->enabled ?? 0)) {
            \mod_assign\event\marker_enabled_updated::create_from_allocated_marker($this, $student, $record, $position)->trigger();
        }

        if ($markerid != ($previousmarker->marker ?? 0)) {
            if ($previousmarker && $previousmarker->marker) {
                $marker = $DB->get_record('user', ['id' => $previousmarker->marker], '*', MUST_EXIST);
                \mod_assign\event\marker_removed::create_from_marker($this, $student, $marker, $previousmarker)->trigger();
            }

            if ($markerid) {
                $marker = $DB->get_record('user', ['id' => $markerid], '*', MUST_EXIST);
                \mod_assign\event\marker_added::create_from_marker($this, $student, $marker, $record)->trigger();
            }
        }
    }

    /**
     * Reveal student identities to markers (and the gradebook).
     *
     * @return void
     */
    public function reveal_identities() {
        global $DB;

        require_capability('mod/assign:revealidentities', $this->context);

        if ($this->get_instance()->revealidentities || empty($this->get_instance()->blindmarking)) {
            return false;
        }

        // Update the assignment record.
        $update = new stdClass();
        $update->id = $this->get_instance()->id;
        $update->revealidentities = 1;
        $DB->update_record('assign', $update);

        // Refresh the instance data.
        $this->instance = null;

        // Release the grades to the gradebook.
        // First create the column in the gradebook.
        $this->update_gradebook(false, $this->get_course_module()->id);

        // Now release all grades.

        $adminconfig = $this->get_admin_config();
        $gradebookplugin = $adminconfig->feedback_plugin_for_gradebook;
        $gradebookplugin = str_replace('assignfeedback_', '', $gradebookplugin);
        $grades = $DB->get_records('assign_grades', array('assignment'=>$this->get_instance()->id));

        $plugin = $this->get_feedback_plugin_by_type($gradebookplugin);

        foreach ($grades as $grade) {
            // Fetch any comments for this student.
            if ($plugin && $plugin->is_enabled() && $plugin->is_visible()) {
                $grade->feedbacktext = $plugin->text_for_gradebook($grade);
                $grade->feedbackformat = $plugin->format_for_gradebook($grade);
                $grade->feedbackfiles = $plugin->files_for_gradebook($grade);
            }
            $this->gradebook_item_update(null, $grade);
        }

        \mod_assign\event\identities_revealed::create_from_assign($this)->trigger();
    }

    /**
     * Reveal student identities to markers (and the gradebook).
     *
     * @return void
     */
    protected function process_reveal_identities() {

        if (!confirm_sesskey()) {
            return false;
        }

        return $this->reveal_identities();
    }


    /**
     * Save grading options.
     *
     * @deprecated since Moodle 4.5
     * @todo Final deprecation in Moodle 6.0. See MDL-82876.
     * @return void
     */
    #[\core\attribute\deprecated(
        'null',
        since: '4.5',
        reason: 'It is no longer used.',
        mdl: 'MDL-82681',
    )]
    protected function process_save_grading_options() {
        deprecation::emit_deprecation([self::class, __FUNCTION__]);
    }

    /**
     * Require a valid sess key and then call copy_previous_attempt.
     *
     * @param  array $notices Any error messages that should be shown
     *                        to the user at the top of the edit submission form.
     * @return bool
     */
    protected function process_copy_previous_attempt(&$notices) {
        require_sesskey();

        return $this->copy_previous_attempt($notices);
    }

    /**
     * Copy the current assignment submission from the last submitted attempt.
     *
     * @param  array $notices Any error messages that should be shown
     *                        to the user at the top of the edit submission form.
     * @return bool
     */
    public function copy_previous_attempt(&$notices) {
        global $USER, $CFG;

        require_capability('mod/assign:submit', $this->context);

        $instance = $this->get_instance();
        if ($instance->teamsubmission) {
            $submission = $this->get_group_submission($USER->id, 0, true);
        } else {
            $submission = $this->get_user_submission($USER->id, true);
        }
        if (!$submission || $submission->status != ASSIGN_SUBMISSION_STATUS_REOPENED) {
            $notices[] = get_string('submissionnotcopiedinvalidstatus', 'assign');
            return false;
        }
        $flags = $this->get_user_flags($USER->id, false);

        // Get the flags to check if it is locked.
        if ($flags && $flags->locked) {
            $notices[] = get_string('submissionslocked', 'assign');
            return false;
        }
        if ($instance->submissiondrafts) {
            $submission->status = ASSIGN_SUBMISSION_STATUS_DRAFT;
        } else {
            $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        }
        $this->update_submission($submission, $USER->id, true, $instance->teamsubmission);

        // Find the previous submission.
        if ($instance->teamsubmission) {
            $previoussubmission = $this->get_group_submission($USER->id, 0, true, $submission->attemptnumber - 1);
        } else {
            $previoussubmission = $this->get_user_submission($USER->id, true, $submission->attemptnumber - 1);
        }

        if (!$previoussubmission) {
            // There was no previous submission so there is nothing else to do.
            return true;
        }

        $pluginerror = false;
        foreach ($this->get_submission_plugins() as $plugin) {
            if ($plugin->is_visible() && $plugin->is_enabled()) {
                if (!$plugin->copy_submission($previoussubmission, $submission)) {
                    $notices[] = $plugin->get_error();
                    $pluginerror = true;
                }
            }
        }
        if ($pluginerror) {
            return false;
        }

        \mod_assign\event\submission_duplicated::create_from_submission($this, $submission)->trigger();

        $complete = COMPLETION_INCOMPLETE;
        if ($submission->status == ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
            $complete = COMPLETION_COMPLETE;
        }
        $completion = new completion_info($this->get_course());
        if ($completion->is_enabled($this->get_course_module()) && $instance->completionsubmit) {
            $this->update_activity_completion_records($instance->teamsubmission,
                                                      $instance->requireallteammemberssubmit,
                                                      $submission,
                                                      $USER->id,
                                                      $complete,
                                                      $completion);
        }

        if (!$instance->submissiondrafts) {
            // There is a case for not notifying the student about the submission copy,
            // but it provides a record of the event and if they then cancel editing it
            // is clear that the submission was copied.
            $this->notify_student_submission_copied($submission);
            $this->notify_graders($submission);

            // The same logic applies here - we could not notify teachers,
            // but then they would wonder why there are submitted assignments
            // and they haven't been notified.
            \mod_assign\event\assessable_submitted::create_from_submission($this, $submission, true)->trigger();
        }
        return true;
    }

    /**
     * Determine if the current submission is empty or not.
     *
     * @param submission $submission the students submission record to check.
     * @return bool
     */
    public function submission_empty($submission) {
        $allempty = true;

        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                if (!$allempty || !$plugin->is_empty($submission)) {
                    $allempty = false;
                }
            }
        }
        return $allempty;
    }

    /**
     * Determine if a new submission is empty or not
     *
     * @param stdClass $data Submission data
     * @return bool
     */
    public function new_submission_empty($data) {
        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible() && $plugin->allow_submissions() &&
                    !$plugin->submission_is_empty($data)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Save assignment submission for the current user.
     *
     * @param  stdClass $data
     * @param  array $notices Any error messages that should be shown
     *                        to the user.
     * @return bool
     */
    public function save_submission(stdClass $data, & $notices) {
        global $CFG, $USER, $DB;

        $userid = $USER->id;
        if (!empty($data->userid)) {
            $userid = $data->userid;
        }

        $user = clone($USER);
        if ($userid == $USER->id) {
            require_capability('mod/assign:submit', $this->context);
        } else {
            $user = $DB->get_record('user', array('id'=>$userid), '*', MUST_EXIST);
            if (!$this->can_edit_submission($userid, $USER->id)) {
                throw new \moodle_exception('nopermission');
            }
        }
        $instance = $this->get_instance();

        if ($instance->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, true);
        } else {
            $submission = $this->get_user_submission($userid, true);
        }

        if ($this->new_submission_empty($data)) {
            $notices[] = get_string('submissionempty', 'mod_assign');
            return false;
        }

        // Check that no one has modified the submission since we started looking at it.
        if (isset($data->lastmodified) && ($submission->timemodified > $data->lastmodified)) {
            // Another user has submitted something. Notify the current user.
            if ($submission->status !== ASSIGN_SUBMISSION_STATUS_NEW) {
                $notices[] = $instance->teamsubmission ? get_string('submissionmodifiedgroup', 'mod_assign')
                                                       : get_string('submissionmodified', 'mod_assign');
                return false;
            }
        }

        if ($instance->submissiondrafts) {
            $submission->status = ASSIGN_SUBMISSION_STATUS_DRAFT;
        } else {
            $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        }

        $flags = $this->get_user_flags($userid, false);

        // Get the flags to check if it is locked.
        if ($flags && $flags->locked) {
            throw new \moodle_exception('submissionslocked', 'assign');
            return true;
        }

        $pluginerror = false;
        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                if (!$plugin->save($submission, $data)) {
                    $notices[] = $plugin->get_error();
                    $pluginerror = true;
                }
            }
        }

        $allempty = $this->submission_empty($submission);
        if ($pluginerror || $allempty) {
            if ($allempty) {
                $notices[] = get_string('submissionempty', 'mod_assign');
            }
            return false;
        }

        $this->update_submission($submission, $userid, true, $instance->teamsubmission);
        $users = [$userid];

        if ($instance->teamsubmission && !$instance->requireallteammemberssubmit) {
            $team = $this->get_submission_group_members($submission->groupid, true);

            foreach ($team as $member) {
                if ($member->id != $userid) {
                    $membersubmission = clone($submission);
                    $this->update_submission($membersubmission, $member->id, true, $instance->teamsubmission);
                    $users[] = $member->id;
                }
            }
        }

        $complete = COMPLETION_INCOMPLETE;
        if ($submission->status == ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
            $complete = COMPLETION_COMPLETE;
        }

        $completion = new completion_info($this->get_course());
        if ($completion->is_enabled($this->get_course_module()) && $instance->completionsubmit) {
            foreach ($users as $id) {
                $completion->update_state($this->get_course_module(), $complete, $id);
            }
        }

        // Logging.
        if (isset($data->submissionstatement) && ($userid == $USER->id)) {
            \mod_assign\event\statement_accepted::create_from_submission($this, $submission)->trigger();
        }

        if (!$instance->submissiondrafts) {
            $this->notify_student_submission_receipt($submission);
            $this->notify_graders($submission);
            \mod_assign\event\assessable_submitted::create_from_submission($this, $submission, true)->trigger();
        }
        return true;
    }

    /**
     * Save assignment submission.
     *
     * @param  moodleform $mform
     * @param  array $notices Any error messages that should be shown
     *                        to the user at the top of the edit submission form.
     * @return bool
     */
    protected function process_save_submission(&$mform, &$notices) {
        global $CFG, $USER;

        // Include submission form.
        require_once($CFG->dirroot . '/mod/assign/submission_form.php');

        $userid = optional_param('userid', $USER->id, PARAM_INT);
        // Need submit permission to submit an assignment.
        require_sesskey();
        if (!$this->submissions_open($userid)) {
            $notices[] = get_string('duedatereached', 'assign');
            return false;
        }
        $instance = $this->get_instance();

        $data = new stdClass();
        $data->userid = $userid;
        $mform = new mod_assign_submission_form(null, array($this, $data));
        if ($mform->is_cancelled()) {
            return true;
        }
        if ($data = $mform->get_data()) {
            return $this->save_submission($data, $notices);
        }
        return false;
    }


    /**
     * Determine if this users grade can be edited.
     *
     * @param int $userid - The student userid
     * @param bool $checkworkflow - whether to include a check for the workflow state.
     * @param stdClass $gradinginfo - optional, allow gradinginfo to be passed for performance.
     * @return bool $gradingdisabled
     */
    public function grading_disabled($userid, $checkworkflow = true, $gradinginfo = null) {
        if ($checkworkflow && $this->get_instance()->markingworkflow) {
            $flags = $this->get_user_flags($userid, false);
            $workflowstate = $flags ? ($flags->workflowstate ?? null) : null;
            $validstates = $this->get_marking_workflow_states_for_current_user();
            if (
                !empty($workflowstate) &&
                $workflowstate !== ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED &&
                !array_key_exists($workflowstate, $validstates)
            ) {
                return true;
            }
        }

        if (is_null($gradinginfo)) {
            $gradinginfo = grade_get_grades($this->get_course()->id,
                'mod',
                'assign',
                $this->get_instance()->id,
                array($userid));
        }

        if (!$gradinginfo) {
            return false;
        }

        if (!isset($gradinginfo->items[0]->grades[$userid])) {
            return false;
        }
        $gradingdisabled = $gradinginfo->items[0]->grades[$userid]->locked ||
                           $gradinginfo->items[0]->grades[$userid]->overridden;
        return $gradingdisabled;
    }

    /**
     * Determine if this user's grade/mark value is read-only because it is ready for release, or
     * already released.
     *
     * @param int $userid The student userid
     * @return bool
     */
    public function grading_locked(int $userid): bool {
        $flags = $this->get_user_flags($userid, false);
        $workflowstate = $flags ? ($flags->workflowstate ?? null) : null;

        return $this->workflow_state_locked($workflowstate);
    }

    /**
     * Determine if the given workflow state means the grade/mark value is read-only, because it is
     * ready for release, or already released.
     *
     * @param string|null $workflowstate The overall grade workflow state.
     * @return bool
     */
    public function workflow_state_locked(?string $workflowstate): bool {
        if (!$this->get_instance()->markingworkflow) {
            return false;
        }

        return in_array($workflowstate, [
            ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE,
            ASSIGN_MARKING_WORKFLOW_STATE_RELEASED,
        ]);
    }

    /**
     * Determines if grading is restricted by multiple marking requirements.
     * When grading is restricted grades can only be updated through marking calculations.
     *
     * @param int|null $gradeid
     * @param int $studentid
     * @return bool true if grading is restricted
     */
    public function grading_restricted(?int $gradeid, int $studentid): bool {
        if (!$this->is_using_multiple_marking()) {
            return false;
        }

        // The agreed grade and workflow state can only be updated when all markers have marked,
        // or when the user has the capability to override multiple marking results.
        if (has_capability('mod/assign:managerestrictedgrades', $this->get_context())) {
            return false;
        }

        return empty($gradeid) || !$this->all_markers_marked($gradeid, $studentid);
    }

    /**
     * Returns the active grading controller configured for this assignment.
     *
     * @param int $studentid Student user ID, required to sort and label multiple instances.
     * @return gradingform_controller|null
     */
    protected function get_grading_controller(int $studentid = 0): ?gradingform_controller {
        $gradingmanager = get_grading_manager($this->get_context(), 'mod_assign', 'submissions');
        $controller = $gradingmanager->get_active_controller();
        if (!isset($controller)) {
            return null;
        }

        $grade = $this->get_instance()->grade;
        $controller->set_grade_range(make_grades_menu($grade), $grade > 0);

        $multimarking = $this->is_using_multiple_marking();
        $controller->set_allow_multiple_raters($multimarking);

        if (!$multimarking || empty($studentid)) {
            return $controller;
        }

        $allocatedmarkers = $this->get_marker_allocations($studentid, false);
        $controller->set_rater_order(array_column($allocatedmarkers, 'marker'));

        if (!$this->is_hidden_grader() || has_capability('mod/assign:showhiddengrader', $this->context)) {
            // Use the marker identity as the label.
            $controller->set_display_rater_identity(true);
        } else {
            // Otherwise show the marker position.
            $raterlabels = [];
            foreach ($allocatedmarkers as $pos => $marker) {
                $raterlabels[$marker->marker] = get_string('markernumber', 'assign', $pos);
            }
            $controller->set_rater_labels($raterlabels);
        }
        return $controller;
    }

    /**
     * Get an instance of a grading form if advanced grading is enabled.
     * This is specific to the assignment, marker and student.
     *
     * @param int $userid - The student userid
     * @param stdClass|false $grade - The grade record
     * @param bool $gradingdisabled
     * @return mixed gradingform_instance|null $gradinginstance
     */
    protected function get_grading_instance($userid, $grade, $gradingdisabled) {
        global $CFG, $USER;

        $gradinginstance = null;
        if ($controller = $this->get_grading_controller()) {
            $itemid = null;
            if ($grade) {
                $itemid = $grade->id;
            }
            if ($gradingdisabled && $itemid) {
                $gradinginstance = $controller->get_current_instance($USER->id, $itemid);
            } else if (!$gradingdisabled) {
                $instanceid = optional_param('advancedgradinginstanceid', 0, PARAM_INT);
                $gradinginstance = $controller->get_or_create_instance($instanceid, $USER->id, $itemid);
            }
        }
        return $gradinginstance;
    }

    /**
     * Add elements to grade form.
     *
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @param array $params
     * @return void
     */
    public function add_grade_form_elements(MoodleQuickForm $mform, stdClass $data, $params) {
        global $USER, $CFG, $SESSION, $PAGE;
        $settings = $this->get_instance();

        $rownum = isset($params['rownum']) ? $params['rownum'] : 0;
        $last = isset($params['last']) ? $params['last'] : true;
        $useridlistid = isset($params['useridlistid']) ? $params['useridlistid'] : 0;
        $userid = isset($params['userid']) ? $params['userid'] : 0;
        $attemptnumber = isset($params['attemptnumber']) ? $params['attemptnumber'] : 0;
        $gradingpanel = !empty($params['gradingpanel']);
        $bothids = ($userid && $useridlistid);
        $markerpage = (isset($params['marker']) && $params['marker']);

        if (!$userid || $bothids) {
            $useridlist = $this->get_grading_userid_list(true, $useridlistid);
        } else {
            $useridlist = array($userid);
            $rownum = 0;
            $useridlistid = '';
        }

        $userid = $useridlist[$rownum];
        // We need to create a grade record matching this attempt number
        // or the feedback plugin will have no way to know what is the correct attempt.
        $grade = $this->get_user_grade($userid, true, $attemptnumber);

        $submission = null;
        if ($this->get_instance()->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, false, $attemptnumber);
        } else {
            $submission = $this->get_user_submission($userid, false, $attemptnumber);
        }

        $pagename = $markerpage ? get_string('marknoun', 'assign') : get_string('gradenoun');
        $mform->addElement('header', 'gradeheader', $pagename);

        $gradingdisabled = $this->grading_disabled($userid);
        $gradingrestricted = !$markerpage && $this->grading_restricted($grade->id, $userid);
        if ($gradingrestricted) {
            $warning = $this->get_renderer()->notification(get_string('gradingrestricted', 'assign'), 'warning', false);
            $mform->addElement('html', $warning);
        }

        if ($this->is_using_advanced_grading()) {
            if ($gradingdisabled) {
                $mform->addElement('static', 'gradedisabled', '', get_string('gradelocked', 'assign'));
            }

            // Only display the advanced grading interface on the marking page when using multiple markers.
            if (!$this->is_using_multiple_marking() || $markerpage) {
                if ($gradinginstance = $this->get_grading_instance($userid, $grade, $gradingdisabled)) {
                    $attributes = ['gradinginstance' => $gradinginstance];
                    $gradingelement = $mform->addElement('grading', 'advancedgrading', $pagename . ':', $attributes);
                    if ($gradingdisabled) {
                        $gradingelement->freeze();
                    } else {
                        $mform->addElement('hidden', 'advancedgradinginstanceid', $gradinginstance->get_id());
                        $mform->setType('advancedgradinginstanceid', PARAM_INT);
                    }
                }
            } else {
                // The multi marking grading page should display read only versions of all current instances.
                $viewfullnames = has_capability('moodle/site:viewfullnames', $this->get_context());
                foreach ($this->get_grading_controller($userid)->get_current_instances($grade->id) as $instance) {
                    $elementname = "advancedgrading_" . $instance->get_data('id');
                    $marker = \core_user::get_user($instance->get_data('raterid'));
                    $heading = $marker ? fullname($marker, $viewfullnames) : get_string('unknownuser');
                    $attributes = [
                        'gradinginstance' => $instance,
                        'hidedescription' => true,
                    ];
                    $mform->addElement('grading', $elementname, $heading, $attributes)->freeze();
                }
            }
        } else {
            // Use simple direct grading.
            if ($this->get_instance()->grade > 0) {
                if (!$gradingdisabled) {
                    if (array_key_exists('marker', $params) && $params['marker']) {
                        $name = get_string('markoutof', 'assign', $this->get_instance()->grade);
                        $mform->addElement('text', 'mark', $name);
                        $mform->addHelpButton('mark', 'markoutof', 'assign');
                        $mform->setType('mark', PARAM_RAW);
                    } else {
                        $name = get_string('gradeoutof', 'assign', $this->get_instance()->grade);
                        $mform->addElement('text', 'grade', $name);
                        $mform->addHelpButton('grade', 'gradeoutofhelp', 'assign');
                        $mform->setType('grade', PARAM_RAW);
                        if ($gradingrestricted) {
                            $mform->freeze('grade');
                        }
                    }
                } else {
                    $name = get_string('gradeoutof', 'assign', $this->get_instance()->grade);
                    $strgradelocked = get_string('gradelocked', 'assign');
                    $mform->addElement('static', 'gradedisabled', $name, $strgradelocked);
                    $mform->addHelpButton('gradedisabled', 'gradeoutofhelp', 'assign');
                }
            } else {
                $grademenu = array(-1 => get_string("nograde")) + make_grades_menu($this->get_instance()->grade);
                if (count($grademenu) > 1) {
                    if (array_key_exists('marker', $params) && $params['marker']) {
                        $name = get_string('markverb', 'assign');
                        $gradingelement = $mform->addElement('select', 'mark', $name . ':', $grademenu);
                        // The mark is already formatted with format_float so it needs to be converted back to an integer.
                        if (!empty($data->mark)) {
                            $data->mark = (int)unformat_float($data->mark);
                        }
                        $mform->setType('mark', PARAM_INT);
                    } else {
                        $gradingelement = $mform->addElement('select', 'grade', get_string('gradenoun') . ':', $grademenu);

                        // The grade is already formatted with format_float so it needs to be converted back to an integer.
                        if (!empty($data->grade)) {
                            $data->grade = (int)unformat_float($data->grade);
                        }
                        $mform->setType('grade', PARAM_INT);
                        if ($gradingrestricted) {
                            $gradingelement->freeze();
                        }
                    }
                    if ($gradingdisabled) {
                        $gradingelement->freeze();
                    }
                }
            }
        }

        $gradinginfo = grade_get_grades($this->get_course()->id,
                                        'mod',
                                        'assign',
                                        $this->get_instance()->id,
                                        $userid);
        if (!empty($CFG->enableoutcomes)) {
            foreach ($gradinginfo->outcomes as $index => $outcome) {
                $options = make_grades_menu(-$outcome->scaleid);
                $options[0] = get_string('nooutcome', 'grades');
                if ($outcome->grades[$userid]->locked) {
                    $mform->addElement('static',
                                       'outcome_' . $index . '[' . $userid . ']',
                                       $outcome->name . ':',
                                       $options[$outcome->grades[$userid]->grade]);
                } else {
                    $attributes = array('id' => 'menuoutcome_' . $index );
                    $mform->addElement('select',
                                       'outcome_' . $index . '[' . $userid . ']',
                                       $outcome->name.':',
                                       $options,
                                       $attributes);
                    $mform->setType('outcome_' . $index . '[' . $userid . ']', PARAM_INT);
                    $mform->setDefault('outcome_' . $index . '[' . $userid . ']',
                                       $outcome->grades[$userid]->grade);
                }
            }
        }

        $capabilitylist = array('gradereport/grader:view', 'moodle/grade:viewall');
        $usergrade = get_string('notgraded', 'assign');
        if (has_all_capabilities($capabilitylist, $this->get_course_context())) {
            $urlparams = array('id'=>$this->get_course()->id);
            $url = new moodle_url('/grade/report/grader/index.php', $urlparams);
            if (isset($gradinginfo->items[0]->grades[$userid]->grade)) {
                $usergrade = $gradinginfo->items[0]->grades[$userid]->str_grade;
            }
            $gradestring = $this->get_renderer()->action_link($url, $usergrade);
        } else {
            if (isset($gradinginfo->items[0]->grades[$userid]) &&
                    !$gradinginfo->items[0]->grades[$userid]->hidden) {
                $usergrade = $gradinginfo->items[0]->grades[$userid]->str_grade;
            }
            $gradestring = $usergrade;
        }

        // Penalty indicator.
        $userassigngrade = $gradinginfo->items[0]->grades[$userid];
        if (isset($userassigngrade->grade)) {
            $gradegrade = new \grade_grade();
            $gradegrade->deductedmark = $userassigngrade->deductedmark;
            $gradegrade->overridden = $userassigngrade->overridden;
            $penaltyindicator = \core_grades\penalty_manager::show_penalty_indicator($gradegrade);
            $gradestring = $penaltyindicator . $gradestring;
        }

        if ($this->get_instance()->markingworkflow) {
            if ($markerpage) {
                $mark = $this->get_mark($grade->id, $USER->id);
                $currentstate = ($mark) ? $mark->workflowstate : null;
            } else {
                $currentstate = $data->workflowstate ?? null;
            }
            $states = $this->get_marking_workflow_states_for_current_user((int)$markerpage);
            $options = array('' => get_string('markingworkflowstatenotmarked', 'assign')) + $states;
            $select = $mform->addElement('select', 'workflowstate', get_string('markingworkflowstate', 'assign'), $options);
            $mform->addHelpButton('workflowstate', 'markingworkflowstate', 'assign');
            if (!empty($currentstate) && !array_key_exists($currentstate, $states)) {
                // In a workflow state that user should not be able to change, so freeze workflow selector.
                // Have to add the state so it shows in the frozen selector.
                $allworkflowstates = $this->get_all_marking_workflow_states();
                $select->addOption($allworkflowstates[$currentstate], $currentstate);
                $mform->freeze('workflowstate');
            }
            if ($gradingrestricted) {
                if (empty($currentstate)) {
                    $select->setSelected('');
                }
                $mform->freeze('workflowstate');
            }

            // The grade and mark should be read-only once it has already been released, or ready for release.
            $gradingstatus = $this->get_grading_status($userid);
            $gradinglocked = $this->grading_locked($userid);
            if ($gradinglocked && $mform->elementExists('grade')) {
                $mform->freeze('grade');
            }
            if ($gradinglocked && $mform->elementExists('mark')) {
                $mform->freeze('mark');
            }
            if ($gradinglocked && $mform->elementExists('advancedgrading')) {
                $mform->freeze('advancedgrading');
            }
            if ($gradinglocked && $markerpage) {
                $mform->freeze('workflowstate');
            }
            if ($gradingstatus != ASSIGN_MARKING_WORKFLOW_STATE_RELEASED) {
                if ($grade->grade && $grade->grade != -1) {
                    if ($settings->grade > 0) {
                        $assigngradestring = format_float($grade->grade, $this->get_grade_item()->get_decimals());
                    } else {
                        $assigngradestring = make_grades_menu($settings->grade)[grade_floatval($grade->grade)];
                    }
                    $assigngradestring = html_writer::span($assigngradestring, 'currentgrade');
                    $label = get_string('currentassigngrade', 'assign');
                    $mform->addElement('static', 'currentassigngrade', $label, $assigngradestring);
                }
            }
        }

        if ($this->get_instance()->markingworkflow &&
            $this->get_instance()->markingallocation &&
            !$markerpage &&
            empty($data->ispreviousattempt) &&
            has_capability('mod/assign:manageallocations', $this->context)) {

            list($sort, $params) = users_order_by_sql('u');
            // Only enrolled users could be assigned as potential markers.
            $markers = get_enrolled_users($this->context, 'mod/assign:grade', 0, 'u.*', $sort);
            $markerlist = array('' =>  get_string('choosemarker', 'assign'));
            $viewfullnames ??= has_capability('moodle/site:viewfullnames', $this->context);
            foreach ($markers as $marker) {
                $markerlist[$marker->id] = fullname($marker, $viewfullnames);
            }

            // Who are the current allocated markers for this student/assignment?
            $allocatedmarkers = $this->get_marker_allocations($userid);
            for ($i = 1; $i <= $this->total_marker_count(); $i++) {
                $allocatedmarker = $allocatedmarkers[$i] ?? null;
                $group = [];

                // Add checkbox for optional markers.
                if ($this->is_marker_optional($i)) {
                    $group[] = $mform->createElement('advcheckbox', "allocatedmarkerenabled[$i]", '', get_string('enable'));
                    $mform->setDefault("allocatedmarkerenabled[$i]", $allocatedmarker && $allocatedmarker->enabled);
                    $mform->disabledIf("allocatedmarker[$i]", "allocatedmarkerenabled[$i]", 'eq', 0);
                }
                $name = get_string('markernumber', 'assign', $i);
                $group[] = $mform->createElement('select', "allocatedmarker[$i]", $name, $markerlist);
                if ($allocatedmarker) {
                    $mform->setDefault("allocatedmarker[$i]", $allocatedmarker->marker);
                }
                $mform->addGroup($group, "allocatedmarkergroup[$i]", $name, null, false);
                $mform->addHelpButton("allocatedmarkergroup[$i]", 'allocatedmarker', 'assign');

                // If the current user cannot allocate marks, disable the element.
                // We still want all values in the submission in case other positions can be updated.

                // The workflowstate condition should be fluid on pages where it can change.
                $checkworkflowstate = $gradingstatus;
                if (!$markerpage) {
                    $lockedworkflowstates = $this->marker_allocation_locked_states($i);
                    $mform->disabledIf("allocatedmarkergroup[$i]", 'workflowstate', 'in', $lockedworkflowstates);
                    $checkworkflowstate = null;
                }

                // Check the remaining allocate conditions.
                if (!$this->can_allocate_marker($userid, $i, $checkworkflowstate, $allocatedmarker)) {
                    // Freeze and disabled attributes don't send the correct value, but disabledif does.
                    $mform->disabledIf("allocatedmarkergroup[$i]", 'id', 'eq', $this->get_course_module()->id);
                }

            }
        }

        $gradestring = '<span class="currentgrade">' . $gradestring . '</span>';
        $mform->addElement('static', 'currentgrade', get_string('currentgrade', 'assign'), $gradestring);

        if (count($useridlist) > 1) {
            $strparams = array('current'=>$rownum+1, 'total'=>count($useridlist));
            $name = get_string('outof', 'assign', $strparams);
            $mform->addElement('static', 'gradingstudent', get_string('gradingstudent', 'assign'), $name);
        }

        // Let feedback plugins add elements to the grading form.
        $this->add_plugin_grade_elements($grade, $mform, $data, $userid);

        // Hidden params.
        $mform->addElement('hidden', 'id', $this->get_course_module()->id);
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'rownum', $rownum);
        $mform->setType('rownum', PARAM_INT);
        $mform->setConstant('rownum', $rownum);
        $mform->addElement('hidden', 'useridlistid', $useridlistid);
        $mform->setType('useridlistid', PARAM_ALPHANUM);
        $mform->addElement('hidden', 'attemptnumber', $attemptnumber);
        $mform->setType('attemptnumber', PARAM_INT);
        $mform->addElement('hidden', 'ajax', optional_param('ajax', 0, PARAM_INT));
        $mform->setType('ajax', PARAM_INT);
        $mform->addElement('hidden', 'userid', optional_param('userid', 0, PARAM_INT));
        $mform->setType('userid', PARAM_INT);

        if ($this->get_instance()->teamsubmission) {
            $mform->addElement('header', 'groupsubmissionsettings', get_string('groupsubmissionsettings', 'assign'));
            $mform->addElement('selectyesno', 'applytoall', get_string('applytoteam', 'assign'));
            $mform->setDefault('applytoall', 1);
        }

        // Do not show if we are editing a previous attempt.
        if (($attemptnumber == -1 || ($attemptnumber + 1) == count($this->get_all_submissions($userid))) &&
                ($this->get_instance()->maxattempts > 1 || $this->get_instance()->maxattempts == ASSIGN_UNLIMITED_ATTEMPTS)) {
            $mform->addElement('header', 'attemptsettings', get_string('attemptsettings', 'assign'));
            $attemptreopenmethod = get_string('attemptreopenmethod_' . $this->get_instance()->attemptreopenmethod, 'assign');
            $mform->addElement('static', 'attemptreopenmethod', get_string('attemptreopenmethod', 'assign'), $attemptreopenmethod);

            $attemptnumber = 0;
            if ($submission) {
                $attemptnumber = $submission->attemptnumber;
            }
            $maxattempts = $this->get_instance()->maxattempts;
            if ($maxattempts == ASSIGN_UNLIMITED_ATTEMPTS) {
                $maxattempts = get_string('unlimitedattempts', 'assign');
            }
            $mform->addelement('static', 'maxattemptslabel', get_string('maxattempts', 'assign'), $maxattempts);
            $mform->addelement('static', 'attemptnumberlabel', get_string('attemptnumber', 'assign'), $attemptnumber + 1);

            $ismanual = $this->get_instance()->attemptreopenmethod == ASSIGN_ATTEMPT_REOPEN_METHOD_MANUAL;
            $issubmission = !empty($submission);
            $isunlimited = $this->get_instance()->maxattempts == ASSIGN_UNLIMITED_ATTEMPTS;
            $islessthanmaxattempts = $issubmission && ($submission->attemptnumber < ($this->get_instance()->maxattempts-1));

            if ($ismanual && (!$issubmission || $isunlimited || $islessthanmaxattempts)) {
                $mform->addElement('selectyesno', 'addattempt', get_string('addattempt', 'assign'));
                $mform->setDefault('addattempt', 0);
            }
        }
        if (!$gradingpanel) {
            $mform->addElement('selectyesno', 'sendstudentnotifications', get_string('sendstudentnotifications', 'assign'));
        } else {
            $mform->addElement('hidden', 'sendstudentnotifications', get_string('sendstudentnotifications', 'assign'));
            $mform->setType('sendstudentnotifications', PARAM_BOOL);
        }
        // Get assignment visibility information for student.
        $modinfo = get_fast_modinfo($settings->course, $userid);
        $cm = $modinfo->get_cm($this->get_course_module()->id);

        // Don't allow notification to be sent if the student can't access the assignment,
        // or until in "Released" state if using marking workflow.
        if (!$cm->uservisible) {
            $mform->setDefault('sendstudentnotifications', 0);
            $mform->freeze('sendstudentnotifications');
        } else if ($this->get_instance()->markingworkflow) {
            $mform->setDefault('sendstudentnotifications', 0);
            if (!$gradingpanel) {
                $mform->disabledIf('sendstudentnotifications', 'workflowstate', 'neq', ASSIGN_MARKING_WORKFLOW_STATE_RELEASED);
            }
        } else {
            $mform->setDefault('sendstudentnotifications', $this->get_instance()->sendstudentnotifications);
        }

        $mform->addElement('hidden', 'action', 'submitgrade');
        $mform->setType('action', PARAM_ALPHA);

        if (!$gradingpanel) {

            $buttonarray = array();
            $name = get_string('savechanges', 'assign');
            $buttonarray[] = $mform->createElement('submit', 'savegrade', $name);
            if (!$last) {
                $name = get_string('savenext', 'assign');
                $buttonarray[] = $mform->createElement('submit', 'saveandshownext', $name);
            }
            $buttonarray[] = $mform->createElement('cancel', 'cancelbutton', get_string('cancel'));
            $mform->addGroup($buttonarray, 'buttonar', '', array(' '), false);
            $mform->closeHeaderBefore('buttonar');
            $buttonarray = array();

            if ($rownum > 0) {
                $name = get_string('previous', 'assign');
                $buttonarray[] = $mform->createElement('submit', 'nosaveandprevious', $name);
            }

            if (!$last) {
                $name = get_string('nosavebutnext', 'assign');
                $buttonarray[] = $mform->createElement('submit', 'nosaveandnext', $name);
            }
            if (!empty($buttonarray)) {
                $mform->addGroup($buttonarray, 'navar', '', array(' '), false);
            }
        }
        // The grading form does not work well with shortforms.
        $mform->setDisableShortforms();
    }

    /**
     * Add elements in submission plugin form.
     *
     * @param mixed $submission stdClass|null
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @param int $userid The current userid (same as $USER->id)
     * @return void
     */
    protected function add_plugin_submission_elements($submission,
                                                    MoodleQuickForm $mform,
                                                    stdClass $data,
                                                    $userid) {
        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible() && $plugin->allow_submissions()) {
                $plugin->get_form_elements_for_user($submission, $mform, $data, $userid);
            }
        }
    }

    /**
     * Check if feedback plugins installed are enabled.
     *
     * @return bool
     */
    public function is_any_feedback_plugin_enabled() {
        if (!isset($this->cache['any_feedback_plugin_enabled'])) {
            $this->cache['any_feedback_plugin_enabled'] = false;
            foreach ($this->feedbackplugins as $plugin) {
                if ($plugin->is_enabled() && $plugin->is_visible()) {
                    $this->cache['any_feedback_plugin_enabled'] = true;
                    break;
                }
            }
        }

        return $this->cache['any_feedback_plugin_enabled'];

    }

    /**
     * Check if submission plugins installed are enabled.
     *
     * @return bool
     */
    public function is_any_submission_plugin_enabled() {
        if (!isset($this->cache['any_submission_plugin_enabled'])) {
            $this->cache['any_submission_plugin_enabled'] = false;
            foreach ($this->submissionplugins as $plugin) {
                if ($plugin->is_enabled() && $plugin->is_visible() && $plugin->allow_submissions()) {
                    $this->cache['any_submission_plugin_enabled'] = true;
                    break;
                }
            }
        }

        return $this->cache['any_submission_plugin_enabled'];

    }

    /**
     * Add elements to submission form.
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return void
     */
    public function add_submission_form_elements(MoodleQuickForm $mform, stdClass $data) {
        global $USER;

        $userid = $data->userid;
        // Team submissions.
        if ($this->get_instance()->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, false);
        } else {
            $submission = $this->get_user_submission($userid, false);
        }

        // Submission statement.
        $adminconfig = $this->get_admin_config();
        $requiresubmissionstatement = $this->get_instance()->requiresubmissionstatement;

        $draftsenabled = $this->get_instance()->submissiondrafts;
        $submissionstatement = '';

        if ($requiresubmissionstatement) {
            $submissionstatement = $this->get_submissionstatement($adminconfig, $this->get_instance(), $this->get_context());
        }

        // If we get back an empty submission statement, we have to set $requiredsubmisisonstatement to false to prevent
        // that the submission statement checkbox will be displayed.
        if (empty($submissionstatement)) {
            $requiresubmissionstatement = false;
        }

        $mform->addElement('header', 'submission header', get_string('addsubmission', 'mod_assign'));

        // Only show submission statement if we are editing our own submission.
        if ($requiresubmissionstatement && !$draftsenabled && $userid == $USER->id) {
            $mform->addElement('checkbox', 'submissionstatement', '', $submissionstatement);
            $mform->addRule('submissionstatement', get_string('submissionstatementrequired', 'mod_assign'),
                'required', null, 'client');
        }

        $this->add_plugin_submission_elements($submission, $mform, $data, $userid);

        // Hidden params.
        $mform->addElement('hidden', 'id', $this->get_course_module()->id);
        $mform->setType('id', PARAM_INT);

        $mform->addElement('hidden', 'userid', $userid);
        $mform->setType('userid', PARAM_INT);

        $mform->addElement('hidden', 'action', 'savesubmission');
        $mform->setType('action', PARAM_ALPHA);
    }

    /**
     * Remove any data from the current submission.
     *
     * @param int $userid
     * @return boolean
     * @throws coding_exception
     */
    public function remove_submission($userid) {
        global $USER;

        if (!$this->can_edit_submission($userid, $USER->id)) {
            $user = core_user::get_user($userid);
            $message = get_string('usersubmissioncannotberemoved', 'assign', fullname($user));
            $this->set_error_message($message);
            return false;
        }

        if ($this->get_instance()->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, false);
        } else {
            $submission = $this->get_user_submission($userid, false);
        }

        if (!$submission) {
            return false;
        }
        $submission->status = $submission->attemptnumber ? ASSIGN_SUBMISSION_STATUS_REOPENED : ASSIGN_SUBMISSION_STATUS_NEW;
        $this->update_submission($submission, $userid, false, $this->get_instance()->teamsubmission);

        // Tell each submission plugin we were saved with no data.
        $plugins = $this->get_submission_plugins();
        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->remove($submission);
            }
        }

        $completion = new completion_info($this->get_course());
        if ($completion->is_enabled($this->get_course_module()) &&
                $this->get_instance()->completionsubmit) {
            $completion->update_state($this->get_course_module(), COMPLETION_INCOMPLETE, $userid);
        }

        submission_removed::create_from_submission($this, $submission)->trigger();
        submission_status_updated::create_from_submission($this, $submission)->trigger();
        return true;
    }

    /**
     * Revert to draft.
     *
     * @param int $userid
     * @return boolean
     */
    public function revert_to_draft($userid) {
        global $DB, $USER;

        // Need grade permission.
        require_capability('mod/assign:grade', $this->context);

        if ($this->get_instance()->teamsubmission) {
            $submission = $this->get_group_submission($userid, 0, false);
        } else {
            $submission = $this->get_user_submission($userid, false);
        }

        if (!$submission) {
            return false;
        }
        $submission->status = ASSIGN_SUBMISSION_STATUS_DRAFT;
        $this->update_submission($submission, $userid, false, $this->get_instance()->teamsubmission);

        // Give each submission plugin a chance to process the reverting to draft.
        $plugins = $this->get_submission_plugins();
        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->revert_to_draft($submission);
            }
        }
        // Update the modified time on the grade (grader modified).
        $grade = $this->get_user_grade($userid, true);
        $grade->grader = $USER->id;
        $this->update_grade($grade);

        $completion = new completion_info($this->get_course());
        if ($completion->is_enabled($this->get_course_module()) &&
                $this->get_instance()->completionsubmit) {
            $completion->update_state($this->get_course_module(), COMPLETION_INCOMPLETE, $userid);
        }
        \mod_assign\event\submission_status_updated::create_from_submission($this, $submission)->trigger();
        return true;
    }

    /**
     * Remove the current submission.
     *
     * @param int $userid
     * @return boolean
     */
    protected function process_remove_submission($userid = 0) {
        require_sesskey();

        if (!$userid) {
            if ($this->is_blind_marking()) {
                $blindid = optional_param('blindid', 0, PARAM_INT);
                $userid = $this->get_user_id_for_uniqueid($blindid);
            }

            // Userid is required, if not found by blindid.
            if (!$userid) {
                $userid = required_param('userid', PARAM_INT);
            }
        }

        return $this->remove_submission($userid);
    }

    /**
     * Revert to draft.
     * Uses url parameter userid if userid not supplied as a parameter.
     *
     * @param int $userid
     * @return boolean
     */
    protected function process_revert_to_draft($userid = 0) {
        require_sesskey();

        if (!$userid) {
            if ($this->is_blind_marking()) {
                $blindid = optional_param('blindid', 0, PARAM_INT);
                if ($blindid) {
                    $userid = $this->get_user_id_for_uniqueid($blindid);
                }
            }

            // Userid is required, if not found by blindid.
            if (!$userid) {
                $userid = required_param('userid', PARAM_INT);
            }
        }

        return $this->revert_to_draft($userid);
    }

    /**
     * Prevent student updates to this submission
     *
     * @param int $userid
     * @return bool
     */
    public function lock_submission($userid) {
        global $USER, $DB;
        // Need grade permission.
        require_capability('mod/assign:grade', $this->context);

        // Give each submission plugin a chance to process the locking.
        $plugins = $this->get_submission_plugins();
        $submission = $this->get_user_submission($userid, false);

        $flags = $this->get_user_flags($userid, true);
        $flags->locked = 1;
        $this->update_user_flags($flags);

        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->lock($submission, $flags);
            }
        }

        $user = $DB->get_record('user', array('id' => $userid), '*', MUST_EXIST);
        \mod_assign\event\submission_locked::create_from_user($this, $user)->trigger();
        return true;
    }


    /**
     * Set the workflow state for multiple users
     *
     * @return void
     */
    protected function process_set_batch_marking_workflow_state() {
        global $CFG, $DB, $USER;
        // Include batch marking workflow form.
        require_once($CFG->dirroot . '/mod/assign/batchsetmarkingworkflowstateform.php');

        $formparams = array(
            'userscount' => 0,  // This form is never re-displayed, so we don't need to
            'usershtml' => '',  // initialise these parameters with real information.
            'markingworkflowstates' => $this->get_marking_workflow_states_for_current_user(),
            'assignment' => $this,
        );

        $mform = new mod_assign_batch_set_marking_workflow_state_form(null, $formparams);

        if ($mform->is_cancelled()) {
            return true;
        }

        if ($formdata = $mform->get_data()) {
            $useridlist = explode(',', $formdata->selectedusers);
            $state = $formdata->markingworkflowstate;

            foreach ($useridlist as $userid) {

                $gradingdisabled = $this->grading_disabled($userid);
                if ($gradingdisabled) {
                    continue;
                }

                // Update mark workflow state.
                if (isset($formdata->workflowcontext) && $formdata->workflowcontext === 'mark') {
                    if (!$this->is_user_allocated_marker($USER->id, $userid)) {
                        continue;
                    }

                    $grade = $this->get_user_grade($userid, true);
                    $mark = $this->get_mark($grade->id, $USER->id);
                    if (!$this->validate_mark_workflow_state($state, $mark->mark ?? null)) {
                        continue;
                    }
                    if (!$mark || $mark->workflowstate !== $state) {
                        $grade->grader = $USER->id;
                        $this->update_mark($grade, $mark ? $mark->mark : null, $state);
                    }

                    // We don't need to process notifications as marking can never set the released workflow state.
                    continue;
                }

                $grade = $this->get_user_grade($userid, true);
                if ($this->grading_restricted($grade->id, $userid)) {
                    continue;
                }

                // Update grade workflow state.
                $flags = $this->get_user_flags($userid, true);
                $flags->workflowstate = $state;

                // Clear the mailed flag if notification is requested, the student hasn't been
                // notified previously, the student can access the assignment, and the state
                // is "Released".
                $modinfo = get_fast_modinfo($this->course, $userid);
                $cm = $modinfo->get_cm($this->get_course_module()->id);
                if (
                    $formdata->sendstudentnotifications && $cm->uservisible &&
                    $state === ASSIGN_MARKING_WORKFLOW_STATE_RELEASED
                ) {
                    $flags->mailed = 0;
                }

                // Then we still want to process the flags for notifications and write the event.
                if ($this->update_user_flags($flags)) {
                    // Fetch any feedback for this student.
                    $gradebookplugin = $this->get_admin_config()->feedback_plugin_for_gradebook;
                    $gradebookplugin = str_replace('assignfeedback_', '', $gradebookplugin);
                    $plugin = $this->get_feedback_plugin_by_type($gradebookplugin);
                    if ($plugin && $plugin->is_enabled() && $plugin->is_visible()) {
                        $grade->feedbacktext = $plugin->text_for_gradebook($grade);
                        $grade->feedbackformat = $plugin->format_for_gradebook($grade);
                        $grade->feedbackfiles = $plugin->files_for_gradebook($grade);
                    }
                    $this->update_grade($grade);
                    $user = $DB->get_record('user', array('id' => $userid), '*', MUST_EXIST);
                    \mod_assign\event\workflow_state_updated::create_from_user($this, $user, $state)->trigger();
                }
            }
        }
    }

    /**
     * Set the marking allocation for multiple users
     *
     * @return void
     */
    protected function process_set_batch_marking_allocation() {
        global $CFG, $DB;

        require_capability('mod/assign:manageallocations', $this->context);

        // Include batch marking allocation form.
        require_once($CFG->dirroot . '/mod/assign/batchsetallocatedmarkerform.php');

        $formparams = array(
            'userscount' => 0,
            'usershtml' => '',
            'markercount' => $this->required_marker_count(),
            'optionalmarkercount' => $this->optional_marker_count(),
        );

        list($sort, $params) = users_order_by_sql('u');
        // Only enrolled users could be assigned as potential markers.
        $markers = get_enrolled_users($this->get_context(), 'mod/assign:grade', 0, 'u.*', $sort);
        $markerlist = array();
        foreach ($markers as $marker) {
            $markerlist[$marker->id] = fullname($marker);
        }

        $formparams['markers'] = $markerlist;

        $mform = new mod_assign_batch_set_allocatedmarker_form(null, $formparams);

        if ($mform->is_cancelled()) {
            return true;
        }

        if ($formdata = $mform->get_data()) {
            $useridlist = explode(',', $formdata->selectedusers);
            $allocatedmarkers = $formdata->allocatedmarker ?? [];
            $enabledmarkers = $formdata->allocatedmarkerenabled ?? [];

            if (!$this->validate_marker_positions($allocatedmarkers, $enabledmarkers)) {
                throw new coding_exception('Submitted marker positions are in invalid.');
            }

            foreach ($useridlist as $userid) {
                $flags = $this->get_user_flags($userid, true);
                $modifiedallocations = $this->get_modified_marker_allocation($userid, $allocatedmarkers, $enabledmarkers);
                if (!$modifiedallocations) {
                    continue;
                }

                // The batch allocation should only be applied to the user when all modified positions can be updated.
                $currentmarkers = $this->get_marker_allocations($userid);
                foreach (array_keys($modifiedallocations) as $pos) {
                    $currentmarker = $currentmarkers[$pos] ?? null;
                    if (!$this->can_allocate_marker($userid, $pos, $flags->workflowstate ?? '', $currentmarker)) {
                        continue 2;
                    }
                }

                // Update allocated markers.
                $this->update_marker_allocations($userid, $modifiedallocations);
            }
        }
    }


    /**
     * Prevent student updates to this submission.
     * Uses url parameter userid.
     *
     * @param int $userid
     * @return void
     */
    protected function process_lock_submission($userid = 0) {

        require_sesskey();

        if (!$userid) {
            if ($this->is_blind_marking()) {
                $blindid = optional_param('blindid', 0, PARAM_INT);
                if ($blindid) {
                    $userid = $this->get_user_id_for_uniqueid($blindid);
                }
            }

            // Userid is required, if not found by blindid.
            if (!$userid) {
                $userid = required_param('userid', PARAM_INT);
            }
        }

        return $this->lock_submission($userid);
    }

    /**
     * Unlock the student submission.
     *
     * @param int $userid
     * @return bool
     */
    public function unlock_submission($userid) {
        global $USER, $DB;

        // Need grade permission.
        require_capability('mod/assign:grade', $this->context);

        // Give each submission plugin a chance to process the unlocking.
        $plugins = $this->get_submission_plugins();
        $submission = $this->get_user_submission($userid, false);

        $flags = $this->get_user_flags($userid, true);
        $flags->locked = 0;
        $this->update_user_flags($flags);

        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->unlock($submission, $flags);
            }
        }

        $user = $DB->get_record('user', array('id' => $userid), '*', MUST_EXIST);
        \mod_assign\event\submission_unlocked::create_from_user($this, $user)->trigger();
        return true;
    }

    /**
     * Unlock the student submission.
     * Uses url parameter userid.
     *
     * @param int $userid
     * @return bool
     */
    protected function process_unlock_submission($userid = 0) {

        require_sesskey();

        if (!$userid) {
            if ($this->is_blind_marking()) {
                $blindid = optional_param('blindid', 0, PARAM_INT);
                if ($blindid) {
                    $userid = $this->get_user_id_for_uniqueid($blindid);
                }
            }

            // Userid is required, if not found by blindid.
            if (!$userid) {
                $userid = required_param('userid', PARAM_INT);
            }
        }

        return $this->unlock_submission($userid);
    }

    /**
     * Get all marks for a grade (a student submission record).
     * @param int $gradeid
     * @param int $studentid
     * @return array
     */
    public function get_marks(int $gradeid, int $studentid): array {
        global $DB;

        // Old marks can still be stored in the database if markers have changed. So we specifically want to
        // only get marks from currently allocated markers.
        $marks = [];
        $markers = $this->get_marker_allocations($studentid, false);
        foreach ($markers as $marker) {
            $value = $DB->get_field(
                'assign_mark',
                'mark',
                [
                    'gradeid' => $gradeid,
                    'marker' => $marker->marker,
                ]
            );
            if ($value !== false) {
                $marks[$marker->marker] = $value;
            }
        }

        return $marks;
    }

    /**
     * Get all marks records for a grade (a student submission record).
     * @param int $gradeid
     * @param int $studentid
     * @return array
     */
    public function get_mark_records(int $gradeid, int $studentid): array {
        global $DB;

        // Old marks can still be stored in the database if markers have changed. So we specifically want to
        // only get marks from currently allocated markers.
        $marks = [];
        $markers = $this->get_marker_allocations($studentid, false);
        foreach ($markers as $marker) {
            $value = $DB->get_record('assign_mark', ['gradeid' => $gradeid, 'marker' => $marker->marker]);
            if ($value !== false) {
                $marks[$marker->marker] = $value;
            }
        }

        return $marks;
    }

    /**
     * Calculate what the overall marking workflow should be based on the allocated marker states, and save it.
     * @param stdClass $grade
     * @param stdClass $flags
     * @param string|null $oldworkflowstate
     * @return void
     */
    public function calculate_and_save_overall_workflow_state(stdClass $grade, stdClass $flags, ?string $oldworkflowstate): void {
        global $DB;

        $marks = $this->get_mark_records($grade->id, $grade->userid);

        $states = [
            ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED => 0,
            ASSIGN_MARKING_WORKFLOW_STATE_INMARKING => 0,
            ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW => 0,
        ];

        // If the old workflow state is not one of the calculated states, leave it as is.
        if (!empty($oldworkflowstate) && !in_array($oldworkflowstate, array_keys($states))) {
            return;
        }

        foreach ($marks as $mark) {
            if ($mark->workflowstate == '') {
                $mark->workflowstate = ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED;
            }
            $states[$mark->workflowstate]++;
        }

        // If every marker has set theirs to Marking Complete, we can set the overall to "Marking Complete" as well.
        if ($states[ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW] === $this->expected_marker_count($grade->userid)) {
            $overall = ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW;
        } else if (
            $states[ASSIGN_MARKING_WORKFLOW_STATE_INMARKING] > 0 ||
            $states[ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW] > 0
        ) {
            // If any marker has progressed from "Not marked" we can set the overall to "In Marking".
            $overall = ASSIGN_MARKING_WORKFLOW_STATE_INMARKING;
        } else {
            // Otherwise, every marker must still be in Not marked. So that's what we set.
            // This is most commonly represented by an empty string.
            $overall = '';
        }

        $flags->workflowstate = $overall;

        // If there's only one marker, only update overall state if mark workflow state is being used.
        if (!$this->is_using_multiple_marking() && empty($overall)) {
            return;
        }

        if (
            $this->update_user_flags($flags) &&
            $overall !== $oldworkflowstate
        ) {
            $user = $DB->get_record('user', ['id' => $grade->userid], '*', MUST_EXIST);
            \mod_assign\event\workflow_state_updated::create_from_user($this, $user, $overall)->trigger();
        }
    }

    /**
     * Apply a grade from a grading form to a user (may be called multiple times for a group submission).
     *
     * @param stdClass $formdata - the data from the form
     * @param int $userid - the user to apply the grade to
     * @param int $attemptnumber - The attempt number to apply the grade to.
     * @return void
     */
    protected function apply_grade_to_user($formdata, $userid, $attemptnumber) {
        global $USER, $CFG, $DB;
        // If we are using marker allocation, are we allocated to this student? If not, we should not be able to update
        // their marks, even if they are in the same group as a student we are allocated to.
        if ($this->is_marking() && $this->get_instance()->markingworkflow && $this->get_instance()->markingallocation) {
            $markerids = array_column($this->get_marker_allocations($userid, false), 'marker');
            if (!in_array($USER->id, $markerids)) {
                return;
            }
        }

        $grade = $this->get_user_grade($userid, true, $attemptnumber);
        $originalgrade = $grade->grade;
        $gradingdisabled = $this->grading_disabled($userid);
        $gradinginstance = $this->get_grading_instance($userid, $grade, $gradingdisabled);
        $gradingrestricted = $this->grading_restricted($grade->id, $userid);
        $modifiedallocations = [];

        // Captured before the workflow state is changed below, so that a submission which both
        // enters a grade and moves the workflow on (e.g. releasing it) can still save that grade.
        $valuelocked = $gradingdisabled || $this->grading_locked($userid);

        // This must run even when grading is disabled, otherwise a grade could never be released
        // (or sent back for review) once its current state makes it read-only.
        if (isset($formdata->workflowstate) && !$this->is_marking()) {
            $flags = $this->get_user_flags($userid, true);
            $oldworkflowstate = $flags->workflowstate;
            $validstates = $this->get_marking_workflow_states_for_current_user();
            // A request is valid if the requested state is one the user's capabilities allow them to
            // set (per $validstates above), or if they're blanking the state and already had authority
            // over the state being cleared (or it was already blank). An invalid request is ignored,
            // leaving the stored state unchanged.
            if (empty($formdata->workflowstate)) {
                $validrequest = empty($oldworkflowstate) || array_key_exists($oldworkflowstate, $validstates);
            } else {
                $validrequest = array_key_exists($formdata->workflowstate, $validstates);
            }
            $flags->workflowstate = $validrequest ? $formdata->workflowstate : $oldworkflowstate;

            if (
                $validrequest &&
                !$gradingrestricted &&
                $this->update_user_flags($flags) &&
                $formdata->workflowstate !== $oldworkflowstate
            ) {
                $user = $DB->get_record('user', ['id' => $userid], '*', MUST_EXIST);
                \mod_assign\event\workflow_state_updated::create_from_user($this, $user, $formdata->workflowstate)->trigger();
            }
        }

        if (!$valuelocked) {
            if ($gradinginstance && property_exists($formdata, 'advancedgrading')) {
                if ($this->is_marking()) {
                    $gradevalue = $gradinginstance->submit_and_get_grade($formdata->advancedgrading, $grade->id);
                    $formdata->mark = ($gradevalue >= 0) ? $gradevalue : null;
                } else if (!$this->is_using_multiple_marking()) {
                    $grade->grade = $gradinginstance->submit_and_get_grade($formdata->advancedgrading, $grade->id);
                }
            } else {
                // Handle the case when grade is set to No Grade.
                if (isset($formdata->grade) && !$gradinginstance && !$gradingrestricted) {
                    $grade->grade = grade_floatval(unformat_float($formdata->grade));
                }
            }

            // Update allocated markers, but only if this is not a group submission.
            // Otherwise we can end up overriding allocated markers by trying to apply a mark/workflow.
            if (!$this->get_instance()->teamsubmission && isset($formdata->allocatedmarker)) {
                $markerids = $formdata->allocatedmarker;
                $enabledmarkers = $formdata->allocatedmarkerenabled ?? [];
                if ($this->validate_marker_positions($markerids, $enabledmarkers)) {
                    $modifiedallocations = $this->get_modified_marker_allocation($userid, $markerids, $enabledmarkers);
                }
            }
        }
        $grade->grader = $USER->id;

        $adminconfig = $this->get_admin_config();
        $gradebookplugin = $adminconfig->feedback_plugin_for_gradebook;

        $feedbackmodified = false;

        // Call save in plugins.
        foreach ($this->feedbackplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $gradingmodified = $plugin->is_feedback_modified($grade, $formdata);
                if ($gradingmodified) {
                    if (!$plugin->save($grade, $formdata)) {
                        $result = false;
                        throw new \moodle_exception($plugin->get_error());
                    }
                    // If $feedbackmodified is true, keep it true.
                    $feedbackmodified = $feedbackmodified || $gradingmodified;
                }
                if (('assignfeedback_' . $plugin->get_type()) == $gradebookplugin) {
                    // This is the feedback plugin chose to push comments to the gradebook.
                    $grade->feedbacktext = $plugin->text_for_gradebook($grade);
                    $grade->feedbackformat = $plugin->format_for_gradebook($grade);
                    $grade->feedbackfiles = $plugin->files_for_gradebook($grade);
                }
            }
        }

        // We do not want to update the timemodified if no grade was added.
        if (empty($formdata->addattempt) && $this->is_marking() && property_exists($formdata, 'mark')) {
            $this->update_mark($grade, $formdata->mark, $formdata->workflowstate ?? null);
        } else if (
            !empty($formdata->addattempt) ||
            ($originalgrade !== null && $originalgrade != -1) ||
            ($grade->grade !== null && $grade->grade != -1) ||
            $feedbackmodified
        ) {
            $this->update_grade($grade, !empty($formdata->addattempt));
        }

        // Update allocated markers.
        if ($modifiedallocations) {
            // This is done after update grade so calculations aren't overridden.
            $this->update_marker_allocations($userid, $modifiedallocations);
        }

        // We never send notifications if we have marking workflow and the grade is not released.
        if ($this->get_instance()->markingworkflow &&
                isset($formdata->workflowstate) &&
                $formdata->workflowstate != ASSIGN_MARKING_WORKFLOW_STATE_RELEASED) {
            $formdata->sendstudentnotifications = false;
        }

        // Note the default if not provided for this option is true (e.g. webservices).
        // This is for backwards compatibility.
        if (!isset($formdata->sendstudentnotifications) || $formdata->sendstudentnotifications) {
            $this->notify_grade_modified($grade, true);
        }
    }


    /**
     * Save outcomes submitted from grading form.
     *
     * @param int $userid
     * @param stdClass $formdata
     * @param int $sourceuserid The user ID under which the outcome data is accessible. This is relevant
     *                          for an outcome set to a user but applied to an entire group.
     */
    protected function process_outcomes($userid, $formdata, $sourceuserid = null) {
        global $CFG, $USER;

        if (empty($CFG->enableoutcomes)) {
            return;
        }
        if ($this->grading_disabled($userid)) {
            return;
        }

        require_once($CFG->libdir.'/gradelib.php');

        $data = array();
        $gradinginfo = grade_get_grades($this->get_course()->id,
                                        'mod',
                                        'assign',
                                        $this->get_instance()->id,
                                        $userid);

        if (!empty($gradinginfo->outcomes)) {
            foreach ($gradinginfo->outcomes as $index => $oldoutcome) {
                $name = 'outcome_'.$index;
                $sourceuserid = $sourceuserid !== null ? $sourceuserid : $userid;
                if (isset($formdata->{$name}[$sourceuserid]) &&
                        $oldoutcome->grades[$userid]->grade != $formdata->{$name}[$sourceuserid]) {
                    $data[$index] = $formdata->{$name}[$sourceuserid];
                }
            }
        }
        if (count($data) > 0) {
            grade_update_outcomes('mod/assign',
                                  $this->course->id,
                                  'mod',
                                  'assign',
                                  $this->get_instance()->id,
                                  $userid,
                                  $data);
        }
    }

    /**
     * If the requirements are met - reopen the submission for another attempt.
     * Only call this function when grading the latest attempt.
     *
     * @param int $userid The userid.
     * @param stdClass $submission The submission (may be a group submission).
     * @param bool $addattempt - True if the "allow another attempt" checkbox was checked.
     * @return bool - true if another attempt was added.
     */
    protected function reopen_submission_if_required($userid, $submission, $addattempt) {
        $instance = $this->get_instance();
        $maxattemptsreached = !empty($submission) &&
                              $submission->attemptnumber >= ($instance->maxattempts - 1) &&
                              $instance->maxattempts != ASSIGN_UNLIMITED_ATTEMPTS;
        $shouldreopen = false;
        switch ($instance->attemptreopenmethod) {
            case ASSIGN_ATTEMPT_REOPEN_METHOD_AUTOMATIC:
                $shouldreopen = true;
                break;
            case ASSIGN_ATTEMPT_REOPEN_METHOD_UNTILPASS:
                if (!is_gradable($this->course->id, 'mod', 'assign', $this->get_instance()->id)) {
                    return false;
                }
                // Check the gradetopass from the gradebook.
                $gradeitem = $this->get_grade_item();
                if ($gradeitem) {
                    $gradegrade = grade_grade::fetch(['userid' => $userid, 'itemid' => $gradeitem->id]);

                    // Do not reopen if is_passed returns null, e.g. if there is no pass criterion set.
                    if ($gradegrade && ($gradegrade->is_passed() === false)) {
                        $shouldreopen = true;
                    }
                }
                break;
            case ASSIGN_ATTEMPT_REOPEN_METHOD_MANUAL:
                if (!empty($addattempt)) {
                    $shouldreopen = true;
                }
                break;
        }
        if ($shouldreopen && !$maxattemptsreached) {
            $this->add_attempt($userid);
            return true;
        }
        return false;
    }

    /**
     * Save grade update.
     *
     * @param int $userid
     * @param  stdClass $data
     * @return bool - was the grade saved
     */
    public function save_grade($userid, $data) {

        // Need grade permission.
        require_capability('mod/assign:grade', $this->context);

        $instance = $this->get_instance();
        $submission = null;
        if ($instance->teamsubmission) {
            // We need to know what the most recent group submission is.
            // Specifically when determining if we are adding another attempt (we only want to add one attempt per team),
            // and when deciding if we need to update the gradebook with an edited grade.
            $mostrecentsubmission = $this->get_group_submission($userid, 0, false, -1);
            $this->set_most_recent_team_submission($mostrecentsubmission);
            // Get the submission that we are saving grades for. The data attempt number determines which submission attempt.
            $submission = $this->get_group_submission($userid, 0, false, $data->attemptnumber);
        } else {
            $submission = $this->get_user_submission($userid, false, $data->attemptnumber);
        }
        if ($instance->teamsubmission && !empty($data->applytoall)) {
            $groupid = 0;
            if ($this->get_submission_group($userid)) {
                $group = $this->get_submission_group($userid);
                if ($group) {
                    $groupid = $group->id;
                }
            }
            $members = $this->get_submission_group_members($groupid, true, $this->show_only_active_users());
            foreach ($members as $member) {
                // We only want to update the grade for this group submission attempt. The data attempt number could be
                // -1 which may end up in additional attempts being created for each group member instead of just one
                // additional attempt for the group.
                $this->apply_grade_to_user($data, $member->id, $submission->attemptnumber);
                $this->process_outcomes($member->id, $data, $userid);
            }
        } else {
            $this->apply_grade_to_user($data, $userid, $data->attemptnumber);

            $this->process_outcomes($userid, $data);
        }

        return true;
    }

    /**
     * Save grade.
     *
     * @param  moodleform $mform
     * @return bool - was the grade saved
     */
    protected function process_save_grade(&$mform) {
        global $CFG, $SESSION;
        // Include grade form.
        require_once($CFG->dirroot . '/mod/assign/gradeform.php');

        require_sesskey();

        $instance = $this->get_instance();
        $rownum = required_param('rownum', PARAM_INT);
        $attemptnumber = optional_param('attemptnumber', -1, PARAM_INT);
        $useridlistid = optional_param('useridlistid', $this->get_useridlist_key_id(), PARAM_ALPHANUM);
        $userid = optional_param('userid', 0, PARAM_INT);
        if (!$userid) {
            if (empty($SESSION->mod_assign_useridlist[$this->get_useridlist_key($useridlistid)])) {
                // If the userid list is not stored we must not save, as it is possible that the user in a
                // given row position may not be the same now as when the grading page was generated.
                $url = new moodle_url('/mod/assign/view.php', array('id' => $this->get_course_module()->id));
                throw new moodle_exception('useridlistnotcached', 'mod_assign', $url);
            }
            $useridlist = $SESSION->mod_assign_useridlist[$this->get_useridlist_key($useridlistid)];
        } else {
            $useridlist = array($userid);
            $rownum = 0;
        }

        $last = false;
        $userid = $useridlist[$rownum];
        if ($rownum == count($useridlist) - 1) {
            $last = true;
        }

        $data = new stdClass();

        $gradeformparams = array('rownum' => $rownum,
                                 'useridlistid' => $useridlistid,
                                 'last' => $last,
                                 'attemptnumber' => $attemptnumber,
                                 'userid' => $userid);
        $mform = new mod_assign_grade_form(null,
                                           array($this, $data, $gradeformparams),
                                           'post',
                                           '',
                                           array('class'=>'gradeform'));

        if ($formdata = $mform->get_data()) {
            return $this->save_grade($userid, $formdata);
        } else {
            return false;
        }
    }

    /**
     * This function is a static wrapper around can_upgrade.
     *
     * @param string $type The plugin type
     * @param int $version The plugin version
     * @return bool
     */
    public static function can_upgrade_assignment($type, $version) {
        $assignment = new assign(null, null, null);
        return $assignment->can_upgrade($type, $version);
    }

    /**
     * This function returns true if it can upgrade an assignment from the 2.2 module.
     *
     * @param string $type The plugin type
     * @param int $version The plugin version
     * @return bool
     */
    public function can_upgrade($type, $version) {
        if ($type == 'offline' && $version >= 2011112900) {
            return true;
        }
        foreach ($this->submissionplugins as $plugin) {
            if ($plugin->can_upgrade($type, $version)) {
                return true;
            }
        }
        foreach ($this->feedbackplugins as $plugin) {
            if ($plugin->can_upgrade($type, $version)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Copy all the files from the old assignment files area to the new one.
     * This is used by the plugin upgrade code.
     *
     * @param int $oldcontextid The old assignment context id
     * @param int $oldcomponent The old assignment component ('assignment')
     * @param int $oldfilearea The old assignment filearea ('submissions')
     * @param int $olditemid The old submissionid (can be null e.g. intro)
     * @param int $newcontextid The new assignment context id
     * @param int $newcomponent The new assignment component ('assignment')
     * @param int $newfilearea The new assignment filearea ('submissions')
     * @param int $newitemid The new submissionid (can be null e.g. intro)
     * @return int The number of files copied
     */
    public function copy_area_files_for_upgrade($oldcontextid,
                                                $oldcomponent,
                                                $oldfilearea,
                                                $olditemid,
                                                $newcontextid,
                                                $newcomponent,
                                                $newfilearea,
                                                $newitemid) {
        // Note, this code is based on some code in filestorage - but that code
        // deleted the old files (which we don't want).
        $count = 0;

        $fs = get_file_storage();

        $oldfiles = $fs->get_area_files($oldcontextid,
                                        $oldcomponent,
                                        $oldfilearea,
                                        $olditemid,
                                        'id',
                                        false);
        foreach ($oldfiles as $oldfile) {
            $filerecord = new stdClass();
            $filerecord->contextid = $newcontextid;
            $filerecord->component = $newcomponent;
            $filerecord->filearea = $newfilearea;
            $filerecord->itemid = $newitemid;
            $fs->create_file_from_storedfile($filerecord, $oldfile);
            $count += 1;
        }

        return $count;
    }

    /**
     * Add a new attempt for each user in the list - but reopen each group assignment
     * at most 1 time.
     *
     * @param array $useridlist Array of userids to reopen.
     * @return bool
     */
    protected function process_add_attempt_group($useridlist) {
        $groupsprocessed = array();
        $result = true;

        foreach ($useridlist as $userid) {
            $groupid = 0;
            $group = $this->get_submission_group($userid);
            if ($group) {
                $groupid = $group->id;
            }

            if (empty($groupsprocessed[$groupid])) {
                // We need to know what the most recent group submission is.
                // Specifically when determining if we are adding another attempt (we only want to add one attempt per team),
                // and when deciding if we need to update the gradebook with an edited grade.
                $currentsubmission = $this->get_group_submission($userid, 0, false, -1);
                $this->set_most_recent_team_submission($currentsubmission);
                $result = $this->process_add_attempt($userid) && $result;
                $groupsprocessed[$groupid] = true;
            }
        }
        return $result;
    }

    /**
     * Check for a sess key and then call add_attempt.
     *
     * @param int $userid int The user to add the attempt for
     * @return bool - true if successful.
     */
    protected function process_add_attempt($userid) {
        require_sesskey();

        return $this->add_attempt($userid);
    }

    /**
     * Add a new attempt for a user.
     *
     * @param int $userid int The user to add the attempt for
     * @return bool - true if successful.
     */
    protected function add_attempt($userid) {
        require_capability('mod/assign:grade', $this->context);

        // If additional attempts are disallowed.
        if ($this->get_instance()->maxattempts == 1) {
            return false;
        }

        if ($this->get_instance()->teamsubmission) {
            $oldsubmission = $this->get_group_submission($userid, 0, false);
        } else {
            $oldsubmission = $this->get_user_submission($userid, false);
        }

        if (!$oldsubmission) {
            return false;
        }

        // No more than max attempts allowed.
        if ($this->get_instance()->maxattempts != ASSIGN_UNLIMITED_ATTEMPTS &&
            $oldsubmission->attemptnumber >= ($this->get_instance()->maxattempts - 1)) {
            return false;
        }

        // Create the new submission record for the group/user.
        if ($this->get_instance()->teamsubmission) {
            if (isset($this->mostrecentteamsubmission)) {
                // Team submissions can end up in this function for each user (via save_grade). We don't want to create
                // more than one attempt for the whole team.
                if ($this->mostrecentteamsubmission->attemptnumber == $oldsubmission->attemptnumber) {
                    $newsubmission = $this->get_group_submission($userid, 0, true, $oldsubmission->attemptnumber + 1);
                } else {
                    $newsubmission = $this->get_group_submission($userid, 0, false, $oldsubmission->attemptnumber);
                }
            } else {
                debugging('Please use set_most_recent_team_submission() before calling add_attempt', DEBUG_DEVELOPER);
                $newsubmission = $this->get_group_submission($userid, 0, true, $oldsubmission->attemptnumber + 1);
            }
        } else {
            $newsubmission = $this->get_user_submission($userid, true, $oldsubmission->attemptnumber + 1);
        }

        // Set the status of the new attempt to reopened.
        $newsubmission->status = ASSIGN_SUBMISSION_STATUS_REOPENED;

        // Give each submission plugin a chance to process the add_attempt.
        $plugins = $this->get_submission_plugins();
        foreach ($plugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                $plugin->add_attempt($oldsubmission, $newsubmission);
            }
        }

        $this->update_submission($newsubmission, $userid, false, $this->get_instance()->teamsubmission);
        $flags = $this->get_user_flags($userid, false);
        if (isset($flags->locked) && $flags->locked) { // May not exist.
            $this->process_unlock_submission($userid);
        }
        return true;
    }

    /**
     * Get an upto date list of user grades and feedback for the gradebook.
     *
     * @param int $userid int or 0 for all users
     * @return array of grade data formated for the gradebook api
     *         The data required by the gradebook api is userid,
     *                                                   rawgrade,
     *                                                   feedback,
     *                                                   feedbackformat,
     *                                                   usermodified,
     *                                                   dategraded,
     *                                                   datesubmitted
     */
    public function get_user_grades_for_gradebook($userid) {
        global $DB, $CFG;
        $grades = array();
        $assignmentid = $this->get_instance()->id;

        $adminconfig = $this->get_admin_config();
        $gradebookpluginname = $adminconfig->feedback_plugin_for_gradebook;
        $gradebookplugin = null;

        // Find the gradebook plugin.
        foreach ($this->feedbackplugins as $plugin) {
            if ($plugin->is_enabled() && $plugin->is_visible()) {
                if (('assignfeedback_' . $plugin->get_type()) == $gradebookpluginname) {
                    $gradebookplugin = $plugin;
                }
            }
        }
        if ($userid) {
            $where = ' WHERE u.id = :userid ';
        } else {
            $where = ' WHERE u.id != :userid ';
        }

        // When the gradebook asks us for grades - only return the last attempt for each user.
        $params = array('assignid1'=>$assignmentid,
                        'assignid2'=>$assignmentid,
                        'userid'=>$userid);
        $graderesults = $DB->get_recordset_sql('SELECT
                                                    u.id as userid,
                                                    s.timemodified as datesubmitted,
                                                    g.grade as rawgrade,
                                                    g.timemodified as dategraded,
                                                    g.grader as usermodified
                                                FROM {user} u
                                                LEFT JOIN {assign_submission} s
                                                    ON u.id = s.userid and s.assignment = :assignid1 AND
                                                    s.latest = 1
                                                JOIN {assign_grades} g
                                                    ON u.id = g.userid and g.assignment = :assignid2 AND
                                                    g.attemptnumber = s.attemptnumber' .
                                                $where, $params);

        foreach ($graderesults as $result) {
            $gradingstatus = $this->get_grading_status($result->userid);
            if (!$this->get_instance()->markingworkflow || $gradingstatus == ASSIGN_MARKING_WORKFLOW_STATE_RELEASED) {
                $gradebookgrade = clone $result;
                // Now get the feedback.
                if ($gradebookplugin) {
                    $grade = $this->get_user_grade($result->userid, false);
                    if ($grade) {
                        $feedbacktext = $gradebookplugin->text_for_gradebook($grade);
                        if (!empty($feedbacktext)) {
                            $gradebookgrade->feedback = $feedbacktext;
                        }
                        $gradebookgrade->feedbackformat = $gradebookplugin->format_for_gradebook($grade);
                        $gradebookgrade->feedbackfiles = $gradebookplugin->files_for_gradebook($grade);
                    }
                }
                $grades[$gradebookgrade->userid] = $gradebookgrade;
            }
        }

        $graderesults->close();
        return $grades;
    }

    /**
     * Call the static version of this function
     *
     * @param int $userid The userid to lookup
     * @return int The unique id
     */
    public function get_uniqueid_for_user($userid) {
        return self::get_uniqueid_for_user_static($this->get_instance()->id, $userid);
    }

    /**
     * Foreach participant in the course - assign them a random id.
     *
     * @param int $assignid The assignid to lookup
     */
    public static function allocate_unique_ids($assignid) {
        global $DB;

        $cm = get_coursemodule_from_instance('assign', $assignid, 0, false, MUST_EXIST);
        $context = context_module::instance($cm->id);

        $currentgroup = groups_get_activity_group($cm, true);
        $users = get_enrolled_users($context, "mod/assign:submit", $currentgroup, 'u.id');

        // Shuffle the users.
        shuffle($users);

        foreach ($users as $user) {
            $record = $DB->get_record('assign_user_mapping',
                                      array('assignment'=>$assignid, 'userid'=>$user->id),
                                     'id');
            if (!$record) {
                $record = new stdClass();
                $record->assignment = $assignid;
                $record->userid = $user->id;
                $DB->insert_record('assign_user_mapping', $record);
            }
        }
    }

    /**
     * Lookup this user id and return the unique id for this assignment.
     *
     * @param int $assignid The assignment id
     * @param int $userid The userid to lookup
     * @return int The unique id
     */
    public static function get_uniqueid_for_user_static($assignid, $userid) {
        global $DB;

        // Search for a record.
        $params = array('assignment'=>$assignid, 'userid'=>$userid);
        if ($record = $DB->get_record('assign_user_mapping', $params, 'id')) {
            return $record->id;
        }

        // Be a little smart about this - there is no record for the current user.
        // We should ensure any unallocated ids for the current participant
        // list are distrubited randomly.
        self::allocate_unique_ids($assignid);

        // Retry the search for a record.
        if ($record = $DB->get_record('assign_user_mapping', $params, 'id')) {
            return $record->id;
        }

        // The requested user must not be a participant. Add a record anyway.
        $record = new stdClass();
        $record->assignment = $assignid;
        $record->userid = $userid;

        return $DB->insert_record('assign_user_mapping', $record);
    }

    /**
     * Call the static version of this function.
     *
     * @param int $uniqueid The uniqueid to lookup
     * @return int The user id or false if they don't exist
     */
    public function get_user_id_for_uniqueid($uniqueid) {
        return self::get_user_id_for_uniqueid_static($this->get_instance()->id, $uniqueid);
    }

    /**
     * Lookup this unique id and return the user id for this assignment.
     *
     * @param int $assignid The id of the assignment this user mapping is in
     * @param int $uniqueid The uniqueid to lookup
     * @return int The user id or false if they don't exist
     */
    public static function get_user_id_for_uniqueid_static($assignid, $uniqueid) {
        global $DB;

        // Search for a record.
        if ($record = $DB->get_record('assign_user_mapping',
                                      array('assignment'=>$assignid, 'id'=>$uniqueid),
                                      'userid',
                                      IGNORE_MISSING)) {
            return $record->userid;
        }

        return false;
    }

    /**
     * Get the list of marking_workflow states the current user has permission to transition a grade to.
     *
     * @param int $marker Are we on the Marker panel instead of the Grader panel? Integer representation of a bool
     *                    as it's used as an array key to return values if already retrieved.
     * @return array of state => description
     */
    public function get_marking_workflow_states_for_current_user(int $marker = 0) {
        if (!empty($this->markingworkflowstates[$marker])) {
            return $this->markingworkflowstates[$marker];
        }
        $states = array();
        if (has_capability('mod/assign:grade', $this->context)) {
            $states[ASSIGN_MARKING_WORKFLOW_STATE_INMARKING] = get_string('markingworkflowstateinmarking', 'assign');
            $states[ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW] = get_string('markingworkflowstatereadyforreview', 'assign');
        }
        if (
            has_any_capability(
                [
                    'mod/assign:reviewgrades',
                    'mod/assign:managegrades',
                ],
                $this->context
            ) &&
            !$marker
        ) {
            $states[ASSIGN_MARKING_WORKFLOW_STATE_INREVIEW] = get_string('markingworkflowstateinreview', 'assign');
            $states[ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE] = get_string('markingworkflowstatereadyforrelease', 'assign');
        }
        if (
            has_any_capability(
                [
                    'mod/assign:releasegrades',
                    'mod/assign:managegrades',
                ],
                $this->context
            ) &&
            !$marker
        ) {
            $states[ASSIGN_MARKING_WORKFLOW_STATE_RELEASED] = get_string('markingworkflowstatereleased', 'assign');
        }
        $this->markingworkflowstates[$marker] = $states;
        return $this->markingworkflowstates[$marker];
    }

    /**
     * Get the list of marking_workflow states.
     *
     * @return array Array of multiple state => description.
     */
    public function get_all_marking_workflow_states(): array {
        if (!empty($this->allmarkingworkflowstates)) {
            return $this->allmarkingworkflowstates;
        }

        $this->allmarkingworkflowstates = [
            ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED => get_string('markingworkflowstatenotmarked', 'assign'),
            ASSIGN_MARKING_WORKFLOW_STATE_INMARKING => get_string('markingworkflowstateinmarking', 'assign'),
            ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW => get_string('markingworkflowstatereadyforreview', 'assign'),
            ASSIGN_MARKING_WORKFLOW_STATE_INREVIEW => get_string('markingworkflowstateinreview', 'assign'),
            ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE => get_string('markingworkflowstatereadyforrelease', 'assign'),
            ASSIGN_MARKING_WORKFLOW_STATE_RELEASED => get_string('markingworkflowstatereleased', 'assign'),
        ];

        return $this->allmarkingworkflowstates;
    }

    /**
     * Get a list of marking workflow states where marker allocation should be locked.
     * This locked states differ for minimum required markers and optional markers.
     *
     * @param int $position Marker position
     * @return string[] Array of workflow states.
     */
    public function marker_allocation_locked_states(int $position): array {
        if ($this->is_marker_optional($position)) {
            return [
                ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE,
                ASSIGN_MARKING_WORKFLOW_STATE_RELEASED,
            ];
        } else {
            return [
                ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW,
                ASSIGN_MARKING_WORKFLOW_STATE_INREVIEW,
                ASSIGN_MARKING_WORKFLOW_STATE_READYFORRELEASE,
                ASSIGN_MARKING_WORKFLOW_STATE_RELEASED,
            ];
        }
    }

    /**
     * Check is only active users in course should be shown.
     *
     * @return bool true if only active users should be shown.
     */
    public function show_only_active_users() {
        global $CFG;

        if (is_null($this->showonlyactiveenrol)) {
            $defaultgradeshowactiveenrol = !empty($CFG->grade_report_showonlyactiveenrol);
            $this->showonlyactiveenrol = get_user_preferences('grade_report_showonlyactiveenrol', $defaultgradeshowactiveenrol);

            if (!is_null($this->context)) {
                $this->showonlyactiveenrol = $this->showonlyactiveenrol ||
                            !has_capability('moodle/course:viewsuspendedusers', $this->context);
            }
        }
        return $this->showonlyactiveenrol;
    }

    /**
     * Return true is user is active user in course else false
     *
     * @param int $userid
     * @return bool true is user is active in course.
     */
    public function is_active_user($userid) {
        return !in_array($userid, get_suspended_userids($this->context, true));
    }

    /**
     * Returns true if gradebook feedback plugin is enabled
     *
     * @return bool true if gradebook feedback plugin is enabled and visible else false.
     */
    public function is_gradebook_feedback_enabled() {
        // Get default grade book feedback plugin.
        $adminconfig = $this->get_admin_config();
        $gradebookplugin = $adminconfig->feedback_plugin_for_gradebook;
        $gradebookplugin = str_replace('assignfeedback_', '', $gradebookplugin);

        // Check if default gradebook feedback is visible and enabled.
        $gradebookfeedbackplugin = $this->get_feedback_plugin_by_type($gradebookplugin);

        if (empty($gradebookfeedbackplugin)) {
            return false;
        }

        if ($gradebookfeedbackplugin->is_visible() && $gradebookfeedbackplugin->is_enabled()) {
            return true;
        }

        // Gradebook feedback plugin is either not visible/enabled.
        return false;
    }

    /**
     * Returns the grading status.
     *
     * @param int $userid the user id
     * @return string returns the grading status
     */
    public function get_grading_status($userid) {
        if ($this->get_instance()->markingworkflow) {
            $flags = $this->get_user_flags($userid, false);
            if (!empty($flags->workflowstate)) {
                return $flags->workflowstate;
            }
            return ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED;
        } else {
            $attemptnumber = optional_param('attemptnumber', -1, PARAM_INT);
            $grade = $this->get_user_grade($userid, false, $attemptnumber);

            if (!empty($grade) && $grade->grade !== null && $grade->grade >= 0) {
                return ASSIGN_GRADING_STATUS_GRADED;
            } else {
                return ASSIGN_GRADING_STATUS_NOT_GRADED;
            }
        }
    }

    /**
     * The id used to uniquily identify the cache for this instance of the assign object.
     *
     * @return string
     */
    public function get_useridlist_key_id() {
        return $this->useridlistid;
    }

    /**
     * Generates the key that should be used for an entry in the useridlist cache.
     *
     * @param string $id Generate a key for this instance (optional)
     * @return string The key for the id, or new entry if no $id is passed.
     */
    public function get_useridlist_key($id = null) {
        global $SESSION;

        // Ensure the user id list cache is initialised.
        if (!isset($SESSION->mod_assign_useridlist)) {
            $SESSION->mod_assign_useridlist = [];
        }

        if ($id === null) {
            $id = $this->get_useridlist_key_id();
        }
        return $this->get_course_module()->id . '_' . $id;
    }

    /**
     * Updates and creates the completion records in mdl_course_modules_completion.
     *
     * @param int $teamsubmission value of 0 or 1 to indicate whether this is a group activity
     * @param int $requireallteammemberssubmit value of 0 or 1 to indicate whether all group members must click Submit
     * @param stdClass $submission the submission
     * @param int $userid the user id
     * @param int $complete
     * @param completion_info $completion
     *
     * @return null
     */
    protected function update_activity_completion_records($teamsubmission,
                                                          $requireallteammemberssubmit,
                                                          $submission,
                                                          $userid,
                                                          $complete,
                                                          $completion) {

        if (($teamsubmission && $submission->groupid > 0 && !$requireallteammemberssubmit) ||
            ($teamsubmission && $submission->groupid > 0 && $requireallteammemberssubmit &&
             $submission->status == ASSIGN_SUBMISSION_STATUS_SUBMITTED)) {

            $members = groups_get_members($submission->groupid);

            foreach ($members as $member) {
                $completion->update_state($this->get_course_module(), $complete, $member->id);
            }
        } else {
            $completion->update_state($this->get_course_module(), $complete, $userid);
        }

        return;
    }

    /**
     * Update the module completion status (set it viewed) and trigger module viewed event.
     *
     * @since Moodle 3.2
     */
    public function set_module_viewed() {
        $completion = new completion_info($this->get_course());
        $completion->set_module_viewed($this->get_course_module());

        // Trigger the course module viewed event.
        $assigninstance = $this->get_instance();
        $params = [
            'objectid' => $assigninstance->id,
            'context' => $this->get_context()
        ];
        if ($this->is_blind_marking()) {
            $params['anonymous'] = 1;
        }

        $event = \mod_assign\event\course_module_viewed::create($params);

        $event->add_record_snapshot('assign', $assigninstance);
        $event->trigger();
    }

    /**
     * Checks for any grade notices, and adds notifications. Will display on assignment main page and grading table.
     *
     * @return void The notifications API will render the notifications at the appropriate part of the page.
     */
    protected function add_grade_notices() {
        if (has_capability('mod/assign:grade', $this->get_context()) && get_config('assign', 'has_rescaled_null_grades_' . $this->get_instance()->id)) {
            $link = new \moodle_url('/mod/assign/view.php', array('id' => $this->get_course_module()->id, 'action' => 'fixrescalednullgrades'));
            \core\notification::warning(get_string('fixrescalednullgrades', 'mod_assign', ['link' => $link->out()]));
        }
    }

    /**
     * View fix rescaled null grades.
     *
     * @return bool True if null all grades are now fixed.
     */
    protected function fix_null_grades() {
        global $DB;
        $result = $DB->set_field_select(
            'assign_grades',
            'grade',
            ASSIGN_GRADE_NOT_SET,
            'grade <> ? AND grade < 0',
            [ASSIGN_GRADE_NOT_SET]
        );
        $assign = clone $this->get_instance();
        $assign->cmidnumber = $this->get_course_module()->idnumber;
        assign_update_grades($assign);
        return $result;
    }

    /**
     * View fix rescaled null grades.
     *
     * @return void The notifications API will render the notifications at the appropriate part of the page.
     */
    protected function view_fix_rescaled_null_grades() {
        global $OUTPUT;

        $o = '';

        require_capability('mod/assign:grade', $this->get_context());

        $instance = $this->get_instance();

        $o .= $this->get_renderer()->render(
            new assign_header(
                $instance,
                $this->get_context(),
                $this->show_intro(),
                $this->get_course_module()->id
            )
        );

        $confirm = optional_param('confirm', 0, PARAM_BOOL);

        if ($confirm) {
            if (confirm_sesskey()) {
                // Fix the grades.
                $this->fix_null_grades();
                unset_config('has_rescaled_null_grades_' . $instance->id, 'assign');
                // Display the success notice.
                $o .= $this->get_renderer()->notification(get_string('fixrescalednullgradesdone', 'assign'), 'notifysuccess');
            } else {
                // If the sesskey is not valid, then display the error notice.
                $o .= $this->get_renderer()->notification(get_string('invalidsesskey', 'error'), 'notifyerror');
            }
            $url = new moodle_url(
                url: '/mod/assign/view.php',
                params: [
                    'id' => $this->get_course_module()->id,
                    'action' => 'grading',
                ],
            );
            $o .= $this->get_renderer()->continue_button($url);
        } else {
            // Ask for confirmation.
            $continue = new \moodle_url('/mod/assign/view.php', array('id' => $this->get_course_module()->id, 'action' => 'fixrescalednullgrades', 'confirm' => true, 'sesskey' => sesskey()));
            $cancel = new \moodle_url('/mod/assign/view.php', array('id' => $this->get_course_module()->id));
            $o .= $OUTPUT->confirm(get_string('fixrescalednullgradesconfirm', 'mod_assign'), $continue, $cancel);
        }

        $o .= $this->view_footer();

        return $o;
    }

    /**
     * Set the most recent submission for the team.
     * The most recent team submission is used to determine if another attempt should be created when allowing another
     * attempt on a group assignment, and whether the gradebook should be updated.
     *
     * @since Moodle 3.4
     * @param stdClass $submission The most recent submission of the group.
     */
    public function set_most_recent_team_submission($submission) {
        $this->mostrecentteamsubmission = $submission;
    }

    /**
     * Return array of valid grading allocation filters for the grading interface.
     *
     * @param boolean $export Export the list of filters for a template.
     * @return array
     */
    public function get_marking_allocation_filters($export = false) {
        $markingallocation = $this->get_instance()->markingworkflow &&
            $this->get_instance()->markingallocation &&
            has_capability('mod/assign:manageallocations', $this->context);
        // Get markers to use in drop lists.
        $markingallocationoptions = array();
        if ($markingallocation) {
            list($sort, $params) = users_order_by_sql('u');
            // Only enrolled users could be assigned as potential markers.
            $markers = get_enrolled_users($this->context, 'mod/assign:grade', 0, 'u.*', $sort);
            $markingallocationoptions[''] = get_string('filternone', 'assign');
            $markingallocationoptions[ASSIGN_MARKER_FILTER_NO_MARKER] = get_string('markerfilternomarker', 'assign');
            $viewfullnames = has_capability('moodle/site:viewfullnames', $this->context);
            foreach ($markers as $marker) {
                $markingallocationoptions[$marker->id] = fullname($marker, $viewfullnames);
            }
        }
        if ($export) {
            $allocationfilter = get_user_preferences('assign_markerfilter', '');
            $result = [];
            foreach ($markingallocationoptions as $option => $label) {
                array_push($result, [
                    'key' => $option,
                    'name' => $label,
                    'active' => ($allocationfilter == $option),
                ]);
            }
            return $result;
        }
        return $markingallocationoptions;
    }

    /**
     * Return array of valid grading workflow filters for the grading interface.
     *
     * @param boolean $export Export the list of filters for a template.
     * @return array
     */
    public function get_marking_workflow_filters($export = false) {
        $markingworkflow = $this->get_instance()->markingworkflow;
        // Get marking states to show in form.
        $markingworkflowoptions = array();
        if ($markingworkflow) {
            $notmarked = get_string('markingworkflowstatenotmarked', 'assign');
            $markingworkflowoptions[''] = get_string('filternone', 'assign');
            $markingworkflowoptions[ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED] = $notmarked;
            $markingworkflowoptions = array_merge($markingworkflowoptions, $this->get_marking_workflow_states_for_current_user());
        }
        if ($export) {
            $workflowfilter = get_user_preferences('assign_workflowfilter', '');
            $result = [];
            foreach ($markingworkflowoptions as $option => $label) {
                array_push($result, [
                    'key' => $option,
                    'name' => $label,
                    'active' => ($workflowfilter == $option),
                ]);
            }
            return $result;
        }
        return $markingworkflowoptions;
    }

    /**
     * Return array of valid search filters for the grading interface.
     *
     * @param bool $grouped Whether to return the filters grouped or not.
     * @return array
     */
    public function get_filters(bool $grouped = false): array {
        $groupedfilterkeys = [
            [
                ASSIGN_FILTER_NOT_SUBMITTED,
                ASSIGN_FILTER_DRAFT,
                ASSIGN_FILTER_SUBMITTED,
                ASSIGN_FILTER_REQUIRE_GRADING,
                ASSIGN_FILTER_GRADED,
            ],
            [
                ASSIGN_FILTER_GRANTED_EXTENSION,
            ],
        ];

        $current = get_user_preferences('assign_filter', '');

        $filters = [];
        // First is always "no filter" option.
        $filters[0] = [
            [
                'key' => ASSIGN_FILTER_NONE,
                'name' => get_string('filterall', 'assign'),
                'active' => ($current == ''),
            ],
        ];

        foreach ($groupedfilterkeys as $group => $filterkeys) {
            foreach ($filterkeys as $key) {
                $filters[$group] = $filters[$group] ?? [];
                $filters[$group][] = [
                    'key' => $key,
                    'name' => get_string('filter' . $key, 'assign'),
                    'active' => ($current == $key),
                ];
            }
        }

        return $grouped ? $filters : array_merge(...$filters);
    }

    /**
     * Get the correct submission statement depending on single submisison, team submission or team submission
     * where all team memebers must submit.
     *
     * @param stdClass $adminconfig
     * @param stdClass $instance
     * @param context $context
     *
     * @return string
     */
    protected function get_submissionstatement($adminconfig, $instance, $context) {
        $submissionstatement = '';

        if (!($context instanceof context)) {
            return $submissionstatement;
        }

        // Single submission.
        if (!$instance->teamsubmission) {
            // Single submission statement is not empty.
            if (!empty($adminconfig->submissionstatement)) {
                // Format the submission statement before its sent. We turn off para because this is going within
                // a form element.
                $options = array(
                    'context' => $context,
                    'para'    => false
                );
                $submissionstatement = format_text($adminconfig->submissionstatement, FORMAT_MOODLE, $options);
            }
        } else { // Team submission.
            // One user can submit for the whole team.
            if (!empty($adminconfig->submissionstatementteamsubmission) && !$instance->requireallteammemberssubmit) {
                // Format the submission statement before its sent. We turn off para because this is going within
                // a form element.
                $options = array(
                    'context' => $context,
                    'para'    => false
                );
                $submissionstatement = format_text($adminconfig->submissionstatementteamsubmission,
                    FORMAT_MOODLE, $options);
            } else if (!empty($adminconfig->submissionstatementteamsubmissionallsubmit) &&
                $instance->requireallteammemberssubmit) {
                // All team members must submit.
                // Format the submission statement before its sent. We turn off para because this is going within
                // a form element.
                $options = array(
                    'context' => $context,
                    'para'    => false
                );
                $submissionstatement = format_text($adminconfig->submissionstatementteamsubmissionallsubmit,
                    FORMAT_MOODLE, $options);
            }
        }

        return $submissionstatement;
    }

    /**
     * Check if time limit for assignment enabled and set up.
     *
     * @param int|null $userid User ID. If null, use global user.
     * @return bool
     */
    public function is_time_limit_enabled(?int $userid = null): bool {
        $instance = $this->get_instance($userid);
        return get_config('assign', 'enabletimelimit') && !empty($instance->timelimit);
    }

    /**
     * Check if an assignment submission is already started and not yet submitted.
     *
     * @param int|null $userid User ID. If null, use global user.
     * @param int $groupid Group ID. If 0, use user id to determine group.
     * @param int $attemptnumber Attempt number. If -1, check latest submission.
     * @return bool
     */
    public function is_attempt_in_progress(?int $userid = null, int $groupid = 0, int $attemptnumber = -1): bool {
        if ($this->get_instance($userid)->teamsubmission) {
            $submission = $this->get_group_submission($userid, $groupid, false, $attemptnumber);
        } else {
            $submission = $this->get_user_submission($userid, false, $attemptnumber);
        }

        // If time limit is enabled, we only assume it is in progress if there is a start time for submission.
        $timedattemptstarted = true;
        if ($this->is_time_limit_enabled($userid)) {
            $timedattemptstarted = !empty($submission) && !empty($submission->timestarted);
        }

        return !empty($submission) && $submission->status !== ASSIGN_SUBMISSION_STATUS_SUBMITTED && $timedattemptstarted;
    }

    /**
     * Is "Allow partial release of grades while marking anonymously" enabled?
     *
     * @return bool
     */
    public function is_marking_anonymous(): bool {
        return isset($this->get_instance()->markinganonymous) && $this->get_instance()->markinganonymous;
    }

    /**
     * Is the assignment using advanced grading?
     *
     * @return bool
     */
    public function is_using_advanced_grading(): bool {
        $gradingmanager = get_grading_manager($this->get_context(), 'mod_assign', 'submissions');
        $controller = $gradingmanager->get_active_controller();
        return isset($controller);
    }

    /**
     * Is the assignment using multiple marker allocation?
     *
     * @return bool
     */
    public function is_using_multiple_marking(): bool {
        return ($this->get_instance()->markingworkflow
            && $this->get_instance()->markingallocation
            && $this->total_marker_count() > 1
        );
    }

    /**
     * Check if a user is an allocated marker on this assignment.
     *
     * Providing a student ID will check the user is allocated to that student too.
     *
     * @param int $userid The ID of the user we are checking to see if they are a marker.
     * @param int|null $studentid The ID of the student (optional).
     * @return bool
     */
    public function is_user_allocated_marker(int $userid, ?int $studentid = null): bool {
        global $DB;

        $params = [
            'assignment' => $this->get_instance()->id,
            'marker' => $userid,
        ];

        if (!empty($studentid)) {
            $params['student'] = $studentid;
        }

        $record = $DB->count_records('assign_allocated_marker', $params);

        return ($record > 0);
    }

    /**
     * Get the markers allocated to the specified student on this assignment.
     *
     * @deprecated since Moodle 5.3 MDL-87709
     * @todo MDL-89401 Final deprecation in Moodle 7.0.
     * @param int $studentid ID of the student.
     * @return array Array of allocated_marker records for this student.
     */
    #[\core\attribute\deprecated(
        replacement: 'assign::get_marker_allocations()',
        since: '5.3',
        reason: 'Use get_marker_allocations() instead.',
        mdl: 'MDL-87709'
    )]
    public function get_allocated_markers(int $studentid): array {
        global $DB;

        deprecation::emit_deprecation([self::class, __FUNCTION__]);

        $allocatedmarkers = $this->get_marker_allocations($studentid, false);
        return array_column($allocatedmarkers, null, 'id');
    }

    /**
     * Get the markers allocated to the specified student on this assignment.
     *
     * @param int $studentid ID of the student.
     * @param bool $includeplaceholders Includes optional markers that are enabled but not allocated.
     * @return array Array of allocated_marker records for this student, keyed by marker position.
     */
    public function get_marker_allocations(int $studentid, bool $includeplaceholders = true): array {
        global $DB;

        $markers = $DB->get_records(
            'assign_allocated_marker',
            [
                'student' => $studentid,
                'assignment' => $this->get_instance()->id,
            ],
            'optional ASC, id ASC',
        );

        if (!$includeplaceholders) {
            $markers = array_filter($markers, fn($marker) => !empty($marker->marker) && (!$marker->optional || $marker->enabled));
        }

        // Key by marker positions.
        $result = [];
        $pos = 1;
        $requiredcount = $this->required_marker_count();

        foreach ($markers as $marker) {
            // Increase position number when reaching the optional marker boundary.
            if ($marker->optional && $pos <= $requiredcount) {
                $pos = $requiredcount + 1;
            }
            $result[$pos] = $marker;
            $pos++;
        }

        return $result;
    }

    /**
     * Can the current user allocate a marker in the given position?
     *
     * @param int $studentid ID of the student.
     * @param int $position The marker position.
     * @param string|null $workflowstate The current workflow state. Null can be used to skip the state check.
     * @param stdClass|null $currentmarker The current allocated marker object.
     * @return bool
     */
    public function can_allocate_marker(int $studentid, int $position, ?string $workflowstate, ?stdClass $currentmarker): bool {
        if (!has_capability('mod/assign:manageallocations', $this->get_context())) {
            return false;
        }

        // Can only allocated when the marking workflow is in certain states.
        if (isset($workflowstate) && in_array($workflowstate, $this->marker_allocation_locked_states($position))) {
            return false;
        }

        // Optional markers have a separate capability.
        $optional = $this->is_marker_optional($position);
        if ($optional && !has_capability('mod/assign:manageoptionalallocations', $this->get_context())) {
            return false;
        }

        // Can allocate when there is no current marker.
        if (!$currentmarker || !$currentmarker->marker || ($optional && !$currentmarker->enabled)) {
            return true;
        }

        // Can only allocate marker when the current marker hasn't started marking the latest attempt.
        if (!has_capability('mod/assign:managemarkedallocations', $this->get_context())) {
            $grade = $this->get_user_grade($studentid, false);
            if ($grade && $this->has_started_marking($grade->id, $currentmarker->marker)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get whether the marker has started marking assignment that corresponds to the specified grade.
     *
     * @param int $gradeid The assignment grade ID.
     * @param int $markerid The marker's user ID.
     * @return bool Whether the marker has started marking.
     */
    protected function has_started_marking(int $gradeid, int $markerid): bool {
        if (!$gradeid || !$markerid) {
            return false;
        }

        $mark = $this->get_mark($gradeid, $markerid);
        if (!$mark) {
            return false;
        }

        if (isset($mark->mark) && $mark->mark >= 0) {
            return true;
        }

        return !empty($mark->workflowstate) && $mark->workflowstate !== ASSIGN_MARKING_WORKFLOW_STATE_NOTMARKED;
    }

    /**
     * Returns whether a mark record is classified as having been marked.
     *
     * @param stdClass|null $mark The assign mark record.
     * @return bool
     */
    protected function mark_is_marked(?stdClass $mark): bool {
        // The marking workflow must be set as completed and contain a valid mark value.
        $completed = isset($mark->workflowstate) && $mark->workflowstate == ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW;
        return $completed && isset($mark->mark) && $mark->mark >= 0;
    }

    /**
     * Get the user object for the marker of a given student and marker number.
     *
     * @param int $studentid The student ID.
     * @param int $number The marker number, e.g. 1, 2, etc...
     * @return stdClass|null
     */
    public function get_marker_number(int $studentid, int $number): ?stdClass {
        global $DB;

        $allocatedmarkers = $this->get_marker_allocations($studentid, false);
        if (array_key_exists($number, $allocatedmarkers) && $allocatedmarkers[$number]->marker) {
            // Then get the name of the one at the column position requested, e.g. marker1, marker2, etc...
            return \core_user::get_user($allocatedmarkers[$number]->marker);
        }
        return null;
    }

    /**
     * Is this marker position optional?
     *
     * @param int $position Marker position.
     * @return bool
     */
    public function is_marker_optional(int $position): bool {
        return $position > $this->required_marker_count();
    }

    /**
     * Gets the minimum required marker count for the assignment.
     *
     * @return int The minimum required marker count.
     */
    public function required_marker_count(): int {
        return $this->get_instance()->markercount;
    }

    /**
     * Gets the optional marker count for the assignment.
     *
     * @return int The optional marker count.
     */
    public function optional_marker_count(): int {
        return $this->get_instance()->optionalmarkercount;
    }

    /**
     * Gets the total marker marker count for the assignment.
     * This includes minimum required markers and all optional markers.
     *
     * @return int The total marker count.
     */
    public function total_marker_count(): int {
        return $this->required_marker_count() + $this->optional_marker_count();
    }

    /**
     * The expected marker count for a student.
     * This includes minimum required markers and enabled optional markers.
     *
     * @param int $studentid ID of the student user record.
     * @return int The required marker count for a student.
     */
    public function expected_marker_count(int $studentid): int {
        if (!$this->optional_marker_count()) {
            return $this->required_marker_count();
        }

        // Not all expected markers may be allocated, so we need to sum the required marker count and all that are enabled.
        $allocatedmarkers = $this->get_marker_allocations($studentid);
        $enabledoptionalmarkers = array_filter($allocatedmarkers, fn($a) => $a->optional && $a->enabled);
        return $this->required_marker_count() + count($enabledoptionalmarkers);
    }

    /**
     * Do any agreed grades exist for the latest attempt?
     *
     * @param int[] $userids Limit the search to specific userids. If not provided, all participants will checked.
     * @param bool $requiremultimarking Only search for grades when mutliple markers are being used.
     * @return bool
     */
    public function has_agreed_grade(array $userids = [], bool $requiremultimarking = true): bool {
        if (!$this->has_instance()) {
            return false;
        }

        if ($requiremultimarking && !$this->is_using_multiple_marking()) {
            return false;
        }

        if (!$userids) {
            // Gets a list of possible users and look for grades based upon that.
            $participants = $this->list_participants(0, true, false, false);
            $userids = array_keys($participants);
        }

        foreach ($userids as $userid) {
            if ($this->is_graded($userid)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the specified marker has any unfinished marks for the current assignment.
     *
     * @param int $markerid The user ID of the marker to check.
     * @return bool
     */
    public function has_unfinished_marks(int $markerid): bool {
        global $DB;

        $sql = "SELECT 1
                  FROM {assign_mark} m
                  JOIN {assign_grades} g ON m.gradeid = g.id
                  JOIN {assign_submission} s ON m.assignment = s.assignment AND g.userid = s.userid AND s.latest = 1
                  JOIN {assign_allocated_marker} am ON g.userid = am.student AND m.assignment = am.assignment
                       AND m.marker = am.marker
                 WHERE m.assignment = :assignment AND m.marker = :markerid AND m.mark >= 0
                   AND (m.workflowstate IS NULL OR m.workflowstate <> :markingcomplete)";
        $params = [
            'assignment' => $this->get_instance()->id,
            'markerid' => $markerid,
            'markingcomplete' => ASSIGN_MARKING_WORKFLOW_STATE_READYFORREVIEW,
        ];
        return $DB->record_exists_sql($sql, $params);
    }

    /**
     * Returns whether the marker count of the specified type can be updated to the provided value.
     *
     * @param int $newmarkercount The new marker count.
     * @param bool $optional True for optional marker count, false for required marker count.
     * @return bool True if the marker count can be updated.
     */
    public function can_change_marker_count(int $newmarkercount, bool $optional): bool {
        global $DB;

        if (!$this->has_instance()) {
            return true;
        }

        // Can always increase the marker count.
        $currentmarkercount = $optional ? $this->optional_marker_count() : $this->required_marker_count();
        if ($newmarkercount >= $currentmarkercount) {
            return true;
        }

        // We can only reduce the marker count when all students have enough empty marker allocations.
        $sql = "SELECT 1
                  FROM {assign_allocated_marker}
                 WHERE assignment = :assignment AND optional = :optional
              GROUP BY student
                HAVING COUNT(1) > :newmarkercount";
        $params = [
            'assignment' => $this->get_instance()->id,
            'optional' => $optional,
            'newmarkercount' => $newmarkercount,
        ];

        return !$DB->record_exists_sql($sql, $params);
    }

    /**
     * Updates agreed grades for the latest attempt based on the provided action.
     *
     * @param string $action The update action.
     */
    public function recalculate_agreed_grades(string $action): void {
        switch ($action) {
            case ASSIGN_MULTIMARKING_ACTION_RECALCULATE:
                if ($this->get_instance()->multimarkmethod === ASSIGN_MULTIMARKING_METHOD_MANUAL) {
                    $this->clear_all_agreed_grades();
                } else {
                    $this->update_all_agreed_grades();
                }
                break;
            case ASSIGN_MULTIMARKING_ACTION_CLEAR:
                $this->clear_all_agreed_grades();
                break;
            case ASSIGN_MULTIMARKING_ACTION_CALCULATE_MISSING:
                $this->calculate_missing_agreed_grades();
                break;
            case ASSIGN_MULTIMARKING_ACTION_NONE:
                break;
        }
    }

    /**
     * Gets the current agreed grades for all participants.
     *
     * @return stdClass[] Agreed grades objects from latest attempts.
     */
    protected function get_agreed_grades(): array {
        $grades = [];

        if (!$this->has_instance() || !$this->is_using_multiple_marking()) {
            return $grades;
        }

        // Gets a list of possible users and look for grades based upon that.
        $participants = $this->list_participants(0, true, false, false);
        foreach (array_keys($participants) as $userid) {
            // Marker allocation isn't stored per attempt, so only the latest attempt can be actioned.
            $grade = $this->get_user_grade($userid, false);
            if ($grade) {
                $grades[] = $grade;
            }
        }

        return $grades;
    }

    /**
     * Updates all agreed grades from marks.
     */
    protected function update_all_agreed_grades(): void {
        foreach ($this->get_agreed_grades() as $grade) {
            $this->calculate_and_save_agreed_grade($grade, true);
        }
    }

    /**
     * Calculates all missing agreed grades that can be determined from marks.
     */
    protected function calculate_missing_agreed_grades(): void {
        foreach ($this->get_agreed_grades() as $grade) {
            // Ignore agreed grades that are already determined.
            if (isset($grade->grade) && $grade->grade != -1) {
                continue;
            }

            // Calculate missing agreed grades that can now be determined.
            if ($this->can_determine_agreed_grade($grade->id, $grade->userid)) {
                $this->calculate_and_save_agreed_grade($grade, false);
            }
        }
    }

    /**
     * Clears all agreed grades.
     */
    protected function clear_all_agreed_grades(): void {
        foreach ($this->get_agreed_grades() as $grade) {
            if (!isset($grade->grade) || $grade->grade == -1) {
                continue;
            }

            $this->clear_agreed_grade($grade);
        }
    }
}

/**
 * Portfolio caller class for mod_assign.
 *
 * @package   mod_assign
 * @copyright 2012 NetSpot {@link http://www.netspot.com.au}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_portfolio_caller extends portfolio_module_caller_base {

    /** @var int callback arg - the id of submission we export */
    protected $sid;

    /** @var string component of the submission files we export*/
    protected $component;

    /** @var string callback arg - the area of submission files we export */
    protected $area;

    /** @var int callback arg - the id of file we export */
    protected $fileid;

    /** @var int callback arg - the cmid of the assignment we export */
    protected $cmid;

    /** @var string callback arg - the plugintype of the editor we export */
    protected $plugin;

    /** @var string callback arg - the name of the editor field we export */
    protected $editor;

    /**
     * Callback arg for a single file export.
     */
    public static function expected_callbackargs() {
        return array(
            'cmid' => true,
            'sid' => false,
            'area' => false,
            'component' => false,
            'fileid' => false,
            'plugin' => false,
            'editor' => false,
        );
    }

    /**
     * The constructor.
     *
     * @param array $callbackargs
     */
    public function __construct($callbackargs) {
        parent::__construct($callbackargs);
        $this->cm = get_coursemodule_from_id('assign', $this->cmid, 0, false, MUST_EXIST);
    }

    /**
     * Load data needed for the portfolio export.
     *
     * If the assignment type implements portfolio_load_data(), the processing is delegated
     * to it. Otherwise, the caller must provide either fileid (to export single file) or
     * submissionid and filearea (to export all data attached to the given submission file area)
     * via callback arguments.
     *
     * @throws     portfolio_caller_exception
     */
    public function load_data() {
        global $DB;

        $context = context_module::instance($this->cmid);

        if (empty($this->fileid)) {
            if (empty($this->sid) || empty($this->area)) {
                throw new portfolio_caller_exception('invalidfileandsubmissionid', 'mod_assign');
            }

            $submission = $DB->get_record('assign_submission', array('id' => $this->sid));
        } else {
            $submissionid = $DB->get_field('files', 'itemid', array('id' => $this->fileid, 'contextid' => $context->id));
            if ($submissionid) {
                $submission = $DB->get_record('assign_submission', array('id' => $submissionid));
            }
        }

        if (empty($submission)) {
            throw new portfolio_caller_exception('filenotfound');
        } else if ($submission->userid == 0) {
            // This must be a group submission.
            if (!groups_is_member($submission->groupid, $this->user->id)) {
                throw new portfolio_caller_exception('filenotfound');
            }
        } else if ($this->user->id != $submission->userid) {
            throw new portfolio_caller_exception('filenotfound');
        }

        // Export either an area of files or a single file (see function for more detail).
        // The first arg is an id or null. If it is an id, the rest of the args are ignored.
        // If it is null, the rest of the args are used to load a list of files from get_areafiles.
        $this->set_file_and_format_data($this->fileid,
                                        $context->id,
                                        $this->component,
                                        $this->area,
                                        $this->sid,
                                        'timemodified',
                                        false);

    }

    /**
     * Prepares the package up before control is passed to the portfolio plugin.
     *
     * @throws portfolio_caller_exception
     * @return mixed
     */
    public function prepare_package() {

        if ($this->plugin && $this->editor) {
            $options = portfolio_format_text_options();
            $context = context_module::instance($this->cmid);
            $options->context = $context;

            $plugin = $this->get_submission_plugin();

            $text = $plugin->get_editor_text($this->editor, $this->sid);
            $format = $plugin->get_editor_format($this->editor, $this->sid);

            $html = format_text($text, $format, $options);
            $html = portfolio_rewrite_pluginfile_urls($html,
                                                      $context->id,
                                                      'mod_assign',
                                                      $this->area,
                                                      $this->sid,
                                                      $this->exporter->get('format'));

            $exporterclass = $this->exporter->get('formatclass');
            if (in_array($exporterclass, array(PORTFOLIO_FORMAT_PLAINHTML, PORTFOLIO_FORMAT_RICHHTML))) {
                if ($files = $this->exporter->get('caller')->get('multifiles')) {
                    foreach ($files as $file) {
                        $this->exporter->copy_existing_file($file);
                    }
                }
                return $this->exporter->write_new_file($html, 'assignment.html', !empty($files));
            } else if ($this->exporter->get('formatclass') == PORTFOLIO_FORMAT_LEAP2A) {
                $leapwriter = $this->exporter->get('format')->leap2a_writer();
                $entry = new portfolio_format_leap2a_entry($this->area . $this->cmid,
                                                           $context->get_context_name(),
                                                           'resource',
                                                           $html);

                $entry->add_category('web', 'resource_type');
                $entry->author = $this->user;
                $leapwriter->add_entry($entry);
                if ($files = $this->exporter->get('caller')->get('multifiles')) {
                    $leapwriter->link_files($entry, $files, $this->area . $this->cmid . 'file');
                    foreach ($files as $file) {
                        $this->exporter->copy_existing_file($file);
                    }
                }
                return $this->exporter->write_new_file($leapwriter->to_xml(),
                                                       $this->exporter->get('format')->manifest_name(),
                                                       true);
            } else {
                debugging('invalid format class: ' . $this->exporter->get('formatclass'));
            }

        }

        if ($this->exporter->get('formatclass') == PORTFOLIO_FORMAT_LEAP2A) {
            $leapwriter = $this->exporter->get('format')->leap2a_writer();
            $files = array();
            if ($this->singlefile) {
                $files[] = $this->singlefile;
            } else if ($this->multifiles) {
                $files = $this->multifiles;
            } else {
                throw new portfolio_caller_exception('invalidpreparepackagefile',
                                                     'portfolio',
                                                     $this->get_return_url());
            }

            $entryids = array();
            foreach ($files as $file) {
                $entry = new portfolio_format_leap2a_file($file->get_filename(), $file);
                $entry->author = $this->user;
                $leapwriter->add_entry($entry);
                $this->exporter->copy_existing_file($file);
                $entryids[] = $entry->id;
            }
            if (count($files) > 1) {
                $baseid = 'assign' . $this->cmid . $this->area;
                $context = context_module::instance($this->cmid);

                // If we have multiple files, they should be grouped together into a folder.
                $entry = new portfolio_format_leap2a_entry($baseid . 'group',
                                                           $context->get_context_name(),
                                                           'selection');
                $leapwriter->add_entry($entry);
                $leapwriter->make_selection($entry, $entryids, 'Folder');
            }
            return $this->exporter->write_new_file($leapwriter->to_xml(),
                                                   $this->exporter->get('format')->manifest_name(),
                                                   true);
        }
        return $this->prepare_package_file();
    }

    /**
     * Fetch the plugin by its type.
     *
     * @return assign_submission_plugin
     */
    protected function get_submission_plugin() {
        global $CFG;
        if (!$this->plugin || !$this->cmid) {
            return null;
        }

        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $context = context_module::instance($this->cmid);

        $assignment = new assign($context, null, null);
        return $assignment->get_submission_plugin_by_type($this->plugin);
    }

    /**
     * Calculate a sha1 has of either a single file or a list
     * of files based on the data set by load_data.
     *
     * @return string
     */
    public function get_sha1() {

        if ($this->plugin && $this->editor) {
            $plugin = $this->get_submission_plugin();
            $options = portfolio_format_text_options();
            $options->context = context_module::instance($this->cmid);

            $text = format_text($plugin->get_editor_text($this->editor, $this->sid),
                                $plugin->get_editor_format($this->editor, $this->sid),
                                $options);
            $textsha1 = sha1($text);
            $filesha1 = '';
            try {
                $filesha1 = $this->get_sha1_file();
            } catch (portfolio_caller_exception $e) {
                // No files.
            }
            return sha1($textsha1 . $filesha1);
        }
        return $this->get_sha1_file();
    }

    /**
     * Calculate the time to transfer either a single file or a list
     * of files based on the data set by load_data.
     *
     * @return int
     */
    public function expected_time() {
        return $this->expected_time_file();
    }

    /**
     * Checking the permissions.
     *
     * @return bool
     */
    public function check_permissions() {
        $context = context_module::instance($this->cmid);
        return has_capability('mod/assign:exportownsubmission', $context);
    }

    /**
     * Display a module name.
     *
     * @return string
     */
    public static function display_name() {
        return get_string('modulename', 'assign');
    }

    /**
     * Return array of formats supported by this portfolio call back.
     *
     * @return array
     */
    public static function base_supported_formats() {
        return array(PORTFOLIO_FORMAT_FILE, PORTFOLIO_FORMAT_LEAP2A);
    }
}

/**
 * Logic to happen when a/some group(s) has/have been deleted in a course.
 *
 * @param int $courseid The course ID.
 * @param int $groupid The group id if it is known
 * @return void
 */
function assign_process_group_deleted_in_course($courseid, $groupid = null) {
    global $DB;

    $params = array('courseid' => $courseid);
    if ($groupid) {
        $params['groupid'] = $groupid;
        // We just update the group that was deleted.
        $sql = "SELECT o.id, o.assignid, o.groupid
                  FROM {assign_overrides} o
                  JOIN {assign} assign ON assign.id = o.assignid
                 WHERE assign.course = :courseid
                   AND o.groupid = :groupid";
    } else {
        // No groupid, we update all orphaned group overrides for all assign in course.
        $sql = "SELECT o.id, o.assignid, o.groupid
                  FROM {assign_overrides} o
                  JOIN {assign} assign ON assign.id = o.assignid
             LEFT JOIN {groups} grp ON grp.id = o.groupid
                 WHERE assign.course = :courseid
                   AND o.groupid IS NOT NULL
                   AND grp.id IS NULL";
    }
    $records = $DB->get_records_sql($sql, $params);
    if (!$records) {
        return; // Nothing to do.
    }
    $DB->delete_records_list('assign_overrides', 'id', array_keys($records));
    $cache = cache::make('mod_assign', 'overrides');
    foreach ($records as $record) {
        $cache->delete("{$record->assignid}_g_{$record->groupid}");
    }
}

/**
 * Change the sort order of an override
 *
 * @deprecated since Moodle 5.3 MDL-86513 - use \mod_assign\override_manager::move_group_override() instead
 * @todo MDL-87324 This will be removed in Moodle 6.0
 * @param int $id of the override
 * @param string $move direction of move
 * @param int $assignid of the assignment
 * @return bool success of operation
 */
#[\core\attribute\deprecated(
    replacement: '\mod_assign\override_manager::move_group_override',
    since: '5.3',
    mdl: 'MDL-86513',
)]
function move_group_override($id, $move, $assignid) {
    deprecation::emit_deprecation(__FUNCTION__);

    global $DB;

    // Get assignment and context.
    $assign = $DB->get_record('assign', ['id' => $assignid], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('assign', $assign->id, $assign->course, false, MUST_EXIST);
    $context = context_module::instance($cm->id);

    // Use the manager class.
    $manager = new mod_assign\override_manager($assign, $context);
    return $manager->move_group_override($id, $move);
}

/**
 * Reorder the overrides starting at the override at the given startorder.
 *
 * @deprecated since Moodle 5.3 MDL-86513 - use \mod_assign\override_manager::reorder_group_overrides() instead
 * @todo MDL-87324 This will be removed in Moodle 6.0
 * @param int $assignid of the assignment
 */
#[\core\attribute\deprecated(
    replacement: '\mod_assign\override_manager::reorder_group_overrides',
    since: '5.3',
    mdl: 'MDL-86513',
)]
function reorder_group_overrides($assignid) {
    deprecation::emit_deprecation(__FUNCTION__);

    global $DB;

    // Get assignment and context.
    $assign = $DB->get_record('assign', ['id' => $assignid], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('assign', $assign->id, $assign->course, false, MUST_EXIST);
    $context = context_module::instance($cm->id);

    // Use the manager class.
    $manager = new mod_assign\override_manager($assign, $context);
    $manager->reorder_group_overrides();
}

/**
 * Get the information about the standard assign JavaScript module.
 * @return array a standard jsmodule structure.
 */
function assign_get_js_module() {
    return array(
        'name' => 'mod_assign',
        'fullpath' => '/mod/assign/module.js',
    );
}
