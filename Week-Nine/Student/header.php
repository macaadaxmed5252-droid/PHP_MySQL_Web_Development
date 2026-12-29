<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?msg=An Authorized User is not allowed!");
    exit;
}

// Only an admin may open the User Management page
if (($page ?? "") == "users" && $_SESSION["role"] != "admin") {
    header("Location: dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Loaded here so the script inside each page can use $ -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<header class="navbar navbar-dark bg-primary px-3">
    <a class="navbar-brand" href="dashboard.php">Student Management</a>
    <div class="text-white">
        <?= htmlspecialchars($_SESSION["name"]) ?>
        <span class="badge bg-light text-primary"><?= $_SESSION["role"] ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-light ms-2">Logout</a>
    </div>
</header>

<div class="container-fluid flex-grow-1 d-flex">
    <div class="row flex-grow-1">
        <?php require 'sidebar.php'; ?>
        <main class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4"><?= $title ?></h2>