<?php
require __DIR__ . '/php_files/config.php';

try {
    // Check existing columns in tbl_ui_login
    $columns = $DB->query("SHOW COLUMNS FROM tbl_ui_login");
    $existing = [];
    foreach ($columns as $c) {
        $existing[] = $c['Field'];
    }

    if (!in_array('student_id', $existing)) {
        $DB->query("ALTER TABLE tbl_ui_login ADD COLUMN student_id VARCHAR(50) NULL AFTER uname");
        $DB->query("ALTER TABLE tbl_ui_login ADD UNIQUE INDEX student_id_unique (student_id)");
        echo "Added student_id column and unique index.\n";
    } else {
        echo "student_id column already exists.\n";
    }

    if (!in_array('is_verified', $existing)) {
        $DB->query("ALTER TABLE tbl_ui_login ADD COLUMN is_verified TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
        echo "Added is_verified column.\n";
    } else {
        echo "is_verified column already exists.\n";
    }

    echo "Migration completed successfully.\n";
} catch (Exception $e) {
    echo "Migration Error: " . $e->getMessage() . "\n";
}
?>
