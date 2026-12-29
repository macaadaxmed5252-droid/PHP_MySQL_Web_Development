<?php
require 'config.php';

$title = 'Students';
$page  = 'students';
require 'header.php';
?>
        <div class="col-md-12">

            <!-- Registration Form -->
            <div class="card shadow mb-5">

                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="mb-0" id="formTitle">Student Registration Form</h2>
                </div>

                <div class="card-body">
                    <!-- Alert Message -->
                    <div id="alertMessage"></div>

                    <form id="studentForm">

                        <fieldset>
                            <legend class="text-primary mb-3">Personal Information</legend>

                            <input type="hidden" name="id" id="id">

                            <div class="row">
                                <!-- Fullname -->
                                <div class="col-md-6 mb-3">
                                    <label for="fullname" class="form-label">
                                        Fullname <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="fullname" name="fullname"
                                           placeholder="Enter your fullname">
                                    <div id="nameError" class="text-danger small"></div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           placeholder="Enter your email">
                                    <div id="emailError" class="text-danger small"></div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Place of Birth -->
                                <div class="col-md-12 mb-3">
                                    <label for="place_of_birth" class="form-label">Place of Birth</label>
                                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth"
                                           placeholder="Enter your place of birth">
                                </div>
                            </div>

                            <div class="row">
                                <!-- Gender -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label d-block">
                                        Gender <span class="text-danger">*</span>
                                    </label>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" class="form-check-input" id="male" name="gender" value="Male">
                                        <label for="male" class="form-check-label">Male</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" class="form-check-input" id="female" name="gender" value="Female">
                                        <label for="female" class="form-check-label">Female</label>
                                    </div>
                                    <div id="genderError" class="text-danger small"></div>
                                </div>

                                <!-- Faculty -->
                                <div class="col-md-6 mb-3">
                                    <label for="faculty" class="form-label">
                                        Faculty <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="faculty" name="faculty">
                                        <option value="">Select Faculty</option>
                                        <option value="Computer and IT">Computer and IT</option>
                                        <option value="Medicine and Health Science">Medicine and Health Science</option>
                                        <option value="Engineering">Engineering</option>
                                        <option value="Business">Business</option>
                                    </select>
                                    <div id="facultyError" class="text-danger small"></div>
                                </div>
                            </div>

                            <!-- Comment -->
                            <div class="mb-4">
                                <label for="comment" class="form-label">Comment</label>
                                <textarea class="form-control" id="comment" name="comment" rows="3"
                                          placeholder="Write your comment here..."></textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex gap-2">
                                <button type="submit" id="submitBtn" class="btn btn-primary">Register</button>
                                <button type="button" id="cancelBtn" class="btn btn-outline-secondary">Clear</button>
                            </div>
                        </fieldset>
                    </form>
                </div>

                <div class="card-footer text-center text-muted">Student Registration System</div>
            </div>


            <!-- Student Table -->
            <div class="card shadow">

                <div class="card-header bg-success text-white text-center py-3">
                    <h3 class="mb-0">Registered Students</h3>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <input type="search" id="search" class="form-control" placeholder="Search students by name">
                    </div>

                    <div class="table-responsive">
                        <table id="studentTable" class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Fullname</th>
                                    <th>Email</th>
                                    <th>Place of Birth</th>
                                    <th>Gender</th>
                                    <th>Faculty</th>
                                    <th>Comment</th>
                                    <?php if ($_SESSION["role"] == "admin") { ?>
                                    <th>Created By</th>
                                    <?php } ?>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- AJAX data will appear here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer text-muted text-center" id="tableFooter">Student Information Table</div>
            </div>

        </div>


<?php require 'footer.php'; ?>


<script>
$(document).ready(function () {

    LoadStudents();
    let action = 'create';
    const isAdmin = <?= json_encode($_SESSION["role"] == "admin") ?>;

    // Show student data as text, so HTML typed by a user never runs
    function escapeHtml(text) {
        return $("<div>").text(text ?? "").html();
    }

    // ---------- Search the table by name ----------
    function filterStudents() {
        let word = $("#search").val().trim().toLowerCase();
        $("#studentTable tbody tr").each(function () {
            let name = $(this).find("td").eq(1).text().toLowerCase();
            $(this).toggle(name.includes(word));
        });
    }
    $("#search").on("input", filterStudents);

    // ---------- Show a Bootstrap alert ----------
    function showAlert(type, message) {
        $("#alertMessage").html(`
            <div class="alert alert-${type} alert-dismissible fade show">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`);
    }

    // ---------- Reset the form back to "Register" mode ----------
    function resetForm() {
        action = "create";
        $("#studentForm")[0].reset();
        $("#id").val("");
        $("#formTitle").text("Student Registration Form");
        $("#submitBtn").prop("disabled", false).text("Register");
        $("#cancelBtn").text("Clear");
        $(".form-control, .form-select").removeClass("is-invalid");
        $(".text-danger.small").text("");
    }

    // ---------- Field validation (on blur / change) ----------
    $("#fullname").blur(function () {
        if ($(this).val().trim() == "") {
            $("#nameError").text("Please fill fullname field!");
            $(this).addClass("is-invalid");
        } else {
            $("#nameError").text("");
            $(this).removeClass("is-invalid");
        }
    });

    $("#email").blur(function () {
        if ($(this).val().trim() == "") {
            $("#emailError").text("Please fill email field!");
            $(this).addClass("is-invalid");
        } else {
            $("#emailError").text("");
            $(this).removeClass("is-invalid");
        }
    });

    $("#faculty").change(function () {
        if ($(this).val() == "") {
            $("#facultyError").text("Please select faculty!");
            $(this).addClass("is-invalid");
        } else {
            $("#facultyError").text("");
            $(this).removeClass("is-invalid");
        }
    });

    $("input[name='gender']").change(function () {
        $("#genderError").text("");
    });


    // ---------- Submit the form ----------
    $("#studentForm").on("submit", function (event) {
        event.preventDefault();

        let valid = true;

        if ($("#fullname").val().trim() === "") {
            $("#fullname").addClass("is-invalid");
            $("#nameError").text("Please fill fullname field!");
            valid = false;
        }
        if ($("#email").val().trim() === "") {
            $("#email").addClass("is-invalid");
            $("#emailError").text("Please fill email field!");
            valid = false;
        }
        if (!$("input[name='gender']:checked").val()) {
            $("#genderError").text("Please select gender!");
            valid = false;
        }
        if ($("#faculty").val() === "") {
            $("#faculty").addClass("is-invalid");
            $("#facultyError").text("Please select faculty!");
            valid = false;
        }

        if (!valid) return;

        $.ajax({
            url: "students.php",
            method: "POST",
            data: $("#studentForm").serialize() + "&action=" + action,
            dataType: "json",
            success : function(response) {
                console.log(response);

                if(response.status) {
                    $("#alertMessage").html(
                        `<div class='alert alert-success'>${response.message}</div>`);
                    resetForm();
                    action="create";
                    LoadStudents();
                }
                else {
                    $("#alertMessage").html(
                        `<div class='alert alert-danger'>${response.message}</div>`);
                }
            },
            error: function(response) {
                console.log(response);
            }
        })


    });

    // ---------- Clear / Cancel button ----------
    $("#cancelBtn").click(function () {
        resetForm();
    });

    function LoadStudents() {
        
        $.ajax({
            url: "students.php",
            method: "post",
            data: {"action" : "readAll"},
            dataType: "json",
            success : function(response) {
                console.log(response);
                let output = '';

                if(response.status) {

                    response.data.forEach(function(item) {

                        output += `<tr>
                            <td>${item["id"]}</td>
                            <td>${escapeHtml(item["fullname"])}</td>
                            <td>${escapeHtml(item["email"])}</td>
                            <td>${escapeHtml(item["place_of_birth"])}</td>
                            <td>${escapeHtml(item["gender"])}</td>
                            <td>${escapeHtml(item["faculty"])}</td>
                            <td>${escapeHtml(item["comment"])}</td>
                            ${isAdmin ? `<td>${escapeHtml(item["created_by_name"] ?? "-")}</td>` : ""}
                            <td> <button class="btn btn-info edit" data-id="${item["id"]}">Edit</button> <button class="btn btn-danger delete" data-id="${item["id"]}">Delete</button> </td>
                        </tr>`;

                    });
                    
                    $("#studentTable tbody").html(output);
                    filterStudents();
                }
                else if (response.message == "Students Not Found") {
                    $("#studentTable tbody").html(
                        `<tr><td colspan="9" class="text-center text-muted">No students yet</td></tr>`);
                }
                else {
                    $("#alertMessage").html(
                        `<div class='alert alert-danger'>${response.message}</div>`);
                }
            },
            error: function(response) {
                console.log(response);
            }
        });

    }

    $(document).on("click", ".edit", function() {
        let id = $(this).attr("data-id");

        $.ajax({
            url: "students.php",
            method: "post",
            data: {"action": "read", "id" : id},
            dataType: "json",
            success: function(response) {
                let data = response.data;
                if (response.status) {
                    resetForm();
                    action = "update";
                    $("#formTitle").text("Edit Student");
                    $("#submitBtn").text("Update");
                    $("#cancelBtn").text("Cancel");
                    $("#id").val(data.id);
                    $("#fullname").val(data.fullname);
                    $("#place_of_birth").val(data.place_of_birth);
                    $("#email").val(data.email);
                    // $("#gender").val(data.gender);
                    $("input[name='gender'][value='" + data.gender + "']").prop("checked", true);
                    $("#faculty").val(data.faculty);
                    $("#comment").val(data.comment);
                } else {
                    console.log(response);
                }
            },
            error: function(response) {

            }
        })

    });

    $(document).on("click", ".delete", function() {
        let id = $(this).attr("data-id");
        if (!confirm("Are you sure you want to delete this student?")) return;

        $.ajax({
            url: "students.php",
            method: "post",
            data: {"action": "delete", "id" : id},
            dataType: "json",
            success: function(response) {
                if(response.status) {
                    $("#alertMessage").html(
                        `<div class='alert alert-success'>${response.message}</div>`);
                    resetForm();
                    action="create";
                    LoadStudents();
                }
                else {
                    $("#alertMessage").html(
                        `<div class='alert alert-danger'>${response.message}</div>`);
                }
            },
            error: function(response) {

            }
        })

    });
});
</script>

