<?php
require 'config.php';

$title = 'User Management';
$page  = 'users';
require 'header.php';
?>

<div id="alertMessage"></div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white" id="formTitle">Add User</div>
            <div class="card-body">
                <form id="userForm">
                    <input type="hidden" name="id" id="id">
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
                        <input type="password" class="form-control" id="password" name="password"
                               autocomplete="new-password">
                        <div class="form-text" id="passwordHelp">At least 6 characters</div>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" id="submitBtn" class="btn btn-primary">Save</button>
                    <button type="button" id="cancelBtn" class="btn btn-outline-secondary">Clear</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Users</div>
            <div class="card-body table-responsive">
                <table id="userTable" class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr><th>#</th><th>Fullname</th><th>Username</th><th>Role</th><th>Created</th><th>Action</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {

    let action = "create";
    loadUsers();

    // Show user data as text, so HTML typed by a user never runs
    function escapeHtml(text) {
        return $("<div>").text(text ?? "").html();
    }

    function showAlert(status, message) {
        let type = status ? "success" : "danger";
        $("#alertMessage").html(`<div class="alert alert-${type}">${message}</div>`);
    }

    // One function for all requests to users.php
    function send(data, onSuccess) {
        $.ajax({
            url: "users.php",
            method: "post",
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status) onSuccess(response);
                else showAlert(false, response.message);
            },
            error: function () {
                showAlert(false, "Server error");
            }
        });
    }

    function resetForm() {
        action = "create";
        $("#userForm")[0].reset();
        $("#id").val("");
        $("#formTitle").text("Add User");
        $("#submitBtn").text("Save");
        $("#passwordHelp").text("At least 6 characters");
    }

    function loadUsers() {
        send({ action: "readAll" }, function (response) {
            let output = "";
            response.data.forEach(function (item) {
                output += `<tr>
                    <td>${item.id}</td>
                    <td>${escapeHtml(item.fullname)}</td>
                    <td>${escapeHtml(item.username)}</td>
                    <td>${item.role}</td>
                    <td>${item.created_at}</td>
                    <td>
                        <button class="btn btn-sm btn-info edit" data-id="${item.id}">Edit</button>
                        <button class="btn btn-sm btn-danger delete" data-id="${item.id}">Delete</button>
                    </td>
                </tr>`;
            });
            $("#userTable tbody").html(output);
        });
    }

    $("#userForm").on("submit", function (event) {
        event.preventDefault();
        send($(this).serialize() + "&action=" + action, function (response) {
            showAlert(true, response.message);
            resetForm();
            loadUsers();
        });
    });

    $("#cancelBtn").click(resetForm);

    $(document).on("click", ".edit", function () {
        send({ action: "read", id: $(this).attr("data-id") }, function (response) {
            let data = response.data;
            $("#id").val(data.id);
            $("#fullname").val(data.fullname);
            $("#username").val(data.username);
            $("#role").val(data.role);
            $("#password").val("");
            $("#formTitle").text("Edit User");
            $("#submitBtn").text("Update");
            $("#passwordHelp").text("Leave empty to keep the old password");
            action = "update";
        });
    });

    $(document).on("click", ".delete", function () {
        if (!confirm("Are you sure you want to delete this user?")) return;
        send({ action: "delete", id: $(this).attr("data-id") }, function (response) {
            showAlert(true, response.message);
            resetForm();
            loadUsers();
        });
    });
});
</script>

<?php require 'footer.php'; ?>