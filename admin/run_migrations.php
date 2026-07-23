<?php
require __DIR__ . '/php_files/config.php';
$files = [__DIR__ . '/sql/create_seller_reviews.sql', __DIR__ . '/sql/create_chat_tables.sql'];
foreach($files as $f){
    if(!file_exists($f)){ echo "Missing: $f\n"; continue; }
    $sql = file_get_contents($f);
    // naive split by ; for migration small files
    $parts = array_filter(array_map('trim', explode(';', $sql)));
    foreach($parts as $p){
        try{ $DB->query($p); echo "OK: executed statement\n"; }catch(Exception $e){ echo "ERR: ".$e->getMessage()."\n"; }
    }
}
echo "Done\n";
?>