<?php
    include 'connection.php';
    error_reporting(0);

    session_start();
    $user_id = $_SESSION['user_id'];

    if(!isset($user_id)){
        header('location:index.php?msg=Please Login First');
     }

    if(isset($_GET['logout'])){
        unset($user_id); 
        session_destroy();
        header("location:index.php?msg=You've been logged out");
    }

    if(isset($_GET['Cancel'])){
        $id = $_GET['Cancel'];
        $sql = "UPDATE user SET mobileorder='none', payment='0' WHERE id=$user_id";
        mysqli_query($con, $sql);
    }

    if(isset($_POST['buy'])){
        $product = $_POST['product'];
        $payment = $_POST['payment'];
        $sql = "UPDATE user SET mobileorder='$product', payment='$payment' WHERE id=$user_id";
        mysqli_query($con, $sql);
        header('location: product.php');
    }

    $select_user = mysqli_query($con, "SELECT * FROM user WHERE id = $user_id");
    $fetch_user = mysqli_fetch_assoc($select_user);
?>

<html>

<head>
    <title>Mint Mobile - Products</title>
    <link rel="stylesheet" href="css/product.css">
    <script src="js/jQuery.js"></script>
    <script src="js/navbar.js"></script>
</head>

<body>
    <div id="addnavbar"></div>
    <div class="product-section">

        <h1 class="product-greet">
            <p>Welcome <?php echo $fetch_user['name']; ?></p>
            <a href="product.php?logout=<?php echo $user_id; ?>"><input type="button" value="Logout" class="logout" onclick="return confirm('Are you sure that you want to log out?');"></a>
        </h1>

        <?php
            if($fetch_user['mobileorder'] != 'none'){
            ?>
            <div class="product-greet" style="margin-top: 0; margin-bottom: 30px;">
                <p style="font-weight: 200; font-size: 25px;">You have ordered <?php echo $fetch_user['mobileorder']; ?> at the price of ₹<?php echo $fetch_user['payment']; ?>/- Only.</p>
                <a href="product.php?Cancel=<?php echo $user_id; ?>"><input type="button" name="Cancel" value="Cancel Order" class="logout" onclick="return confirm('Are you sure want to cancel the order?');"></a>
            </div>
        <?php } ?>

        <div class="container">
        <?php
            $select_product = mysqli_query($con, "SELECT * FROM product");
            if(mysqli_num_rows($select_product) > 0){
                while($fetch_product = mysqli_fetch_assoc($select_product)){
        ?> 
            <div class="card">
                <div class="name">
                    <p style="margin: 0; padding: 0;"><?php echo $fetch_product['name']; ?></p>
                    <p style="margin: 0; padding: 0;">₹<?php echo $fetch_product['price']; ?>/-</p>
                </div>
                <div class="product-image">
                    <img src="admin/productImages/<?php echo $fetch_product['image']; ?>">
                </div>
                <div class="content"><?php echo $fetch_product['description']; ?></div>

                <form method="POST">
                    <input type="hidden" name="product" value="<?php echo $fetch_product['name']; ?>">
                    <input type="hidden" name="payment" value="<?php echo $fetch_product['price']; ?>">
                    <input onclick="return confirm('Model: <?php echo $fetch_product['name']; ?> \nPrice: <?php echo $fetch_product['price']; ?> \nPayment Method: COD (Cash On Delivery) \n\nYour phone will be delivered to your provided address in 5-7 Business Days. \n\nClick OK to confirm your order.');" class="btn btn-add" name="buy" type="submit" value="Buy Now!">
                </form>


            </div>
        <?php
                }
            }else{
                echo "<h1>Sorry, we're out of stock for now.</h1>";
            }
        ?>
        </div>
    </div>
</body>

</html>
