<?php
require_once __DIR__ . '/../backend/db.php';
require_once __DIR__ . '/../backend/render.php';
require_once __DIR__ . '/../backend/users.php';
require_once __DIR__ . '/../backend/experiences.php';
require_once __DIR__ . '/../backend/educations.php';
require_once __DIR__ . '/../backend/skills.php';
require_once __DIR__ . '/../backend/skill_hints.php';

$uid = isset($_GET['user_id']) ? intval($_GET['user_id']) : 1;

$user = grabPerson($uid);
if (!$user) {
    http_response_code(404);
    echo renderTpl('not_found.html', ['UID' => 1]);
    exit;
}

$flash = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $todo = isset($_POST['action']) ? $_POST['action'] : '';

    switch ($todo) {

        case 'update_profile':
            rewritePerson(
                $uid,
                trim($_POST['firstname'] ?? ''),
                trim($_POST['lastname']  ?? ''),
                trim($_POST['email']     ?? ''),
                trim($_POST['phone']     ?? ''),
                trim($_POST['picture']   ?? '')
            );
            $flash = "Profile updated.";
            break;

        case 'add_experience':
            pinJob(
                $uid,
                trim($_POST['name'] ?? ''),
                trim($_POST['description'] ?? ''),
                $_POST['startdate'] ?? '',
                $_POST['enddate']   ?? ''
            );
            $flash = "Experience added.";
            break;

        case 'update_experience':
            rewriteJob(
                intval($_POST['id']),
                $uid,
                trim($_POST['name'] ?? ''),
                trim($_POST['description'] ?? ''),
                $_POST['startdate'] ?? '',
                $_POST['enddate']   ?? ''
            );
            $flash = "Experience updated.";
            break;

        case 'delete_experience':
            chuckJob(intval($_POST['id']), $uid);
            $flash = "Experience deleted.";
            break;

        case 'add_education':
            pinSchool(
                $uid,
                trim($_POST['name'] ?? ''),
                trim($_POST['description'] ?? ''),
                $_POST['startdate'] ?? '',
                $_POST['enddate']   ?? ''
            );
            $flash = "Education added.";
            break;

        case 'update_education':
            rewriteSchool(
                intval($_POST['id']),
                $uid,
                trim($_POST['name'] ?? ''),
                trim($_POST['description'] ?? ''),
                $_POST['startdate'] ?? '',
                $_POST['enddate']   ?? ''
            );
            $flash = "Education updated.";
            break;

        case 'delete_education':
            chuckSchool(intval($_POST['id']), $uid);
            $flash = "Education deleted.";
            break;

        case 'add_skill':
            pinTalent($uid, trim($_POST['name'] ?? ''), $_POST['level'] ?? 'Beginner');
            $flash = "Skill added.";
            break;

        case 'update_skill':
            rewriteTalent(
                intval($_POST['id']),
                $uid,
                trim($_POST['name'] ?? ''),
                $_POST['level'] ?? 'Beginner'
            );
            $flash = "Skill updated.";
            break;

        case 'delete_skill':
            chuckTalent(intval($_POST['id']), $uid);
            $flash = "Skill deleted.";
            break;
    }

    header("Location: edit.php?user_id=" . $uid . "&msg=" . urlencode($flash ?? ''));
    exit;
}

if (!empty($_GET['msg'])) {
    $flash = $_GET['msg'];
}

$user    = grabPerson($uid);
$jobs    = gatherJobs($uid);
$schools = gatherSchools($uid);
$talents = gatherTalents($uid);

// flash
$flashBlock = $flash ? renderTpl('parts/flash.tpl', ['MESSAGE' => safeOut($flash)]) : '';

// jobs forms
if (count($jobs) == 0) {
    $jobsForms = renderTpl('parts/empty_block.tpl');
} else {
    $rows = '';
    foreach ($jobs as $j) {
        $rows .= renderTpl('parts/job_form.tpl', [
            'ID'    => intval($j['id']),
            'UID'   => $uid,
            'NAME'  => safeOut($j['name']),
            'START' => safeOut($j['startdate']),
            'END'   => safeOut($j['enddate']),
            'DESC'  => safeOut($j['description']),
        ]);
    }
    $jobsForms = $rows;
}

// schools forms
if (count($schools) == 0) {
    $schoolsForms = renderTpl('parts/empty_block.tpl');
} else {
    $rows = '';
    foreach ($schools as $s) {
        $rows .= renderTpl('parts/school_form.tpl', [
            'ID'    => intval($s['id']),
            'NAME'  => safeOut($s['name']),
            'START' => safeOut($s['startdate']),
            'END'   => safeOut($s['enddate']),
            'DESC'  => safeOut($s['description']),
        ]);
    }
    $schoolsForms = $rows;
}

// skills forms
if (count($talents) == 0) {
    $skillsForms = renderTpl('parts/empty_block.tpl');
} else {
    $rows = '';
    foreach ($talents as $t) {
        $rows .= renderTpl('parts/skill_form.tpl', [
            'ID'      => intval($t['id']),
            'NAME'    => safeOut($t['name']),
            'SEL_BEG' => $t['level'] == 'Beginner'   ? 'selected' : '',
            'SEL_PRO' => $t['level'] == 'Proficient' ? 'selected' : '',
            'SEL_EXP' => $t['level'] == 'Expert'     ? 'selected' : '',
        ]);
    }
    $skillsForms = renderTpl('parts/skills_forms_list.tpl', ['ROWS' => $rows]);
}

$hintsBlock = '';
foreach (pickSkillHints() as $sh) {
    $hintsBlock .= renderTpl('parts/skill_hint.tpl', ['V' => safeOut($sh)]);
}

echo renderTpl('edit.html', [
    'UID'           => $uid,
    'FIRSTNAME'     => safeOut($user['firstname']),
    'LASTNAME'      => safeOut($user['lastname']),
    'EMAIL'         => safeOut($user['email']),
    'PHONE'         => safeOut($user['phone']),
    'PICTURE'       => safeOut($user['picture']),
    'FLASH_BLOCK'   => $flashBlock,
    'JOBS_FORMS'    => $jobsForms,
    'SCHOOLS_FORMS' => $schoolsForms,
    'SKILLS_FORMS'  => $skillsForms,
    'SKILL_HINTS'   => $hintsBlock,
]);
