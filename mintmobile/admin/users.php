<?php
    include 'connection.php';

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $sql = "DELETE FROM user WHERE id = '$id'";
        mysqli_query($con, $sql);
     }
?>
<html>
    <head>
        <title>Admin Control</title>
        <link rel="stylesheet" href="../css/admin.css">
    </head>
    <body>
        <div class="extra">
            <div class="greeting">
                <div class="main-logo">Mint Mobile</div>
                Manage Customers
                <a href="products.php"><button class="switch">Mobiles</button></a>
            </div>
            <?php
                $select_users = mysqli_query($con, "SELECT * FROM user");
                if(mysqli_num_rows($select_users) > 0){
                    ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>NAME</th>
                    <th>EMAIL</th>
                    <th>MOBILE</th>
                    <th>ADDRESS</th>
                    <th>PASSWORD</th>
                    <th style="width: 130px;">MOBILE ORDER</th>
                    <th style="width: 100px;">PAYMENT ₹</th>
                    <th style="width: 150px;">MANAGE</th>
                    </tr>
            <?php
                while($fetch_users = mysqli_fetch_assoc($select_users)){
            ?> 
                <tr>
                    <td style="text-align: center;"><?php echo $fetch_users['id']; ?></td>
                    <td><?php echo $fetch_users['name']; ?></td>
                    <td><?php echo $fetch_users['email']; ?></td>
                    <td><?php echo $fetch_users['mobile']; ?></td>
                    <td><?php echo $fetch_users['address']; ?></td>
                    <td><?php echo $fetch_users['pass']; ?></td>
                    <td><?php echo $fetch_users['mobileorder']; ?></td>
                    <td><?php echo $fetch_users['payment']; ?></td>
                    <td>
                        <a href="updateU.php?id=<?php echo $fetch_users['id']; ?>"><button class="manage">Update</button></a>
                        <a href="users.php?delete=<?php echo $fetch_users['id']; ?>"><input type="button" class="manage" name="delete" value="Delete" onclick="return confirm('Are you sure want to delete this customer?');"></a>
                    </td>
                </tr>
            <?php
                    }
                }
                else{
                    echo "<h1>No users yet.</h1>";
                }
            ?>
            </table>
        </div>
    </body>
</html>