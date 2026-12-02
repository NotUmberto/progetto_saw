<?php
    session_start();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { 

        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            echo "<h3>Tutti i campi sono obbligatori</h3>";
            echo "<h3>Verrai reindirizzato alla pagina di registrazione tra 3 secondi...</h3>";
            sleep(3);
            header("Location: register_form.php");
            exit();
        }

        if (strlen($password) < 8) {
            echo "<h3>La password deve essere lunga almeno 8 caratteri</h3>";
            echo "<h3>Verrai reindirizzato alla pagina di registrazione tra 3 secondi...</h3>";
            sleep(3);
            header("Location: register_form.php");
            exit();
        }

        //controlliamo se contiene almeno un numero, un carattere speciale e una lettera maiuscola
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W]/', $password)) {
            echo "<h3>La password deve contenere almeno una lettera maiuscola, un numero e un carattere speciale</h3>";
            echo "<h3>Verrai reindirizzato alla pagina di registrazione tra 3 secondi...</h3>";
            sleep(3);
            header("Location: register_form.php");
            exit();
        }

        if ($password !== $confirm_password) {
            echo "<h3>Le password non corrispondono</h3>";
            echo "<h3>Verrai reindirizzato alla pagina di registrazione tra 3 secondi...</h3>";
            sleep(3);
            header("Location: register_form.php");
            exit();
        }

        include 'connection.php';

        if (mysqli_connect_errno()) {
            echo "<h3>Errore di connessione al database: " . mysqli_connect_error() . "</h3>";
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO utenti (username, email, hash, banned, admin) VALUES (?, ?, ?, 0, 0)");

        $hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash);

        try {
            mysqli_stmt_execute($stmt);
        } catch (Exception $e) {
            echo "<h3>Errore: " . $e->getMessage() . "</h3>";
        }

        mysqli_close($conn);

        echo "<h3>Registrazione completata con successo!</h3>";
        echo "<h3>Verrai reindirizzato alla pagina di login tra 3 secondi...</h3>";
        sleep(3);
        header("Location: login_form.php");
        exit();

        

    } else { 
        echo "<h3>Metodo di richiesta non valido</h3>";
        echo "<h3>Verrai reindirizzato alla pagina di registrazione tra 3 secondi...</h3>";
        sleep(3);
        header("Location: register_form.php");
        exit();
    }
?>