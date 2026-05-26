<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = sanitize($_POST['usuario']);
    $nombre = sanitize($_POST['nombre']);
    $apellido = sanitize($_POST['apellido']);
    $correo = sanitize($_POST['correo']);
    $password = sanitize($_POST['password']);
    $confirm_password = sanitize($_POST['confirm_password']);

    if (!$usuario || !$nombre || !$apellido || !$correo || !$password || !$confirm_password) {
        $error = 'Por favor completa todos los campos.';
    } elseif ($password !== $confirm_password) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $query = "SELECT Usuario FROM Usuarios WHERE Usuario = '$usuario'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $error = 'El usuario ya existe. Intenta con otro número de control.';
        } else {
            $password_hash = md5($password);
            $insertUser = "INSERT INTO Usuarios (Usuario, Contra, Cuenta, ID_Rol) VALUES ('$usuario', '$password_hash', 'estudiante', 1)";
            $insertAlumno = "INSERT INTO Alumnos (Numero_Control, Nombres, Primer_Apellido, Segundo_Apellido, Correo_Institucional, Creditos_Aprobados, Estado_Servicio, ID_Carrera, ID_Proyecto)
                              VALUES ('$usuario', '$nombre', '$apellido', '', '$correo', 0, 'Pendiente', NULL, NULL)";

            if ($conn->query($insertUser) === TRUE) {
                if ($conn->query($insertAlumno) !== TRUE) {
                    $conn->query("DELETE FROM Usuarios WHERE Usuario = '$usuario'");
                    $error = 'No se pudo crear el registro de alumno. Intenta de nuevo.';
                } else {
                    redirect('login.php?registered=1');
                }
            } else {
                $error = 'No se pudo crear el usuario. Verifica los datos e intenta de nuevo.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear usuario - Gestión Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --brand-blue: #1a3fc4;
            --brand-dark: #0f1e5a;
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
            max-width: 520px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .logo-section { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 32px; font-weight: 700; color: var(--brand-blue); margin-bottom: 8px; }
        .tagline { font-size: 13px; color: var(--text-secondary); letter-spacing: 2px; text-transform: uppercase; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px; }
        input { width: 100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 14px; transition: all 0.2s; outline: none; }
        input:focus { border-color: var(--brand-blue); box-shadow: 0 0 0 3px rgba(26, 63, 196, 0.1); }
        .error-message { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; border-left: 4px solid #dc2626; }
        .btn-login, .btn-secondary { width: 100%; padding: 13px; border-radius: 10px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.3s; margin-top: 12px; }
        .btn-login { background: linear-gradient(135deg, var(--brand-blue) 0%, #4f46e5 100%); color: white; border: none; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(26, 63, 196, 0.3); }
        .btn-secondary { background: white; color: var(--brand-dark); border: 1.5px solid var(--border); text-decoration: none; display: inline-flex; justify-content: center; align-items: center; }
        .btn-secondary:hover { transform: translateY(-2px); border-color: var(--brand-blue); color: var(--brand-blue); }
        .footer-text { text-align: center; font-size: 12px; color: var(--text-secondary); margin-top: 24px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <div class="logo">Gestión Social</div>
            <div class="tagline">Crear usuario</div>
        </div>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="usuario">Número de Control</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ej: 20040123" required>
            </div>
            <div class="form-group">
                <label for="nombre">Nombre(s)</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej: Alejandro" required>
            </div>
            <div class="form-group">
                <label for="apellido">Primer Apellido</label>
                <input type="text" id="apellido" name="apellido" placeholder="Ej: Ramírez" required>
            </div>
            <div class="form-group">
                <label for="correo">Correo Institucional</label>
                <input type="email" id="correo" name="correo" placeholder="Ej: alumno@itch.edu.mx" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Tu contraseña" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmar contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repite tu contraseña" required>
            </div>
            <button type="submit" class="btn-login">Crear usuario</button>
        </form>

        <a href="login.php" class="btn-secondary">Volver a iniciar sesión</a>

        <div class="footer-text">
            Instituto Tecnológico de Chetumal<br>
            Sistema de Gestión de Servicio Social
        </div>
    </div>
</body>
</html>
