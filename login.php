<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        //logica del login con query  
        $email = $_POST['email'];
        $password = $_POST['password'];

        include 'connection.php';

        if (mysqli_connect_errno()) {
            echo "<h3>Errore di connessione al database: " . mysqli_connect_error() . "</h3>";
        }
        
        $stmt = mysqli_prepare($conn, "SELECT * FROM utenti WHERE email = ?");

        mysqli_stmt_bind_param($stmt, "s", $email);
        try {
            mysqli_stmt_execute($stmt);
        } catch (Exception $e) {
            echo "<h3>Errore: " . $e->getMessage() . "</h3>";
        }

        $result = mysqli_stmt_get_result($stmt);

        if (!$result || mysqli_num_rows($result) == 0) { 
            echo "<h3>Email o password errata</h3>";
            echo "<h3>Verrai reindirizzato alla pagina di login tra 3 secondi...</h3>";
            sleep(3);
            header("Location: login_form.php");
            exit();
        }

        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['hash'])) {
            $_SESSION['login'] = true;
            $_SESSION['email'] = $email;

            mysqli_free_result($result);
            mysqli_close($conn);

            header("Location: intranet.php");
            exit();
        } else {
            echo "<h3>Email o password errata</h3>";
            echo "<h3>Verrai reindirizzato alla pagina di login tra 3 secondi...</h3>";
            sleep(3);
            header("Location: login_form.php");
            exit();
        }
        
    } else { 
        echo "<h3>Metodo di richiesta non valido</h3>";
        echo "<h3>Verrai reindirizzato alla pagina di login tra 3 secondi...</h3>";
        sleep(3);
        header("Location: login_form.php");
        exit();
    }
?>