<?php
require 'config.php';

$title = 'Dashboard';
$page  = 'dashboard';
require 'header.php';

$isAdmin = $_SESSION["role"] == "admin";
$filter  = studentFilter();

$totalStudents = $conn->query("SELECT COUNT(*) AS total FROM students WHERE $filter")->fetch_assoc()["total"];
$totalUsers    = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()["total"];
$latest        = $conn->query("SELECT fullname, email, faculty FROM students WHERE $filter ORDER BY id DESC LIMIT 5");
?>

<div class="alert alert-info">Welcome, <strong><?= htmlspecialchars($_SESSION["name"]) ?></strong>!</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h6 class="text-muted"><?= $isAdmin ? "Total Students" : "My Students" ?></h6>
                <h2 class="text-primary"><?= $totalStudents ?></h2>
            </div>
        </div>
    </div>

    <?php if ($isAdmin) { ?>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h6 class="text-muted">Total Users</h6>
                <h2 class="text-success"><?= $totalUsers ?></h2>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<div class="card shadow-sm">
    <div class="card-header">Latest Students</div>
    <div class="card-body table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>Fullname</th><th>Email</th><th>Faculty</th></tr></thead>
            <tbody>
            <?php while ($row = $latest->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row["fullname"]) ?></td>
                    <td><?= htmlspecialchars($row["email"]) ?></td>
                    <td><?= htmlspecialchars($row["faculty"]) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>