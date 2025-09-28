<!DOCTYPE html>
<html>
<head>
    <title>¡Hola desde Docker con PHP!</title>
</head>
<body>
    <h1>🚀 ¡Despliegue automático con Jenkins!</h1>
    <p>Versión del Build: <?php echo getenv('BUILD_VERSION') ?: 'Desconocida'; ?></p>
    <p>Servidor: <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
    <p>PHP Version: <?php echo phpversion(); ?></p>
    <p>Fecha: <?php echo date('Y-m-d H:i:s'); ?></p>
</body>
</html>