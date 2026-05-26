<?php
require 'config.php';

$error = '';
$success = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success = 'Registro exitoso. Ya puedes iniciar sesión.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = sanitize($_POST['usuario']);
    $password = sanitize($_POST['password']);

    // Verificar credenciales
    $query = "SELECT u.Usuario, u.ID_Rol, r.Tipo_Rol, a.Numero_Control, a.Nombres 
              FROM Usuarios u 
              LEFT JOIN Roles r ON u.ID_Rol = r.ID_Rol
              LEFT JOIN Alumnos a ON u.Usuario = a.Numero_Control
              WHERE u.Usuario = '$usuario' AND u.Contra = MD5('$password')";
    
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['usuario_id'] = $user['Usuario'];
        $_SESSION['numero_control'] = $user['Numero_Control'];
        $_SESSION['nombre'] = $user['Nombres'];
        $_SESSION['rol'] = $user['Tipo_Rol'];
        $_SESSION['cuenta'] = $user['Cuenta'] ?? null;
        
        redirect('index.php');
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestión Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand-blue: #1a3fc4;
            --brand-dark: #0f1e5a;
            --accent-gold: #c97c10;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --border: #e5e7eb;
            --bg: #f4f6fb;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-section .logo {
            font-size: 32px;
            font-weight: 700;
            color: var(--brand-blue);
            margin-bottom: 8px;
        }

        .logo-section .tagline {
            font-size: 13px;
            color: var(--text-secondary);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s;
            outline: none;
        }

        input:focus {
            border-color: var(--brand-blue);
            box-shadow: 0 0 0 3px rgba(26, 63, 196, 0.1);
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 4px solid #dc2626;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--brand-blue) 0%, #4f46e5 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(26, 63, 196, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-secondary {
            width: 100%;
            padding: 13px;
            background: white;
            color: var(--brand-dark);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 12px;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            border-color: var(--brand-blue);
            color: var(--brand-blue);
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 4px solid #10b981;
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 24px;
        }

        .demo-info {
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 16px;
            font-size: 12px;
            color: var(--text-secondary);
            margin-bottom: 20px;
        }

        .demo-info strong {
            color: var(--text-primary);
            display: block;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <div class="logo">Gestión Social</div>
            <div class="tagline">DGTV</div>
        </div>

        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="usuario">Número de Control</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ej: 20040123" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Tu contraseña" required>
            </div>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>

        <div style="display: grid; gap: 12px; margin-top: 16px;">
            <a href="register.php" class="btn-secondary">Registrar Estudiante</a>
            <a href="register_company.php" class="btn-secondary">Registrar Empresa</a>
        </div>

        <div class="footer-text">
            Instituto Tecnológico de Chetumal<br>
            Sistema de Gestión de Servicio Social
        </div>
    </div>
</body>
</html>
