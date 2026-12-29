<?php
require ("config.php");
session_start();

$action = $_POST["action"] ?? "";


function login($conn) {
    $username = clean($conn, "username");
    $password = clean($conn, "password");

    $sql = "SELECT * FROM users WHERE username = '$username' AND `password` = PASSWORD('$password')";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        session_regenerate_id(true);

        $row = $result->fetch_assoc();

        if ($row["status"] == "Active") {
            $_SESSION['user_id'] = $row["id"];
            $_SESSION['name'] = $row["fullname"];
            $_SESSION['username'] = $row["username"];
            $_SESSION['role'] = $row["role"];

            // Remember the username for 30 days, or forget it
            if (isset($_POST["remember"])) {
                setcookie("remember_username", $row["username"], time() + 60 * 60 * 24 * 30);
            } else {
                setcookie("remember_username", "", time() - 3600);
            }

            echo json_encode(["status" => true, "message" => "User login succeed!"]);
        } else {
            echo json_encode(["status" => false, "message" => "This user is locked!"]);

        }
        
    } else {
        echo json_encode(["status" => false, "message" => "Username or Password is incorrect!"]);
    }

}

function register($conn) {
    $fullname = clean($conn, "fullname");
    $username = clean($conn, "username");
    $password = clean($conn, "password");
    $confirm_password = clean($conn, "confirm_password");

    if ($fullname == "" || $username == "" || strlen($password) < 6) {
        echo json_encode(["status" => false, "message" => "Fill all fields (password: at least 6 characters)"]);
        return;
    }

    if ($password != $confirm_password) {
        echo json_encode(["status" => false, "message" => "Passwords mismatch!"]);
        return;
    }

    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        echo json_encode(["status" => false, "message" => "Username already exists"]);
        return;
    }

    $sql = "INSERT INTO users (fullname, username, password) VALUES ('$fullname', '$username', PASSWORD('$password'))";

    $result = $conn->query($sql);

    if ($result) {
        echo json_encode(["status" => true, "message" => "User has been registered successfully!"]);

    } else {
        echo json_encode(["status" => false, "message" => "User has not been registered!"]);

    }

}

if (in_array($action, ["login", "register"])) {
    $action($conn);
} else {
    echo json_encode(["status" => false, "message" => "Invalid action"]);
}


?>