<?php
require '../../middleware/auth_check.php';
require '../../config/db_connect.php';

$result = $conn->query("SELECT * FROM items WHERE status='approved'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Items</title>

<!-- BOOTSTRAP -->
<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">

</head>
<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Approved Items</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Quantity</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = $result->fetch_assoc()){ ?>
                        <tr>
                            <td><?php echo $row['item_name']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>