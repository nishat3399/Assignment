<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Display Products</title>
</head>
<body>

<fieldset style="width: 500px;">
    <legend>DISPLAY PRODUCTS</legend>
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <tr>
            <th>NAME</th>
            <th>PROFIT</th>
            <th colspan="2"></th>
        </tr>
        <?php
        $sql = "SELECT * FROM products WHERE display = 'Yes'";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)) {
            $profit = $row['selling_price'] - $row['buying_price'];
        ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $profit; ?></td>
            <td><a href="edit.php?id=<?php echo $row['id'] ?? ''; ?>">edit</a></td>
            <td><a href="delete.php?id=<?php echo $row['id'] ?? ''; ?>">delete</a></td>
        </tr>
        <?php } ?>
    </table>
</fieldset>

</body>
</html>
