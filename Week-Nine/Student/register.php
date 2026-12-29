
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 420px;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h3 class="mb-0">Create Account</h3>
        </div>
        <div class="card-body">
            <div id="alertMessage"></div>
            <form id="registerForm">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Fullname</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" maxlength="50" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
        </div>
        <div class="card-footer text-center">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>

$(document).ready(function() {

$("#registerForm").on("submit", function(e) {
    e.preventDefault();

    $.ajax({
        url: "auth.php",
        method: "post",
        data: $("#registerForm").serialize() + "&action=register",
        dataType: "json",
        success: function(response) {
            if (response.status) {
                $("#alertMessage").html(`<div class="alert alert-success">${response.message}</div>`);
                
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