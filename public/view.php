<?php
require_once __DIR__ . '/../backend/db.php';
require_once __DIR__ . '/../backend/render.php';
require_once __DIR__ . '/../backend/users.php';
require_once __DIR__ . '/../backend/experiences.php';
require_once __DIR__ . '/../backend/educations.php';
require_once __DIR__ . '/../backend/skills.php';

$uid = isset($_GET['user_id']) ? intval($_GET['user_id']) : 1;

$user = grabPerson($uid);
if (!$user) {
    http_response_code(404);
    echo renderTpl('not_found.html', ['UID' => 1]);
    exit;
}

$jobs    = gatherJobs($uid);
$schools = gatherSchools($uid);
$talents = gatherTalents($uid);

function levelToPct($lvl) {
    if ($lvl == 'Expert')     return 95;
    if ($lvl == 'Proficient') return 65;
    if ($lvl == 'Beginner')   return 30;
    return 0;
}

// avatar
if (!empty($user['picture'])) {
    $avatar = renderTpl('parts/avatar_img.tpl', ['SRC' => safeOut($user['picture'])]);
} else {
    $letters = safeOut(strtoupper($user['firstname'][0] . $user['lastname'][0]));
    $avatar = renderTpl('parts/avatar_initials.tpl', ['LETTERS' => $letters]);
}

// telephone
if (!empty($user['phone'])) {
    $phoneLine = renderTpl('parts/phone_line.tpl', ['PHONE' => safeOut($user['phone'])]);
} else {
    $phoneLine = '';
}

// experiences
if (count($jobs) == 0) {
    $jobsBlock = renderTpl('parts/empty_block.tpl');
} else {
    $rows = '';
    foreach ($jobs as $j) {
        $rows .= renderTpl('parts/job_item.tpl', [
            'NAME'  => safeOut($j['name']),
            'START' => prettyMonth($j['startdate']),
            'END'   => prettyMonth($j['enddate']),
            'DESC'  => nl2br(safeOut($j['description'])),
        ]);
    }
    $jobsBlock = renderTpl('parts/jobs_list.tpl', ['ROWS' => $rows]);
}

// educations
if (count($schools) == 0) {
    $schoolsBlock = renderTpl('parts/empty_block.tpl');
} else {
    $rows = '';
    foreach ($schools as $s) {
        $rows .= renderTpl('parts/school_item.tpl', [
            'NAME'  => safeOut($s['name']),
            'START' => prettyMonth($s['startdate']),
            'END'   => prettyMonth($s['enddate']),
            'DESC'  => nl2br(safeOut($s['description'])),
        ]);
    }
    $schoolsBlock = renderTpl('parts/schools_list.tpl', ['ROWS' => $rows]);
}

// skills
if (count($talents) == 0) {
    $skillsBlock = renderTpl('parts/empty_block.tpl');
} else {
    $rows = '';
    foreach ($talents as $t) {
        $rows .= renderTpl('parts/skill_item.tpl', [
            'NAME'        => safeOut($t['name']),
            'LEVEL'       => safeOut($t['level']),
            'LEVEL_CLASS' => safeOut(strtolower($t['level'])),
            'PCT'         => levelToPct($t['level']),
        ]);
    }
    $skillsBlock = renderTpl('parts/skills_list.tpl', ['ROWS' => $rows]);
}

echo renderTpl('show.html', [
    'FULL_NAME'      => safeOut($user['firstname']) . ' ' . safeOut($user['lastname']),
    'FIRSTNAME'      => safeOut($user['firstname']),
    'LASTNAME'       => safeOut($user['lastname']),
    'LASTNAME_LOWER' => safeOut(strtolower($user['lastname'])),
    'EMAIL'          => safeOut($user['email']),
    'UID'            => $uid,
    'AVATAR'         => $avatar,
    'PHONE_LINE'     => $phoneLine,
    'JOBS_BLOCK'     => $jobsBlock,
    'SCHOOLS_BLOCK'  => $schoolsBlock,
    'SKILLS_BLOCK'   => $skillsBlock,
]);
