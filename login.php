<?php $activePage = 'login'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CPR</title>
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/login.css" />
</head>

<body class="public">

    <?php include('includes/header_public.php'); ?>

    <div class="login-container">
        <div class="login-card">
            <h2>INICIAR SESIÓN</h2>

            <form action="procesar_login.php" method="POST">

                <label for="email">Correo:</label>
                <input type="email" id="email" name="email" placeholder="Ingrese su correo" required>

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Ingrese su contraseña" required>

                <button type="submit" class="btn-login">INGRESAR</button>

            </form>

            <a href="#" class="forgot">¿Olvidó su contraseña?</a>
        </div>
    </div>




    <?php include('includes/footer.php'); ?>


</body>

</html>