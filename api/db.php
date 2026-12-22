<?php
// Connection for the HIRFA waitlist (course style: mysqli, Lecture 10).
header("Content-Type: application/json");
function answer($status, $data = null) {
    http_response_code($status);
    if ($data !== null) echo json_encode($data);
    exit;
}
try {
    $db = new mysqli("localhost", "root", "", "hirfa_waitlist");
    $db->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    answer(500, ["error" => "Cannot connect to the database"]);
}
