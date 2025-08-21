<?php
    include 'connection.php';

    if(isset($_POST["Submit"])){

        $name = $_POST["name"];
        $email = $_POST["email"];
        $mobile = $_POST["mobile"];
        $address = $_POST["address"];
        $pass = $_POST["pass"];
        $cnfpass = $_POST["cnfpass"];

        $sql = "INSERT INTO user VALUES ('', '$name','$email','$mobile','$address','$pass','$cnfpass', 'none', '0')";

        $select = mysqli_query($con, $sql);
        if ($select){
            header("location:index.php");
        }
    }
?>

<html>

<head>
    <title>Mint Mobile - Register</title>
    <link rel="stylesheet" href="css/index.css">
    <script src="js/jQuery.js"></script>
    <script src="js/login.js"></script>
    <script src="js/navbar.js"></script>
</head>

<body>
    <div id="addnavbar"></div>
    <div class="container-login">
        <div class="greet">
            <p class="wlc">Welcome to the</p>
            <p class="title">mint mobile</p>
            <p class="subtitle">An online mobile shopping website.</p>
        </div>
        <div class="mobile">
            <div class="mobile-bezzel">
                <div class="speaker"></div>
                <div class="mobile-screen">

                    <div class="signup">
                        <form id="signup-form" method="POST">

                            <p class="form-title" id="label-signup">Register here</p>

                            <label id="label-n">Name</label>
                            <input id="name" type="text" name="name">

                            <label id="label-e">Email</label>
                            <input id="email" type="email" name="email">

                            <label id="Label-m">Mobile Number</label>
                            <input id="mobile" type="text" name="mobile">

                            <label id="label-a">Address</label>
                            <input id="address" type="text" name="address">

                            <label id="label-p">Password</label>
                            <input id="password" type="password" name="pass">

                            <label id="label-cp">Confirm Password</label>
                            <input id="cnfpassword" type="password" name="cnfpass" style = "margin-bottom: 15px;">

                            <input type="submit" value="Submit" name="Submit" id="btn-signup" style = "margin-bottom: -10px;">

                        </form>
                        <a href="index.php"><button id="btn-to-login">Log in</button></a>
                    </div>

                </div>
                <img class="recent" src="images/recent.png" alt="home button" srcset="">
                <img class="back" src="images/back.png" alt="home button" srcset="">
                <div class="home home-outer"></div>
                <div class="home home-inner"></div>
            </div>
        </div>
    </div>
</body>