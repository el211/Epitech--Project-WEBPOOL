<?php
require_once __DIR__ . '/db.php';

$LEVELS_OK = ['Beginner', 'Proficient', 'Expert'];

function gatherTalents($uid) {
    $db = bootPipe();
    $sql = "SELECT * FROM skills WHERE user_id = ? ORDER BY FIELD(level, 'Expert', 'Proficient', 'Beginner'), name ASC";
    $q = $db->prepare($sql);
    $q->execute([$uid]);
    return $q->fetchAll();
}

function pinTalent($uid, $nom, $lvl) {
    global $LEVELS_OK;
    if (!in_array($lvl, $LEVELS_OK)) {
        $lvl = 'Beginner';
    }
    $db = bootPipe();
    $q = $db->prepare("INSERT INTO skills (user_id, name, level) VALUES (?, ?, ?)");
    $q->execute([$uid, $nom, $lvl]);
}

function rewriteTalent($id, $uid, $nom, $lvl) {
    global $LEVELS_OK;
    if (!in_array($lvl, $LEVELS_OK)) {
        $lvl = 'Beginner';
    }
    $db = bootPipe();
    $q = $db->prepare("UPDATE skills SET name=?, level=? WHERE id=? AND user_id=?");
    $q->execute([$nom, $lvl, $id, $uid]);
}

function chuckTalent($id, $uid) {
    $db = bootPipe();
    $q = $db->prepare("DELETE FROM skills WHERE id = ? AND user_id = ?");
    $q->execute([$id, $uid]);
}
