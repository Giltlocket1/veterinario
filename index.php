<?php 
    // Inicia la sesión para manejar los mensajes de estado (CRUD)
    session_start();
    
    // Inclusión de clases
    include "./clases/Conexion.php";
    include "./clases/Crud.php";
    
    // Instancia y obtención de datos
    $crud = new Crud();
    $datos = $crud->mostrarDatos(); // Obtiene el cursor (iterable) de mascotas

    // Manejo de mensajes de sesión
    $mensaje = '""'; // Valor por defecto si no hay mensaje
    if (isset($_SESSION['mensaje_crud'])) {
        $mensaje = $crud->mensajesCrud($_SESSION['mensaje_crud']);
        unset($_SESSION['mensaje_crud']); // Elimina el mensaje después de leerlo
    }
?>

<?php include "./header.php"; ?>
<div class="container">

    <div class="row">
        <div class="col-12">
            <div class="card mt-4 shadow-lg p-3 mb-5 bg-white rounded">
                <div class="card-body">
                    
                    <h2 class="card-title text-center text-primary mb-4">
                        <i class="fa-solid fa-house-chimney-medical"></i> Expedientes de la Veterinaria
                    </h2>
                    
                    <a href="./agregar.php" class="btn btn-success mb-3">
                        <i class="fa-solid fa-paw"></i> Registrar Nueva Mascota
                    </a>
                    
                    <hr>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <th>Nombre Mascota</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Edad</th>
                                <th>Nombre Dueño</th>
                                <th class="text-center">Editar</th>
                                <th class="text-center">Eliminar</th>
                            </thead>
                            <tbody>
                                <?php
                                // Itera sobre el cursor de documentos (mascotas)
                                foreach ($datos as $item) {
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item->nombreMascota ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item->especie ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item->raza ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item->edad ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item->nombreDueno ?? ''); ?></td>
                                        
                                        <td class="text-center">
                                            <form action="./actualizar.php" method="POST">
                                                <input type="text" hidden value="<?php echo htmlspecialchars($item->_id) ?>" name="id">
                                                <button class="btn btn-sm btn-warning">
                                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                                </button>
                                            </form>
                                        </td>
                                        
                                        <td class="text-center">
                                            <form action="./eliminar.php" method="POST">
                                                <input type="text" hidden value="<?php echo htmlspecialchars($item->_id) ?>" name="id">
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="fa-solid fa-trash-can"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>
<?php include "./scripts.php"; ?>

<script>
    // Ejecuta el mensaje de SweetAlert2 si existe
    let mensaje = <?php echo $mensaje; ?>;
    if (mensaje !== "") {
        eval(mensaje); // Ejecuta el script de SweetAlert2 (swal)
    }
</script>