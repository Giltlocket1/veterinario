<?php 
    // Inicia la sesión para poder usar variables de sesión (como el mensaje de estado)
    session_start();

    // Incluye las clases necesarias para la conexión y las operaciones CRUD
    include "../clases/Conexion.php";
    include "../clases/Crud.php";

    // Instancia de la clase Crud
    $crud = new Crud();

    // Obtiene el ID del documento a eliminar enviado por POST
    // Este ID debe ser el '_id' del documento en MongoDB
    $id = $_POST['id'];

    // Ejecuta el método de eliminación en la clase Crud
    $respuesta = $crud->eliminar($id);

    // --- Verificación de la Respuesta de MongoDB ---
    
    // getDeletedCount() retorna el número de documentos eliminados (debe ser > 0 para éxito)
    if ($respuesta->getDeletedCount() > 0) {
        // Establece un mensaje de éxito en la sesión para mostrarlo en el index.php
        $_SESSION['mensaje_crud'] = 'delete';
        
        // Redirige al usuario a la página principal
        header("location:../index.php");
    } else {
        // Si no se eliminó nada, imprime la respuesta completa del driver de MongoDB
        // Esto es útil para la depuración y ver si hubo un error o si el ID no fue encontrado
        print_r($respuesta);
    }
?>