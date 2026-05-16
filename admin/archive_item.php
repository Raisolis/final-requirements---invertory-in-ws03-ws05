<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

/* ARCHIVE ITEM */
if (isset($_GET['archive'])) {

    $hash = $_GET['archive'];

    $stmt = $conn->prepare("
        UPDATE items 
        SET status='archived' 
        WHERE item_hash=?
    ");
    $stmt->bind_param("s", $hash);
    $stmt->execute();

    header("Location: archive_item.php");
    exit();
}

/* UPDATE ITEM */
if (isset($_POST['update'])) {

    $id = intval($_POST['id']);
    $name = $_POST['item_name'];
    $qty = intval($_POST['quantity']);

    $stmt = $conn->prepare("
        UPDATE items 
        SET item_name=?, quantity=? 
        WHERE id=?
    ");

    $stmt->bind_param("sii", $name, $qty, $id);
    $stmt->execute();

    header("Location: archive_item.php");
    exit();
}

/* FETCH ITEMS */
$result = $conn->query("
    SELECT * FROM items 
    WHERE status='approved'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Items</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Approved Items</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Update</th>
                        <th>Archive</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($row = $result->fetch_assoc()){ ?>

                        <tr>
                            <form method="POST">

                                <td>
                                    <input type="text"
                                           name="item_name"
                                           class="form-control"
                                           value="<?php echo $row['item_name']; ?>">
                                </td>

                                <td>
                                    <input type="number"
                                           name="quantity"
                                           class="form-control"
                                           value="<?php echo $row['quantity']; ?>">
                                </td>

                                <td>
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                                    <button type="submit" name="update" class="btn btn-primary btn-sm">
                                        Update
                                    </button>
                                </td>

                                <td>
                                    <a href="archive_item.php?archive=<?php echo $row['item_hash']; ?>"
                                       class="btn btn-warning btn-sm"
                                       onclick="return confirm('Archive this item?')">
                                        Archive
                                    </a>
                                </td>

                            </form>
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