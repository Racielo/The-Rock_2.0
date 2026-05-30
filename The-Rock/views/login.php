<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="public/assets/css/fondo.css">
    <link rel="stylesheet" href="public/assets/css/auth.css">
    <link rel="icon" href="public/assets/img/logo.png" type="image/png">
</head>

<body>

    <div class="contenedor">
        <div class="card">

            <div class="izquierda">
                <img src="public/assets/img/logo.png" class="logo">
                <h3>Iniciar Sesión</h3>
            </div>

            <div class="derecha">
                <form action="?menu=verificar" method="POST">

                    <div class="input-group">
                        <div class="input-wrapper">
                            <img src="public/assets/img/mensajes.png" alt="icono-correo" width="20px" height="20px">
                            <input type="text" id="correo" name="correo" placeholder="Correo"
                                value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
                        </div>
                        <?php if (!empty($_SESSION['error_correo'])): ?>
                            <div class="error-text"><?= $_SESSION['error_correo'] ?></div>
                            <?php unset($_SESSION['error_correo']); ?>
                        <?php endif; ?>
                    </div>

                    <div class="input-group">
                        <div class="input-wrapper">
                            <img src="public/assets/img/bloquear.png" alt="icono-password" width="20px" height="20px">
                            <input type="password" id="password" name="password" placeholder="Contraseña">
                        </div>
                        <?php if (!empty($_SESSION['error_password'])): ?>
                            <div class="error-text"><?= $_SESSION['error_password'] ?></div>
                            <?php unset($_SESSION['error_password']); ?>
                        <?php endif; ?>
                    </div>

                    <button type="submit">Entrar</button>

                    <p>
                        ¿No tienes cuenta?
                        <a href="?menu=registro">Regístrate</a> o
                        <br>
                        <a href="?menu=recuperar">¿Olvidaste tu contraseña?</a>
                    </p>

                </form>
            </div>
        </div>
    </div>

    <script src="public/assets/js/auth.js"></script>
</body>

</html>