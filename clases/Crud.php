<?php 
    // La clase Crud se encarga de las 5 operaciones principales y el manejo de mensajes.
    class Crud {
        
        // --- PROPIEDAD INTERNA (COLECCIÓN) ---
        // Se define el nombre de la colección que se usará para el proyecto Veterinaria.
        private $nombreColeccion = "mascotas";

        // --- MÉTODO 1: CONSULTAR Y MOSTRAR TODOS LOS REGISTROS (READ) ---
        public function mostrarDatos() {
            try {
                $conexion = Conexion::conectar();
                // MODIFICACIÓN: Uso de la propiedad $nombreColeccion
                $coleccion = $conexion->selectCollection($this->nombreColeccion); 
                
                // Ejecuta la consulta find() que devuelve un Cursor (iterable)
                $datos = $coleccion->find();
                return $datos;
            } catch (\Throwable $th) {
                // Devuelve el mensaje de error en caso de fallo de conexión o consulta
                return $th->getMessage();
            }
        }

        // --- MÉTODO 2: OBTENER UN SOLO DOCUMENTO POR ID (READ) ---
        public function obtenerDocumento($id) {
            try {
                $conexion = Conexion::conectar();
                // MODIFICACIÓN: Uso de la propiedad $nombreColeccion
                $coleccion = $conexion->selectCollection($this->nombreColeccion);
                
                // Realiza la búsqueda por el _id, asegurándose de que el ID es un objeto BSON\ObjectId
                $datos = $coleccion->findOne(
                                        array(
                                            '_id' => new MongoDB\BSON\ObjectId($id)
                                        )
                                    );
                return $datos;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }

        // --- MÉTODO 3: INSERTAR NUEVO DOCUMENTO (CREATE) ---
        public function insertarDatos($datos) {
            try {
                $conexion = Conexion::conectar();
                // MODIFICACIÓN: Uso de la propiedad $nombreColeccion
                $coleccion = $conexion->selectCollection($this->nombreColeccion);
                
                // Ejecuta la operación de inserción (devuelve un objeto InsertOneResult)
                $respuesta = $coleccion->insertOne($datos);
                return $respuesta;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }

        // --- MÉTODO 4: ELIMINAR DOCUMENTO POR ID (DELETE) ---
        public function eliminar($id) {
            try {
                $conexion = Conexion::conectar();
                // MODIFICACIÓN: Uso de la propiedad $nombreColeccion
                $coleccion = $conexion->selectCollection($this->nombreColeccion);
                
                // Elimina el documento basándose en el _id
                $respuesta = $coleccion->deleteOne(
                                            array(
                                                "_id" => new MongoDB\BSON\ObjectId($id)
                                            )
                                        );
                return $respuesta;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }

        // --- MÉTODO 5: ACTUALIZAR DOCUMENTO POR ID (UPDATE) ---
        public function actualizar($id, $datos) {
            try {
                $conexion = Conexion::conectar();
                // MODIFICACIÓN: Uso de la propiedad $nombreColeccion
                $coleccion = $conexion->selectCollection($this->nombreColeccion);
                
                // Ejecuta la actualización: busca por _id y usa $set para modificar los campos
                $respuesta = $coleccion->updateOne(
                                            ['_id' => new MongoDB\BSON\ObjectId($id)],
                                            [
                                                '$set' => $datos    
                                            ]
                                        );
                return $respuesta;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }

        // --- MÉTODO 6: MENSAJES DE ESTADO ---
        public function mensajesCrud($mensaje) {
            $msg = '';

            if ($mensaje == 'insert') {
                // Mensaje para inserción exitosa
                $msg = 'swal("Éxito!", "Mascota agregada con éxito!", "success")';
            } else if ($mensaje == 'update') {
                // Mensaje para actualización exitosa
                $msg = 'swal("¡Cambio!", "Datos de la mascota actualizados con éxito!", "info")';
            } else if ($mensaje == 'delete') {
                // Mensaje para eliminación exitosa
                $msg = 'swal("¡Borrado!", "Mascota eliminada del sistema con éxito!", "warning")';
            }

            return $msg;
        }
    }
?>