<?php
// 1. Iniciar la sesión
// Debe ser lo primero en el script.
session_start();

// Incluir el archivo de conexión a la base de datos
require 'conexion.php';

// Verificar si el método de solicitud es POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Recibir y limpiar los datos del formulario
    $usuario = $_POST['txtusuario'] ?? '';
    $password = $_POST['txtpassword'] ?? '';

    if (empty($usuario) || empty($password)) {
        // Redirigir con un mensaje de error si los campos están vacíos
        header('Location: login.html?error=campos_vacios');
        exit();
    }

    // 3. Preparar la consulta para evitar inyecciones SQL
    $sql = "SELECT id, email, password FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        // En un entorno real, esto debería registrarse en un archivo de log.
        die('Error interno del servidor: no se pudo preparar la consulta.');
    }

    // Vincular el parámetro de usuario
    $stmt->bind_param("s", $usuario);

    // Ejecutar la consulta
    $stmt->execute();

    // Obtener el resultado
    $result = $stmt->get_result();

    // 4. Verificar si se encontró un usuario
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 5. Verificar la contraseña usando la función segura de PHP
        if (password_verify($password, $user['password'])) {
            // ¡Contraseña correcta!
            
            // 6. Regenerar el ID de sesión para prevenir ataques de fijación de sesión
            session_regenerate_id(true);

            // Guardar datos del usuario en la variable de sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['email'];
            $_SESSION['loggedin'] = true;

            // Redirigir a la página principal de la aplicación
            header("Location: estimualacion.html");
            exit();

        } else {
            // Contraseña incorrecta. Redirigir a login con error.
            header('Location: login.html?error=credenciales_invalidas');
            exit();
        }

    } else {
        // Usuario no encontrado. Redirigir a login con error.
        // Se usa el mismo mensaje de error para no revelar si el usuario existe o no.
        header('Location: login.html?error=credenciales_invalidas');
        exit();
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conn->close();

} else {
    // Si alguien intenta acceder al script directamente sin enviar datos,
    // se le redirige a la página de login.
    header('Location: login.html');
    exit();
}
?>