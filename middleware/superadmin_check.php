<?php
require 'auth_check.php';

if ($_SESSION['role'] != 'superadmin') {
    die('Access Denied');
}
?>