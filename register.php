<?php
// registro.php - Sistema de registro completo
include 'config.php'; // Asegúrate de que este archivo exista

$mensaje = "";
$error = "";

// Procesar formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } elseif ($password !== $confirmar_password) {
        $error = "Las contraseñas no coinciden";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else {
        try {
            // Asegúrate de que la conexión $pdo esté disponible desde config.php
            // Verificar si el email ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Este email ya está registrado";
            } else {
                // Insertar nuevo usuario
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
                
                if ($stmt->execute([$nombre, $email, $password_hash])) {
                    $mensaje = "¡Usuario registrado exitosamente! Ya puedes <a href='login.php' class='link-exito'>iniciar sesión</a>.";
                } else {
                    $error = "Error al registrar el usuario";
                }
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
    <title>Registro de Usuario</title>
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
            margin-bottom: 1rem; /* Espacio reducido para más campos */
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
            margin-top: 1rem; /* Espacio antes del botón */
        }
        
        .btn:hover {
            background-color: #2a8a85; /* Un tono más oscuro de turquesa para el hover */
            transform: translateY(-2px);
        }
        
        /* Mensajes de estado */
        .mensaje {
            padding: 0.75rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            text-align: center;
        }
        
        .mensaje.exito {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        /* Enlace especial dentro del mensaje de éxito */
        .mensaje.exito .link-exito {
            color: #0c5460;
            font-weight: bold;
            text-decoration: underline;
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
        <h2>📝 Crear Cuenta</h2>
        
        <?php if ($mensaje): ?>
            <div class="mensaje exito"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (empty($mensaje)): ?>
        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña (mín. 6 caracteres):</label>
                <input type="password" id="password" name="password" 
                       minlength="6" required>
            </div>
            
            <div class="form-group">
                <label for="confirmar_password">Confirmar contraseña:</label>
                <input type="password" id="confirmar_password" name="confirmar_password" 
                       minlength="6" required>
            </div>
            
            <button type="submit" class="btn">Crear Cuenta</button>
        </form>
        <?php endif; ?>
        
        <div class="links">
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</body>
</html>