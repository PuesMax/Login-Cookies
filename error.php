
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
        body{
            text-align: center;
            background-color: #cfcfcfff;
        }

        h1{
            color:red;
        }
    </style>
</head>
<body>

    <?php

        echo "<h1>ERROR</h1>";
        echo "No se pudo iniciar sesion correctamente, por favor vuelva al inicio de sesión". "<br><br>";

    ?>
        <form method="POST">
            <input type="submit" value=Regresar name="regresar">
        </form>

    <?php
        if (isset($_POST["regresar"])){
            session_start();
            unset($_SESSION['user']);
            header("Location: login.php");
        }
    ?>
</body>
</html>
