<?php
session_start();
// Opcional: Control de sesión
/*
if (!isset($_SESSION['usuario_id'])) { 
    header("Location: login.php"); 
    exit(); 
}
*/
include 'config.php'; // Incluye la conexión $pdo

// ----------------------------------------------------------------------
// 1. CONFIGURACIÓN DE FECHAS Y LÍMITES
// ----------------------------------------------------------------------

// Fecha actual del servidor en formato YYYY-MM-DD
$today_date_str = date('Y-m-d');
// Timestamp del inicio del día actual (00:00:00). Esta es la base de comparación.
$today_start_ts = strtotime($today_date_str); 
// Fecha y hora actuales del servidor (para limitar la consulta de hoy)
$current_time = date('Y-m-d H:i:s');

// Obtener el mes y año actual o el seleccionado por el usuario
$current_month = $_GET['month'] ?? date('m');
$current_year = $_GET['year'] ?? date('Y');

// 2. Establecer el primer día del mes seleccionado
$first_day_of_month = mktime(0, 0, 0, $current_month, 1, $current_year);
$number_of_days = date('t', $first_day_of_month);
$day_of_week = date('w', $first_day_of_month); // w: 0 (para Domingo) a 6 (para Sábado)

// 3. Crear el array de días para el calendario
$calendar = array();
$day_counter = 1;

// Rellenar las casillas vacías al principio
for ($i = 0; $i < $day_of_week; $i++) {
    $calendar[] = '';
}

// Rellenar con los días del mes
while ($day_counter <= $number_of_days) {
    $calendar[] = $day_counter;
    $day_counter++;
}

// 4. Lógica para obtener los años disponibles (2 años antes al actual)
$current_actual_year = date('Y');
$years = range($current_actual_year - 2, $current_actual_year); 

// 5. Array de nombres de meses en español
$month_names = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
    '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
];

// 6. Obtener los datos del día seleccionado (o dejarlo vacío si no hay selección)
$selected_day = $_GET['day'] ?? null;
$consumption_data = [];

if ($selected_day) {
    // Formato 'YYYY-MM-DD' de la fecha seleccionada
    $date_to_query = "$current_year-$current_month-" . str_pad($selected_day, 2, '0', STR_PAD_LEFT); 
    
    // Si la fecha seleccionada es HOY, limitamos la consulta a la hora actual.
    if ($date_to_query == $today_date_str) { 
        $query_limit = $current_time;
        // La consulta busca datos donde 'created_at' sea la fecha seleccionada Y <= a la hora actual
        $query = "SELECT litros_gastados, created_at FROM datos_sensor 
                  WHERE DATE(created_at) = ? AND created_at <= ? 
                  ORDER BY created_at ASC";
        $params = [$date_to_query, $query_limit];

    } else {
        // La consulta solo busca datos donde 'created_at' sea la fecha seleccionada
        $query = "SELECT litros_gastados, created_at FROM datos_sensor 
                  WHERE DATE(created_at) = ? 
                  ORDER BY created_at ASC";
        $params = [$date_to_query];
    }

    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $consumption_data = $stmt->fetchAll();
    } catch (PDOException $e) {
        // Manejo de errores de BD
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Consumo - ATL</title>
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
        body { font-family: 'Segoe UI', system-ui, sans-serif; }
        .day-disabled {
            cursor: not-allowed;
            opacity: 0.5;
            pointer-events: none; /* Deshabilita clics */
        }
    </style>
</head>
<body class="bg-gris-claro min-h-screen flex flex-col items-center p-4 md:p-8 text-gris-oscuro">

    <div class="w-full max-w-5xl mb-6">
        <a href="dashboard.php" class="text-turquesa-principal font-semibold hover:underline">
            &larr; Volver al inicio
        </a>
    </div>

    <main class="w-full max-w-5xl">
        <div class="bg-turquesa-principal text-white font-bold uppercase tracking-wider py-3 px-12 rounded-full shadow-lg text-center mb-10 mx-auto max-w-xs">
            Historial
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <div class="lg:col-span-1 bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-2xl font-bold text-gris-oscuro mb-4 text-center">Consumo de Agua</h3>
                <div class="flex justify-between bg-gray-200 p-3 rounded-t-lg font-semibold">
                    <span>Fecha/Hora</span>
                    <span>Litros</span>
                </div>
                
                <div class="border-x-2 border-b-2 border-gray-200 rounded-b-lg max-h-96 overflow-y-auto">
                    <?php if ($consumption_data): ?>
                        <?php foreach ($consumption_data as $data): ?>
                            <?php 
                                $time = date('H:i:s', strtotime($data['created_at']));
                                $liters = round($data['litros_gastados'], 2);
                            ?>
                            <div class="flex justify-between p-3 border-b border-gray-100 last:border-b-0">
                                <span><?php echo $time; ?></span>
                                <span class="font-bold text-turquesa-principal"><?php echo $liters; ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-gray-500 py-10">
                            <p>
                                <?php echo $selected_day ? "No hay datos para el día $selected_day." : "Selecciona una fecha en el calendario."; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6">
                
                <form action="historial.php" method="GET" class="flex justify-between items-center mb-4">
                    <select name="month" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-lg p-2 font-semibold">
                        <?php foreach ($month_names as $num => $name): ?>
                            <option value="<?php echo $num; ?>" <?php echo $num == $current_month ? 'selected' : ''; ?>>
                                <?php echo $name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select name="year" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-lg p-2 font-semibold">
                        <?php foreach ($years as $year): ?>
                            <option value="<?php echo $year; ?>" <?php echo $year == $current_year ? 'selected' : ''; ?>>
                                <?php echo $year; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <div class="grid grid-cols-7 gap-2 text-center text-sm font-semibold text-gray-400 mb-2">
                    <span>Do</span><span>Lu</span><span>Ma</span><span>Mi</span><span>Ju</span><span>Vi</span><span>Sa</span>
                </div>

                <div class="grid grid-cols-7 gap-2 text-center">
                    <?php 
                    foreach ($calendar as $day): 
                    ?>
                        <?php if ($day == ''): ?>
                            <div class="p-2"></div>
                        <?php else: 
                            // 1. Crear el timestamp del día en el bucle
                            // Asegura que el día tenga 2 dígitos (ej. 01, 09, 12)
                            $current_day_formatted = str_pad($day, 2, '0', STR_PAD_LEFT);
                            $day_ts = strtotime("$current_year-$current_month-$current_day_formatted");
                            
                            // 2. Comprobación de futuro usando timestamps
                            // Si el timestamp del día es mayor al timestamp del inicio de HOY
                            $is_future = ($day_ts > $today_start_ts);

                            $is_selected = ($selected_day == $day);
                            $day_class = $is_selected ? 'bg-turquesa-principal text-white rounded-lg' : 'hover:bg-gray-100 rounded-lg';
                            $link_day = "historial.php?month=$current_month&year=$current_year&day=$day";
                        ?>
                            <a href="<?php echo $is_future ? '#' : $link_day; ?>" 
                               class="p-2 font-medium transition-colors 
                               <?php echo $day_class; ?> 
                               <?php echo $is_future ? 'day-disabled' : 'cursor-pointer'; // Aplica la clase de deshabilitado si es futuro ?>
                               "
                            >
                                <?php echo $day; ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            </div>
    </main>

</body>
</html>