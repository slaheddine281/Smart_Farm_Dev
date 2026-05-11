<?php
$files = glob('templates/animal/*.html.twig');
$replacements = [
    'fas fa-cow' => 'mdi mdi-cow',
    'fas fa-sheep' => 'mdi mdi-sheep',
    'fas fa-crow' => 'mdi mdi-bird',
    'fas fa-paw' => 'mdi mdi-paw',
    'fas fa-qrcode' => 'mdi mdi-qrcode',
    'fas fa-brain' => 'mdi mdi-brain',
    'fas fa-utensils' => 'mdi mdi-silverware',
    'fas fa-check-circle' => 'mdi mdi-check-circle',
    'fas fa-arrow-left' => 'mdi mdi-arrow-left',
    'fas fa-edit' => 'mdi mdi-pencil',
    'fas fa-plus' => 'mdi mdi-plus',
    'fas fa-plus-circle' => 'mdi mdi-plus-circle',
    'fas fa-save' => 'mdi mdi-content-save',
    'fas fa-trash-alt' => 'mdi mdi-delete',
    'fas fa-eye' => 'mdi mdi-eye',
    'fas fa-ghost' => 'mdi mdi-ghost'
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    $content = str_replace(array_keys($replacements), array_values($replacements), $content);
    file_put_contents($file, $content);
    echo "Updated $file\n";
}
