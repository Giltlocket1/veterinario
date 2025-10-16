<?php 
    // Inicia la sesión por si acaso
    session_start();
    
    // Rutas relativas al archivo actual
    include "./clases/Conexion.php";
    include "./clases/Crud.php";
    include "./header.php"; 

    $crud = new Crud();
    
    // Se asegura de que el ID venga por POST o GET para obtener el registro
    $id = $_POST['id'] ?? $_GET['id'] ?? null;
    
    if (!$id) {
        // Redirige o muestra un error si no hay ID
        header("Location: index.php"); 
        exit();
    }
    
    // Obtiene el documento de la base de datos
    $datos = $crud->obtenerDocumento($id);
    
    // Verificación de existencia del documento
    if (!is_object($datos)) {
        die("🔴 Error al cargar el registro o ID inválido.");
    }

    // Almacenamos el ID para usarlo en el formulario de eliminación
    $idMongo = $datos->_id;
?>

<div class="container">
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mt-4 shadow-lg p-3 mb-5 bg-white rounded">
                <div class="card-body">

                    <a href="index.php" class="btn btn-outline-primary mb-3">
                        <i class="fa-solid fa-angle-left"></i> Regresar al Listado
                    </a>
                    
                    <h2 class="card-title text-center text-danger mb-4">
                        <i class="fa-solid fa-triangle-exclamation"></i> Confirmar Eliminación
                    </h2>
                    
                    <h5 class="card-subtitle mb-3 text-muted">Registro a eliminar:</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-warning table-striped align-middle">
                            <thead class="table-danger">
                                <th>Nombre Mascota</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Edad</th>
                                <th>Dueño</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo htmlspecialchars($datos->nombreMascota ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($datos->especie ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($datos->raza ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($datos->edad ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($datos->nombreDueno ?? ''); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    
                    <div class="alert alert-danger text-center" role="alert">
                        <h4>¡ATENCIÓN! Está a punto de borrar el registro.</h4>
                        <p class="mb-0">
                            ¿Está seguro de eliminar a **<?php echo htmlspecialchars($datos->nombreMascota ?? 'esta mascota'); ?>** del sistema?
                        </p>
                        <p class="mt-1 fw-bold">
                            Esta acción es irreversible y los datos no podrán ser recuperados.
                        </p>
                    </div>
                    
                    <form action="./procesos/eliminar.php" method="POST">
                        <input type="text" name="id" value="<?php echo htmlspecialchars($idMongo); ?>" hidden>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="fa-solid fa-trash-can"></i> ¡Sí, Eliminar Permanentemente!
                            </button>
                        </div>
                    </form>
                </div>
              </div>
            </div>
        </div>
    </div>

<?php include "./scripts.php"; ?>