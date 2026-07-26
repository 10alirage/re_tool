<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include '../admin/php_files/config.php';

try {
    // 1. Get max id from tbl_ui_login where id > 0
    $max_id_val = $DB->single("SELECT MAX(id) FROM tbl_ui_login WHERE id > 0");
    $next_id = ($max_id_val !== false && $max_id_val !== null) ? ((int)$max_id_val + 1) : 17;
    if ($next_id < 17) $next_id = 17;

    // 2. Find all rows with id = 0 or NULL
    $zero_rows = $DB->query("SELECT email FROM tbl_ui_login WHERE id = 0 OR id IS NULL");

    $updated_count = 0;
    if (!empty($zero_rows)) {
        foreach ($zero_rows as $row) {
            $DB->query("UPDATE tbl_ui_login SET id = :new_id WHERE email = :email AND (id = 0 OR id IS NULL)", [
                'new_id' => $next_id,
                'email' => $row['email']
            ]);
            $next_id++;
            $updated_count++;
        }
    }

    // 3. Try to set PRIMARY KEY and AUTO_INCREMENT on tbl_ui_login(id)
    try {
        $DB->query("ALTER TABLE tbl_ui_login MODIFY id INT(11) NOT NULL AUTO_INCREMENT");
    } catch (Exception $e1) {
        try {
            $DB->query("ALTER TABLE tbl_ui_login ADD PRIMARY KEY (id)");
            $DB->query("ALTER TABLE tbl_ui_login MODIFY id INT(11) NOT NULL AUTO_INCREMENT");
        } catch (Exception $e2) {
            // Ignore if already primary key
        }
    }

    echo json_encode([
        "status" => "success",
        "message" => "User IDs fixed successfully",
        "updated_rows" => $updated_count,
        "next_available_id" => $next_id
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
