<html>
    <head>
        <title>Admin Login</title>
        <link rel="stylesheet" href="../css/admin_login.css">
        <script src="../js/jQuery.js"></script>
        <script src="../js/admin_login.js"></script>
    </head>
    <body>
        <div class="extra">
            <div class="main-logo">Mint Mobile</div>
            <div class="container">
                <form id="admin-form" action="products.php" method="#">
                    <p id="label-login">Admin Login</p>
        
                    <label id="label-username">Username</label>
                    <input type="text" id="username">
        
                    <label id="label-password">Password</label>
                    <input type="password" id="password"><br>
        
                    <input type="submit" value="Log in" id="btn-login">
                </form>
            </div>
        </div>
    </body>
</html>