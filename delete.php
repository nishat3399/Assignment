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

if(isset($_POST['delete_product'])) {
    $delete_sql = "DELETE FROM products WHERE id='$id'";
    if(mysqli_query($conn, $delete_sql)) {
        echo "Product Deleted!";
        $row = null; 
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
</head>
<body>

<?php if ($row) { ?>
<fieldset style="width: 350px;">
    <legend>DELETE PRODUCT</legend>
    <form method="POST">
        Name : <?php echo $row['name']; ?><br>
        Buying Price : <?php echo $row['buying_price']; ?><br>
        Selling Price : <?php echo $row['selling_price']; ?><br>
        Displayable : <?php echo $row['display']; ?><br><br>
        <input type="submit" name="delete_product" value="DELETE">
    </form>
</fieldset>
<?php } ?>

</body>
</html>
