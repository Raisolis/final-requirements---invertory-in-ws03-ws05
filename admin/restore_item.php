<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

/* RESTORE ITEM */
if (isset($_GET['hash'])) {

    $hash = $_GET['hash'];

    $stmt = $conn->prepare("
        UPDATE items 
        SET status='approved' 
        WHERE item_hash=?
    ");
    $stmt->bind_param("s", $hash);
    $stmt->execute();

    header("Location: restore_item.php");
    exit();
}

/* FETCH ARCHIVED ITEMS */
$result = $conn->query("
    SELECT * FROM items 
    WHERE status='archived'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restore Items</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Archived Items</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($row = $result->fetch_assoc()){ ?>

                        <tr>
                            <td><?php echo $row['item_name']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td>
                                <a href="restore_item.php?hash=<?php echo $row['item_hash']; ?>"
                                   class="btn btn-success btn-sm">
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