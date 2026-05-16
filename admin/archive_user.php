<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $conn->prepare("UPDATE users SET status='archived' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: view_users.php");
}
?>