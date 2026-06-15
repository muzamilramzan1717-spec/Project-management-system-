<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Product</h2>
<form method="POST">
    Title: <input type="text" name="title"><br>
    Description: <input type="text" name="description"><br>
    Price: <input type="number" name="price"><br>
    Date: <input type="date" name="p_date"><br>
    Status: <input type="text" name="status"><br>
    <button type="submit" name="submit">Add</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $sql = "INSERT INTO products (title, description, price, p_date, status) 
            VALUES ('{$_POST['title']}', '{$_POST['description']}', '{$_POST['price']}', '{$_POST['p_date']}', '{$_POST['status']}')";
    if ($conn->query($sql) === TRUE) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
