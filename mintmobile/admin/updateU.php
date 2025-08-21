<?php
  include 'connection.php';
  $id = $_GET["id"];

  if (isset($_POST["Update"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $address = $_POST["address"];
    $pass = $_POST["pass"];
    $cnfpass = $_POST["cnfpass"];
    $mobileorder = $_POST["mobileorder"];
    $payment = $_POST["payment"];

    $sql = "UPDATE user SET name='$name', email='$email', mobile='$mobile', address='$address',
            pass='$pass', cnfpass='$cnfpass', mobileorder='$mobileorder', payment='$payment' WHERE id=$id";
    $result = mysqli_query($con, $sql);

    if ($result) {
      header("Location:users.php");
    }
  }
?>

<html>
  <head><title>Update</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
  <body>
    <div class="extra">
      <?php
        $select_users = mysqli_query($con, "SELECT * FROM user");
        while($fetch_users = mysqli_fetch_assoc($select_users)){
          if ($fetch_users['id'] == $id ){
        ?>
        <div class="greeting">Update Customer Details
          <a href="users.php">
            <input type="submit" value="Cancel" class="switch" style="margin: 0;">
          </a>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $fetch_users['name']; ?>">

            <label>Email</label>
            <input type="text" name="email" value="<?php echo $fetch_users['email']; ?>">

            <label>Mobile Number</label>
            <input type="text" name="mobile" value="<?php echo $fetch_users['mobile']; ?>">

            <label>Address</label>
            <input type="text" name="address" value="<?php echo $fetch_users['address']; ?>">

            <label>Password</label>
            <input type="text" name="pass" value="<?php echo $fetch_users['pass']; ?>">

            <label>Confirm Password</label>
            <input type="text" name="cnfpass" value="<?php echo $fetch_users['cnfpass']; ?>">

            <label>Mobile Order</label>
            <input type="text" name="mobileorder" value="<?php echo $fetch_users['mobileorder']; ?>">

            <label>Payment</label>
            <input type="text" name="payment" value="<?php echo $fetch_users['payment']; ?>">

            <input type="submit" value="Update" name="Update" class="manage">

        </form>

        <?php
            }
          }
        ?>
    </div>
  </body>
</html>