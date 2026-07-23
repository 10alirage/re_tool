<?php
if(!file_exists('../admin/php_files/config.php')){
    header('Location: install/');
    die();
}
if(!session_id()){ session_start(); }
include('../admin/php_files/config.php');

function test_input($data) {
    $data = trim($data);
    $data = strip_tags($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
//define('ROW_PER_PAGE',8);