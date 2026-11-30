<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">

    
</head>

<body class="login-body">

    <form class="login-form" action="controladores/validar.php" method="POST">

        <img src="img/Ferrex.jpeg" class="login-logo" alt="Ferrex">

        <h2>Iniciar Sesión</h2>

        <label for="nombre_usuario">Usuario</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario"
               placeholder="Ingresa tu usuario" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave"
               placeholder="Ingresa tu contraseña" required>

        <button type="submit" class="login-boton">Comenzar</button>

    </form>

</body>
</html>