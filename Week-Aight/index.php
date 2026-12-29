<?php
session_start();
$_SESSION["csrf"] = $_SESSION["csrf"] ?? bin2hex(random_bytes(32));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8") ?>">
<title>Student Management</title>
<style>
:root{--paper:#f5f1e9;--surface:#fffdf8;--ink:#302820;--muted:#66594a;--line:#dfd2be;--amber:#e9ad43;--accent:#92500b;--danger:#a0412e}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);color:var(--ink);font-family:"Segoe UI",Arial,sans-serif;line-height:1.5}
main{max-width:1180px;margin:auto;padding:28px 22px 54px}
.hero{background:#302820;color:#fff7e8;border-radius:18px;border-bottom:5px solid var(--amber);padding:25px 28px;display:flex;align-items:center;gap:18px;margin-bottom:22px}
.hero-icon{width:52px;height:52px;border:1px solid #80633d;border-radius:13px;background:#443529;color:#f4cc7e;display:grid;place-items:center;flex-shrink:0}
.hero-icon svg{width:30px;height:30px}
.eyebrow{color:#f4cc7e;text-transform:uppercase;letter-spacing:1.8px;font-size:11px;font-weight:700}
h1,h2,p{margin:0}
h1,h2{font-family:Georgia,"Times New Roman",serif}
h1{font-size:clamp(30px,4vw,46px);line-height:1.15;margin:3px 0 5px}
.hero p{color:#dfd1bd}
.panel{background:var(--surface);border:1px solid var(--line);border-radius:16px;overflow:hidden;box-shadow:0 5px 18px #4e382012;margin-bottom:22px}
.panel-head{padding:17px 22px;border-bottom:1px solid var(--line);background:#f3dfb9;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.panel-head h2{font-size:23px;line-height:1.2}
.panel-head p{font-size:13px;color:#66513b;margin-top:3px}
.panel-body{padding:22px}
.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}
.full{grid-column:1/-1}
label,legend{font-size:14px;font-weight:650}
label{display:block;margin-bottom:6px}
legend{padding:0;margin-bottom:6px}
fieldset{border:0;padding:0;margin:0;min-width:0}
.required{color:var(--danger)}
input:not([type=radio]),select,textarea{width:100%;font:inherit;color:var(--ink);background:#fffefa;border:1px solid #cdbda6;border-radius:9px;padding:10px 12px;min-height:43px}
textarea{resize:vertical}
input:focus,select:focus,textarea:focus,button:focus-visible{outline:2px solid #ad711c;outline-offset:2px}
input[type=radio]{accent-color:var(--accent)}
.radios{display:flex;gap:18px;min-height:43px;align-items:center}
.radios label{display:flex;align-items:center;gap:6px;margin:0;font-weight:500}
.invalid{border-color:var(--danger)!important}
.error{display:block;color:#903723;font-size:13px;margin-top:4px}
.error:empty{display:none}
.notice{border-radius:9px;padding:11px 14px;margin-bottom:16px;border:1px solid #dfc697;background:#f2e4c7;color:#593709}
.notice.bad{background:#f6ddd4;color:#782f20;border-color:#e2b5a6}
[hidden]{display:none!important}
.buttons{display:flex;gap:10px;margin-top:20px;flex-wrap:wrap}
button{font:600 14px "Segoe UI",Arial,sans-serif;border:1px solid transparent;border-radius:9px;padding:10px 17px;cursor:pointer}
button:disabled{opacity:.6;cursor:wait}
.primary{background:var(--accent);color:#fff9ed}
.primary:hover{background:#713c08}
.secondary{background:transparent;border-color:#aa9271;color:#59452f}
.secondary:hover{background:#efe3cf}
.list-head{background:#443529;color:#fff6e5;border:0}
.list-head p{color:#dfd1bd}
.count{font-size:13px;border:1px solid #80633d;border-radius:20px;padding:4px 12px;color:#f4cc7e}
.table-wrap{overflow-x:auto;margin-top:16px}
table{width:100%;border-collapse:collapse;text-align:left;font-size:14px}
th,td{padding:12px 11px;border-bottom:1px solid var(--line);vertical-align:middle}
th{background:#ead8b8;color:#493518;white-space:nowrap;font-size:12px;text-transform:uppercase;letter-spacing:.4px}
tbody tr:nth-child(even){background:#f5eee1}
tbody tr:hover{background:#eee0c8}
.actions{white-space:nowrap}
.icon-btn{padding:7px;width:35px;height:35px;display:inline-grid;place-items:center;margin-right:5px}
.icon-btn svg{width:17px;height:17px}
.edit{background:#efc572;color:#3f2b0e;border-color:#d8a548}
.delete{background:#a0412e;color:#fff9ed}
.edit:hover{background:#e4b358}.delete:hover{background:#7c3022}
.empty{text-align:center;color:var(--muted);padding:28px}
dialog{border:1px solid var(--line);border-radius:16px;background:var(--surface);color:var(--ink);max-width:calc(100% - 32px);width:390px;padding:24px;box-shadow:0 12px 40px #30282033}
dialog::backdrop{background:#30282080}
dialog p{margin-top:8px;color:var(--muted)}
@media(max-width:650px){main{padding:14px 12px 32px}.hero,.panel-body,.panel-head{padding:16px}.grid{grid-template-columns:1fr}.full{grid-column:auto}.hero-icon{display:none}}
</style>
</head>
<body>
<main>
    <!-- Page heading -->
    <header class="hero">
        <div class="hero-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5-10-5Zm4 2v6c4 3 8 3 12 0v-6m4-2v7"/></svg>
        </div>
        <div><div class="eyebrow">Student Records</div><h1>Student Management</h1><p>Register and manage student information.</p></div>
    </header>

    <!-- The same form handles registration and editing -->
    <section class="panel" id="formPanel">
        <div class="panel-head"><div><h2 id="formTitle">Register Student</h2><p id="formSubtitle">Enter the student details below.</p></div></div>
        <div class="panel-body">
            <div id="notice" class="notice" role="status" aria-live="polite" hidden></div>
            <form id="studentForm" novalidate>
                <input type="hidden" name="id" id="studentId">
                <div class="grid">
                    <div>
                        <label for="fullname">Full Name <span class="required">*</span></label>
                        <input id="fullname" name="fullname" maxlength="100" autocomplete="name" placeholder="Enter full name" aria-describedby="fullnameError" required>
                        <span class="error" id="fullnameError"></span>
                    </div>
                    <div>
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" maxlength="254" autocomplete="email" placeholder="name@example.com" aria-describedby="emailError" required>
                        <span class="error" id="emailError"></span>
                    </div>
                    <div class="full">
                        <label for="place_of_birth">Place of Birth</label>
                        <input id="place_of_birth" name="place_of_birth" maxlength="100" placeholder="Enter place of birth" aria-describedby="place_of_birthError">
                        <span class="error" id="place_of_birthError"></span>
                    </div>
                    <fieldset>
                        <legend>Gender <span class="required">*</span></legend>
                        <div class="radios" aria-describedby="genderError">
                            <label><input type="radio" name="gender" value="Male"> Male</label>
                            <label><input type="radio" name="gender" value="Female"> Female</label>
                        </div>
                        <span class="error" id="genderError"></span>
                    </fieldset>
                    <div>
                        <label for="faculty">Faculty <span class="required">*</span></label>
                        <select id="faculty" name="faculty" aria-describedby="facultyError" required>
                            <option value="">Select faculty</option>
                            <option>Computer and IT</option><option>Computer Science</option><option>Information Technology</option>
                            <option>Software Engineering</option><option>Medicine and Health Science</option><option>Engineering</option><option>Business</option>
                        </select>
                        <span class="error" id="facultyError"></span>
                    </div>
                    <div class="full">
                        <label for="comment">Comment</label>
                        <textarea id="comment" name="comment" rows="3" maxlength="255" placeholder="Add a comment (optional)" aria-describedby="commentError"></textarea>
                        <span class="error" id="commentError"></span>
                    </div>
                </div>
                <div class="buttons">
                    <button type="submit" class="primary" id="submitBtn">Register Student</button>
                    <button type="button" class="secondary" id="cancelBtn">Clear Form</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Search and records are refreshed after each change -->
    <section class="panel">
        <div class="panel-head list-head"><div><h2>Registered Students</h2><p>Student information and actions</p></div><span class="count" id="count">0 students</span></div>
        <div class="panel-body">
            <label for="search">Search by name</label>
            <input type="search" id="search" placeholder="Type a student name">
            <div class="table-wrap">
                <table id="studentTable">
                    <thead><tr><th>ID</th><th>Full Name</th><th>Email</th><th>Place of Birth</th><th>Gender</th><th>Faculty</th><th>Comment</th><th>Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<dialog id="deleteDialog" aria-labelledby="deleteTitle">
    <h2 id="deleteTitle">Delete student?</h2>
    <p id="deleteText"></p>
    <div class="buttons">
        <button type="button" class="secondary" id="dismissDelete">Cancel</button>
        <button type="button" class="delete" id="confirmDelete">Delete Student</button>
    </div>
</dialog>

<script>
const form = document.getElementById("studentForm");
const notice = document.getElementById("notice");
const fields = ["fullname", "email", "place_of_birth", "gender", "faculty", "comment"];
const touched = new Set();
let mode = "create";
let students = [];
let deleteId = null;

// Send form data to the PHP endpoint.
async function request(action, values = new URLSearchParams()) {
    values.set("action", action);
    const response = await fetch("students.php", {
        method: "POST",
        headers: {"X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content},
        body: values
    });
    if (!response.ok) throw new Error("Server request failed.");
    return await response.json();
}

function showNotice(message, bad = false) {
    notice.textContent = message;
    notice.classList.toggle("bad", bad);
    notice.hidden = !message;
}

// Validate required fields and optional text before sending.
function valueOf(field) {
    if (field === "gender") return form.querySelector('input[name="gender"]:checked')?.value || "";
    return document.getElementById(field).value.trim();
}

function fieldError(field) {
    const value = valueOf(field);
    if (field === "fullname" && (Array.from(value).length < 2 || Array.from(value).length > 100 ||
        !/^[\p{L}\p{M} .'-]+$/u.test(value) || !/\p{L}/u.test(value))) {
        return "Enter a name of 2 to 100 characters using letters, spaces, dots, apostrophes or hyphens.";
    }
    if (field === "email" && (!value || !document.getElementById("email").validity.valid ||
        !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))) return "Enter a valid email address.";
    if (field === "place_of_birth" && (Array.from(value).length > 100 || !/^[\p{L}\p{M} .'-]*$/u.test(value))) {
        return "Use letters, spaces, dots, apostrophes or hyphens.";
    }
    if (field === "gender" && !["Male", "Female"].includes(value)) return "Please select a gender.";
    if (field === "faculty" && !value) return "Please select a faculty.";
    if (field === "comment" && Array.from(value).length > 255) return "Comment must be 255 characters or fewer.";
    return "";
}

function setError(field, message) {
    document.getElementById(field + "Error").textContent = message;
    const inputs = field === "gender" ? form.querySelectorAll('input[name="gender"]') : [document.getElementById(field)];
    inputs.forEach(function (input) {
        input.classList.toggle("invalid", Boolean(message));
        input.setAttribute("aria-invalid", message ? "true" : "false");
    });
}

function clearErrors() {
    touched.clear();
    fields.forEach(function (field) { setError(field, ""); });
}

function validate() {
    let first = null;
    fields.forEach(function (field) {
        touched.add(field);
        const error = fieldError(field);
        setError(field, error);
        if (error && !first) first = field;
    });
    if (first) {
        const input = first === "gender" ? form.querySelector('input[name="gender"]') : document.getElementById(first);
        input.focus();
    }
    return !first;
}

fields.forEach(function (field) {
    const inputs = field === "gender" ? form.querySelectorAll('input[name="gender"]') : [document.getElementById(field)];
    inputs.forEach(function (input) {
        input.addEventListener("blur", function () { touched.add(field); setError(field, fieldError(field)); });
        input.addEventListener("input", function () { if (touched.has(field)) setError(field, fieldError(field)); });
        input.addEventListener("change", function () { touched.add(field); setError(field, fieldError(field)); });
    });
});

// Reset the form to registration mode after saving or cancelling.
function resetForm() {
    form.reset();
    form.querySelectorAll("option[data-existing]").forEach(function (option) { option.remove(); });
    document.getElementById("studentId").value = "";
    mode = "create";
    document.getElementById("formTitle").textContent = "Register Student";
    document.getElementById("formSubtitle").textContent = "Enter the student details below.";
    document.getElementById("submitBtn").textContent = "Register Student";
    document.getElementById("cancelBtn").textContent = "Clear Form";
    clearErrors();
}

const icons = {
    edit: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>',
    delete: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/></svg>'
};

// Build cells with textContent so student data is displayed safely.
function renderStudents() {
    const body = document.querySelector("#studentTable tbody");
    body.replaceChildren();
    const term = document.getElementById("search").value.trim().toLowerCase();
    const matches = students.filter(function (student) { return student.fullname.toLowerCase().includes(term); });
    document.getElementById("count").textContent = students.length + (students.length === 1 ? " student" : " students");
    if (!matches.length) {
        const row = body.insertRow();
        const cell = row.insertCell();
        cell.colSpan = 8;
        cell.className = "empty";
        cell.textContent = term ? "No matching students." : "No students registered yet.";
        return;
    }
    matches.forEach(function (student) {
        const row = body.insertRow();
        ["id", "fullname", "email", "place_of_birth", "gender", "faculty", "comment"].forEach(function (field) {
            row.insertCell().textContent = student[field] ?? "";
        });
        const actions = row.insertCell();
        actions.className = "actions";
        ["edit", "delete"].forEach(function (action) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "icon-btn " + action;
            button.dataset.action = action;
            button.dataset.id = student.id;
            button.title = action === "edit" ? "Edit student" : "Delete student";
            button.setAttribute("aria-label", button.title + " " + student.fullname);
            button.innerHTML = icons[action];
            actions.append(button);
        });
    });
}

async function loadStudents() {
    try {
        const result = await request("readAll");
        if (!result.status) throw new Error(result.message);
        students = result.data;
        renderStudents();
    } catch (error) {
        showNotice(error.message || "Could not load students.", true);
    }
}

// Edit loads the selected record and switches the submit button to Update.
async function editStudent(id) {
    try {
        const result = await request("read", new URLSearchParams({id: id}));
        if (!result.status) throw new Error(result.message);
        const student = result.data;
        resetForm();
        document.getElementById("studentId").value = student.id;
        ["fullname", "email", "place_of_birth", "comment"].forEach(function (field) {
            document.getElementById(field).value = student[field] || "";
        });
        form.querySelectorAll('input[name="gender"]').forEach(function (input) {
            input.checked = input.value === student.gender;
        });
        const faculty = document.getElementById("faculty");
        if (student.faculty && !Array.from(faculty.options).some(function (option) { return option.value === student.faculty; })) {
            const option = new Option(student.faculty, student.faculty);
            option.dataset.existing = "true";
            faculty.add(option);
        }
        faculty.value = student.faculty || "";
        mode = "update";
        document.getElementById("formTitle").textContent = "Edit Student";
        document.getElementById("formSubtitle").textContent = "Update the selected student details.";
        document.getElementById("submitBtn").textContent = "Update Student";
        document.getElementById("cancelBtn").textContent = "Cancel Edit";
        showNotice("");
        document.getElementById("formPanel").scrollIntoView({behavior: "smooth"});
        document.getElementById("fullname").focus({preventScroll: true});
    } catch (error) { showNotice(error.message || "Could not load student.", true); }
}

// Save or update using the current mode.
form.addEventListener("submit", async function (event) {
    event.preventDefault();
    if (!validate()) return;
    const button = document.getElementById("submitBtn");
    button.disabled = true;
    try {
        const values = new URLSearchParams(new FormData(form));
        const result = await request(mode, values);
        if (!result.status) {
            if (result.errors && Object.keys(result.errors).length) {
                Object.keys(result.errors).forEach(function (field) {
                    if (fields.includes(field)) setError(field, result.errors[field]);
                });
                showNotice(result.message, true);
            } else showNotice(result.message, true);
            return;
        }
        resetForm();
        showNotice(result.message);
        await loadStudents();
    } catch (error) { showNotice("Could not save the student. Check Apache and MySQL.", true); }
    finally { button.disabled = false; }
});

document.getElementById("cancelBtn").addEventListener("click", function () { resetForm(); showNotice(""); });
document.getElementById("search").addEventListener("input", renderStudents);

// Handle actions on rows added after loading.
const dialog = document.getElementById("deleteDialog");
document.querySelector("#studentTable tbody").addEventListener("click", function (event) {
    const button = event.target.closest("button[data-action]");
    if (!button) return;
    if (button.dataset.action === "edit") { editStudent(button.dataset.id); return; }
    deleteId = button.dataset.id;
    const student = students.find(function (item) { return String(item.id) === deleteId; });
    document.getElementById("deleteText").textContent = "This will remove " + (student ? student.fullname : "this student") + " from the database.";
    dialog.showModal();
});
document.getElementById("dismissDelete").addEventListener("click", function () { dialog.close(); });
document.getElementById("confirmDelete").addEventListener("click", async function () {
    const button = this;
    button.disabled = true;
    try {
        const result = await request("delete", new URLSearchParams({id: deleteId}));
        if (!result.status) throw new Error(result.message);
        if (document.getElementById("studentId").value === deleteId) resetForm();
        dialog.close();
        showNotice(result.message);
        await loadStudents();
    } catch (error) {
        dialog.close();
        showNotice(error.message || "Could not delete student.", true);
    } finally { button.disabled = false; }
});

loadStudents();
</script>
</body>
</html>
