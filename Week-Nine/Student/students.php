<?php

require "config.php";
session_start();

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => false, "message" => "Please login first"]);
    exit;
}

$action = $_POST["action"] ?? "";

function readAll($conn) {

    $sql = "SELECT students.*, users.fullname AS created_by_name
            FROM students LEFT JOIN users ON users.id = students.created_by
            WHERE " . studentFilter() . " ORDER BY students.id";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

    $data = [];

    while ($row = $result->fetch_assoc()) {

    $data[] = $row;

    }

    echo json_encode(["status" => true, "message" => "Students found", "data" => $data]);

    }
    else {

    echo json_encode(["status" => false, "message" => "Students Not Found"]);

    }

    $conn->close();


}

function read($conn) {

    $id = (int) ($_POST["id"] ?? 0);

    $sql = "SELECT * FROM students WHERE id = '$id' AND " . studentFilter();

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

    $data = $result->fetch_assoc();

    echo json_encode(["status" => true, "message" => "Student found", "data" => $data]);

    }
    else {

    echo json_encode(["status" => false, "message" => "Students Not Found"]);

    }

    $conn->close();


}

function create($conn) {

$fullname = clean($conn, "fullname");
$email = clean($conn, "email");
$place_of_birth = clean($conn, "place_of_birth");
$gender = clean($conn, "gender");
$faculty = clean($conn, "faculty");
$comment = clean($conn, "comment");

if ($fullname == "" || $email == "" || $gender == "" || $faculty == "") {
    echo json_encode(["status" => false, "message" => "Please fill all required fields"]);
    return;
}

$created_by = (int) $_SESSION["user_id"];

$sql = "INSERT INTO `students`(`fullname`, `email`, `place_of_birth`, `gender`, `faculty`, `comment`, `created_by`) VALUES (
        '$fullname', '$email', '$place_of_birth', '$gender', '$faculty', '$comment', '$created_by')";

$result = $conn->query($sql);

if ($result) {
    echo json_encode(["status" => true, "message" => "Student has been saved successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Student has not been saved successfully " . $conn->error]);
}

}

function update($conn) {

$id = (int) ($_POST["id"] ?? 0);
$fullname = clean($conn, "fullname");
$email = clean($conn, "email");
$place_of_birth = clean($conn, "place_of_birth");
$gender = clean($conn, "gender");
$faculty = clean($conn, "faculty");
$comment = clean($conn, "comment");

if ($fullname == "" || $email == "" || $gender == "" || $faculty == "") {
    echo json_encode(["status" => false, "message" => "Please fill all required fields"]);
    return;
}

$check = $conn->query("SELECT id FROM students WHERE id = '$id' AND " . studentFilter());
if ($check->num_rows == 0) {
    echo json_encode(["status" => false, "message" => "Students Not Found"]);
    return;
}

$sql = "UPDATE students SET fullname = '$fullname',`email`='$email',`place_of_birth`='$place_of_birth',`gender`='$gender',`faculty`='$faculty',`comment`='$comment' WHERE id = '$id'";

$result = $conn->query($sql);

if ($result) {
    echo json_encode(["status" => true, "message" => "Student has been updated successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Student has not been updated successfully " . $conn->error]);
}

}

function delete($conn) {

$id = (int) ($_POST["id"] ?? 0);

$check = $conn->query("SELECT id FROM students WHERE id = '$id' AND " . studentFilter());
if ($check->num_rows == 0) {
    echo json_encode(["status" => false, "message" => "Students Not Found"]);
    return;
}

$sql = "DELETE FROM students WHERE id = '$id'";

$result = $conn->query($sql);

if ($result) {
    echo json_encode(["status" => true, "message" => "Student has been deleted successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Student has not been deleted successfully " . $conn->error]);
}

}




if ($action == "readAll") {
    readAll($conn);
} else if ($action == "read") {
    read($conn);
} else if ($action == "create") {
    create($conn);
} else if ($action == "update") {
    update($conn);
} else if ($action == "delete") {
    delete($conn);
}


?>