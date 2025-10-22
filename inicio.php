<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
        body{
            text-align: center;
            background-color: #adfba6ff;

        }


    </style>
</head>
<body>

    <?php
        session_start();
        if(isset($_SESSION['user'])) {
            echo "<br><br>Bienvenido " . $_SESSION['user'] . " tu sesión esta iniciada";
        } else {
            header("Location: error.php");
        }
    ?>
    <form method="POST">
        <input type="submit" name="cerrar" value="Cerrar Sesión">
    </form>

    <?php
        if (isset($_POST["cerrar"])) {
            session_start();
            unset($_SESSION['user']);
            header ("Location: login.php");
        }
    ?>
</body>
</html>