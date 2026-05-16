<?php
require '../../middleware/auth_check.php';
require '../../config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Item</title>

<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Search Item</h2>

    <form method="GET" class="mb-4">
        <input type="text" name="q" class="form-control mb-2" placeholder="Search item..." required>
        <button type="submit" class="btn btn-primary w-100">Search</button>
    </form>

    <?php if(isset($_GET['q'])) { ?>

        <?php
        $search = "%".$_GET['q']."%";

        $stmt = $conn->prepare("
            SELECT * FROM items 
            WHERE item_name LIKE ?
        ");
        $stmt->bind_param("s", $search);
        $stmt->execute();

        $result = $stmt->get_result();
        ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>Item Name</th>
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

    <?php } ?>

</div>

<script src="../../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>