<?php
    session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Byte me!</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="login_form.css">
    </head>
    <body>       
        <div class="flex-container">
            
            <?php
                include 'header.php';
            ?>

            <h1 id="welcome">Welcome back to <span id="byte">Byte</span> <span id="me"> me!</span></h1>
            <form id = "login-form" action="login.php" method="post">
                <p class="form-label"> Email: </p>
                <input class="form-input" type="email" name="email" placeholder="Email">
                <p class="form-label"> Password: </p>
                <input class="form-input" type="password" name="password" placeholder="Password"> <br> <br>
                <input class="form-input-button" type="submit" value="Login">
            </form>
        </div>
    </body>
</html>