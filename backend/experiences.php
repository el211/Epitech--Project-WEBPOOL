<?php
require_once __DIR__ . '/db.php';

function gatherJobs($uid) {
    $db = bootPipe();
    $q = $db->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY (enddate IS NULL) DESC, startdate DESC");
    $q->execute([$uid]);
    return $q->fetchAll();
}

function pinJob($uid, $titre, $desc, $start, $end) {
    // si vide on met null pour la BDD
    if ($end == "")   $end = null;
    if ($start == "") $start = null;

    $db = bootPipe();
    $q = $db->prepare("INSERT INTO experiences (user_id, name, description, startdate, enddate) VALUES (?, ?, ?, ?, ?)");
    $q->execute([$uid, $titre, $desc, $start, $end]);
}

function rewriteJob($id, $uid, $titre, $desc, $start, $end) {
    if ($end == "")   $end = null;
    if ($start == "") $start = null;

    $db = bootPipe();
    $q = $db->prepare("UPDATE experiences SET name=?, description=?, startdate=?, enddate=? WHERE id=? AND user_id=?");
    $q->execute([$titre, $desc, $start, $end, $id, $uid]);
}

function chuckJob($id, $uid) {
    $db = bootPipe();
    $q = $db->prepare("DELETE FROM experiences WHERE id = ? AND user_id = ?");
    $q->execute([$id, $uid]);
}
