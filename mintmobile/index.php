<?php
    error_reporting(0);
    include 'connection.php';
    $msg = $_GET['msg'];

    session_start();
    if(isset($_POST["login"])){

        $email = $_POST["email"];
        $password = $_POST["pass"];

        $sql = "SELECT * FROM user WHERE `email` LIKE '$email' AND `pass` LIKE '$password'";
        $result = mysqli_query($con, $sql);

      if ($result){

            $user_id = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user_id['id'];

        if ($email == $user_id['email']){
            header('location:product.php');
        }
        else{
            header('location:index.php?msg=incorrect email or password');
        }
      }
    
    }

?>

<html>

<head>
    <title>Mint Mobile - Login</title>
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

                    <div class="login">
                        <form id="login-form" method="POST">
                            <p class="form-title" id="label-login">Log in here</p><br>

                            <label id="label_e">Email</label>
                            <input type="text" name="email" id="Lemail">

                            <label id="label_p">Password</label>
                            <input type="password" name="pass" id="Lpassword" style = "margin-bottom: -5px;"><br>

                            <p style = "text-align: center; margin-top: 0; color: red; font-weight: 600;"><?php echo $msg; ?></p>

                            <input type="submit" value="Log in" name="login" id="btn-login" style = "margin-bottom: -5px;">
                        </form>
                        <a href="register.php"><button id="btn-to-signup">Register</button></a>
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