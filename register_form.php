<?php
    session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Byte me!</title>
        <link rel="stylesheet" type="text/css" href="register.css">
    </head>
    <body>

        <?php
            include 'header.php';
        ?>

        <h1> Welcome to Byte me!</h1>
        <form id = "register-form" action="register.php" method="post">
            <input type="text" name="username" placeholder="Username">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <input type="password" name="confirm_password" placeholder="Conferma Password">
            <input type="submit" value="Registrati">
        </form>
    </body>
</html>