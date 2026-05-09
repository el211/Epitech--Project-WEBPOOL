<?php
require_once __DIR__ . '/db.php';

function grabPerson($uid) {
    $db = bootPipe();
    $q = $db->prepare("SELECT * FROM users WHERE id = ?");
    $q->execute([$uid]);
    return $q->fetch();
}

function rewritePerson($uid, $fn, $ln, $mail, $tel, $pic) {
    $db = bootPipe();
    $sql = "UPDATE users
            SET firstname = ?, lastname = ?, email = ?, phone = ?, picture = ?
            WHERE id = ?";
    $q = $db->prepare($sql);
    $q->execute([$fn, $ln, $mail, $tel, $pic, $uid]);
}
