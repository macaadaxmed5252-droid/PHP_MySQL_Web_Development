<?php
require ("config.php");

$action = $_POST["action"];

function readAll ($conn) {

    $sql = "SELECT * FROM students";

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

function read ($conn) {
    extract($_POST);

    $sql = "SELECT * FROM students WHERE id = '$id'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $data = $result->fetch_assoc();

        echo json_encode(["status" => true, "message" => "Students found", "data" => $data]);

    }
    else {

    echo json_encode(["status" => false, "message" => "Students Not Found"]);

    }

    $conn->close();

}

function create($conn) {

    extract($_POST);

    $sql = "INSERT INTO `students`(`fullname`, `email`, `place_of_birth`, `gender`, `faculty`, `comment`) 
    VALUES ('$fullname', '$email', '$place_of_birth', '$gender', '$faculty', '$comment')";

    $result = $conn->query($sql);

    if ($result) {
        echo json_encode(["status" => true, "message" => "Student has been saved successfully"]);
    }
    else {
        echo json_encode(["status" => false, "message" => "Student has not been saved successfully" . $conn->error]);
    }

}

function update($conn) {

    extract($_POST);

    $sql = "UPDATE `students` SET fullname='$fullname',`email`='$email',`place_of_birth`='$place_of_birth',`gender`='$gender',`faculty`='$faculty',`comment`='$comment' WHERE id = '$id'";

    $result = $conn->query($sql);

    if ($result) {
        echo json_encode(["status" => true, "message" => "Student has been updated successfully"]);
    }
    else {
        echo json_encode(["status" => false, "message" => "Student has not been updated successfully" . $conn->error]);
    }

}


function delete($conn) {

    extract($_POST);

    $sql = "DELETE FROM students WHERE id = '$id'";

    $result = $conn->query($sql);

    if ($result) {
        echo json_encode(["status" => true, "message" => "Student has been deleted successfully"]);
    }
    else {
        echo json_encode(["status" => false, "message" => "Student has not been deleted successfully"]);
    }

}


if ($action == "create") {
    create($conn);
} else if ($action == "update") {
    update($conn);
} else if ($action == "readAll") {
    readAll($conn);
} else if ($action == "read") {
    read($conn);
} else if ($action == "delete") {
    delete($conn);
}


?>