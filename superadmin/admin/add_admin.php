<?php
require '../../middleware/superadmin_check.php';
require '../../config/db_connect.php';

if(isset($_POST['add'])){

    $fullname = htmlspecialchars($_POST['fullname']);
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "admin";

    $stmt = $conn->prepare("
        INSERT INTO users(fullname, username, password, role, status)
        VALUES(?, ?, ?, ?, 'active')
    ");

    $stmt->bind_param("ssss", $fullname, $username, $password, $role);
    $stmt->execute();

    $message = "Admin Added";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Admin</title>

<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Add Admin</h2>

    <?php if(isset($message)){ ?>
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST">

                <input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>

                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                <button type="submit" name="add" class="btn btn-primary w-100">
                    Add Admin
                </button>

            </form>

        </div>
    </div>

</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>