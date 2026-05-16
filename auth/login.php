<?php
session_start();
require '../config/db_connect.php';

$error = "";

if(isset($_POST['login'])){

    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND status='active'");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'superadmin'){
                header("Location: ../superadmin/dashboard.php");
                exit();
            }
            elseif($user['role'] == 'admin'){
                header("Location: ../admin/dashboard.php");
                exit();
            }
            else{
                header("Location: ../user/dashboard.php");
                exit();
            }

        } else {
            $error = "Invalid Password";
        }

    } else {
        $error = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<!-- BOOTSTRAP (LOCAL PATH) -->
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">

    <div class="card p-4 shadow" style="width:400px;">

        <h3 class="text-center mb-3">Login</h3>

        <?php if($error != ""): ?>
            <div class="alert alert-danger text-center">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

        </form>

        <div class="text-center mt-3">
            <a href="register.php">Create Account</a>
        </div>

    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>