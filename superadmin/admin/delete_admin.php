<?php
require '../../middleware/superadmin_check.php';
require '../../config/db_connect.php';

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='admin'");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view_admins.php");
exit();
?>