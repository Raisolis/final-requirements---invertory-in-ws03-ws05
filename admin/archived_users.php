<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

/* RESTORE USER */
if (isset($_GET['restore'])) {

    $id = intval($_GET['restore']);

    $stmt = $conn->prepare("
        UPDATE users 
        SET status='active' 
        WHERE id=? AND role='regular'
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: archived_users.php");
    exit();
}

/* FETCH ARCHIVED USERS ONLY */
$result = $conn->query("
    SELECT * FROM users 
    WHERE status='archived' 
    AND role='regular'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Archived Users</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Archived Users</h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($row = $result->fetch_assoc()){ ?>

                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['fullname']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td>
                                <a href="archived_users.php?restore=<?php echo $row['id']; ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Restore this user?')">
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

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>