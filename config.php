<?php
// config.php - Configuración completa para MySQL

//echo "Iniciando conexión...<br>";

try {
    // Crear base de datos si no existe
    $pdo_temp = new PDO("mysql:host=localhost", "root", "");
    $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS sistema_login");
    $pdo_temp = null;
   // echo "✅ Base de datos creada<br>";
    
    // Conectar a la base de datos específica
    $pdo = new PDO(
        "mysql:host=localhost;dbname=sistema_login;charset=utf8", 
        "root", 
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );



    
   //echo "✅ Conexión exitosa<br>";
    
    // Crear tabla usuarios si no existe
    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");


    // config.php (Fragmento)

// ... (después de crear la tabla 'usuarios') ...

// Crear tabla para los datos del sensor si no existe
$pdo->exec("CREATE TABLE IF NOT EXISTS datos_sensor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    litros_gastados FLOAT NOT NULL,
    api_key VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
//echo "✅ Tabla datos_sensor creada<br>"; // Descomentar para debug
    
// Definir una clave de seguridad simple para el ESP32 (¡Cámbiala!)
define('API_KEY_SENSOR', 'MI_CLAVE_SECRETA_DEL_ESP32'); // ⚠️ ¡Cámbiala por algo único!

// ... (resto del try-catch) ...




    //echo "✅ Tabla usuarios creada<br>";
    
    //echo "<h2 style='color: green;'>🎉 ¡Conexión exitosa!</h2>";
   // echo "<p>La base de datos está lista para usar.</p>";
    
} catch(PDOException $e) {
    //echo "<h2 style='color: red;'>❌ Error de conexión:</h2>";
    //echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>