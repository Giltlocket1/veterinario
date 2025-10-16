<?php include "./header.php"; ?>

<div class="container">
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mt-4 shadow-lg p-3 mb-5 bg-white rounded">
                <div class="card-body">

                    <a href="index.php" class="btn btn-outline-primary mb-3">
                        <i class="fa-solid fa-angle-left"></i> Regresar al Listado
                    </a>
                    
                    <h2 class="card-title text-center text-success mb-4">
                        <i class="fa-solid fa-file-circle-plus"></i> Registrar Nueva Mascota
                    </h2>
                    
                    <form action="./procesos/insertar.php" method="post">
                        
                        <div class="row mb-3">
                            <h5 class="text-secondary border-bottom pb-2">Información de la Mascota</h5>
                            
                            <div class="col-md-6">
                                <label for="nombreMascota" class="form-label">🐶 Nombre de la Mascota</label>
                                <input type="text" class="form-control" id="nombreMascota" name="nombreMascota" required>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="especie" class="form-label">⚕️ Especie</label>
                                <input type="text" class="form-control" id="especie" name="especie" required>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="edad" class="form-label">🎂 Edad (Años)</label>
                                <input type="number" class="form-control" id="edad" name="edad">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="raza" class="form-label">🧬 Raza</label>
                                <input type="text" class="form-control" id="raza" name="raza">
                            </div>
                        </div>
                        
                        <div class="row">
                            <h5 class="text-secondary border-bottom pb-2">Información del Dueño</h5>
                            
                            <div class="col-12">
                                <label for="nombreDueno" class="form-label">👨‍🦱 Nombre Completo del Dueño</label>
                                <input type="text" class="form-control" id="nombreDueno" name="nombreDueno" required>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fa-solid fa-floppy-disk"></i> Registrar Mascota
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "./scripts.php"; ?>