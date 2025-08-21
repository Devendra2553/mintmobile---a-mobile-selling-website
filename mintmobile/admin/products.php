<?php
    include 'connection.php';

    if (isset($_POST['add'])){
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];

        $file = $_FILES["image"]["name"];
        $temp = $_FILES["image"]["tmp_name"];
        $folder = "productImages/".$file;
        move_uploaded_file($temp, $folder);

        $sql = "INSERT INTO product VALUES('', '$name', '$price', '$file', '$description')";
        mysqli_query($con, $sql);
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $sql = "DELETE FROM product WHERE id = '$id'";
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
                Manage Mobiles
                <a href="users.php"><button class="switch">Customers</button></a>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="card" style = "padding :0; height:275">
                <div class="name form-name">
                    <input type="text" name="name" class="add-name" placeholder="Enter new mobile name" require>
                    <input type="text" name="price" class="add-name" placeholder="Price" require>
                </div>
                <input type="file" name="image"  class="product-image input-img add-img" value="" require>
                <textarea name="description" class="content add-content" placeholder="Enter new mobile's description" require></textarea>
                <input type="submit" name="add" value="Add" class="btn btn-add"> 
            </form>
            <div class="container">
                <?php
                    $select_product = mysqli_query($con, "SELECT * FROM product");
                    if(mysqli_num_rows($select_product) > 0){
                        while($fetch_product = mysqli_fetch_assoc($select_product)){
                ?> 
                    <div class="card">
                        <div class="name edit-name">
                            <p style="margin: 0; padding: 0;"><?php echo $fetch_product['name']; ?></p>
                            <p style="margin: 0; padding: 0;">₹<?php echo $fetch_product['price']; ?>/-</p>
                        </div>
                        <div class="product-image edit-img">
                            <img src="productImages/<?php echo $fetch_product['image']; ?>">
                        </div>
                        <div class="content edit-content" style="color: white;"><?php echo $fetch_product['description']; ?></div>
                        <a href="updateP.php?id=<?php echo $fetch_product['id']; ?>" ><input type="button" name="update" value="Update" class="btn btn-update"></a>
                        <a href="products.php?delete=<?php echo $fetch_product['id']; ?>"><input type="button" name="delete" value="Delete" class="btn btn-delete" onclick="return confirm('Are you sure want to delete this mobile?');"></a>
                    </div>
                <?php
                        }
                    }
                    else{
                    echo "<h1>Stock's empty.</h1>";
                    }
                ?>
            </div>    
        </div>
    </body>
</html>