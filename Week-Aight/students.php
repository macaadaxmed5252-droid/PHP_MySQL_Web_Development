<?php
// Return JSON for every request, including validation errors.
session_start();
header("Content-Type: application/json; charset=utf-8");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function respond($status, $message, $data = null, $errors = []) {
    echo json_encode(["status" => $status, "message" => $message, "data" => $data, "errors" => $errors]);
    exit;
}

function posted($key) {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : "";
}

function textLength($value) {
    return preg_match_all('/./us', $value);
}

function studentId() {
    $id = filter_var(posted("id"), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if (!$id) respond(false, "Invalid student ID.");
    return $id;
}

// Validate on the server as well as in the form.
function studentValues() {
    $values = [];
    foreach (["fullname", "email", "place_of_birth", "gender", "faculty", "comment"] as $field) {
        $values[$field] = posted($field);
    }
    $errors = [];
    $name = $values["fullname"];
    $length = textLength($name);
    if ($length === false || $length < 2 || $length > 100 ||
        !preg_match("~^[\p{L}\p{M} .'-]+$~u", $name) || !preg_match('/\p{L}/u', $name)) {
        $errors["fullname"] = "Enter a name of 2 to 100 characters using letters, spaces, dots, apostrophes or hyphens.";
    }
    if (strlen($values["email"]) > 254 || !filter_var($values["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }
    $place = $values["place_of_birth"];
    $placeLength = textLength($place);
    if ($placeLength === false || $placeLength > 100 || !preg_match("~^[\p{L}\p{M} .'-]*$~u", $place)) {
        $errors["place_of_birth"] = "Use up to 100 characters for place of birth.";
    }
    if (!in_array($values["gender"], ["Male", "Female"], true)) {
        $errors["gender"] = "Please select a gender.";
    }
    $facultyLength = textLength($values["faculty"]);
    if ($facultyLength === false || $facultyLength < 1 || $facultyLength > 100) {
        $errors["faculty"] = "Please select a faculty.";
    }
    $commentLength = textLength($values["comment"]);
    if ($commentLength === false || $commentLength > 255) {
        $errors["comment"] = "Comment must be 255 characters or fewer.";
    }
    if ($errors) respond(false, "Please correct the highlighted fields.", null, $errors);
    return $values;
}

try {
    $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_SESSION["csrf"]) ||
        !is_string($token) || !hash_equals($_SESSION["csrf"], $token)) {
        respond(false, "Please refresh the page and try again.");
    }
    require __DIR__ . "/config.php";
    $action = posted("action");

    // Read all records or one record for editing.
    if ($action === "readAll") {
        $result = $conn->query("SELECT id, fullname, email, place_of_birth, gender, faculty, `comment` FROM students ORDER BY id DESC");
        respond(true, "Students loaded.", $result->fetch_all(MYSQLI_ASSOC));
    }
    if ($action === "read") {
        $id = studentId();
        $stmt = $conn->prepare("SELECT id, fullname, email, place_of_birth, gender, faculty, `comment` FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        if (!$student) respond(false, "Student not found.");
        respond(true, "Student loaded.", $student);
    }

    // Prepared statements keep form values separate from SQL.
    if ($action === "create" || $action === "update") {
        $values = studentValues();
        $fullname = $values["fullname"];
        $email = $values["email"];
        $place = $values["place_of_birth"];
        $gender = $values["gender"];
        $faculty = $values["faculty"];
        $comment = $values["comment"];
        if ($action === "create") {
            $stmt = $conn->prepare("INSERT INTO students (fullname, email, place_of_birth, gender, faculty, `comment`) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $fullname, $email, $place, $gender, $faculty, $comment);
        } else {
            $id = studentId();
            $stmt = $conn->prepare("UPDATE students SET fullname=?, email=?, place_of_birth=?, gender=?, faculty=?, `comment`=? WHERE id=?");
            $stmt->bind_param("ssssssi", $fullname, $email, $place, $gender, $faculty, $comment, $id);
        }
        $stmt->execute();
        respond(true, $action === "create" ? "Student registered successfully." : "Student updated successfully.");
    }

    // Delete only the selected ID.
    if ($action === "delete") {
        $id = studentId();
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        if (!$stmt->affected_rows) respond(false, "Student not found.");
        respond(true, "Student deleted successfully.");
    }
    respond(false, "Unknown action.");
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        respond(false, "This email is already in use.", null, ["email" => "This email is already in use."]);
    }
    respond(false, "Database operation failed. Check MySQL and config.php.");
} catch (Throwable $e) {
    respond(false, "Unable to process the request.");
}
