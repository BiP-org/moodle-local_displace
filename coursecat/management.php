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
 * @package   local_displace
 * @copyright 2022 Zentrum für Lernmanagement (www.lernmanagement.at)
 * @author    Robert Schrenk
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
require_login();

$categoryid = optional_param('categoryid', 0, PARAM_INT);

// Same access rule as /course/management.php, which this page replaces.
if (!\core_course_category::has_capability_on_any(['moodle/category:manage', 'moodle/course:create'])) {
    redirect(new \moodle_url('/course/index.php', $categoryid ? ['categoryid' => $categoryid] : []));
}

// get() throws an exception if the user is not allowed to see the category. The top level is always
// allowed, because a user may only have rights in some of the categories and the list below is filtered.
$category = $categoryid ? \core_course_category::get($categoryid) : \core_course_category::top();

$urlparams = array('categoryid' => $category->id);
$PAGE->set_context(\context_system::instance());
$PAGE->set_url('/local/displace/coursecat/management.php', $urlparams);

$PAGE->set_title($category->get_formatted_name());
$PAGE->set_heading($category->get_formatted_name());

$ccurl = new \moodle_url('/admin/search.php', []);
$PAGE->navbar->add(get_string('administrationsite'), $ccurl);

$ccurl = new \moodle_url('admin/category.php', ['category' => 'courses']);
$PAGE->navbar->add(get_string('courses', 'core'), $ccurl);

$ccurl = new \moodle_url('/local/displace/coursecat/management.php', []);
$PAGE->navbar->add(get_string('coursecatmanagement', 'core'), $ccurl);

if ($category->id) {
    foreach ([...$category->get_parents(), $category->id] as $pathid) {
        // Leave out parents which the user is not allowed to see.
        $pathcategory = \core_course_category::get($pathid, IGNORE_MISSING);
        if ($pathcategory) {
            $PAGE->navbar->add($pathcategory->get_formatted_name(), new \moodle_url($PAGE->url, ['categoryid' => $pathid]));
        }
    }
}

// get_children() and get_courses() only return what the user is allowed to see.
$categories = [];
foreach ($category->get_children(['sort' => ['name' => 1]]) as $child) {
    $categories[] = [
        'id' => $child->id,
        'name' => $child->name,
        'idnumber' => $child->idnumber,
        'contextid' => $child->get_context()->id,
    ];
}

$courses = [];
foreach ($category->get_courses(['sort' => ['fullname' => 1]]) as $course) {
    $courses[] = [
        'id' => $course->id,
        'fullname' => $course->fullname,
    ];
}

$params = [
    'categories' => $categories,
    'courses' => $courses,
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_displace/coursecat/management', $params);
echo $OUTPUT->footer();
