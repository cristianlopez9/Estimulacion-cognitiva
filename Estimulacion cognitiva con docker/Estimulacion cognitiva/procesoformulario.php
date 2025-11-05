<?php
header('Content-Type: application/json');

$response = array('success' => false, 'message' => '');

// Incluir el archivo de conexión a la base de datos
require_once 'conexion.php'; // Asegúrate de que este archivo esté en el mismo directorio

// La variable $conn ya está disponible aquí gracias a la inclusión de 'conexion.php'

// Obtener datos del formulario
$nombre = $_POST['nombre'] ?? '';
$usuario = $_POST['usuario'] ?? '';
$clave_plain = $_POST['clave'] ?? '';
$repetir_clave_plain = $_POST['repetir_clave'] ?? '';
$tarjeta_identidad = $_POST['tarjeta_identidad'] ?? '';
$celular = $_POST['celular'] ?? '';
$acudiente = $_POST['acudiente'] ?? '';
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';

// Validar datos (puedes añadir más validaciones según necesites)
if (empty($nombre) || empty($usuario) || empty($clave_plain) || empty($repetir_clave_plain) || empty($tarjeta_identidad) || empty($celular) || empty($acudiente) || empty($fecha_nacimiento)) {
    $response['message'] = "Todos los campos son obligatorios.";
    echo json_encode($response);
    $conn->close(); // Cerrar la conexión antes de salir
    exit();
}

// Validar que las contraseñas coincidan
if ($clave_plain !== $repetir_clave_plain) {
    $response['message'] = "Las contraseñas no coinciden.";
    echo json_encode($response);
    $conn->close();
    exit();
}

// Si todo está bien, hashear la contraseña para guardarla de forma segura
$clave = password_hash($clave_plain, PASSWORD_DEFAULT);

// Preparar y ejecutar la consulta SQL para insertar datos
// NOTA: Se han ajustado las columnas para que coincidan con la tabla "usuarios" existente.
// El campo del formulario "usuario" se guardará en la columna "email".
// Otros campos del formulario que no existen en la tabla no se guardarán.
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
if ($stmt === false) {
    $response['message'] = "Error al preparar la consulta: " . $conn->error;
    echo json_encode($response);
    $conn->close();
    exit();
}

$stmt->bind_param("sss", $nombre, $usuario, $clave);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = "Registro guardado exitosamente.";

    // La lógica de redirección que estaba aquí era inalcanzable y ha sido eliminada.
    // El frontend (index.html) se encargará de mostrar el mensaje de éxito.

} else {
    $response['message'] = "Error al guardar el registro: " . $stmt->error;
}

// Cerrar el statement y la conexión a la base de datos
$stmt->close();
$conn->close();

echo json_encode($response);
?>