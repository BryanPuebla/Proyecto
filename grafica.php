<?php
session_start();
// Incluye la conexión $pdo
include 'config.php'; 

// ----------------------------------------------------------------------
// 1. OBTENER PARÁMETROS DE SELECCIÓN
// ----------------------------------------------------------------------

// Obtener el mes, año y modo (dia/semana) actual o el seleccionado
$current_month = $_GET['month'] ?? date('m');
$current_year = $_GET['year'] ?? date('Y');
// Modo por defecto: 'semana'
$mode = $_GET['mode'] ?? 'semana';

// 2. Definir Meses y Años disponibles
$years = range(2024, 2025);
$month_names = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
    '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
];

// 3. Lógica para obtener datos de la BD
$labels = [];
$valores = [];
$y_axis_title = '';
$x_axis_title = '';

try {
    // Calcular el rango de fechas para el mes/año seleccionado
    $start_date = "$current_year-$current_month-01 00:00:00";
    $end_date = date('Y-m-d H:i:s', strtotime('last day of this month', strtotime($start_date)));
    
    // Si el mes y año seleccionado es el actual, limitamos el final a la hora actual
    if ($current_year == date('Y') && $current_month == date('m')) {
        $end_date = date('Y-m-d H:i:s');
    }

    if ($mode === 'dia') {
        // Modo Diario: Sumar consumo por cada día del mes
        $x_axis_title = 'Día del Mes';
        $y_axis_title = 'Litros Totales';
        
        $sql = "SELECT 
                    DAY(created_at) as day_of_month, 
                    SUM(litros_gastados) as total_litros
                FROM datos_sensor
                WHERE created_at >= :start_date AND created_at <= :end_date
                GROUP BY day_of_month
                ORDER BY day_of_month ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':start_date' => $start_date, ':end_date' => $end_date]);
        $daily_data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        // Generar todas las etiquetas del 1 al último día del mes
        $num_days = date('t', strtotime("$current_year-$current_month-01"));
        for ($i = 1; $i <= $num_days; $i++) {
            $labels[] = strval($i);
            // Si hay datos para ese día, se usan; si no, se pone 0
            $valores[] = $daily_data[$i] ?? 0;
        }

    } elseif ($mode === 'semana') {
        // Modo Semanal: Sumar consumo por semana (semanas 1, 2, 3, 4, etc.)
        $y_axis_title = 'Litros Totales';
        
        // Calcula el primer día del mes y su número de semana para ajustar
        $first_day_of_month = strtotime("$current_year-$current_month-01");
        // El número de semana ISO del primer día. Esto nos ayuda a etiquetar correctamente.
        $start_week_number = date('W', $first_day_of_month); 
        
        $sql = "SELECT 
                    -- WEEK() con modo 3 funciona bien para empezar el Lunes
                    WEEK(created_at, 3) as week_number, 
                    SUM(litros_gastados) as total_litros
                FROM datos_sensor
                WHERE created_at >= :start_date AND created_at <= :end_date
                GROUP BY week_number
                ORDER BY week_number ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':start_date' => $start_date, ':end_date' => $end_date]);
        $weekly_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Mapear los datos de la semana a etiquetas de 'Semana 1', 'Semana 2', etc.
        $week_counter = 1;
        $temp_data = [];
        
        foreach ($weekly_data as $row) {
             // Asignamos el consumo a la semana relativa al mes
             $temp_data[$week_counter] = round($row['total_litros'], 2);
             $week_counter++;
        }

        // Generamos etiquetas para 5 semanas por seguridad
        for ($i = 1; $i <= 5; $i++) {
            $labels[] = 'Semana ' . $i;
            $valores[] = $temp_data[$i] ?? 0;
        }
    }
} catch (PDOException $e) {
    // Puedes loguear el error o mostrar un mensaje en la interfaz
    $error = "Error al obtener datos: " . $e->getMessage();
}


// Convertir los arrays PHP a JSON para usarlos en JavaScript (Chart.js)
$labels_json = json_encode($labels);
$valores_json = json_encode($valores);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráfica de Consumo - ATL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
    </style>
</head>
<body class="bg-gris-claro min-h-screen flex flex-col items-center p-4 md:p-8 text-gris-oscuro">

    <div class="w-full max-w-5xl mb-6">
        <a href="dashboard.php" class="text-turquesa-principal font-semibold hover:underline">
            &larr; Volver al inicio
        </a>
    </div>

    <main class="w-full max-w-5xl bg-white rounded-2xl shadow-lg p-6">
        <div class="bg-turquesa-principal text-white font-bold uppercase tracking-wider py-3 px-12 rounded-full shadow-lg text-center mb-10 mx-auto max-w-xs">
            Gráfica de Consumo
        </div>

        <form action="grafica.php" method="GET" class="flex flex-wrap justify-center items-center gap-4 mb-8">
            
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
            
            <select name="mode" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-lg p-2 font-semibold">
                <option value="dia" <?php echo $mode == 'dia' ? 'selected' : ''; ?>>Vista Diaria</option>
                <option value="semana" <?php echo $mode == 'semana' ? 'selected' : ''; ?>>Vista Semanal</option>
            </select>
        </form>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-lg text-center mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="h-[400px] w-full">
            <canvas id="consumoChart"></canvas>
        </div>
    </main>

    <script>
        // Los datos se pasan de PHP a JavaScript
        const chartLabels = <?php echo $labels_json; ?>;
        const chartData = <?php echo $valores_json; ?>;
        const yAxisTitle = '<?php echo $y_axis_title; ?>';
        const xAxisTitle = '<?php echo $x_axis_title; ?>';

        const ctx = document.getElementById('consumoChart').getContext('2d');
        
        const consumoChart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico: 'bar', 'line', 'pie', etc.
            data: {
                labels: chartLabels, // Etiquetas dinámicas (Día 1, Semana 2, etc.)
                datasets: [{
                    label: 'Litros consumidos',
                    data: chartData, // Datos dinámicos de la BD
                    backgroundColor: '#75C4C0', // Color Verde Agua para las barras
                    borderColor: '#33A39E',     // Color Turquesa Principal para el borde
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true // Mantenemos la leyenda ya que el label es más específico
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: yAxisTitle // Título dinámico
                        }
                    },
                    x: {
                         title: {
                            display: true,
                            text: xAxisTitle // Título dinámico
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>