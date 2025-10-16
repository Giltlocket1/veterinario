<?php 
    // Inicia la sesión para mensajes de estado
    session_start();
    
    // Incluye las clases necesarias
    include "../clases/Conexion.php";
    include "../clases/Crud.php";

    // Instancia de la clase Crud
    $Crud = new Crud();

    // Obtiene el ID del documento a actualizar
    // NOTA: Asumiendo que 'id' es el campo '_id' de MongoDB
    $id = $_POST['id'];
    
    // --- NUEVOS DATOS DE LA MASCOTA Y EL DUEÑO ---
    $datos = array(
        "nombreMascota" => $_POST['nombreMascota'],
        "edad" => $_POST['edad'],
        "especie" => $_POST['especie'],
        "raza" => $_POST['raza'],
        "nombreDueno" => $_POST['nombreDueno']
    );

    // Ejecuta el método de actualización en la clase Crud
    $respuesta = $Crud->actualizar($id, $datos);

    // Verifica el resultado de la operación
    // getModifiedCount() > 0: El documento fue encontrado y modificado.
    // getMatchedCount() > 0: El documento fue encontrado, pero los datos eran idénticos (no se modificó nada).
    if ($respuesta->getModifiedCount() > 0 || $respuesta->getMatchedCount() > 0) {
        // Establece un mensaje de éxito en la sesión
        $_SESSION['mensaje_crud'] = 'update';
        // Redirige al índice
        header("location:../index.php");
    } else {
        // Si no se modificó ni se encontró, imprime la respuesta para depuración.
        print_r($respuesta);
    }
?>