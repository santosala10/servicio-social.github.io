<?php
// evaluaciones.php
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
$canAccessEvaluations = !empty($estudiante['ID_Proyecto']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluaciones - Gestión Social</title>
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
                <a class="nav-item" href="proyectos.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    Proyectos
                </a>
                <a class="nav-item" href="actividades.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    Actividades
                </a>
                <a class="nav-item active" href="evaluaciones.php">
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
                <input class="search-bar" type="text" placeholder="Buscar evaluaciones...">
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
                        <h1>Panel de Evaluación</h1>
                        <p>Revisa tu desempeño en el servicio social</p>
                    </div>
                    <?php if ($canAccessEvaluations): ?>
                        <button class="btn-primary">+ Nueva Evaluación</button>
                    <?php endif; ?>
                </div>

                <?php if (!$canAccessEvaluations): ?>
                    <div class="card" style="border-left: 5px solid #f97316; background:#ffedd5; padding:24px; margin-bottom:28px;">
                        <h2 style="margin-bottom: 10px; font-size:18px;">Evaluaciones bloqueadas</h2>
                        <p style="margin-bottom: 16px; color:#92400e;">Este módulo se habilita una vez que te asignes a una empresa o proyecto.</p>
                        <a href="proyectos.php" class="btn-primary">Buscar empresa / proyecto</a>
                    </div>
                <?php else: ?>
                    <div class="card" style="margin-bottom: 28px;">
                        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px;">Evaluaciones Recibidas</h3>
                        
                        <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--bg); border-bottom: 1.5px solid var(--border);">
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted);">EVALUADOR</th>
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted);">FECHA</th>
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted);">CALIFICACIÓN</th>
                                <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted);">ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1.5px solid var(--border);">
                                <td style="padding: 14px 12px;">Empresa XYZ</td>
                                <td style="padding: 14px 12px;">15 May 2024</td>
                                <td style="padding: 14px 12px;">9.0</td>
                                <td style="padding: 14px 12px;">
                                    <span style="display: inline-block; background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        Aprobado
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px;">Desempeño General</h3>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                        <div style="text-align: center; padding: 20px; background: var(--bg); border-radius: 10px;">
                            <div style="font-size: 28px; font-weight: 700; color: var(--accent-green); margin-bottom: 8px;">
                                9.2
                            </div>
                            <div style="font-size: 13px; color: var(--text-secondary);">Calificación Promedio</div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: var(--bg); border-radius: 10px;">
                            <div style="font-size: 28px; font-weight: 700; color: var(--brand-blue); margin-bottom: 8px;">
                                3
                            </div>
                            <div style="font-size: 13px; color: var(--text-secondary);">Evaluaciones Completadas</div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: var(--bg); border-radius: 10px;">
                            <div style="font-size: 28px; font-weight: 700; color: var(--accent-gold); margin-bottom: 8px;">
                                1
                            </div>
                            <div style="font-size: 13px; color: var(--text-secondary);">Pendiente</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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
