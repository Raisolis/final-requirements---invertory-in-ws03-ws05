<?php
require '../middleware/auth_check.php';
require '../config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<!-- BOOTSTRAP -->
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

</head>
<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">User Dashboard</h2>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">Welcome</h5>
            <p class="card-text">
                <?php echo $_SESSION['fullname']; ?>
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">Inventory Access</h5>

            <a href="items/view_items.php" class="btn btn-success mb-2 w-100">View Items</a>
            <a href="items/search_item.php" class="btn btn-primary mb-2 w-100">Search Item</a>
            <a href="items/add_item.php" class="btn btn-warning w-100">Add Item (Pending Approval)</a>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Account</h5>

            
            <a href="../auth/logout.php" class="btn btn-danger w-100">Logout</a>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>