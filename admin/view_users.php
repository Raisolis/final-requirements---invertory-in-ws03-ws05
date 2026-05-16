<?php
require '../middleware/admin_check.php';
require '../config/db_connect.php';

$result = $conn->query("SELECT * FROM users WHERE role='regular'");
?>

<table border="1">
<tr>
<th>Name</th>
<th>Username</th>
<th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>