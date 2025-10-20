<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Prestamo.php';

class PrestamoController {
    private $db;
    private $prestamo;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->prestamo = new Prestamo($this->db);
    }

    public function crear($datos) {
        if(
            !empty($datos['usuario_id']) &&
            !empty($datos['libro_id']) &&
            !empty($datos['fecha_prestamo']) &&
            !empty($datos['fecha_devolucion'])
        ) {
            $this->prestamo->usuario_id = htmlspecialchars(strip_tags($datos['usuario_id']));
            $this->prestamo->libro_id = htmlspecialchars(strip_tags($datos['libro_id']));
            $this->prestamo->fecha_prestamo = htmlspecialchars(strip_tags($datos['fecha_prestamo']));
            $this->prestamo->fecha_devolucion = htmlspecialchars(strip_tags($datos['fecha_devolucion']));
            $this->prestamo->estado = 'prestado';

            if($this->prestamo->crear()) {
                return ['mensaje' => 'Préstamo registrado con éxito'];
            }
            return ['error' => 'No se pudo registrar el préstamo'];
        }
        return ['error' => 'Datos incompletos'];
    }

    public function listar() {
        $stmt = $this->prestamo->leer();
        $prestamos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            array_push($prestamos, $row);
        }
        return $prestamos;
    }

    public function obtener($id) {
        $this->prestamo->id = $id;
        $prestamo = $this->prestamo->leerUno();
        if($prestamo) {
            return $prestamo;
        }
        return ['error' => 'Préstamo no encontrado'];
    }

    public function actualizar($id, $datos) {
        $this->prestamo->id = $id;
        if(!empty($datos['usuario_id'])) $this->prestamo->usuario_id = htmlspecialchars(strip_tags($datos['usuario_id']));
        if(!empty($datos['libro_id'])) $this->prestamo->libro_id = htmlspecialchars(strip_tags($datos['libro_id']));
        if(!empty($datos['fecha_prestamo'])) $this->prestamo->fecha_prestamo = htmlspecialchars(strip_tags($datos['fecha_prestamo']));
        if(!empty($datos['fecha_devolucion'])) $this->prestamo->fecha_devolucion = htmlspecialchars(strip_tags($datos['fecha_devolucion']));
        if(!empty($datos['estado'])) $this->prestamo->estado = htmlspecialchars(strip_tags($datos['estado']));

        if($this->prestamo->actualizar()) {
            return ['mensaje' => 'Préstamo actualizado con éxito'];
        }
        return ['error' => 'No se pudo actualizar el préstamo'];
    }

    public function devolver($id) {
        $this->prestamo->id = $id;
        if($this->prestamo->devolver()) {
            return ['mensaje' => 'Libro devuelto con éxito'];
        }
        return ['error' => 'No se pudo procesar la devolución'];
    }

    public function eliminar($id) {
        $this->prestamo->id = $id;
        if($this->prestamo->eliminar()) {
            return ['mensaje' => 'Préstamo eliminado con éxito'];
        }
        return ['error' => 'No se pudo eliminar el préstamo'];
    }
}
?>