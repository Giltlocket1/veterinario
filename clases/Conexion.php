<?php 
    // MODIFICACIÓN 1: Ajuste de la ruta del autoload
    // Usamos el path relativo al directorio actual de tu proyecto 'veterinario'.
    // Esto hace que la clase sea más portable.
      require_once $_SERVER['DOCUMENT_ROOT'] . "/veterinario/vendor/autoload.php";

    class Conexion {
        public static function conectar() {
           try {
                // --- PARÁMETROS DE CONEXIÓN ---
                $servidor = "localhost";
                $puerto = "27017"; // Puerto por defecto de MongoDB
                
                // NOTA: Usa credenciales fuertes en producción.
                $usuario = "mongoadmin"; 
                $password = "123456";
                
                // MODIFICACIÓN 2: Nombre de la base de datos para el proyecto veterinario
                $BD = "veterinaria_db"; 
                
                // La base de datos de autenticación (generalmente 'admin')
                $authSource = "admin";
                
                // --- CONSTRUCCIÓN DE LA CADENA DE CONEXIÓN (URI) ---
                $cadenaConexion = "mongodb://" . 
                                    $usuario . ":" . 
                                    $password . "@". 
                                    $servidor .":". 
                                    $puerto ."/". 
                                    $BD . "?authSource=" . $authSource; 
                                    
                // Crea una nueva instancia del cliente de MongoDB
                $cliente = new MongoDB\Client($cadenaConexion);

                // --- PRUEBA DE CONEXIÓN Y DEVOLUCIÓN ---
                
                // Opcional: Probar la conexión ejecutando un comando ligero (ping)
                $cliente->selectDatabase($BD)->command(['ping' => 1]); 

                // Devuelve el objeto de la base de datos seleccionada
                return $cliente->selectDatabase($BD);
                
           } catch (\Throwable $th) {
               // Muestra un mensaje de error claro y detiene la ejecución
               die("🔴 ERROR DE CONEXIÓN a MongoDB: " . $th->getMessage());
           }
        }
    }
?>