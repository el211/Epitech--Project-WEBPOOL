<?php

function renderTpl($name, $tokens = []) {
    $path = __DIR__ . '/../public/templates/' . $name;
    $tpl = file_get_contents($path);
    if ($tpl == false) return '';
    foreach ($tokens as $k => $v) {
        $tpl = str_replace('{{' . $k . '}}', $v, $tpl);
    }
    return $tpl;
}
