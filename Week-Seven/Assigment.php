<?php

require __DIR__ . "/Assigment_server.php";

// Variables-kan waxay ka yimaadaan Assigment_server.php (editor-ka ayaa loogu sheegayaa)
/** @var string $successMsg */
/** @var string $errMsg */
/** @var array  $positions */
/** @var array  $educationOptions */
/** @var array  $skillOptions */

$selectedSkills = $_POST["skills"] ?? [];
if (!is_array($selectedSkills)) {
    $selectedSkills = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        /* ===== Table-ka applications-ka ===== */
        .apps-card { border: 0; border-radius: 16px; overflow: hidden; }

        .apps-card .card-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: 0;
            padding: 18px 22px;
        }

        .apps-card .card-header h5 { font-weight: 700; }

        .apps-count {
            background: rgba(255, 255, 255, .2);
            border-radius: 999px;
            padding: 2px 10px;
            font-size: 14px;
            margin-left: 6px;
        }

        .btn-clear {
            background: #fff;
            color: #dc2626;
            border: 0;
            border-radius: 8px;
            padding: 5px 14px;
            font-weight: 600;
        }

        .btn-clear:hover:not(:disabled) { background: #fee2e2; color: #b91c1c; }

        .apps-table { margin: 0; font-size: 14px; }

        .apps-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
            white-space: nowrap;
        }

        .apps-table tbody td {
            padding: 14px 16px;
            border-color: #f1f5f9;
            vertical-align: middle;
        }

        .apps-table tbody tr:hover td { background: #faf5ff; }

        .row-num { color: #7c3aed; font-weight: 700; }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        /* Avatar kasta midab ka duwan */
        .av-0 { background: #ede9fe; color: #6d28d9; }
        .av-1 { background: #dbeafe; color: #1d4ed8; }
        .av-2 { background: #dcfce7; color: #15803d; }
        .av-3 { background: #fef3c7; color: #b45309; }
        .av-4 { background: #fce7f3; color: #be185d; }

        .applicant-name { font-weight: 600; color: #0f172a; }
        .sub-text { color: #64748b; font-size: 13px; }

        .position-badge {
            background: #ede9fe;
            color: #6d28d9;
            border-radius: 999px;
            padding: 5px 12px;
            font-weight: 600;
            font-size: 12.5px;
            white-space: nowrap;
        }

        .exp-pill {
            background: #dcfce7;
            color: #15803d;
            border-radius: 8px;
            padding: 4px 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .skill-tag {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            border-radius: 6px;
            padding: 2px 8px;
            margin: 2px 2px 2px 0;
            font-size: 12px;
            font-weight: 500;
        }

        .cover-text {
            max-width: 260px;
            color: #475569;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .empty-state { padding: 48px 16px; text-align: center; color: #94a3b8; }
        .empty-state .icon { font-size: 40px; display: block; margin-bottom: 8px; }
    </style>
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="mb-0">Job Application Form</h2>
                </div>

                <div class="card-body">

                    <?php if ($successMsg !== "") { ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($successMsg); ?>
                        </div>
                    <?php } ?>

                    <?php if ($errMsg !== "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($errMsg); ?>
                        </div>
                    <?php } ?>

                    <!-- novalidate: si PHP validation-ka loo arko (browser-ku yuusan joojin) -->
                    <form method="post" action="Assigment.php" id="appForm" novalidate>

                        <!-- ========== Personal Information ========== -->
                        <legend class="text-primary mb-3">Personal Information</legend>

                        <div class="mb-3">
                            <label class="form-label" for="fullname">Full Name *</label>
                            <input type="text" class="form-control" id="fullname"
                                   name="fullname" value="<?php echo old("fullname"); ?>">
                            <small class="text-danger" id="err_fullname"><?php echo showError("fullname"); ?></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email *</label>
                            <input type="email" class="form-control" id="email"
                                   name="email" value="<?php echo old("email"); ?>">
                            <small class="text-danger" id="err_email"><?php echo showError("email"); ?></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Phone Number *</label>
                            <input type="tel" class="form-control" id="phone"
                                   name="phone" value="<?php echo old("phone"); ?>">
                            <small class="text-danger" id="err_phone"><?php echo showError("phone"); ?></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="address">Address *</label>
                            <input type="text" class="form-control" id="address"
                                   name="address" value="<?php echo old("address"); ?>">
                            <small class="text-danger" id="err_address"><?php echo showError("address"); ?></small>
                        </div>

                        <!-- ========== Job Information ========== -->
                        <legend class="text-primary mb-3">Job Information</legend>

                        <div class="mb-3">
                            <label class="form-label" for="position">Position Applied For *</label>
                            <select class="form-select" id="position" name="position">
                                <option value="">Select a position</option>
                                <?php foreach ($positions as $item) { ?>
                                    <option value="<?php echo htmlspecialchars($item); ?>"
                                        <?php echo (($_POST["position"] ?? "") === $item) ? "selected" : ""; ?>>
                                        <?php echo htmlspecialchars($item); ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <small class="text-danger" id="err_position"><?php echo showError("position"); ?></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="education">Education Level</label>
                            <select class="form-select" id="education" name="education">
                                <option value="">Select education</option>
                                <?php foreach ($educationOptions as $item) { ?>
                                    <option value="<?php echo htmlspecialchars($item); ?>"
                                        <?php echo (($_POST["education"] ?? "") === $item) ? "selected" : ""; ?>>
                                        <?php echo htmlspecialchars($item); ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <small class="text-danger" id="err_education"><?php echo showError("education"); ?></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="experience">
                                Years of Experience * <span class="text-muted">(1 or more)</span>
                            </label>
                            <input type="number" class="form-control" id="experience"
                                   name="experience" min="1" placeholder="e.g. 2"
                                   value="<?php echo old("experience"); ?>">
                            <small class="text-danger" id="err_experience"><?php echo showError("experience"); ?></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">
                                Skills * <span class="text-muted">(select at least 2)</span>
                            </label>

                            <?php foreach ($skillOptions as $skill) {
                                $id = "skill_" . preg_replace("/[^a-z0-9]/i", "", $skill);
                                $checked = in_array($skill, $selectedSkills, true) ? "checked" : "";
                            ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox"
                                           name="skills[]" id="<?php echo $id; ?>"
                                           value="<?php echo htmlspecialchars($skill); ?>"
                                           <?php echo $checked; ?>>
                                    <label class="form-check-label" for="<?php echo $id; ?>">
                                        <?php echo htmlspecialchars($skill); ?>
                                    </label>
                                </div>
                            <?php } ?>

                            <small class="text-danger d-block" id="err_skills"><?php echo showError("skills"); ?></small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="coverLetter">Cover Letter *</label>
                            <textarea class="form-control" name="coverLetter" id="coverLetter"
                                      rows="4" placeholder="Why are you suitable for this job?"><?php echo old("coverLetter"); ?></textarea>
                            <small class="text-danger" id="err_coverLetter"><?php echo showError("coverLetter"); ?></small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset Form</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-center text-muted">
                    Job Application System
                </div>
            </div>
        </div>
    </div>

    <!-- ========== TABLE: Submitted Applications ========== -->
    <div class="card shadow apps-card mt-5">
        <div class="card-header text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Submitted Applications
                <span class="apps-count"><?php echo count($_SESSION["applications"]); ?></span>
            </h5>

            <!-- CLEAR TABLE BUTTON -->
            <form method="post" action="Assigment.php" class="m-0">
                <button type="submit" name="clear" class="btn btn-sm btn-clear"
                        onclick="return confirm('Are you sure you want to clear the table?');"
                        <?php echo empty($_SESSION["applications"]) ? "disabled" : ""; ?>>
                    Clear Table
                </button>
            </form>
        </div>

        <div class="card-body p-0">
            <?php if (empty($_SESSION["applications"])) { ?>
                <div class="empty-state">
                    <span class="icon">📭</span>
                    No applications yet.
                </div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table apps-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Applicant</th>
                                <th>Contact</th>
                                <th>Position</th>
                                <th>Education</th>
                                <th>Experience</th>
                                <th>Skills</th>
                                <th>Cover Letter</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION["applications"] as $i => $app) {
                                // Xarafka ugu horreeya magaca (avatar-ka)
                                $initial = strtoupper(substr($app["fullname"], 0, 1));
                            ?>
                                <tr>
                                    <td class="row-num"><?php echo $i + 1; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="avatar av-<?php echo $i % 5; ?>"><?php echo htmlspecialchars($initial); ?></span>
                                            <div>
                                                <div class="applicant-name"><?php echo htmlspecialchars($app["fullname"]); ?></div>
                                                <div class="sub-text"><?php echo htmlspecialchars($app["email"]); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?php echo htmlspecialchars($app["phone"]); ?></div>
                                        <div class="sub-text"><?php echo htmlspecialchars($app["address"]); ?></div>
                                    </td>
                                    <td><span class="position-badge"><?php echo htmlspecialchars($app["position"]); ?></span></td>
                                    <td><?php echo $app["education"] !== "" ? htmlspecialchars($app["education"]) : '<span class="sub-text">—</span>'; ?></td>
                                    <td><span class="exp-pill"><?php echo $app["experience"]; ?> yrs</span></td>
                                    <td>
                                        <?php foreach (explode(", ", $app["skills"]) as $skill) { ?>
                                            <span class="skill-tag"><?php echo htmlspecialchars($skill); ?></span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <div class="cover-text" title="<?php echo htmlspecialchars($app["coverLetter"]); ?>">
                                            <?php echo nl2br(htmlspecialchars($app["coverLetter"])); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>


<script>
    // Fariimaha error-ka (la mid ah kuwa PHP)
    const messages = {
        fullname:    "* Please fill full name field!",
        email:       "* Please fill email field!",
        phone:       "* Please fill phone number!",
        address:     "* Please enter your address",
        position:    "* Please select a position!",
        experience:  "* Please enter years of experience!",
        coverLetter: "* Please write a cover letter!"
    };

    // Muuji ama qari error-ka field-ka
    function showFieldError(id, message) {
        document.getElementById("err_" + id).textContent = message;
        document.getElementById(id).classList.toggle("is-invalid", message !== "");
    }

    // Hubi hal field, soo celi true haddii uu sax yahay
    function checkField(id) {
        const value = document.getElementById(id).value.trim();
        let message = "";

        if (value === "") {
            message = messages[id];
        } else if (id === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            message = "* Please enter a valid email!";
        } else if (id === "experience" && (!/^\d+$/.test(value) || Number(value) < 1)) {
            message = "* Experience must be 1 year or more!";
        }

        showFieldError(id, message);
        return message === "";
    }

    // Hubi in ugu yaraan 2 skill la doortay
    function checkSkills() {
        const checked = document.querySelectorAll('input[name="skills[]"]:checked').length;
        const message = checked < 2 ? "* Please select at least 2 skills!" : "";
        document.getElementById("err_skills").textContent = message;
        return message === "";
    }

    // Field kasta: marka laga boodo (blur) iyo marka wax la qoro (input)
    Object.keys(messages).forEach(function (id) {
        const field = document.getElementById(id);

        field.addEventListener("blur", function () {
            checkField(id);
        });

        field.addEventListener("input", function () {
            if (field.classList.contains("is-invalid")) {
                checkField(id);   // error-ka ka qaad marka uu buuxiyo
            }
        });
    });

    document.querySelectorAll('input[name="skills[]"]').forEach(function (box) {
        box.addEventListener("change", checkSkills);
    });

    const form = document.getElementById("appForm");

    // Submit: haddii field bannaan jiro, jooji oo u gee field-kii ugu horreeyay
    form.addEventListener("submit", function (event) {
        let firstInvalid = null;

        Object.keys(messages).forEach(function (id) {
            if (!checkField(id) && firstInvalid === null) {
                firstInvalid = document.getElementById(id);
            }
        });

        const skillsOk = checkSkills();

        if (firstInvalid !== null || !skillsOk) {
            event.preventDefault();
            if (firstInvalid !== null) {
                firstInvalid.focus();
            } else {
                document.getElementById("err_skills").scrollIntoView({ behavior: "smooth", block: "center" });
            }
        }
    });

    // Reset Form: tirtir dhammaan errors-ka
    form.addEventListener("reset", function () {
        Object.keys(messages).forEach(function (id) {
            showFieldError(id, "");
        });
        document.getElementById("err_skills").textContent = "";
    });

    // Errors-ka PHP ka yimid: field-ka casaan ka dhig
    Object.keys(messages).forEach(function (id) {
        if (document.getElementById("err_" + id).textContent.trim() !== "") {
            document.getElementById(id).classList.add("is-invalid");
        }
    });
</script>

</body>
</html>
