<?php
    session_start();
    unset($_SESSION['login']);
    unset($_SESSION['email']);
    session_destroy();
    //facciamo scadere i cookie di sessione
    if (isset($_COOKIE['PHPSESSID'])) {
        setcookie('PHPSESSID', '', time() - 3600, '/');
    }
    header("Location: login_form.php");
    exit();
?>