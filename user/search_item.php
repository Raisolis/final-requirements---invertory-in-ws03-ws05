<?php
require '../middleware/auth_check.php';
require '../config/db_connect.php';
?>

<form method="GET">
    <input type="text" name="search">
    <button type="submit">Search</button>
</form>

<?php
if (isset($_GET['search'])) {

    $search = "%" . $_GET['search'] . "%";

    $stmt = $conn->prepare("SELECT * FROM items WHERE item_name LIKE ?");
    $stmt->bind_param("s", $search);
    $stmt->execute();

    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()) {
        echo $row['item_name'] . "<br>";
    }
}
?>