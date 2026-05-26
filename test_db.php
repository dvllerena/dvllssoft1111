<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔌 Probando conexión a MariaDB</h1>";

define('INICIADO', true);
require_once 'config.php';
echo "<p>✅ config.php cargado</p>";

require_once 'includes/conexion.php';
echo "<p>✅ conexion.php cargado</p>";

try {
    $db = Conexion::obtenerInstancia()->getPDO();
    echo "<p style='color:green; font-size:1.2em;'>✅ ¡CONEXIÓN A MariaDB EXITOSA!</p>";
    
    // Ver tablas
    $tablas = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><strong>Tablas en proyectoalmasdb:</strong></p><ul>";
    foreach ($tablas as $tabla) {
        echo "<li>📁 " . $tabla . "</li>";
    }
    echo "</ul>";
    
    // Ver usuarios
    $usuarios = $db->query("SELECT email, nombre, tipo FROM usuarios")->fetchAll();
    echo "<p><strong>Usuarios registrados:</strong></p><ul>";
    foreach ($usuarios as $user) {
        echo "<li>👤 " . $user['nombre'] . " - " . $user['email'] . " (" . $user['tipo'] . ")</li>";
    }
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>