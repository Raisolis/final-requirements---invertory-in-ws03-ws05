<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

$message = "";

if(isset($_POST['add'])){

    $item = htmlspecialchars($_POST['item_name']);
    $qty = intval($_POST['quantity']);
    $hash = md5(uniqid());

    $status = "approved";

    $stmt = $conn->prepare("
        INSERT INTO items(item_hash, item_name, quantity, status, added_by)
        VALUES(?,?,?,?,?)
    ");

    $stmt->bind_param("ssisi", $hash, $item, $qty, $status, $_SESSION['user_id']);
    $stmt->execute();

    $message = "Item Added";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Item</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4 class="text-center mb-3">Add Item</h4>

                    <?php if($message != "") { ?>
                        <div class="alert alert-success text-cen25ter">
                            <?php echo $message; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <input type="text" name="item_name" class="form-control mb-2" placeholder="Item Name" required>

                        <input type="number" name="quantity" class="form-control mb-3" placeholder="Quantity" required>

                        <button type="submit" name="add" class="btn btn-primary w-100">
                            Add Item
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