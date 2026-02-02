<?php
   // require_once __DIR__ . "/conexion.php";
   require_once __DIR__ . "/../models/mDeportes.php";

    class CDeportes extends Conexion{
        public $vista;
        public $mensaje;
        public $modelo;

        function __construct()
        {
            $this->vista="";
            $this->mensaje=null;
            $this->modelo = new MDeportes();
        }

        public function inscripcion(){
            $this->vista="inscripcion.php";
            $resultado = $this->modelo->sacarDeportes();
            return $resultado;
        }

        public function listarDeportes() {
            $this->vista = "listarDeportes.php";
            $resultado = $this->modelo->sacarDeportes();
            return $resultado;
        }  
        public function agregarDeportes() {
            $this->vista = "anadirDeportes.php";

            if (!empty($_POST["nombre"]) && !empty($_POST["precio"])) {
                $nombre = $_POST['nombre'];
                $precio = $_POST['precio'];

                // Crear carpetas
                $base = __DIR__ . "/../imagenes";
                if (!is_dir($base)) {
                    mkdir($base, true);
                }
                //subcarpeta dentro de imagenes
                $carpeta = $base . "/deportes";
                if (!is_dir($carpeta)) {
                    mkdir($carpeta, true);
                }

                $imagen = "";
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {

                    $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION); //función que coge la extensión original
                    $nombreArchivo = $nombre . "." . $extension; //le ponemos el nombre del deporte
                    $rutaServidor = $carpeta . "/" . $nombreArchivo; //ruta completa

                    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaServidor)) { //función que añade la imagen a la carpeta de la carpeta temporal (tmp_name) a la carpeta del servidor ($rutaServidor)
                        $imagen = "imagenes/deportes/" . $nombreArchivo;
                    } else {
                        $this->mensaje = "Error al subir la imagen";
                    }
                }

                $resultado = $this->modelo->anadirDeporte($nombre, $precio, $imagen);

                if ($resultado == true) {
                    $this->mensaje = "Deporte añadido correctamente";
                } else {
                    $this->mensaje = "Error: " . $resultado;
                }

            } else {
                $this->mensaje = "Faltan datos obligatorios";
            }
        }

        public function editarDeporte() {
            $this->vista = "listarDeportes.php";

            $idDeporte = $_GET['idDeporte'];
            $deporte = $this->modelo->obtenerPorId($idDeporte);

            if (!$deporte) {
                $this->mensaje = "Deporte no encontrado";
                return false;
            }

            // Solo actualizar si hay POST
                $nombre = $_POST['nombre'];
                $precio = $_POST['precio'];
                $imagen = $deporte['imagen']; // Mantener imagen anterior

                // Comprobar si se subió un nuevo archivo
                if (!empty($_FILES['imagen']['name'])) {
                    $carpeta = __DIR__ . "/../imagenes/deportes";
                    if (!is_dir($carpeta)) mkdir($carpeta, true);

                    // Renombrar la imagen con el nombre del deporte para evitar duplicados
                    $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                    $nombreArchivo = $nombre . "." . $extension;
                    $rutaServidor = $carpeta . "/" . $nombreArchivo;

                    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaServidor)) {
                        $imagen = "imagenes/deportes/" . $nombreArchivo;
                    }
                }

                // Actualizar deporte en la BD
                $this->modelo->actualizarDeporte($idDeporte, $nombre, $precio, $imagen);

                $this->mensaje = "Deporte actualizado correctamente";

            // Devolver todos los deportes para la vista
            $datos = $this->modelo->sacarDeportes();
            return $datos;
        }

        // Eliminar deporte
     public function eliminarDeporte() {
        $this->vista = "listarDeportes.php"; // Vista que muestra todos los deportes

        $idDeporte = $_GET['idDeporte'];

        if ($idDeporte) {
            $resultado = $this->modelo->eliminarDeporte($idDeporte);

            if ($resultado == true) {
                $this->mensaje = "Deporte eliminado correctamente";
            } else {
                $this->mensaje = "Error: " . $resultado;
            }
        } else {
            $this->mensaje = "ID de deporte no especificado";
        }

        // Cargar de nuevo todos los deportes para que la vista los muestre
        $datos = $this->modelo->sacarDeportes();

        return $datos; // devuelve la info a la vista
    }

    // Obtener un deporte por ID
    public function obtenerPorId() {
        $this->vista = "editarDeporte.php";
        $idDeporte=$_GET["idDeporte"];
        return $this->modelo->obtenerPorId($idDeporte);
    }

   /* public function gestionDeportes(){
        $resultado = $this->modelo->sacarDeportes();

        $this->vista="gestionDeportes.php";
        return $resultado;
    }*/
}

?>
