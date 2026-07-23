<?php
require_once __DIR__ . '/php_files/config.php';
$targetDir = realpath(__DIR__ . '/../images/banner-images');
if($targetDir === false){
    $targetDir = __DIR__ . '/../images/banner-images';
}
$result = [
    'targetDir' => $targetDir,
    'is_dir' => is_dir($targetDir),
    'is_writable' => is_writable($targetDir),
    'sys_temp_dir' => sys_get_temp_dir(),
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'max_file_uploads' => ini_get('max_file_uploads'),
    'file_uploads' => ini_get('file_uploads')
];
header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT);
