<?php
  include 'connection.php';
  $id = $_GET["id"];

  if (isset($_POST["Update"])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $file = $_FILES["image"]["name"];
    $temp = $_FILES["image"]["tmp_name"];
    $folder = "productImages/".$file;

    move_uploaded_file($temp, $folder);

    $sql = "UPDATE product SET name = '$name', price = '$price', image = '$file', description = '$description' WHERE id = $id";

    $result = mysqli_query($con, $sql);

    if ($result) {
      header("Location:products.php");
    }
  }
?>

<html>
  <head><title>Update</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
  <body>
    <div class="extra">
      <div class="greeting">Update Product Details
        <a href="products.php">
          <input type="submit" value="Cancel" class="switch" style="margin: 0;">
        </a>
      </div>
      <?php
        $select_product = mysqli_query($con, "SELECT * FROM `product`");
        while($fetch_product = mysqli_fetch_assoc($select_product)){
          if ($fetch_product['id'] == $id ){
        ?> 
        <form action="" method="POST" enctype="multipart/form-data" class="card" style="margin-top : 100px; padding: 0; height: 290;">
          <input type="hidden" name="id" value="<?php echo $fetch_product['id']; ?>">

          <div class="name form-name">
            <input type="text" name="name" class="add-name" value="<?php echo $fetch_product['name']; ?>">
            <input type="text" name="price" class="add-name" value="<?php echo $fetch_product['price']; ?>">
          </div>

          <input type="file" name="image" class="input-img updt-img" value="<?php echo $fetch_product['image']; ?>">
          <div class="update-image">
            <img src="productImages/<?php echo $fetch_product['image']; ?>">
          </div>

          <textarea name="description" class="content add-content" style="margin-left: -325px;" ><?php echo $fetch_product['description']; ?></textarea>      

          <a href="products.php"> <input type="submit" name="Update" value="Update" class="btn btn-add"> </a>

        </form>
        <?php
            }
          }
        ?>
    </div>
  </body>
</html>