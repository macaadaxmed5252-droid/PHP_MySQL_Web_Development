<nav class="col-md-3 col-lg-2 bg-dark p-3">
    <div class="nav nav-pills flex-column">
        <a href="dashboard.php" class="nav-link text-white ">Dashboard</a>
        <a href="student_list.php" class="nav-link text-white ">Students</a>

        <?php if ($_SESSION["role"] == "admin") { ?>
        <a href="user_list.php" class="nav-link text-white ">User Management</a>
        <?php } ?>
    </div>
</nav>