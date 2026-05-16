<?php
require '../../middleware/superadmin_check.php';
require '../../config/db_connect.php';

$id = intval($_GET['id']);

$conn->query("
    UPDATE users 
    SET status='active' 
    WHERE id=$id AND role='admin'
");

header("Location: archived_admins.php");
exit();
?>