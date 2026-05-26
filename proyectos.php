<?php
// proyectos.php
require 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isStudent()) {
    if (isAdmin()) {
        redirect('admin_dashboard.php');
    } else {
        redirect('company_dashboard.php');
    }
}

$usuario_id = $_SESSION['numero_control'];
$query = "SELECT * FROM Alumnos WHERE Numero_Control = '$usuario_id'";
$result = $conn->query($query);
$estudiante = $result->fetch_assoc();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_project'])) {
    $project_id = intval($_POST['project_id']);
    if (!empty($estudiante['ID_Proyecto'])) {
        $message = 'Ya tienes un proyecto asignado. No puedes aplicar a otro.';
    } else {
        $project_check = "SELECT p.ID_Proyecto, p.Cupo_Max, d.Estatus, 
                          (SELECT COUNT(*) FROM Alumnos a WHERE a.ID_Proyecto = p.ID_Proyecto) AS inscritos 
                          FROM Proyectos p
                          LEFT JOIN Dependencias d ON p.ID_Dependencia = d.ID_Dependencia
                          WHERE p.ID_Proyecto = $project_id AND d.Estatus = 'Aprobada'";
        $project_result = $conn->query($project_check);

        if ($project_result && $project_result->num_rows > 0) {
            $project = $project_result->fetch_assoc();
            if ($project['inscritos'] >= $project['Cupo_Max']) {
                $message = 'El cupo del proyecto ya está completo.';
            } else {
                $update = "UPDATE Alumnos SET ID_Proyecto = $project_id WHERE Numero_Control = '$usuario_id'";
                if ($conn->query($update) === TRUE) {
                    $message = 'Has aplicado correctamente al proyecto.';
                    $estudiante['ID_Proyecto'] = $project_id;
                } else {
                    $message = 'No se pudo completar la aplicación. Intenta de nuevo.';
                }
            }
        } else {
            $message = 'Proyecto no disponible o no aprobado.';
        }
    }
}

// Obtener proyectos disponibles para aplicación
$proyectos_query = "SELECT p.*, d.Nombre_Dependencia, d.Estatus,
                    (SELECT COUNT(*) FROM Alumnos a WHERE a.ID_Proyecto = p.ID_Proyecto) AS inscritos
                    FROM Proyectos p
                    LEFT JOIN Dependencias d ON p.ID_Dependencia = d.ID_Dependencia
                    WHERE d.Estatus = 'Aprobada'";
$proyectos_result = $conn->query($proyectos_query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyectos - Gestión Social</title>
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
                <a class="nav-item" href="index.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Tablero
                </a>
                <a class="nav-item" href="documentos.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Documentos
                </a>
                <a class="nav-item" href="actividades.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    Actividades
                </a>
                <a class="nav-item active" href="proyectos.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    Proyectos
                </a>
                <a class="nav-item" href="evaluaciones.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Evaluaciones
                </a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item" href="logout.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Cerrar Sesión
                </a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <input class="search-bar" type="text" placeholder="Buscar proyectos...">
                <div class="topbar-actions">
                    <button class="icon-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    </button>
                    <div class="avatar"><?php echo strtoupper(substr($estudiante['Nombres'], 0, 2)); ?></div>
                </div>
            </header>

            <div class="content">
                <div class="page-header">
                    <div>
                        <h1>Proyectos Disponibles</h1>
                        <p>Consulta los proyectos de servicio social disponibles</p>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="card" style="border-left: 5px solid #1a3fc4; background: #eff6ff; padding: 18px; margin-bottom: 18px;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="cards-row" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
                    <?php while ($proyecto = $proyectos_result->fetch_assoc()): ?>
                    <div class="card">
                        <div style="display: flex; align-items: start; gap: 12px; margin-bottom: 16px;">
                            <div style="width: 44px; height: 44px; background: var(--brand-blue-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--brand-blue);">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                            </div>
                            <div>
                                <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($proyecto['Nombre_Proyecto']); ?>
                                </h3>
                                <p style="font-size: 12px; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($proyecto['Nombre_Dependencia'] ?? 'Dependencia'); ?>
                                </p>
                            </div>
                        </div>
                        <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 16px; line-height: 1.6;">
                            <?php echo substr(htmlspecialchars($proyecto['Objetivo']), 0, 100) . '...'; ?>
                        </p>
                        <?php if (!empty($estudiante['ID_Proyecto'])): ?>
                            <div style="display:flex;justify-content:center;align-items:center;padding:12px;border-radius:10px;background:#f3f4f6;color:#374151;font-weight:600;">Ya tienes un proyecto asignado</div>
                        <?php elseif ($proyecto['inscritos'] >= $proyecto['Cupo_Max']): ?>
                            <div style="display:flex;justify-content:center;align-items:center;padding:12px;border-radius:10px;background:#fee2e2;color:#b91c1c;font-weight:600;">Cupo lleno</div>
                        <?php else: ?>
                            <form method="POST" action="" style="margin-top: 12px;">
                                <input type="hidden" name="project_id" value="<?php echo $proyecto['ID_Proyecto']; ?>">
                                <button type="submit" name="apply_project" class="btn-primary" style="width: 100%;">Aplicar a este proyecto</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="bottom-tabs">
                <div class="tab-item">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Formatos PDF
                </div>
                <div class="tab-item">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Contacto Tutor
                </div>
                <div class="tab-item">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Reglamento
                </div>
                <div class="tab-item">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3h18v18H3z" rx="2"/><polyline points="3 9 21 9"/><polyline points="9 21 9 9"/></svg>
                    Historial
                </div>
            </div>
        </main>
    </div>

    <script src="main.js"></script>
</body>
</html>
