<?php
$conn = new mysqli("localhost", "root", "", "Student");

if ($conn->connect_error) {
    die("Connection Error!");
}

$conn->set_charset("utf8mb4");

// Read one POST value, trimmed and safe to put inside an SQL string
function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// SQL condition: admin sees all students, a user sees only their own
function studentFilter() {
    if ($_SESSION['role'] == 'admin') {
        return "1 = 1";
    }
    return "students.created_by = " . (int) $_SESSION['user_id'];
}
