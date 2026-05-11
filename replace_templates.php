<?php
$dirs = ['templates/animal', 'templates/employee_task', 'templates/irrigation'];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.html.twig');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        if (strpos($content, "{% extends 'base.html.twig' %}") !== false) {
            $content = str_replace("{% extends 'base.html.twig' %}", "{% extends 'baseback.html.twig' %}", $content);
            file_put_contents($file, $content);
            echo "Updated $file\n";
        }
    }
}
