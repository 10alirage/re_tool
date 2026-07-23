<?php
header('Content-Type: application/json');
include 'db_connection.php'; // Hubi magaca connection-kaaga

$query  = "SELECT state_id, state_name FROM tbl_state";
$result = mysqli_query($conn, $query);
$states = [];

while ($row = mysqli_fetch_assoc($result)) {
    $states[] = $row;
}
echo json_encode($states);
