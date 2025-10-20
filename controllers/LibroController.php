<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Libro.php';

class LibroController {
    private $db;
    private $libro;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->libro = new Libro($this->db);
    }

    public function crear($datos) {
        if(
            !empty($datos['titulo']) &&
            !empty($datos['autor'])
        ) {
            $this->libro->titulo = htmlspecialchars(strip_tags($datos['titulo']));
            $this->libro->autor = htmlspecialchars(strip_tags($datos['autor']));
            $this->libro->editorial = !empty($datos['editorial']) ? htmlspecialchars(strip_tags($datos['editorial'])) : null;
            $this->libro->anio_publicacion = !empty($datos['anio_publicacion']) ? htmlspecialchars(strip_tags($datos['anio_publicacion'])) : null;
            $this->libro->imagen = !empty($datos['imagen']) ? htmlspecialchars(strip_tags($datos['imagen'])) : null;
            $this->libro->estado = 'disponible';

            if($this->libro->crear()) {
                return ['mensaje' => 'Libro creado con éxito'];
            }
            return ['error' => 'No se pudo crear el libro'];
        }
        return ['error' => 'Datos incompletos'];
    }

    public function listar() {
        $stmt = $this->libro->leer();
        $libros = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            array_push($libros, $row);
        }
        return $libros;
    }

    public function obtener($id) {
        $this->libro->id = $id;
        $this->libro->leerUno();
        if($this->libro->titulo != null) {
            return [
                'id' => $this->libro->id,
                'titulo' => $this->libro->titulo,
                'autor' => $this->libro->autor,
                'editorial' => $this->libro->editorial,
                'anio_publicacion' => $this->libro->anio_publicacion,
                'imagen' => $this->libro->imagen,
                'estado' => $this->libro->estado
            ];
        }
        return ['error' => 'Libro no encontrado'];
    }

    public function actualizar($id, $datos) {
        $this->libro->id = $id;
        if(!empty($datos['titulo'])) $this->libro->titulo = htmlspecialchars(strip_tags($datos['titulo']));
        if(!empty($datos['autor'])) $this->libro->autor = htmlspecialchars(strip_tags($datos['autor']));
        if(!empty($datos['editorial'])) $this->libro->editorial = htmlspecialchars(strip_tags($datos['editorial']));
        if(!empty($datos['anio_publicacion'])) $this->libro->anio_publicacion = htmlspecialchars(strip_tags($datos['anio_publicacion']));
        if(!empty($datos['imagen'])) $this->libro->imagen = htmlspecialchars(strip_tags($datos['imagen']));
        if(!empty($datos['estado'])) $this->libro->estado = htmlspecialchars(strip_tags($datos['estado']));

        if($this->libro->actualizar()) {
            return ['mensaje' => 'Libro actualizado con éxito'];
        }
        return ['error' => 'No se pudo actualizar el libro'];
    }

    public function eliminar($id) {
        $this->libro->id = $id;
        if($this->libro->eliminar()) {
            return ['mensaje' => 'Libro eliminado con éxito'];
        }
        return ['error' => 'No se pudo eliminar el libro'];
    }
}
?>