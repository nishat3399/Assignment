<?php
include 'db.php';

if(isset($_POST['save_product'])) {
    $name = $_POST['name'];
    $b_price = $_POST['buying_price'];
    $s_price = $_POST['selling_price'];
    $display = isset($_POST['display']) ? 'Yes' : 'No';

    $sql = "INSERT INTO products (name, buying_price, selling_price, display) 
            VALUES ('$name', '$b_price', '$s_price', '$display')";
    
    if(mysqli_query($conn, $sql)) {
        echo "Product Saved!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<fieldset style="width: 350px;">
    <legend>ADD PRODUCT</legend>
    <form method="POST">
        Name<br><input type="text" name="name"><br>
        Buying Price<br><input type="text" name="buying_price"><br>
        Selling Price<br><input type="text" name="selling_price"><br>
        <input type="checkbox" name="display"> Display<br><br>
        <input type="submit" name="save_product" value="SAVE">
    </form>
</fieldset>

</body>
</html>