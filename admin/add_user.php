<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

$message = "";

if (isset($_POST['add'])) {

    $fullname = htmlspecialchars($_POST['fullname']);
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = 'regular';
    $status = 'active';

    $stmt = $conn->prepare("
        INSERT INTO users(fullname, username, password, role, status)
        VALUES(?,?,?,?,?)
    ");

    $stmt->bind_param("sssss", $fullname, $username, $password, $role, $status);

    if ($stmt->execute()) {
        $message = "User Added Successfully";
    } else {
        $message = "Error Adding User";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add User</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4 class="text-center mb-3">Add User</h4>

                    <?php if($message != "") { ?>
                        <div class="alert alert-info text-center">
                            <?php echo $message; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>

                        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

                        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                        <button type="submit" name="add" class="btn btn-primary w-100">
                            Add User
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>