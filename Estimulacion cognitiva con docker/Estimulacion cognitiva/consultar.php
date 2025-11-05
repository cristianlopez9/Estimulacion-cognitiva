<?php
header('Content-Type: application/json');

$response = array('success' => false, 'message' => '');

// Incluir el archivo de conexión a la base de datos
require_once 'conexion.php'; // Asegúrate de que este archivo esté en el mismo directorio

// La variable $conn ya está disponible aquí gracias a la inclusión de 'conexion.php'

// Obtener datos del formulario
$usuario = $_POST['usuario'] ?? '';
$clave = hash('sha256', $_POST['clave']);

// Validar datos (puedes añadir más validaciones según necesites)
if (empty($usuario) || empty($clave)) {
    $response['message'] = "Todos los campos son obligatorios.";
    echo json_encode($response);
    $conn->close(); // Cerrar la conexión antes de salir
    exit();
}

// Preparar y ejecutar la consulta SQL para insertar datos
$stmt = $conn->prepare("SELECT usuario, clave FROM usuarios WHERE usuario = '$usuario' AND clave = '$clave'");
if ($stmt === false) {
    $response['message'] = "Error al preparar la consulta: " . $conn->error;
    echo json_encode($response);
    $conn->close();
    exit();
}

$stmt->bind_param("ssssssss", $nombre, $usuario, $clave, $repetir_clave, $tarjeta_identidad, $celular, $acudiente, $fecha_nacimiento);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = "Registro guardado exitosamente.";

    // Lógica de redirección basada en la matriz adjunta
    $redirect_url = '';

    // Uso de un switch para rangos de edad y luego if/else if para tipos de discapacidad
    switch ($clave) {
        case "edad 3 a 8 años": // Coincide con la opción del formulario
            if ($repetir_clave === "ninguna" || $repetir_clave === "leve" || $repetir_clave === "moderada" || $repetir_clave === "severa") {
                $redirect_url = "memoria58años.html";
            }
            break;
        case "edad 9 a 17 años":
            if ($repetir_clave === "ninguna" || $repetir_clave === "leve") {
                $redirect_url = "Ingles18atodos.html"; // Asumí que es .html
            } elseif ($repetir_clave === "moderada") {
                $redirect_url = "estimualacion.html";
            } elseif ($repetir_clave === "severa") {
                $redirect_url = "memoria58años.html";
            }
            break;
        case "edad 18 a todos":
            if ($repetir_clave === "ninguna") {
                $redirect_url = "matematicas18atodos.html";
            } elseif ($repetir_clave === "leve") {
                $redirect_url = "memoria18atodos.html";
            } elseif ($repetir_clave === "moderada" || $repetir_clave === "severa") {
                $redirect_url = "Deportes18atodos.html"; // Mantiene la extensión .htr como en la imagen
            }
            break;
        // Default o para combinaciones no especificadas, $redirect_url permanecerá vacío
    }

    if (!empty($redirect_url)) {
        $response['redirect'] = $redirect_url;
    }

} else {
    $response['message'] = "Error al guardar el registro: " . $stmt->error;
}

// Cerrar el statement y la conexión a la base de datos
$stmt->close();
$conn->close();

echo json_encode($response);
?>