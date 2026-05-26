<?php
require 'config.php';

if (!isLoggedIn() || !isCompany()) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    if (isAdmin()) {
        redirect('admin_dashboard.php');
    }
    redirect('login.php');
}

$usuario_id = $_SESSION['usuario_id'];
$cuenta = getUserCuenta();

$dependenciaQuery = "SELECT * FROM Dependencias WHERE Nombre_Dependencia = '$cuenta' LIMIT 1";
$dependenciaResult = $conn->query($dependenciaQuery);
$dependencia = $dependenciaResult->fetch_assoc();

$message = '';
$error = '';

if ($dependencia && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_project'])) {
    $nombreProyecto = sanitize($_POST['nombre_proyecto']);
    $objetivo = sanitize($_POST['objetivo']);
    $perfil = sanitize($_POST['perfil']);
    $cupo = intval($_POST['cupo_max']);
    $archivoPath = '';

    if (!$nombreProyecto || !$objetivo || !$perfil || $cupo <= 0) {
        $error = 'Por favor completa todos los campos del proyecto.';
    } else {
        if (!empty($_FILES['solicitud']['name'])) {
            $uploadDir = __DIR__ . '/uploads/solicitudes';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . basename($_FILES['solicitud']['name']);
            $targetFile = $uploadDir . '/' . $filename;
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            if ($fileType !== 'pdf') {
                $error = 'Solo se permiten archivos PDF para la solicitud.';
            } elseif (move_uploaded_file($_FILES['solicitud']['tmp_name'], $targetFile)) {
                $archivoPath = 'uploads/solicitudes/' . $filename;
            } else {
                $error = 'No se pudo subir el archivo.';
            }
        }

        if (!$error) {
            $actividades = $archivoPath ? "Solicitud cargada: $archivoPath" : 'Solicitud sin archivo';
            $insertProject = "INSERT INTO Proyectos (Nombre_Proyecto, Objetivo, Actividades, Perfil_Requerido, Cupo_Max, ID_Dependencia) 
                              VALUES ('$nombreProyecto', '$objetivo', '$actividades', '$perfil', $cupo, {$dependencia['ID_Dependencia']})";
            if ($conn->query($insertProject) === TRUE) {
                $message = 'Proyecto creado correctamente.';
            } else {
                $error = 'No se pudo guardar el proyecto. Intenta de nuevo.';
            }
        }
    }
}

$projectsQuery = "SELECT p.*, 
                  (SELECT COUNT(*) FROM Alumnos a WHERE a.ID_Proyecto = p.ID_Proyecto) AS inscritos
                  FROM Proyectos p
                  WHERE p.ID_Dependencia = " . ($dependencia['ID_Dependencia'] ?? 0) . "
                  ORDER BY p.ID_Proyecto DESC";
$projectsResult = $conn->query($projectsQuery);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresa - Gestión Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container-main">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="brand">Gestión Social</div>
                <div class="sub">Empresa</div>
            </div>
            <nav>
                <a class="nav-item active" href="company_dashboard.php">Panel</a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item" href="logout.php">Cerrar Sesión</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div class="page-header">
                    <div>
                        <h1>Panel de Empresa</h1>
                        <p>Envía tu solicitud y crea proyectos para aceptar estudiantes.</p>
                    </div>
                </div>
            </header>

            <div class="content">
                <?php if ($dependencia): ?>
                    <div class="card" style="margin-bottom: 20px;">
                        <h2><?php echo htmlspecialchars($dependencia['Nombre_Dependencia']); ?></h2>
                        <p style="color: var(--text-secondary);">Responsable: <?php echo htmlspecialchars($dependencia['Nombre_Responsable']); ?></p>
                        <p style="margin-top: 12px;">Estado: <strong><?php echo htmlspecialchars($dependencia['Estatus']); ?></strong></p>
                    </div>

                    <?php if ($message): ?>
                        <div class="card" style="border-left: 5px solid #10b981; background:#ecfdf5; padding:18px; margin-bottom:18px;">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="card" style="border-left: 5px solid #dc2626; background:#fef2f2; padding:18px; margin-bottom:18px;">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($dependencia['Estatus'] === 'Aprobada'): ?>
                        <div class="card" style="margin-bottom: 28px; padding: 24px;">
                            <h2>Crear nueva solicitud de proyecto</h2>
                            <form method="POST" action="company_dashboard.php" enctype="multipart/form-data" style="display:grid; gap:14px; margin-top:18px;">
                                <input type="text" name="nombre_proyecto" placeholder="Nombre del proyecto" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                                <textarea name="objetivo" rows="4" placeholder="Objetivo del proyecto" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px; resize:vertical;"></textarea>
                                <input type="text" name="perfil" placeholder="Perfil requerido" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                                <input type="number" name="cupo_max" placeholder="Cupo máximo de estudiantes" min="1" required style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                                <input type="file" name="solicitud" accept="application/pdf" style="padding:12px; border:1.5px solid #e5e7eb; border-radius:12px;" />
                                <button type="submit" name="create_project" class="btn-primary" style="width:auto;">Enviar solicitud</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="card" style="margin-bottom: 28px; padding: 24px; background:#fef9c3;">
                            <h2>Espera aprobación</h2>
                            <p>Tu empresa aún no ha sido aprobada por el administrador. Una vez aceptada, podrás crear proyectos y recibir estudiantes.</p>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <h2>Proyectos de la empresa</h2>
                        <?php if ($projectsResult && $projectsResult->num_rows > 0): ?>
                            <table style="width:100%; border-collapse: collapse; margin-top:18px;">
                                <thead>
                                    <tr style="background:#f8fafc; border-bottom:1px solid #e5e7eb;">
                                        <th style="padding:12px; text-align:left;">Proyecto</th>
                                        <th style="padding:12px; text-align:left;">Cupo</th>
                                        <th style="padding:12px; text-align:left;">Inscritos</th>
                                        <th style="padding:12px; text-align:left;">Estatus</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($project = $projectsResult->fetch_assoc()): ?>
                                        <tr style="border-bottom:1px solid #e5e7eb;">
                                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($project['Nombre_Proyecto']); ?></td>
                                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($project['Cupo_Max']); ?></td>
                                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($project['inscritos']); ?></td>
                                            <td style="padding:14px 12px;">
                                                <?php echo $project['inscritos'] >= $project['Cupo_Max'] ? 'Cerrado' : 'Abierto'; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p style="color: var(--text-secondary); margin-top: 16px;">Aún no tienes proyectos registrados.</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="card" style="padding: 24px; background:#fef2f2;">
                        <h2>Cuenta de empresa no encontrada</h2>
                        <p>No se encontró la información de tu empresa. Verifica los datos o contacta al administrador.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
