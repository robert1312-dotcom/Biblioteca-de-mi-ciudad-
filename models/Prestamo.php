<?php
class Prestamo {
    private $conn;
    private $table_name = "prestamos";

    public $id;
    public $usuario_id;
    public $libro_id;
    public $fecha_prestamo;
    public $fecha_devolucion;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table_name . "
                (usuario_id, libro_id, fecha_prestamo, fecha_devolucion, estado)
                VALUES (:usuario_id, :libro_id, :fecha_prestamo, :fecha_devolucion, :estado)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":usuario_id", $this->usuario_id);
        $stmt->bindParam(":libro_id", $this->libro_id);
        $stmt->bindParam(":fecha_prestamo", $this->fecha_prestamo);
        $stmt->bindParam(":fecha_devolucion", $this->fecha_devolucion);
        $stmt->bindParam(":estado", $this->estado);

        if($stmt->execute()) {
            // Actualizar el estado del libro a 'prestado'
            $query = "UPDATE libros SET estado = 'prestado' WHERE id = :libro_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':libro_id', $this->libro_id);
            $stmt->execute();
            return true;
        }
        return false;
    }

    public function leer() {
        $query = "SELECT 
                    p.*, 
                    u.nombre AS usuario_nombre, 
                    u.apellido AS usuario_apellido, 
                    l.titulo AS libro_titulo, 
                    l.autor AS libro_autor
                  FROM " . $this->table_name . " p
                  LEFT JOIN usuarios u ON p.usuario_id = u.id
                  LEFT JOIN libros l ON p.libro_id = l.id";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function leerUno() {
        $query = "SELECT p.*, u.nombre as nombre_usuario, u.apellido as apellido_usuario, 
                         l.titulo as titulo_libro, l.autor as autor_libro
                 FROM " . $this->table_name . " p
                 LEFT JOIN usuarios u ON p.usuario_id = u.id
                 LEFT JOIN libros l ON p.libro_id = l.id
                 WHERE p.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table_name . "
                SET usuario_id = :usuario_id,
                    libro_id = :libro_id,
                    fecha_prestamo = :fecha_prestamo,
                    fecha_devolucion = :fecha_devolucion,
                    estado = :estado
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':usuario_id', $this->usuario_id);
        $stmt->bindParam(':libro_id', $this->libro_id);
        $stmt->bindParam(':fecha_prestamo', $this->fecha_prestamo);
        $stmt->bindParam(':fecha_devolucion', $this->fecha_devolucion);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function devolver() {
        $query = "UPDATE " . $this->table_name . "
                SET estado = 'devuelto'
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            // Actualizar el estado del libro a 'disponible'
            $query = "UPDATE libros SET estado = 'disponible' 
                      WHERE id = (SELECT libro_id FROM " . $this->table_name . " WHERE id = :id)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $this->id);
            $stmt->execute();
            return true;
        }
        return false;
    }

    public function eliminar() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>