<?php

    define('siteUrl', 'http://localhost/RE_TOOL/');

    define('DBHost', 'localhost');
    define('DBPort', 3306);
    define('DBName', 'ads');
    define('DBUser', 'root');
    define('DBPassword', '');
    require __DIR__ . "/../class/PDO.class.php";
    $DB = new Db(DBHost, DBPort, DBName, DBUser, DBPassword);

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
        $count = $DB->query($query);

        $total_record = count($count);
        // echo $total_record; exit;
        $total_page = ceil($total_record / $limit);

        $url = basename($_SERVER['PHP_SELF']);
        // Get the Page Number which is set in URL
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        } else {
            $page = 1;
        }
        // show pagination
        $output = "<ul class='pagination pull-right'>";

        if ($page > 1) {
            $output .= "<li><a href='$url?page=" . ($page - 1) . "'>Prev</a></li>";
        }

        if ($total_record > $limit) {
            for ($i = 1; $i <= $total_page; $i++) {
                if ($i == $page) {
                    $cls = "class='active'";
                } else {
                    $cls = "";
                }
                $output .= "<li $cls><a href='$url?page=$i'>$i</a></li>";
            }
        }
        if ($total_page > $page) {
            $output .= "<li><a href='$url?page=" . ($page + 1) . "'>Next</a></li>";
        }
        $output .= "</ul>";

        echo $output;

    } else {
        return false; // If Limit is null
    }
}
