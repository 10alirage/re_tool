<?php
require_once __DIR__ . '/php_files/config.php';
$rows = $DB->query('SELECT * FROM tbl_banner');
$targetDir = realpath(__DIR__ . '/../images/banner-images');
if($targetDir === false){
    $targetDir = __DIR__ . '/../images/banner-images';
}
$out = [];
foreach($rows as $r){
    $img = $r['image'];
    $path = $targetDir . DIRECTORY_SEPARATOR . $img;
    $exists = ($img != '' && file_exists($path));
    $out[] = [
        'id' => $r['id'],
        'title' => $r['title'],
        'image' => $img,
        'file_exists' => $exists,
        'expected_path' => $path
    ];
}
header('Content-Type: application/json');
echo json_encode($out, JSON_PRETTY_PRINT);
