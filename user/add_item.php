<?php
require '../middleware/auth_check.php';
require '../config/db_connect.php';

if (isset($_POST['add'])) {

    $item_name = htmlspecialchars($_POST['item_name']);
    $quantity = intval($_POST['quantity']);

    $hash = md5(uniqid());
    $status = 'pending';
    $user = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO items(item_hash, item_name, quantity, status, added_by)
    VALUES(?,?,?,?,?)");

    $stmt->bind_param("ssisi", $hash, $item_name, $quantity, $status, $user);

    if ($stmt->execute()) {
        echo "Waiting for admin approval";
    }
}
?>

<form method="POST">
    <input type="text" name="item_name" required>
    <input type="number" name="quantity" required>
    <button type="submit" name="add">Submit</button>
</form>