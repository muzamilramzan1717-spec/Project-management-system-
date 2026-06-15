<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Product List</h2>
<a href="create.php">Add New Product</a>
<table border="1">
    <tr>
        <th>ID</th><th>Title</th><th>Description</th><th>Price</th><th>Date</th><th>Status</th><th>Actions</th>
    </tr>
<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['description']}</td>
            <td>{$row['price']}</td>
            <td>{$row['p_date']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='update.php?id={$row['id']}'>Edit</a> | 
                <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
          </tr>";
}
?>
</table>
</body>
</html>
