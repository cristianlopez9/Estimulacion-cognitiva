<?php
// Iniciar sesión (si es necesario para otras partes de tu aplicación)
// session_start(); 

// --- CONEXIÓN A LA BASE DE DATOS USANDO VARIABLES DE ENTORNO DE DOCKER ---

// Obtener las credenciales desde las variables de entorno
// Se usan valores predeterminados para poder seguir trabajando en un entorno local sin Docker si se desea.
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'registro';

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    // Si hay un error, terminar el script y mostrar el mensaje de error
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
?>
