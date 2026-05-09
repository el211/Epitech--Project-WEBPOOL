<?php
require_once __DIR__ . '/db.php';

function gatherSchools($uid) {
    $db = bootPipe();
    $q = $db->prepare("SELECT * FROM educations WHERE user_id = ? ORDER BY (enddate IS NULL) DESC, startdate DESC");
    $q->execute([$uid]);
    return $q->fetchAll();
}

function pinSchool($uid, $nom, $desc, $start, $end) {
    if ($end == "")   $end = null;
    if ($start == "") $start = null;

    $db = bootPipe();
    $q = $db->prepare("INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES (?, ?, ?, ?, ?)");
    $q->execute([$uid, $nom, $desc, $start, $end]);
}

function rewriteSchool($id, $uid, $nom, $desc, $start, $end) {
    if ($end == "")   $end = null;
    if ($start == "") $start = null;

    $db = bootPipe();
    $q = $db->prepare("UPDATE educations SET name=?, description=?, startdate=?, enddate=? WHERE id=? AND user_id=?");
    $q->execute([$nom, $desc, $start, $end, $id, $uid]);
}

function chuckSchool($id, $uid) {
    $db = bootPipe();
    $q = $db->prepare("DELETE FROM educations WHERE id = ? AND user_id = ?");
    $q->execute([$id, $uid]);
}
