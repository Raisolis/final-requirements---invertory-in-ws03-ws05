<?php
require '../../middleware/superadmin_check.php';
require '../../config/db_connect.php';

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM users WHERE id=$id AND role='admin'");
$user = $result->fetch_assoc();

if(isset($_POST['update'])){

    $fullname = htmlspecialchars($_POST['fullname']);
    $username = htmlspecialchars($_POST['username']);

    $stmt = $conn->prepare("UPDATE users SET fullname=?, username=? WHERE id=? AND role='admin'");
    $stmt->bind_param("ssi", $fullname, $username, $id);
    $stmt->execute();

    header("Location: view_admins.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Admin</title>
<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

<div class="card p-4 shadow">

<h3>Edit Admin</h3>

<form method="POST">

<input type="text" name="fullname" class="form-control mb-2" value="<?php echo $user['fullname']; ?>" required>

<input type="text" name="username" class="form-control mb-3" value="<?php echo $user['username']; ?>" required>

<button type="submit" name="update" class="btn btn-primary w-100">Update</button>

</form>

</div>

</div>

</body>
</html>