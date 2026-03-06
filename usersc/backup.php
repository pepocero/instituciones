<?php
require_once '../users/init.php'; // Asegúrate de cargar UserSpice
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php'; // Cargar el encabezado

if (!securePage($_SERVER['PHP_SELF'])) { die(); } // Asegura la página para usuarios autorizados

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Configuración de la base de datos desde UserSpice
    $usuario = Config::get('mysql/username'); // Usuario de la base de datos
    $contrasena = Config::get('mysql/password'); // Contraseña de la base de datos
    $servidor = Config::get('mysql/host'); // Servidor de la base de datos
    $nombreBaseDatos = Config::get('mysql/db'); // Nombre de la base de datos

    // Ruta y nombre del archivo de respaldo
    $nombreArchivo = "backup_" . date("Y-m-d_H-i-s") . ".sql";
    $rutaArchivo = $abs_us_root . $us_url_root . "users/backups/" . $nombreArchivo;

    // Asegúrate de que la carpeta de respaldos exista
    if (!file_exists($abs_us_root . $us_url_root . "users/backups/")) {
        mkdir($abs_us_root . $us_url_root . "users/backups/", 0755, true);
    }

    // Comando mysqldump
    $comando = "C:/xampp/mysql/bin/mysqldump -u $usuario -p$contrasena $nombreBaseDatos > $rutaArchivo";

    // Ejecutar el comando
    //exec($comando, $output, $return_var);
    exec($comando . " 2>&1", $output, $return_var);
echo "<pre>" . print_r($output, true) . "</pre>";
echo "Return code: " . $return_var;


    // Resultado del respaldo
    if ($return_var === 0) {
        $mensaje = "Respaldo generado exitosamente: <a href='" . $us_url_root . "users/backups/$nombreArchivo' download>$nombreArchivo</a>";
    } else {
        $mensaje = "Error al generar el respaldo. Asegúrate de que el comando mysqldump esté disponible.";
    }
}
?>
<div class="container">
    <h1>Generar Respaldo</h1>
    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-info"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <button type="submit" class="btn btn-primary">Generar Respaldo</button>
    </form>
    <a href="index.php" class="btn btn-secondary">Volver al Inicio</a>
</div>
<!-- FOOTER -->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
