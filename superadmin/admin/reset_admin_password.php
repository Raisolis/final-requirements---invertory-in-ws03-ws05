<?php
require '../../middleware/superadmin_check.php';
require '../../config/db_connect.php';

/* UPDATE PASSWORD */
if (isset($_POST['reset'])) {

    $id = intval($_POST['id']);
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        UPDATE users 
        SET password=? 
        WHERE id=? AND role='admin'
    ");

    $stmt->bind_param("si", $newpass, $id);
    $stmt->execute();

    header("Location: reset_admin_password.php");
    exit();
}

/* FETCH ADMINS */
$result = $conn->query("
    SELECT * FROM users WHERE role='admin'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Admin Password</title>

<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Reset Admin Password</h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>New Password</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($row = $result->fetch_assoc()){ ?>

                        <tr>
                            <form method="POST">

                                <td><?php echo $row['fullname']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['status']; ?></td>

                                <td>
                                    <input type="text"
                                           name="new_password"
                                           class="form-control"
                                           placeholder="Enter new password"
                                           required>
                                </td>

                                <td>
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                                    <button type="submit" name="reset" class="btn btn-warning btn-sm">
                                        Update
                                    </button>
                                </td>

                            </form>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>