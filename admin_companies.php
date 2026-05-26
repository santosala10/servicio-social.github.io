<?php
require 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$message = '';
$error = '';

if (isset($_GET['accept_company'])) {
    $companyId = intval($_GET['accept_company']);
    if ($conn->query("UPDATE Dependencias SET Estatus = 'Aprobada' WHERE ID_Dependencia = $companyId")) {
        $message = 'Empresa aceptada correctamente.';
    } else {
        $error = 'No se pudo aceptar la empresa.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_company'])) {
    $empresa = sanitize($_POST['empresa']);
    $sector = sanitize($_POST['sector']);
    $responsable = sanitize($_POST['responsable']);
    $telefono = sanitize($_POST['telefono']);
    $correo = sanitize($_POST['correo']);
    $usuario = sanitize($_POST['usuario']);
    $password = sanitize($_POST['password']);

    if (!$empresa || !$sector || !$responsable || !$telefono || !$correo || !$usuario || !$password) {
        $error = 'Por favor completa todos los campos del formulario de empresa.';
    } elseif ($conn->query("SELECT Usuario FROM Usuarios WHERE Usuario = '$usuario'")->num_rows > 0) {
        $error = 'El nombre de usuario ya existe.';
    } elseif ($conn->query("SELECT ID_Dependencia FROM Dependencias WHERE Nombre_Dependencia = '$empresa'")->num_rows > 0) {
        $error = 'Ya existe una empresa con ese nombre.';
    } else {
        $password_hash = md5($password);
        $insertUser = "INSERT INTO Usuarios (Usuario, Contra, Cuenta, ID_Rol) VALUES ('$usuario', '$password_hash', '$empresa', 2)";
        $insertCompany = "INSERT INTO Dependencias (Nombre_Dependencia, Sector, Nombre_Responsable, Telefono, Correo, Estatus) VALUES ('$empresa', '$sector', '$responsable', '$telefono', '$correo', 'Aprobada')";

        if ($conn->query($insertUser) === TRUE && $conn->query($insertCompany) === TRUE) {
            $message = 'Empresa agregada y aprobada correctamente.';
        } else {
            $error = 'No se pudo crear la empresa. Intenta de nuevo.';
        }
    }
}

$companiesQuery = "SELECT d.*, u.Usuario AS UsuarioEmpresa
                   FROM Dependencias d
                   LEFT JOIN Usuarios u ON u.Cuenta = d.Nombre_Dependencia AND u.ID_Rol = 2
                   ORDER BY d.Estatus ASC, d.Nombre_Dependencia ASC";
$companiesResult = $conn->query($companiesQuery);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresas - Gestión Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container-main">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="brand">Gestión Social</div>
                <div class="sub">Administrador</div>
            </div>
            <nav>
                <a class="nav-item" href="admin_dashboard.php">Panel</a>
                <a class="nav-item active" href="admin_companies.php">Empresas</a>
                <a class="nav-item" href="admin_students.php">Alumnos</a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item" href="logout.php">Cerrar Sesión</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div class="page-header">
                    <div>
                        <h1>Gestión de Empresas</h1>
                        <p>Acepta empresas nuevas y edita el registro de empresas existentes.</p>
                    </div>
                </div>
            </header>

            <div class="content">
                <?php if ($message): ?>
                    <div class="card" style="border-left: 5px solid #10b981; background: #ecfdf5; padding: 18px; margin-bottom: 18px;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="card" style="border-left: 5px solid #dc2626; background: #fef2f2; padding: 18px; margin-bottom: 18px;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="card" style="margin-bottom: 28px;">
                    <h2>Empresas registradas</h2>
                    <table style="width:100%; border-collapse: collapse; margin-top: 18px;">
                        <thead>
                            <tr style="background:#f8fafc; border-bottom:1px solid #e5e7eb;">
                                <th style="padding:12px; text-align:left;">Empresa</th>
                                <th style="padding:12px; text-align:left;">Responsable</th>
                                <th style="padding:12px; text-align:left;">Usuario</th>
                                <th style="padding:12px; text-align:left;">Estado</th>
                                <th style="padding:12px; text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($company = $companiesResult->fetch_assoc()): ?>
                                <tr style="border-bottom:1px solid #e5e7eb;">
                                    <td style="padding:14px 12px; font-weight:600;"><?php echo htmlspecialchars($company['Nombre_Dependencia']); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($company['Nombre_Responsable']); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($company['UsuarioEmpresa'] ?? 'Sin usuario'); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($company['Estatus']); ?></td>
                                    <td style="padding:14px 12px; text-align:center;">
                                        <?php if ($company['Estatus'] === 'Pendiente'): ?>
                                            <a href="admin_companies.php?accept_company=<?php echo $company['ID_Dependencia']; ?>" style="color:#1a3fc4; text-decoration:none; font-weight:600;">Aceptar</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card" style="padding: 24px;">
                    <h2>Agregar empresa manualmente</h2>
                    <form method="POST" action="admin_companies.php" style="margin-top: 18px; display:grid; gap: 14px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap: 14px;">
                            <input type="text" name="empresa" placeholder="Nombre de la empresa" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                            <input type="text" name="sector" placeholder="Sector" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap: 14px;">
                            <input type="text" name="responsable" placeholder="Responsable" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                            <input type="text" name="telefono" placeholder="Teléfono" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                        </div>
                        <input type="email" name="correo" placeholder="Correo" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap: 14px;">
                            <input type="text" name="usuario" placeholder="Usuario" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                            <input type="password" name="password" placeholder="Contraseña" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                        </div>
                        <button type="submit" name="add_company" class="btn-primary" style="width:auto;">Agregar empresa</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
