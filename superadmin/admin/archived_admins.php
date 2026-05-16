<?php
require '../../middleware/superadmin_check.php';
require '../../config/db_connect.php';

$result = $conn->query("
    SELECT * FROM users 
    WHERE role='admin' 
    AND status='archived'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Archived Admins</title>

<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Archived Admins</h2>

    <a href="../dashboard.php" class="btn btn-primary mb-3">
        Back to Active Admins
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = $result->fetch_assoc()){ ?>
                        <tr>
                            <td><?php echo $row['fullname']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td>
                                <a href="restore_admin.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('Restore this admin?')">
                                    Restore
                                </a>
                            </td>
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