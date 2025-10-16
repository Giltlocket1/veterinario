<?php 
session_start();

// Asegúrate de que las rutas sean correctas
require_once "../clases/Conexion.php";
require_once "../clases/Crud.php";

// --- 1. Validar que los datos POST esenciales existen antes de usarlos ---
// Consideramos esenciales el nombre de la mascota y el nombre del dueño
if (empty($_POST['nombreMascota']) || empty($_POST['nombreDueno']) || empty($_POST['especie'])) {
    die("🔴 Error de Formulario: Faltan datos obligatorios (Nombre de la Mascota, Nombre del Dueño o Especie).");
}

$Crud = new Crud();

// --- 2. Preparación del array de datos para la inserción ---
$datos = array(
    "nombreMascota" => $_POST['nombreMascota'],
    "edad" => $_POST['edad'],
    "especie" => $_POST['especie'],
    "raza" => $_POST['raza'],
    "nombreDueno" => $_POST['nombreDueno'],
    // Opcional: Registrar la fecha de creación del registro
    "fechaRegistro" => date("Y-m-d H:i:s") 
);

$respuesta = $Crud->insertarDatos($datos);

// --- 3. Revisión y Manejo de la Respuesta de MongoDB ---
// La respuesta esperada del driver de MongoDB es un objeto InsertOneResult
if (is_object($respuesta) && $respuesta->getInsertedId() !== null) {
    // Éxito: Se insertó el documento correctamente
    $_SESSION['mensaje_crud'] = 'insert';
    header("Location: ../index.php"); 
    exit(); // Detener la ejecución es esencial después de un header
} else {
    // Fallo: Si la inserción no devuelve el objeto esperado
    echo "<h1>🔴 Error al insertar el registro de la Mascota:</h1>";
    
    // Muestra el mensaje si la clase Crud propaga un error (ej: fallo de conexión)
    if (is_string($respuesta)) {
        echo "<p>Mensaje del sistema: " . $respuesta . "</p>";
    } else {
        // En caso de fallo inesperado, imprime la estructura de la respuesta
        echo "<p>No se pudo insertar el registro. Revisar la estructura de la respuesta:</p>";
        print_r($respuesta);
    }
    
    // Si aún persiste el error 500, ¡revisa el log de Apache!
}
?>