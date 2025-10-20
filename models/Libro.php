<?php
class Libro {
    private $conn;
    private $table_name = "libros";

    public $id;
    public $titulo;
    public $autor;
    public $editorial;
    public $anio_publicacion;
    public $imagen;
    public $estado;
    public $fecha_registro;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table_name . "
                (titulo, autor, editorial, anio_publicacion, imagen, estado)
                VALUES (:titulo, :autor, :editorial, :anio_publicacion, :imagen, :estado)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":autor", $this->autor);
        $stmt->bindParam(":editorial", $this->editorial);
        $stmt->bindParam(":anio_publicacion", $this->anio_publicacion);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":estado", $this->estado);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function leer() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function leerUno() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->titulo = $row['titulo'];
        $this->autor = $row['autor'];
        $this->editorial = $row['editorial'];
        $this->anio_publicacion = $row['anio_publicacion'];
        $this->imagen = $row['imagen'];
        $this->estado = $row['estado'];
    }

    public function actualizar() {
        $query = "UPDATE " . $this->table_name . "
                SET titulo = :titulo,
                    autor = :autor,
                    editorial = :editorial,
                    anio_publicacion = :anio_publicacion,
                    imagen = :imagen,
                    estado = :estado
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':autor', $this->autor);
        $stmt->bindParam(':editorial', $this->editorial);
        $stmt->bindParam(':anio_publicacion', $this->anio_publicacion);
        $stmt->bindParam(':imagen', $this->imagen);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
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