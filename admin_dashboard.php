<?php
require 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$totalStudents = $conn->query("SELECT COUNT(*) AS total FROM Alumnos")->fetch_assoc()['total'];
$totalCompanies = $conn->query("SELECT COUNT(*) AS total FROM Dependencias")->fetch_assoc()['total'];
$pendingCompanies = $conn->query("SELECT COUNT(*) AS total FROM Dependencias WHERE Estatus = 'Pendiente'")->fetch_assoc()['total'];
$approvedCompanies = $conn->query("SELECT COUNT(*) AS total FROM Dependencias WHERE Estatus = 'Aprobada'")->fetch_assoc()['total'];
$totalProjects = $conn->query("SELECT COUNT(*) AS total FROM Proyectos")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Gestión Social</title>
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
                <a class="nav-item active" href="admin_dashboard.php">Panel</a>
                <a class="nav-item" href="admin_companies.php">Empresas</a>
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
                        <h1>Panel de Administrador</h1>
                        <p>Revisa el estado de empresas y estudiantes.</p>
                    </div>
                </div>
            </header>

            <div class="content">
                <div class="cards-row">
                    <div class="card">
                        <h3>Alumnos registrados</h3>
                        <p style="font-size: 34px; font-weight: 700; margin-top: 12px;"><?php echo $totalStudents; ?></p>
                    </div>
                    <div class="card">
                        <h3>Empresas registradas</h3>
                        <p style="font-size: 34px; font-weight: 700; margin-top: 12px;"><?php echo $totalCompanies; ?></p>
                    </div>
                    <div class="card">
                        <h3>Empresas pendientes</h3>
                        <p style="font-size: 34px; font-weight: 700; margin-top: 12px;"><?php echo $pendingCompanies; ?></p>
                    </div>
                    <div class="card">
                        <h3>Proyectos activos</h3>
                        <p style="font-size: 34px; font-weight: 700; margin-top: 12px;"><?php echo $totalProjects; ?></p>
                    </div>
                </div>

                <div class="card" style="margin-top: 28px; padding: 28px;">
                    <h2>Acciones rápidas</h2>
                    <div style="display: grid; gap: 14px; margin-top: 18px;">
                        <a href="admin_companies.php" class="btn-primary" style="text-align:center;">Revisar empresas</a>
                        <a href="admin_students.php" class="btn-secondary" style="text-align:center;">Ver información de alumnos</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
