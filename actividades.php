<?php
require 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (isAdmin()) {
    redirect('admin_dashboard.php');
}

if (isCompany()) {
    redirect('company_dashboard.php');
}

$usuario_id = $_SESSION['numero_control'];
$alumnoQuery = "SELECT * FROM Alumnos WHERE Numero_Control = '$usuario_id'";
$alumnoResult = $conn->query($alumnoQuery);
$alumno = $alumnoResult->fetch_assoc();
$hasProject = !empty($alumno['ID_Proyecto']);

$message = '';
$error = '';

if ($hasProject && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_activity'])) {
    $fecha = $conn->real_escape_string($_POST['fecha'] ?? '');
    $hora_entrada = $conn->real_escape_string($_POST['hora_entrada'] ?? '');
    $hora_salida = $conn->real_escape_string($_POST['hora_salida'] ?? '');
    $descripcion = $conn->real_escape_string($_POST['descripcion'] ?? '');

    if (empty($fecha) || empty($hora_entrada) || empty($hora_salida) || empty($descripcion)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif ($hora_entrada >= $hora_salida) {
        $error = 'La hora de salida debe ser mayor que la hora de entrada.';
    } else {
        $insertActivity = "INSERT INTO Asistencia (Fecha, Hora_Entrada, Hora_Salida, Desc_Act, Num_Control, ID_Proyecto)
                           VALUES ('$fecha', '$hora_entrada', '$hora_salida', '$descripcion', '$usuario_id', {$alumno['ID_Proyecto']})";
        if ($conn->query($insertActivity) === TRUE) {
            $message = 'Actividad registrada correctamente. Tu progreso se actualizó automáticamente.';
        } else {
            $error = 'No se pudo guardar la actividad. Intenta de nuevo.';
        }
    }
}

$activitiesQuery = "SELECT Fecha, Hora_Entrada, Hora_Salida, Desc_Act FROM Asistencia
                    WHERE Num_Control = '$usuario_id'
                    ORDER BY Fecha DESC, Hora_Entrada DESC
                    LIMIT 10";
$activitiesResult = $conn->query($activitiesQuery);

$horasQuery = "SELECT SUM(TIMESTAMPDIFF(MINUTE, Hora_Entrada, Hora_Salida))/60 AS horas_totales
               FROM Asistencia WHERE Num_Control = '$usuario_id'";
$horasResult = $conn->query($horasQuery);
$horasData = $horasResult->fetch_assoc();
$horasTotales = intval($horasData['horas_totales'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividades - Servicio Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container-main">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="brand">Gestión Social</div>
                <div class="sub">DGTV</div>
            </div>
            <nav>
                <a class="nav-item" href="index.php">Tablero</a>
                <a class="nav-item" href="documentos.php">Documentos</a>
                <a class="nav-item" href="proyectos.php">Proyectos</a>
                <a class="nav-item active" href="actividades.php">Actividades</a>
                <a class="nav-item" href="evaluaciones.php">Evaluaciones</a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item" href="ayuda.php">Ayuda</a>
                <a class="nav-item" href="logout.php">Cerrar Sesión</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <input class="search-bar" type="text" placeholder="Buscar actividades..." disabled>
                <div class="topbar-actions">
                    <button class="icon-btn" disabled>
                        <span class="notif-dot"></span>
                    </button>
                    <button class="icon-btn" disabled></button>
                    <div class="avatar"><?php echo strtoupper(substr($alumno['Nombres'], 0, 2)); ?></div>
                </div>
            </header>

            <div class="content">
                <div class="page-header">
                    <div>
                        <h1>Actividades</h1>
                        <p>Registra tus jornadas para que el servicio social avance automáticamente.</p>
                    </div>
                    <div class="status-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Horas registradas: <?php echo $horasTotales; ?>h
                    </div>
                </div>

                <?php if (!$hasProject): ?>
                <div class="card" style="border-left: 5px solid #f97316; background:#ffedd5;">
                    <h2 style="margin-bottom: 12px;">Aún no tienes un proyecto asignado</h2>
                    <p>Solicita una empresa y espera a que el administrador te asigne a un proyecto para empezar a registrar tus actividades.</p>
                    <a href="proyectos.php" class="btn-primary">Buscar proyecto</a>
                </div>
                <?php else: ?>

                <?php if ($message): ?>
                <div class="card" style="border-left: 5px solid #22c55e; background:#ecfdf5; margin-bottom: 20px;">
                    <p style="margin: 0; color: #065f46;"><?php echo $message; ?></p>
                </div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="card" style="border-left: 5px solid #dc2626; background:#fee2e2; margin-bottom: 20px;">
                    <p style="margin: 0; color: #991b1b;"><?php echo $error; ?></p>
                </div>
                <?php endif; ?>

                <div class="cards-row">
                    <div class="card hours-card" style="width: 100%;">
                        <div class="card-title">Horas acumuladas</div>
                        <p style="font-size: 42px; font-weight: 700; margin: 16px 0 0; color: #1f2937;"><?php echo $horasTotales; ?>h</p>
                        <p style="margin: 12px 0 0; color: #475569;">Sigue registrando actividades para completar tus 480 horas.</p>
                    </div>
                </div>

                <div class="card" style="padding: 28px; margin-top: 24px;">
                    <div class="section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 21h16M4 3h16M4 12h16"/></svg>
                        Registrar nueva actividad
                    </div>
                    <form action="actividades.php" method="POST" style="margin-top: 20px; display: grid; gap: 16px;">
                        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
                            <label>
                                Fecha
                                <input type="date" name="fecha" required>
                            </label>
                            <label>
                                Hora de entrada
                                <input type="time" name="hora_entrada" required>
                            </label>
                            <label>
                                Hora de salida
                                <input type="time" name="hora_salida" required>
                            </label>
                        </div>
                        <label>
                            Descripción de la actividad
                            <textarea name="descripcion" rows="4" required style="width: 100%; padding: 14px; border: 1px solid #d1d5db; border-radius: 12px; background: white; color: #111827;"></textarea>
                        </label>
                        <button type="submit" name="save_activity" class="btn-primary">Guardar actividad</button>
                    </form>
                </div>

                <div class="card" style="padding: 28px; margin-top: 24px;">
                    <div class="section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        Últimas actividades registradas
                    </div>
                    <div style="overflow-x: auto; margin-top: 16px;">
                        <table style="width: 100%; border-collapse: collapse; min-width: 640px;">
                            <thead>
                                <tr style="text-align: left; color: #475569; font-size: 13px; text-transform: uppercase; letter-spacing: .03em;">
                                    <th style="padding: 14px 12px; border-bottom: 1px solid #e5e7eb;">Fecha</th>
                                    <th style="padding: 14px 12px; border-bottom: 1px solid #e5e7eb;">Entrada</th>
                                    <th style="padding: 14px 12px; border-bottom: 1px solid #e5e7eb;">Salida</th>
                                    <th style="padding: 14px 12px; border-bottom: 1px solid #e5e7eb;">Horas</th>
                                    <th style="padding: 14px 12px; border-bottom: 1px solid #e5e7eb;">Actividad</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($activity = $activitiesResult->fetch_assoc()): ?>
                                    <?php
                                    $horasActividad = round((strtotime($activity['Hora_Salida']) - strtotime($activity['Hora_Entrada'])) / 3600, 2);
                                    ?>
                                    <tr>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #1f2937;"><?php echo htmlspecialchars($activity['Fecha']); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #1f2937;"><?php echo htmlspecialchars($activity['Hora_Entrada']); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #1f2937;"><?php echo htmlspecialchars($activity['Hora_Salida']); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #1f2937; font-weight: 600;"><?php echo $horasActividad; ?>h</td>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #475569;"><?php echo htmlspecialchars($activity['Desc_Act']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
