<?php 
    // Inicia la sesión por si acaso (aunque no se use directamente aquí)
    session_start();
    
    // Rutas relativas al archivo actual
    include "./clases/Conexion.php";
    include "./clases/Crud.php";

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
    
    // Verifica si se encontró el documento o si ocurrió un error
    if (!is_object($datos)) {
        // Si la conexión o la búsqueda fallan (ej: $datos es el string de error)
        die("🔴 Error al cargar el registro o ID inválido.");
    }

    // El ID de MongoDB se utiliza para el campo oculto del formulario
    $idMongo = $datos->_id;
?>

<?php include "./header.php"; ?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-lg p-3 mb-5 bg-white rounded">
                <div class="card-body">

                    <a href="index.php" class="btn btn-outline-primary mb-3">
                        <i class="fa-solid fa-angle-left"></i> Regresar al Listado
                    </a>

                    <h2 class="card-title text-center text-primary mb-4">
                        <i class="fa-solid fa-paw"></i> Actualizar Expediente
                    </h2>
                    
                    <h5 class="card-subtitle mb-3 text-muted">Editando a: <?php echo htmlspecialchars($datos->nombreMascota ?? 'N/A'); ?></h5>

                    <form action="./procesos/actualizar.php" method="POST">
                        <input type="text" hidden value="<?php echo htmlspecialchars($idMongo); ?>" name="id">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label for="nombreMascota" class="form-label">🐶 Nombre de la Mascota</label>
                                <input type="text" class="form-control" id="nombreMascota" name="nombreMascota" 
                                    value="<?php echo htmlspecialchars($datos->nombreMascota ?? ''); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="edad" class="form-label">🎂 Edad (Años)</label>
                                <input type="number" class="form-control" id="edad" name="edad" 
                                    value="<?php echo htmlspecialchars($datos->edad ?? ''); ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="especie" class="form-label">⚕️ Especie</label>
                                <input type="text" class="form-control" id="especie" name="especie" 
                                    value="<?php echo htmlspecialchars($datos->especie ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="raza" class="form-label">🧬 Raza</label>
                                <input type="text" class="form-control" id="raza" name="raza" 
                                    value="<?php echo htmlspecialchars($datos->raza ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="nombreDueno" class="form-label">👨‍🦱 Nombre del Dueño</label>
                                <input type="text" class="form-control" id="nombreDueno" name="nombreDueno" 
                                    value="<?php echo htmlspecialchars($datos->nombreDueno ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                    </div>
            </div>
        </div>
    </div>
</div>

<?php include "./scripts.php"; ?>