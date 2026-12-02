<?php
    session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Byte me!</title>
        <link rel="stylesheet" type="text/css" href="login.css">
    </head>
    <body>       

    <?php
        include 'header.php';
    ?>


        <h1>Welcome back to Byte me!</h1>
        <form id = "login-form" action="login.php" method="post">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <input type="submit" value="Login">
        </form>

    </body>
</html>