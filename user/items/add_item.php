<?php
require '../../middleware/auth_check.php';
require '../../config/db_connect.php';

if(isset($_POST['add'])){

    $item = htmlspecialchars($_POST['item_name']);
    $qty = intval($_POST['quantity']);
    $hash = md5(uniqid());

    $stmt = $conn->prepare("
        INSERT INTO items (item_hash, item_name, quantity, status, added_by)
        VALUES (?, ?, ?, 'pending', ?)
    ");

    $stmt->bind_param("ssii", $hash, $item, $qty, $_SESSION['user_id']);
    $stmt->execute();

    $message = "Waiting for admin approval";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Item</title>

<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Add Item</h2>

    <?php if(isset($message)){ ?>
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST">

                <input type="text" name="item_name" class="form-control mb-2" placeholder="Item Name" required>

                <input type="number" name="quantity" class="form-control mb-3" placeholder="Quantity" required>

                <button type="submit" name="add" class="btn btn-primary w-100">
                    Submit
                </button>

            </form>

        </div>
    </div>

</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>