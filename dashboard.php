<?php
session_start();
// Opcional: Control de sesión - DESCOMENTAR si quieres forzar el login
/*
if (!isset($_SESSION['usuario_id'])) { 
    header("Location: login.php"); 
    exit(); 
}
*/

// Incluir la configuración de la base de datos y la conexión $pdo
include 'config.php'; 

// 1. Obtener el último valor de la base de datos
try {
    // Consulta para obtener el último registro de litros
    $stmt = $pdo->prepare("SELECT litros_gastados, created_at FROM datos_sensor ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $ultimo_registro = $stmt->fetch();
    
    // Asignar valores (si no hay datos, se usa 0.00 y N/A)
    $ultimo_consumo = $ultimo_registro['litros_gastados'] ?? 0.00;
    $fecha_actualizacion = $ultimo_registro['created_at'] ?? 'N/A';
    
} catch (PDOException $e) {
    // Manejo de errores de BD
    $ultimo_consumo = 0.00;
    $fecha_actualizacion = 'Error BD';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Principal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'turquesa-principal': '#33A39E',
                        'verde-agua': '#75C4C0',
                        'gris-oscuro': '#333333',
                        'gris-claro': '#F5F5F5',
                    }
                }
            }
        }
    </script>

    <style>
        /* Define la fuente principal para un look más limpio */
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        /* Pequeña transición para las tarjetas */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gris-claro min-h-screen flex flex-col text-gris-oscuro">

    <header class="bg-white shadow-md w-full p-4 md:p-6 flex items-center justify-between">
        <div class="flex items-center space-x-2 md:space-x-4">
            <img src="img/ATL.png" alt="Logo ATL" class="h-14 w-14 object-contain"> 
        </div>
        
        <a href="logout.php" class="bg-turquesa-principal text-white px-4 py-2 rounded-lg font-medium hover:bg-opacity-90 transition-colors">
            Cerrar Sesión
        </a>
    </header>

    <main class="flex-1 flex flex-col items-center justify-center p-4 md:p-8">
        <div class="w-full max-w-5xl text-center">
            
            <button class="bg-gris-oscuro text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-gray-700 transition-colors mb-12">
                Resultados de la Sesión
            </button>
            
            <div class="bg-white rounded-xl shadow-lg p-6 mb-12 border-b-4 border-turquesa-principal">
                <h3 class="text-3xl font-light text-gris-oscuro mb-2">CONSUMO ACUMULADO</h3>
                <p class="text-6xl font-bold text-turquesa-principal">
                    <?php 
                        // Muestra el valor de la base de datos
                        echo htmlspecialchars(round($ultimo_consumo, 2)); 
                    ?> 
                    <span class="text-3xl font-medium text-gray-500">LITROS</span>
                </p>
                <p class="text-sm text-gray-400 mt-2">Última actualización: <?php echo $fecha_actualizacion; ?></p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <a href="grafica.php" class="card block bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
    <div class="bg-verde-agua bg-opacity-20 p-4 rounded-full">
        <svg class="w-12 h-12 text-turquesa-principal" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
    </div>
    <h3 class="text-xl font-bold text-gris-oscuro mt-4">Gráfica</h3>
    <p class="text-gray-500 mt-2">Visualiza la cantidad de agua gastada.</p>
</a>
                

                <a href="historial.php" class="card block bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
    <div class="bg-verde-agua bg-opacity-20 p-4 rounded-full">
        <svg class="w-12 h-12 text-turquesa-principal" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
    </div>
    <h3 class="text-xl font-bold text-gris-oscuro mt-4">Historial</h3>
    <p class="text-gray-500 mt-2">Consulta tus litros gastados.</p>
</a>

                <div class="card bg-white rounded-xl shadow-lg p-6 flex flex-col items-center cursor-pointer">
                    <div class="bg-verde-agua bg-opacity-20 p-4 rounded-full">
                        <svg class="w-12 h-12 text-turquesa-principal" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gris-oscuro mt-4">Recomendaciones</h3>
                    <p class="text-gray-500 mt-2">Obtén consejos personalizados para mejorar.</p>
                </div>
                
            </div>
        </div>
    </main>

    <footer class="w-full text-center p-6 mt-auto">
        <p class="text-gray-500 text-sm">© <?php echo date("Y"); ?> Tu Marca - Todos los derechos reservados</p>
        <div class="flex justify-center space-x-6 mt-2">
            <a href="#" class="text-gris-oscuro hover:text-turquesa-principal transition-colors">Instagram</a>
            <a href="#" class="text-gris-oscuro hover:text-turquesa-principal transition-colors">Facebook</a>
            <a href="#" class="text-gris-oscuro hover:text-turquesa-principal transition-colors">Soporte</a>
        </div>
    </footer>

</body>
</html>