<?php
require '../middleware/admin_check.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <h5 class="mb-3">Item Management</h5>

            <a href="add_item.php" class="btn btn-primary w-100 mb-2">Add Item</a>
            <a href="approve_item.php" class="btn btn-success w-100 mb-2">Approve Item</a>
            <a href="archive_item.php" class="btn btn-warning w-100 mb-2">Archive Item</a>
            <a href="restore_item.php" class="btn btn-info w-100">Restore Item</a>

        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <h5 class="mb-3">User Management</h5>

            <a href="view_all_users.php" class="btn btn-secondary w-100 mb-2">View Active Users</a>
            <a href="archived_users.php" class="btn btn-dark w-100 mb-2">View Archived Users</a>
            <a href="add_user.php" class="btn btn-primary w-100 mb-2">Add User</a>
            <a href="reset_user_password.php" class="btn btn-danger w-100 mb-2">Reset Password</a>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <a href="../auth/logout.php" class="btn btn-dark w-100">Logout</a>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>