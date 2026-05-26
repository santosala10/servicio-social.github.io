<?php
require 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$studentsQuery = "SELECT a.*, p.Nombre_Proyecto, d.Nombre_Dependencia
                  FROM Alumnos a
                  LEFT JOIN Proyectos p ON a.ID_Proyecto = p.ID_Proyecto
                  LEFT JOIN Dependencias d ON p.ID_Dependencia = d.ID_Dependencia
                  ORDER BY a.Nombres ASC";
$studentsResult = $conn->query($studentsQuery);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos - Gestión Social</title>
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
                <a class="nav-item" href="admin_companies.php">Empresas</a>
                <a class="nav-item active" href="admin_students.php">Alumnos</a>
            </nav>
            <div class="sidebar-bottom">
                <a class="nav-item" href="logout.php">Cerrar Sesión</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div class="page-header">
                    <div>
                        <h1>Información de Alumnos</h1>
                        <p>Consulta los estudiantes registrados y sus asignaciones.</p>
                    </div>
                </div>
            </header>

            <div class="content">
                <div class="card">
                    <table style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background:#f8fafc; border-bottom:1px solid #e5e7eb;">
                                <th style="padding:12px; text-align:left;">Nombre</th>
                                <th style="padding:12px; text-align:left;">Número de Control</th>
                                <th style="padding:12px; text-align:left;">Correo</th>
                                <th style="padding:12px; text-align:left;">Proyecto</th>
                                <th style="padding:12px; text-align:left;">Empresa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($alumno = $studentsResult->fetch_assoc()): ?>
                                <tr style="border-bottom:1px solid #e5e7eb;">
                                    <td style="padding:14px 12px; font-weight:600;"><?php echo htmlspecialchars($alumno['Nombres'] . ' ' . $alumno['Primer_Apellido']); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($alumno['Numero_Control']); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($alumno['Correo_Institucional']); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($alumno['Nombre_Proyecto'] ?? 'Sin proyecto'); ?></td>
                                    <td style="padding:14px 12px;"><?php echo htmlspecialchars($alumno['Nombre_Dependencia'] ?? '-'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
