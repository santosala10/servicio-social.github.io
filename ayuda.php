<?php
// ayuda.php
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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda - Gestión Social</title>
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
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    Proyectos
                </a>
                <a class="nav-item" href="evaluaciones.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Evaluaciones
                </a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item active" href="ayuda.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Ayuda
                </a>
                <a class="nav-item" href="logout.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Cerrar Sesión
                </a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <input class="search-bar" type="text" placeholder="Buscar en la ayuda...">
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
                        <h1>Centro de Ayuda</h1>
                        <p>Encuentra respuestas a tus preguntas sobre el sistema</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px;">
                    <div class="card" style="cursor: pointer; transition: all 0.2s;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#c97c10" stroke-width="2" style="margin-bottom: 16px;"><path d="M9 19c-5 1.5-5-2.5-7-4m14 6v-3.87a3.37 3.37 0 0 0-5.64-3v-1.6a3.37 3.37 0 0 1 6.64-1v6.37m0-6.37a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1z"/></svg>
                        <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 8px;">Preguntas Frecuentes</h3>
                        <p style="font-size: 13px; color: var(--text-secondary);">Consulta las respuestas a las preguntas más comunes sobre el servicio social.</p>
                    </div>

                    <div class="card" style="cursor: pointer; transition: all 0.2s;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#1a3fc4" stroke-width="2" style="margin-bottom: 16px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 8px;">Documentación</h3>
                        <p style="font-size: 13px; color: var(--text-secondary);">Descarga los manuales y guías del sistema en formato PDF.</p>
                    </div>

                    <div class="card" style="cursor: pointer; transition: all 0.2s;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#1a7c4f" stroke-width="2" style="margin-bottom: 16px;"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 8px;">Contacto</h3>
                        <p style="font-size: 13px; color: var(--text-secondary);">Ponte en contacto con el departamento de soporte técnico.</p>
                    </div>

                    <div class="card" style="cursor: pointer; transition: all 0.2s;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#5b3fc4" stroke-width="2" style="margin-bottom: 16px;"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 8px;">Tutoriales</h3>
                        <p style="font-size: 13px; color: var(--text-secondary);">Aprende a usar el sistema con nuestros tutoriales en video.</p>
                    </div>
                </div>

                <div class="card">
                    <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 20px;">Preguntas Frecuentes</h3>
                    
                    <div style="border-bottom: 1.5px solid var(--border); padding-bottom: 16px; margin-bottom: 16px;">
                        <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">
                            ¿Cuáles son los requisitos para iniciar el servicio social?
                        </h4>
                        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
                            Debes haber completado al menos el 70% de los créditos de tu carrera. Una vez cumplido este requisito, podrás solicitar a través del portal que se habilite tu servicio social.
                        </p>
                    </div>

                    <div style="border-bottom: 1.5px solid var(--border); padding-bottom: 16px; margin-bottom: 16px;">
                        <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">
                            ¿Cuántas horas debo completar?
                        </h4>
                        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
                            El servicio social requiere un total de 480 horas, distribuidas en un período mínimo de 6 meses. Las horas deben ser registradas en el sistema por tu empresa supervisora.
                        </p>
                    </div>

                    <div style="border-bottom: 1.5px solid var(--border); padding-bottom: 16px; margin-bottom: 16px;">
                        <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">
                            ¿Cómo cargo mis documentos?
                        </h4>
                        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
                            Ve a la sección "Documentos" y busca el expediente del año en curso. Ahí encontrarás la opción para subir tus documentos en PDF. Asegúrate de que cumplan con los requisitos especificados.
                        </p>
                    </div>

                    <div style="border-bottom: 1.5px solid var(--border); padding-bottom: 16px; margin-bottom: 16px;">
                        <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">
                            ¿Qué información debo incluir en mi plan de trabajo?
                        </h4>
                        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
                            Tu plan debe incluir: objetivo general, objetivos específicos, actividades a realizar, duración estimada, y los recursos que utilizarás. Descarga la plantilla disponible en la sección de documentos.
                        </p>
                    </div>

                    <div style="padding-bottom: 16px;">
                        <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">
                            ¿A quién contacto si tengo problemas?
                        </h4>
                        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
                            Puedes contactar a la Dirección General de Tecnologías Visuales (DGTV) en los siguientes correos: dgtv@itch.edu.mx o comunicarte directamente a la oficina ubicada en el edificio administrativo.
                        </p>
                    </div>
                </div>

                <div class="card" style="background: var(--brand-blue-light); margin-top: 28px;">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 12px; color: var(--brand-blue);">
                        ¿Necesitas ayuda adicional?
                    </h3>
                    <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 16px;">
                        Si tu pregunta no está respondida aquí, contacta directamente con el departamento de soporte.
                    </p>
                    <button class="btn-primary">Enviar Mensaje al Soporte</button>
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
