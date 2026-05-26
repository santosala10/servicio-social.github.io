<?php
require 'config.php';

// Verificar que el usuario esté logueado
if (!isLoggedIn()) {
    redirect('login.php');
}

if (isAdmin()) {
    redirect('admin_dashboard.php');
}

if (isCompany()) {
    redirect('company_dashboard.php');
}

// Obtener datos del estudiante
$usuario_id = $_SESSION['numero_control'];
$query = "SELECT * FROM Alumnos WHERE Numero_Control = '$usuario_id'";
$result = $conn->query($query);
$estudiante = $result->fetch_assoc();
$hasProject = !empty($estudiante['ID_Proyecto']);
$projectInfo = null;
if ($hasProject) {
    $projectInfoQuery = "SELECT p.Nombre_Proyecto, d.Nombre_Dependencia FROM Proyectos p 
                         LEFT JOIN Dependencias d ON p.ID_Dependencia = d.ID_Dependencia 
                         WHERE p.ID_Proyecto = {$estudiante['ID_Proyecto']} LIMIT 1";
    $projectInfo = $conn->query($projectInfoQuery)->fetch_assoc();
}

// Obtener horas completadas
$horas_query = "SELECT SUM(TIMESTAMPDIFF(MINUTE, Hora_Entrada, Hora_Salida))/60 as horas_totales 
                FROM Asistencia WHERE Num_Control = '$usuario_id'";
$horas_result = $conn->query($horas_query);
$horas_data = $horas_result->fetch_assoc();
$horas_completadas = intval($horas_data['horas_totales'] ?? 0);
$horas_totales = 480;
$horas_restantes = $horas_totales - $horas_completadas;
$porcentaje_progreso = ($horas_completadas / $horas_totales) * 100;

// Obtener próximos pasos
$pasos_query = "SELECT * FROM Documentos WHERE Numero_Control = '$usuario_id' ORDER BY Fecha_Carga DESC LIMIT 5";
$pasos_result = $conn->query($pasos_query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Social - Dashboard</title>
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
                <a class="nav-item active" href="index.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Tablero
                </a>
                <a class="nav-item" href="documentos.php">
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
                <a class="nav-item" href="evaluaciones.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Evaluaciones
                </a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item" href="ayuda.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Ayuda
                </a>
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
                <input class="search-bar" type="text" placeholder="Buscar expedientes o documentos...">
                <div class="topbar-actions">
                    <button class="icon-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        <span class="notif-dot"></span>
                    </button>
                    <button class="icon-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </button>
                    <div class="avatar"><?php echo strtoupper(substr($estudiante['Nombres'], 0, 2)); ?></div>
                </div>
            </header>

            <!-- CONTENT -->
            <div class="content">
                <!-- PAGE HEADER -->
                <div class="page-header">
                    <div>
                        <h1>Hola, <?php echo htmlspecialchars($estudiante['Nombres']); ?></h1>
                        <p>Bienvenido a tu tablero de Servicio Social</p>
                    </div>
                    <div class="status-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Estatus: <?php echo htmlspecialchars($estudiante['Estado_Servicio']); ?>
                    </div>
                </div>

                <?php if ($hasProject): ?>
                <div class="card" style="margin-bottom: 24px; padding: 24px; border-left: 5px solid #1a3fc4; background:#eef2ff;">
                    <h2 style="margin-bottom: 10px; font-size: 18px;">Registrar actividad</h2>
                    <p style="margin-bottom: 16px; color: #334155;">Registra tus actividades diarias para que tus horas se actualicen automáticamente en tu progreso.</p>
                    <a href="actividades.php" class="btn-primary">Realizar actividad</a>
                </div>
                <?php else: ?>
                <div class="card" style="margin-bottom: 24px; padding: 24px; border-left: 5px solid #f97316; background:#ffedd5;">
                    <h2 style="margin-bottom: 10px; font-size: 18px;">Aún no tienes proyecto</h2>
                    <p style="margin-bottom: 16px; color: #92400e;">Tu avance se desbloqueará cuando te registres en una empresa y tengas un proyecto asignado.</p>
                    <a href="proyectos.php" class="btn-primary">Buscar proyecto</a>
                </div>
                <?php endif; ?>

                <!-- CARDS ROW -->
                <div class="cards-row">
                    <!-- CREDITS CARD -->
                    <div class="card credits-card">
                        <div class="credits-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <div class="req-badge">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            REQUISITO CUMPLIDO
                        </div>
                        <div class="credits-label">Créditos Actuales</div>
                        <div class="credits-value"><?php echo $estudiante['Creditos_Aprobados']; ?>% <span>de 100%</span></div>
                        <div class="progress-bar-wrap">
                            <div class="progress-bar-fill" style="width: <?php echo $estudiante['Creditos_Aprobados']; ?>%"></div>
                        </div>
                        <div class="credits-note">Has superado el 70% mínimo requerido para iniciar tu proceso de servicio social.</div>
                    </div>

                    <!-- HOURS CARD -->
                    <div class="card hours-card">
                        <div class="card-title">Progreso de Horas</div>
                        <a href="documentos.php" class="hours-link"><?php echo $horas_completadas; ?> / <?php echo $horas_totales; ?> Horas</a>
                        <div class="hours-stats">
                            <div class="stat-box">
                                <span class="stat-label">Total Horas</span>
                                <div class="stat-val"><?php echo $horas_totales; ?>h</div>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">Completadas</span>
                                <div class="stat-val"><?php echo $horas_completadas; ?>h</div>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">Restantes</span>
                                <div class="stat-val"><?php echo $horas_restantes; ?>h</div>
                            </div>
                            <div class="stat-box highlight">
                                <span class="stat-label">Progreso</span>
                                <div class="stat-val"><?php echo number_format($porcentaje_progreso, 1); ?>%</div>
                            </div>
                        </div>
                        <div class="hours-bar-row">
                            <span>Inicio (0h)</span>
                            <span style="color: var(--accent-gold); font-weight: 600;">Meta (480h)</span>
                        </div>
                        <div class="hours-bar-wrap">
                            <div class="hours-bar-fill" style="width: <?php echo $porcentaje_progreso; ?>%">
                                <span class="hours-bar-label"><?php echo number_format($porcentaje_progreso, 0); ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM GRID -->
                <div class="bottom-grid">
                    <!-- NEXT STEPS -->
                    <div>
                        <div class="section-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            Próximos Pasos
                        </div>

                        <div class="step-item urgent">
                            <div class="step-icon orange">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </div>
                            <div class="step-content">
                                <div class="step-title">Cargar Plan de Trabajo Anual</div>
                                <div class="step-desc">Es necesario detallar las actividades y objetivos de tu programa para la validación oficial.</div>
                                <div class="step-actions">
                                    <a href="documentos.php" class="btn-primary">Cargar Ahora</a>
                                    <span class="expire-tag">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        Vence en 3 días
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="step-item info">
                            <div class="step-icon blue">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            </div>
                            <div class="step-content">
                                <div class="step-title">Reporte Bimestral #2</div>
                                <div class="step-desc">Período: Mayo – Junio. Estará disponible para carga a partir del 15 de Junio.</div>
                                <div class="step-actions">
                                    <a href="documentos.php" class="link-action">Ver requisitos de reporte →</a>
                                </div>
                            </div>
                        </div>

                        <div class="step-item done">
                            <div class="step-icon green">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <div class="step-content">
                                <div class="step-title">Reporte Bimestral #1</div>
                                <div class="done-text">Validado y aprobado por la Dirección de Gestión Social el 12 de Abril.</div>
                            </div>
                        </div>
                    </div>

                    <!-- ANNOUNCEMENTS -->
                    <div>
                        <div class="section-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg>
                            Avisos Institucionales
                        </div>

                        <div class="announce-card">
                            <div class="announce-img" style="position:relative;">
                                <div class="announce-img-inner">
                                    <div class="announce-img-box">
                                        <div class="box-icon">🎓</div>
                                        ESTUDIANTE
                                    </div>
                                    <span class="announce-arrow">→</span>
                                    <div class="announce-img-box">
                                        <div class="box-icon">🏢</div>
                                        EMPRESA
                                    </div>
                                    <span class="announce-arrow">→</span>
                                    <div class="announce-img-box">
                                        <div class="box-icon">📋</div>
                                        DCTV
                                    </div>
                                </div>
                                <span class="important-tag">IMPORTANTE</span>
                            </div>
                            <div class="announce-body">
                                <div class="announce-title">Nueva Normatividad para Reportes 2024</div>
                                <div class="announce-desc">Se han actualizado los formatos de reportes bimestrales para alinearse con los nuevos...</div>
                                <button class="btn-outline">Leer más</button>
                            </div>
                        </div>

                        <div class="workshop-card">
                            <div class="workshop-title">Taller de Orientación</div>
                            <div class="workshop-desc">¿Tienes dudas sobre tu proceso? Únete a nuestra sesión virtual de Q&A.</div>
                            <div class="workshop-meta">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Viernes, 24 de Mayo • 10:00 AM
                            </div>
                            <button class="btn-white">Agendar en Calendario</button>
                        </div>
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
