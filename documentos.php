<?php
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
$canAccessDocs = !empty($estudiante['ID_Proyecto']);
$docs_result = null;
$docs_total = 0;

if ($canAccessDocs) {
    // Obtener documentos del estudiante
    $docs_query = "SELECT d.*, td.Nombre_Documento as Tipo 
                   FROM Documentos d
                   LEFT JOIN Tipo_Documentos td ON d.Tipo_Documento = td.Tipo_Documento
                   WHERE d.Numero_Control = '$usuario_id'
                   ORDER BY d.Fecha_Carga DESC";
    $docs_result = $conn->query($docs_query);
    $docs_total = $docs_result ? $docs_result->num_rows : 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentos - Gestión Social</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container-main">
        <!-- SIDEBAR -->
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
                <a class="nav-item active" href="documentos.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Documentos
                </a>
                <a class="nav-item" href="proyectos.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    Proyectos
                </a>
                <a class="nav-item" href="actividades.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    Actividades
                </a>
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

        <!-- MAIN -->
        <main class="main">
            <!-- TOPBAR -->
            <header class="topbar">
                <input class="search-bar" type="text" placeholder="Buscar documentos...">
                <div class="topbar-actions">
                    <button class="icon-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    </button>
                    <div class="avatar"><?php echo strtoupper(substr($estudiante['Nombres'], 0, 2)); ?></div>
                </div>
            </header>

            <!-- CONTENT -->
            <div class="content">
                <div class="page-header">
                    <div>
                        <h1>Gestión de Expediente</h1>
                        <p>Administra los documentos reglamentarios para el servicio social</p>
                    </div>
                </div>

                <?php if (!$canAccessDocs): ?>
                    <div class="card" style="border-left: 5px solid #f97316; background:#ffedd5; padding:24px; margin-bottom:28px;">
                        <h2 style="font-size:18px; margin-bottom:10px;">Documentos bloqueados</h2>
                        <p style="margin-bottom:16px; color:#92400e;">Tu cuenta está activa, pero no puedes subir documentos ni ver evaluaciones hasta que te asignes a una empresa o proyecto.</p>
                        <a href="proyectos.php" class="btn-primary">Buscar empresa / proyecto</a>
                    </div>
                <?php else: ?>
                    <div class="card" style="margin-bottom: 28px;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-bottom: 4px;">
                                    Expediente 2024
                                </h3>
                                <p style="font-size: 13px; color: var(--text-secondary);">
                                    Documentos totales: <strong><?php echo $docs_total; ?></strong>
                                </p>
                            </div>
                            <div style="background: var(--brand-blue); color: white; padding: 12px 16px; border-radius: 10px; text-align: center;">
                                <div style="font-size: 11px; opacity: 0.85;">PROGRESO TOTAL</div>
                                <div style="font-size: 22px; font-weight: 700;">45%</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($canAccessDocs): ?>
                <!-- Documents Table -->
                <div class="card" style="margin-bottom: 28px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="font-size: 16px; font-weight: 700;">Documentación del Proceso</h3>
                        <div style="display: flex; gap: 12px;">
                            <button class="icon-btn" title="Vista de Grid">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            </button>
                            <button class="icon-btn" title="Vista de Lista">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                            </button>
                        </div>
                    </div>

                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--bg); border-bottom: 1.5px solid var(--border);">
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">DOCUMENTO</th>
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">FECHA DE CARGA</th>
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">ESTADO</th>
                                <th style="padding: 12px; text-align: center; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($doc = $docs_result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1.5px solid var(--border);">
                                <td style="padding: 14px 12px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#c97c10" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                        <div>
                                            <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($doc['Tipo'] ?? 'Documento'); ?></div>
                                            <div style="font-size: 11px; color: var(--text-muted);"><?php echo htmlspecialchars($doc['Ruta_Archivo'] ?? 'Sin ruta'); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 14px 12px; font-size: 13px; color: var(--text-secondary);">
                                    <?php echo date('d M Y', strtotime($doc['Fecha_Carga'])); ?>
                                </td>
                                <td style="padding: 14px 12px;">
                                    <span style="display: inline-block; background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        <?php echo htmlspecialchars($doc['Estado'] ?? 'Pendiente'); ?>
                                    </span>
                                </td>
                                <td style="padding: 14px 12px; text-align: center;">
                                    <button style="background: none; border: none; color: var(--text-secondary); cursor: pointer; padding: 6px; border-radius: 6px; transition: all 0.2s;" title="Descargar">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <!-- Upload New Document -->
                <div class="card">
                    <div style="text-align: center; padding: 40px 20px;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#1a3fc4" stroke-width="1.5" style="margin: 0 auto 16px; opacity: 0.5;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px;">
                            Subir Nuevo Documento
                        </h3>
                        <?php if ($canAccessDocs): ?>
                            <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 20px;">
                                Arrastra y suelta tu archivo PDF aquí o examínalo en tu carpeta.
                            </p>
                            <button style="background: var(--brand-blue); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer;">
                                Seleccionar Archivo
                            </button>
                        <?php else: ?>
                            <p style="font-size: 13px; color: #92400e; margin-bottom: 20px;">
                                Sólo podrás subir documentos cuando tengas una empresa o proyecto asignado.
                            </p>
                            <a href="proyectos.php" class="btn-primary" style="display:inline-block;">Ver proyectos</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- BOTTOM TABS -->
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
