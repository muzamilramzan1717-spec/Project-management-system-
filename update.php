<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $sql = "UPDATE products SET 
            title='{$_POST['title']}', 
            description='{$_POST['description']}', 
            price='{$_POST['price']}', 
            p_date='{$_POST['p_date']}', 
            status='{$_POST['status']}' 
            WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Edit Product</h2>
<form method="POST">
    Title: <input type="text" name="title" value="<?php echo $row['title']; ?>"><br>
    Description: <input type="text" name="description" value="<?php echo $row['description']; ?>"><br>
    Price: <input type="number" name="price" value="<?php echo $row['price']; ?>"><br>
    Date: <input type="date" name="p_date" value="<?php echo $row['p_date']; ?>"><br>
    Status: <input type="text" name="status" value="<?php echo $row['status']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>
</body>
</html>
