<?php
// login.php - Sistema de login completo
session_start();
include 'config.php'; // Asegúrate de que este archivo exista y sea correcto.

$error = "";

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Procesar formulario de login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Email y contraseña son obligatorios";
    } else {
        try {
            // Asegúrate de que la conexión $pdo esté disponible desde config.php
            $stmt = $pdo->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            if ($usuario && password_verify($password, $usuario['password'])) {
                // Login exitoso
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_email'] = $usuario['email'];
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Email o contraseña incorrectos";
            }
        } catch (PDOException $e) {
            // En un entorno de producción, sería mejor loguear este error que mostrarlo.
            $error = "Error de base de datos, por favor intente más tarde.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <style>
        /* Reset básico y configuración de fuentes */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #F5F5F5; /* Fondo principal: Gris muy claro */
            color: #333333; /* Texto principal: Gris oscuro */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        /* Contenedor del formulario */
        .container {
            background: #FFFFFF; /* Fondo del contenedor: Blanco */
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }
        
        /* Título principal del formulario */
        .container h2 {
            text-align: center;
            color: #33A39E; /* Color Principal: Turquesa */
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        
        /* Grupos de formulario (label + input) */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333333;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        /* Efecto al seleccionar un campo del formulario */
        .form-group input:focus {
            outline: none;
            border-color: #33A39E; /* Color Principal: Turquesa */
            box-shadow: 0 0 5px rgba(51, 163, 158, 0.5);
        }
        
        /* Botón principal de acción */
        .btn {
            width: 100%;
            padding: 0.8rem;
            background-color: #33A39E; /* Color Principal: Turquesa */
            color: #FFFFFF; /* Texto secundario: Blanco */
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn:hover {
            background-color: #2a8a85; /* Un tono más oscuro de turquesa para el hover */
            transform: translateY(-2px);
        }
        
        /* Mensajes de error */
        .mensaje {
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            border-radius: 5px;
            text-align: center;
        }
        
        .mensaje.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Enlaces para registrarse */
        .links {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .links a {
            color: #33A39E; /* Color Principal: Turquesa */
            text-decoration: none;
            font-weight: bold;
        }
        
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Iniciar Sesión</h2>
        
        <?php if ($error): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>
        
        <div class="links">
            <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
        </div>
    </div>
</body>
</html>