<?php
// post_data.php - Script receptor de datos del ESP32

// Incluir la configuración y la conexión a la base de datos
include 'config.php'; 

// 1. Verificar el método de la petición
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Método no permitido. Usa POST.";
    exit();
}

// 2. Recoger y validar los datos
$litros = $_POST['litros'] ?? null;
$sensor_key = $_POST['key'] ?? null;

if (empty($litros) || empty($sensor_key)) {
    http_response_code(400);
    echo "Faltan datos (litros o key).";
    exit();
}

// 3. Verificar la clave de seguridad (API_KEY_SENSOR debe estar en config.php)
if ($sensor_key !== API_KEY_SENSOR) {
    http_response_code(401);
    echo "Clave de API incorrecta.";
    exit();
}

// 4. Guardar los datos en la base de datos
try {
    // La conexión $pdo debe estar disponible desde config.php
    $stmt = $pdo->prepare("INSERT INTO datos_sensor (litros_gastados, api_key) VALUES (?, ?)");
    $stmt->execute([
        (float)$litros,
        $sensor_key
    ]);

    http_response_code(200);
    echo "OK"; // Respuesta exitosa para el ESP32
    
} catch (PDOException $e) {
    http_response_code(500);
    error_log("Error de base de datos al guardar datos del sensor: " . $e->getMessage());
    echo "Error interno del servidor.";
}

?>