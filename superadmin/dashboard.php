<?php
require '../middleware/superadmin_check.php';
require '../config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Super Admin Dashboard</h2>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">Welcome</h5>
            <p class="card-text"><?php echo $_SESSION['fullname']; ?></p>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">Admin Management</h5>

            <a href="admin/add_admin.php" class="btn btn-primary mb-2 w-100">Add Admin</a>

            <a href="admin/view_admins.php" class="btn btn-secondary mb-2 w-100">
                View Active Admins
            </a>

            <a href="admin/archived_admins.php" class="btn btn-warning mb-2 w-100">
                View Archived Admins
            </a>

            <a href="admin/reset_admin_password.php" class="btn btn-danger w-100">
                Reset Admin Password
            </a>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">System</h5>

            <a href="../auth/logout.php" class="btn btn-dark w-100">Logout</a>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>