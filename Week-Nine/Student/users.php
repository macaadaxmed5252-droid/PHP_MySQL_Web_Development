<?php
header('Content-Type: application/json');
require 'config.php';
session_start();

if (($_SESSION['role'] ?? '') != 'admin') {
    echo json_encode(['status' => false, 'message' => 'Only an admin can manage users']);
    exit;
}


function readAll($conn) {
    $result = $conn->query("SELECT id, fullname, username, role, created_at FROM users ORDER BY id DESC");
    return ['status' => true, 'message' => 'Users found', 'data' => $result->fetch_all(MYSQLI_ASSOC)];
}

function read($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $result = $conn->query("SELECT id, fullname, username, role FROM users WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'User not found'];
    }
    return ['status' => true, 'message' => 'User found', 'data' => $result->fetch_assoc()];
}

function create($conn) {
    $fullname = clean($conn, 'fullname');
    $username = clean($conn, 'username');
    $password = clean($conn, 'password');
    $role     = clean($conn, 'role') == 'admin' ? 'admin' : 'user';

    if ($fullname == '' || $username == '' || strlen($password) < 6) {
        return ['status' => false, 'message' => 'Fill all fields (password: at least 6 characters)'];
    }

    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Username already exists'];
    }

    $sql = "INSERT INTO users (fullname, username, password, role)
            VALUES ('$fullname', '$username', PASSWORD('$password'), '$role')";
    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'User has been saved successfully'];
    }
    return ['status' => false, 'message' => 'User has not been saved'];
}

function update($conn) {
    $id       = (int) ($_POST['id'] ?? 0);
    $fullname = clean($conn, 'fullname');
    $username = clean($conn, 'username');
    $password = clean($conn, 'password');
    $role     = clean($conn, 'role') == 'admin' ? 'admin' : 'user';

    if ($fullname == '' || $username == '') {
        return ['status' => false, 'message' => 'Fullname and username are required'];
    }
    if ($password != '' && strlen($password) < 6) {
        return ['status' => false, 'message' => 'Password must be at least 6 characters'];
    }
    if ($id == $_SESSION['user_id'] && $role != 'admin') {
        return ['status' => false, 'message' => 'You cannot remove your own admin role'];
    }

    $check = $conn->query("SELECT id FROM users WHERE username = '$username' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Username already exists'];
    }

    // Empty password = keep the old one
    $passwordSql = $password != '' ? ", password = PASSWORD('$password')" : '';

    $sql = "UPDATE users SET fullname = '$fullname', username = '$username', role = '$role' $passwordSql
            WHERE id = $id";
    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'User has been updated successfully'];
    }
    return ['status' => false, 'message' => 'User has not been updated'];
}

function delete($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id == $_SESSION['user_id']) {
        return ['status' => false, 'message' => 'You cannot delete your own account'];
    }
    if ($conn->query("DELETE FROM users WHERE id = $id")) {
        return ['status' => true, 'message' => 'User has been deleted successfully'];
    }
    return ['status' => false, 'message' => 'User has not been deleted'];
}

$action  = $_POST['action'] ?? '';
$allowed = ['readAll', 'read', 'create', 'update', 'delete'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();