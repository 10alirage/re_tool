<?php

    define('siteUrl', 'http://localhost/RE_TOOL/');

    define('DBHost', 'localhost');
    define('DBPort', 3306);
    define('DBName', 'ads');
    define('DBUser', 'root');
    define('DBPassword', '');
    require __DIR__ . "/../class/PDO.class.php";
    $DB = new Db(DBHost, DBPort, DBName, DBUser, DBPassword);

    try {
        $DB->query("CREATE TABLE IF NOT EXISTS `tbl_subscriptions` (
          `sub_id` INT(11) NOT NULL AUTO_INCREMENT,
          `user_id` INT(11) NOT NULL,
          `phone` VARCHAR(30) DEFAULT NULL,
          `txn_id` VARCHAR(100) NOT NULL,
          `amount` DECIMAL(10,2) NOT NULL DEFAULT 2.00,
          `payment_method` VARCHAR(50) DEFAULT 'EVC Plus',
          `start_date` DATETIME NOT NULL,
          `expiry_date` DATETIME NOT NULL,
          `status` VARCHAR(20) NOT NULL DEFAULT 'active',
          PRIMARY KEY (`sub_id`),
          KEY `user_id` (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
    } catch (Exception $e) {
        // Table created or exists
    }

    function validate($data)
    {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
    }

    define('ROW_PER_PAGE', 8); //for frontend
                           // pagination script

    $page  = (isset($_GET['page'])) ? $_GET['page'] : 1;
    $limit = 5;
    $start = ($page - 1) * $limit;

    // FUNCTION to show Pagination
    function pagination($DB, $query, $params = null, $limit = null)
    {
        if ($limit != null) {
            // select count() query for pagination
            $count = $DB->query($query, $params);

            $total_record = is_array($count) ? count($count) : 0;
            $total_page = ceil($total_record / $limit);

            $url = basename($_SERVER['PHP_SELF']);
            $search_qs = (isset($_GET['search']) && $_GET['search'] !== '') ? '&search=' . urlencode($_GET['search']) : '';

            if (isset($_GET['page'])) {
                $page = (int)$_GET['page'];
            } else {
                $page = 1;
            }
            
            $output = "<ul class='pagination pull-right'>";

            if ($page > 1) {
                $output .= "<li><a href='$url?page=" . ($page - 1) . $search_qs . "'>Prev</a></li>";
            }

            if ($total_record > $limit) {
                for ($i = 1; $i <= $total_page; $i++) {
                    if ($i == $page) {
                        $cls = "class='active'";
                    } else {
                        $cls = "";
                    }
                    $output .= "<li $cls><a href='$url?page=$i" . $search_qs . "'>$i</a></li>";
                }
            }
            if ($total_page > $page) {
                $output .= "<li><a href='$url?page=" . ($page + 1) . $search_qs . "'>Next</a></li>";
            }
            $output .= "</ul>";

            echo $output;

        } else {
            return false; // If Limit is null
        }
    }
