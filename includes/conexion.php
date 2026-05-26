<?php
/**
 * Conexión a base de datos MariaDB
 * Cumple con ETECSA: MariaDB 10.3.27 en servidor 192.168.12.48
 */

if (!defined('INICIADO')) {
    die('Acceso no autorizado');
}

class Conexion {
    private static $instancia = null;
    private $pdo;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . 
                   ";port=" . DB_PUERTO . 
                   ";dbname=" . DB_NOMBRE . 
                   ";charset=" . DB_CHARSET;
            
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET . " COLLATE " . DB_COLLATION
            ];
            
            $this->pdo = new PDO($dsn, DB_USUARIO, DB_PASSWORD, $opciones);
            
            // Verificar versión de MariaDB
            $version = $this->pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
            if (ENTORNO === 'desarrollo') {
                // Solo log en desarrollo
            }
            
        } catch (PDOException $e) {
            if (ENTORNO === 'desarrollo') {
                die("Error de conexión: " . $e->getMessage());
            } else {
                error_log("Error BD MariaDB: " . $e->getMessage());
                die("Error de conexión a la base de datos. Contacte al administrador.");
            }
        }
    }
    
    public static function obtenerInstancia() {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }
    
    public function getPDO() {
        return $this->pdo;
    }
    
    // Evitar clonación
    private function __clone() {}
}
?>