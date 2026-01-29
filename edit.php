<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Error: Product ID not specified.");
}

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Error: Product not found.");
}

if(isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $b_price = $_POST['buying_price'];
    $s_price = $_POST['selling_price'];
    $display = isset($_POST['display']) ? 'Yes' : 'No';

    $update_sql = "UPDATE products SET 
                   name='$name', 
                   buying_price='$b_price', 
                   selling_price='$s_price', 
                   display='$display' 
                   WHERE id='$id'";
    
    if(mysqli_query($conn, $update_sql)) {
        echo "Product Updated!";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<fieldset style="width: 350px;">
    <legend>EDIT PRODUCT</legend>
    <form method="POST">
        Name<br><input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
        Buying Price<br><input type="text" name="buying_price" value="<?php echo $row['buying_price']; ?>"><br>
        Selling Price<br><input type="text" name="selling_price" value="<?php echo $row['selling_price']; ?>"><br>
        <input type="checkbox" name="display" <?php if($row['display'] == 'Yes') echo 'checked'; ?>> Display<br><br>
        <input type="submit" name="update_product" value="SAVE">
    </form>
</fieldset>

</body>
</html>
