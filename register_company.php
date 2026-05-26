<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = sanitize($_POST['usuario']);
    $empresa = sanitize($_POST['empresa']);
    $sector = sanitize($_POST['sector']);
    $responsable = sanitize($_POST['responsable']);
    $telefono = sanitize($_POST['telefono']);
    $correo = sanitize($_POST['correo']);
    $password = sanitize($_POST['password']);
    $confirm_password = sanitize($_POST['confirm_password']);

    if (!$usuario || !$empresa || !$sector || !$responsable || !$telefono || !$correo || !$password || !$confirm_password) {
        $error = 'Por favor completa todos los campos.';
    } elseif ($password !== $confirm_password) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $checkUser = "SELECT Usuario FROM Usuarios WHERE Usuario = '$usuario'";
        $checkCompany = "SELECT ID_Dependencia FROM Dependencias WHERE Nombre_Dependencia = '$empresa'";

        if ($conn->query($checkUser)->num_rows > 0) {
            $error = 'El nombre de usuario ya está en uso.';
        } elseif ($conn->query($checkCompany)->num_rows > 0) {
            $error = 'Ya existe una empresa con ese nombre.';
        } else {
            $password_hash = md5($password);
            $insertUser = "INSERT INTO Usuarios (Usuario, Contra, Cuenta, ID_Rol) VALUES ('$usuario', '$password_hash', '$empresa', 2)";
            $insertCompany = "INSERT INTO Dependencias (Nombre_Dependencia, Sector, Nombre_Responsable, Telefono, Correo, Estatus) 
                              VALUES ('$empresa', '$sector', '$responsable', '$telefono', '$correo', 'Pendiente')";

            if ($conn->query($insertUser) === TRUE) {
                if ($conn->query($insertCompany) === TRUE) {
                    redirect('login.php?registered=1');
                } else {
                    $conn->query("DELETE FROM Usuarios WHERE Usuario = '$usuario'");
                    $error = 'No se pudo crear la cuenta de empresa. Intenta de nuevo.';
                }
            } else {
                $error = 'No se pudo crear la cuenta. Verifica los datos e intenta de nuevo.';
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
    <title>Registrar Empresa - Gestión Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: linear-gradient(135deg, #0f1e5a 0%, #1a3fc4 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { width: 100%; max-width: 560px; background: white; border-radius: 24px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); }
        .logo { font-size: 32px; font-weight: 700; color: #1a3fc4; margin-bottom: 6px; }
        .tagline { font-size: 13px; color: #4b5563; letter-spacing: 1.8px; text-transform: uppercase; margin-bottom: 28px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #111827; margin-bottom: 8px; }
        input, select { width: 100%; padding: 12px 14px; border: 1.5px solid #e5e7eb; border-radius: 12px; font-family: inherit; font-size: 14px; outline: none; }
        input:focus, select:focus { border-color: #1a3fc4; box-shadow: 0 0 0 3px rgba(26, 63, 196, 0.12); }
        .btn-primary { width: 100%; padding: 14px; background: linear-gradient(135deg, #1a3fc4 0%, #4f46e5 100%); color: white; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 16px; }
        .btn-secondary { width: 100%; padding: 14px; background: #f8fafc; color: #0f1e5a; border: 1.5px solid #e5e7eb; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 12px; text-decoration: none; display: inline-flex; justify-content: center; }
        .error-message { background: #fee2e2; color: #991b1b; padding: 14px 16px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #dc2626; }
        .footer-text { text-align: center; font-size: 12px; color: #6b7280; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">Gestión Social</div>
        <div class="tagline">Registro de empresa</div>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="register_company.php">
            <div class="form-group">
                <label for="empresa">Nombre de la empresa</label>
                <input type="text" id="empresa" name="empresa" placeholder="Empresa S.A. de C.V." required>
            </div>
            <div class="form-group">
                <label for="sector">Sector</label>
                <input type="text" id="sector" name="sector" placeholder="Tecnología, Educación, Gobierno" required>
            </div>
            <div class="form-group">
                <label for="responsable">Nombre del responsable</label>
                <input type="text" id="responsable" name="responsable" placeholder="Juan Pérez" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" placeholder="9876543210" required>
            </div>
            <div class="form-group">
                <label for="correo">Correo de la empresa</label>
                <input type="email" id="correo" name="correo" placeholder="empresa@dominio.com" required>
            </div>
            <div class="form-group">
                <label for="usuario">Usuario para acceso</label>
                <input type="text" id="usuario" name="usuario" placeholder="Nombre de usuario" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Contraseña" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmar contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repite la contraseña" required>
            </div>
            <button type="submit" class="btn-primary">Enviar solicitud</button>
        </form>

        <a href="login.php" class="btn-secondary">Volver al inicio</a>

        <div class="footer-text">Tu cuenta estará pendiente de aprobación por el administrador.</div>
    </div>
</body>
</html>
