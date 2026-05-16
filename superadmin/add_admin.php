<?php
require '../middleware/superadmin_check.php';
require '../config/db_connect.php';

if (isset($_POST['add'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = 'admin';

    $stmt = $conn->prepare("INSERT INTO users(fullname, username, password, role)
    VALUES(?,?,?,?)");

    $stmt->bind_param("ssss", $fullname, $username, $password, $role);

    if ($stmt->execute()) {
        echo "Admin Added";
    }
}
?>