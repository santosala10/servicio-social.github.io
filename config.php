<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'SistemaGestion');

// Crear conexión
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Establecer charset UTF-8
$conn->set_charset("utf8");

// Crear columna de estatus de empresa si no existe
$estatusColumn = $conn->query("SHOW COLUMNS FROM Dependencias LIKE 'Estatus'");
if ($estatusColumn && $estatusColumn->num_rows === 0) {
    $conn->query("ALTER TABLE Dependencias ADD COLUMN Estatus VARCHAR(50) NOT NULL DEFAULT 'Aprobada'");
}

// Iniciar sesión
session_start();

// Funciones globales
function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function isStudent() {
    return getUserRole() === 'Estudiante';
}

function isCompany() {
    return getUserRole() === 'Empresa';
}

function isAdmin() {
    return getUserRole() === 'Administrador';
}

function getUserRole() {
    return $_SESSION['rol'] ?? null;
}

function getUserCuenta() {
    return $_SESSION['cuenta'] ?? null;
}

function studentHasProject() {
    global $conn;
    if (!isStudent()) {
        return false;
    }

    $usuario = $_SESSION['numero_control'] ?? null;
    if (!$usuario) {
        return false;
    }

    $result = $conn->query("SELECT ID_Proyecto FROM Alumnos WHERE Numero_Control = '$usuario'");
    if (!$result || $result->num_rows === 0) {
        return false;
    }

    $row = $result->fetch_assoc();
    return !empty($row['ID_Proyecto']);
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}
?>
