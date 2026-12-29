<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 420px;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h3 class="mb-0">Login</h3>
        </div>
        <div class="card-body">
            <div id="alertMessage">
               <?php if (isset($_GET["msg"])) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($_GET["msg"]) . '</div>';
               }  ?>
            </div>
            <form id="loginForm">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                           value="<?= htmlspecialchars($_COOKIE["remember_username"] ?? "") ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember"
                           <?= isset($_COOKIE["remember_username"]) ? "checked" : "" ?>>
                    <label for="remember" class="form-check-label">Remember my username</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
        <div class="card-footer text-center">
            No account? <a href="register.php">Register</a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!--  -->
<script>
$(document).ready(function() {

$("#loginForm").on("submit", function(e) {
    e.preventDefault();

    $.ajax({
        url: "auth.php",
        method: "post",
        data: $("#loginForm").serialize() + "&action=login",
        dataType: "json",
        success: function(response) {
            if (response.status) {
                $("#alertMessage").html(`<div class="alert alert-success">${response.message}</div>`);
                window.location = "dashboard.php";
            } else {
                $("#alertMessage").html(`<div class="alert alert-danger">${response.message}</div>`);
            }
        },
        error: function(response) {
            $("#alertMessage").html(`<div class="alert alert-danger">${response.responseText}</div>`);
        }
        
    });

});

});

</script>
</body>
</html>