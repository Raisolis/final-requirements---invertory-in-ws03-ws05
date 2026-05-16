<?php
session_start();

if (isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'superadmin') {
        header("Location: superadmin/dashboard.php");
        exit();
    }

    elseif ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    }

    else {
        header("Location: user/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System</title>

    <!-- BOOTSWATCH / BOOTSTRAP LOCAL -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">

    <div class="card p-4 shadow" style="width: 400px;">

        <h3 class="text-center mb-2">Inventory System</h3>
        <p class="text-center text-muted mb-4">Multi User Inventory with Admin Approval</p>

        <a href="auth/login.php" class="btn btn-primary w-100 mb-2">Login</a>
        <a href="auth/register.php" class="btn btn-success w-100">Register</a>

    </div>

</div>

<!-- BOOTSTRAP JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>