<?php
    require_once __DIR__ . "/conexion.php";

    class MDeportes extends Conexion{
        public function sacarDeportes(){
            try {
                $sql = "SELECT * FROM deportes";
                $stmt = $this->conexion->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return $e->getMessage();
            }
        }

        public function obtenerPorId($id) {
            try {
                $sql = "SELECT * FROM deportes WHERE idDeporte = :id";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return $e->getMessage();
            }
        }

        public function anadirDeporte($nombre, $precio, $imagen) {
             try {
            $sql = "INSERT INTO deportes (nombreDep, precio, imagen) VALUES (:nombre, :precio, :imagen)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':precio', (int)$precio, PDO::PARAM_INT);
            $stmt->bindValue(':imagen', $imagen, PDO::PARAM_STR);

            $stmt->execute();
            return true;
            } catch (PDOException $e) {
                return $e->getMessage();
            }
        }

         public function actualizarDeporte($id, $nombre, $precio, $imagen) {
            try {
                $sql = "UPDATE deportes SET nombreDep = :nombre, precio = :precio, imagen = :imagen WHERE idDeporte = :id";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                $stmt->bindValue(':precio', (int)$precio, PDO::PARAM_INT);
                $stmt->bindValue(':imagen', $imagen, PDO::PARAM_STR);
                $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
                $stmt->execute();
                return "No se pudo actualizar el deporte";
            } catch (PDOException $e) {
                return $e->getMessage();
            }
        }

        public function eliminarDeporte($id) {
            try {
                $sql = "DELETE FROM deportes WHERE idDeporte = :id";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return $e->getMessage();
            }
        }

    }
?>