<?php
require '../middleware/auth_check.php';
require '../config/db_connect.php';

$sql = "SELECT * FROM items WHERE status='approved'";
$result = $conn->query($sql);
?>

<table border="1">
<tr>
    <th>Item Name</th>
    <th>Quantity</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
    <td><?php echo $row['quantity']; ?></td>
</tr>
<?php } ?>
</table>