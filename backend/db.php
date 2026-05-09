<?php

$DB_LINK = null;

function bootPipe() {
    global $DB_LINK;
    if ($DB_LINK) return $DB_LINK;

    $host = getenv('DB_HOST');
    if (!$host) $host = 'db';
    $base = getenv('DB_NAME') ?: 'resume';
    $usr  = getenv('DB_USER') ?: 'resume';
    $pwd  = getenv('DB_PASS') ?: 'resume';

    $dsn = "mysql:host=" . $host . ";dbname=" . $base . ";charset=utf8mb4";

    try {
        $DB_LINK = new PDO($dsn, $usr, $pwd);
        $DB_LINK->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $DB_LINK->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die("DB error: " . htmlspecialchars($e->getMessage()));
    }
    return $DB_LINK;
}

function safeOut($txt) {
    if ($txt == null) $txt = "";
    return htmlspecialchars($txt, ENT_QUOTES, 'UTF-8');
}

// si pas de date on affiche Present
function prettyMonth($d) {
    if ($d == "" || $d == "0000-00-00" || $d == null) {
        return "Present";
    }
    $t = strtotime($d);
    if ($t == false) return safeOut($d);
    return date("M Y", $t);
}
