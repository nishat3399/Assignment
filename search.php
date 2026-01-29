<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Product</title>
</head>
<body>

<fieldset style="width: 350px;">
    <legend>SEARCH PRODUCTS</legend>
    <form method="POST">
        <input type="text" name="search_name" value="<?php echo $_POST['search_name'] ?? ''; ?>">
        <input type="submit" name="search_btn" value="Search By Name">
    </form>
    <hr>

    <table border="1" style="width: 100%; border-collapse: collapse;">
        <tr>
            <th>NAME</th>
            <th>PROFIT</th>
            <th colspan="2"></th>
        </tr>
        <?php
        $sql = "SELECT * FROM products WHERE display = 'Yes'";

        if(isset($_POST['search_btn'])) {
            $name = $_POST['search_name'];
            if(!empty($name)) {
                $sql = "SELECT * FROM products WHERE display = 'Yes' AND name LIKE '%$name%'";
            }
        }

        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $profit = $row['selling_price'] - $row['buying_price'];
        ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $profit; ?></td>
            <td><a href="edit.php?id=<?php echo $row['id']; ?>">edit</a></td>
            <td><a href="delete.php?id=<?php echo $row['id']; ?>">delete</a></td>
        </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='4'>No products found</td></tr>";
        }
        ?>
    </table>
</fieldset>

</body>
</html>
