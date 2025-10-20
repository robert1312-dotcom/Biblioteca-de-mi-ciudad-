<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $db;
    private $usuario;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->usuario = new Usuario($this->db);
    }

    public function crear($datos) {
        if(
            !empty($datos['nombre']) &&
            !empty($datos['apellido']) &&
            !empty($datos['email'])
        ) {
            $this->usuario->nombre = htmlspecialchars(strip_tags($datos['nombre']));
            $this->usuario->apellido = htmlspecialchars(strip_tags($datos['apellido']));
            $this->usuario->email = htmlspecialchars(strip_tags($datos['email']));
            $this->usuario->telefono = !empty($datos['telefono']) ? htmlspecialchars(strip_tags($datos['telefono'])) : null;
            $this->usuario->direccion = !empty($datos['direccion']) ? htmlspecialchars(strip_tags($datos['direccion'])) : null;

            if($this->usuario->crear()) {
                return ['mensaje' => 'Usuario creado con éxito'];
            }
            return ['error' => 'No se pudo crear el usuario'];
        }
        return ['error' => 'Datos incompletos'];
    }

    public function listar() {
        $stmt = $this->usuario->leer();
        $usuarios = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            array_push($usuarios, $row);
        }
        return $usuarios;
    }

    public function obtener($id) {
        $this->usuario->id = $id;
        $this->usuario->leerUno();
        if($this->usuario->nombre != null) {
            return [
                'id' => $this->usuario->id,
                'nombre' => $this->usuario->nombre,
                'apellido' => $this->usuario->apellido,
                'email' => $this->usuario->email,
                'telefono' => $this->usuario->telefono,
                'direccion' => $this->usuario->direccion
            ];
        }
        return ['error' => 'Usuario no encontrado'];
    }

    public function actualizar($id, $datos) {
        $this->usuario->id = $id;
        if(!empty($datos['nombre'])) $this->usuario->nombre = htmlspecialchars(strip_tags($datos['nombre']));
        if(!empty($datos['apellido'])) $this->usuario->apellido = htmlspecialchars(strip_tags($datos['apellido']));
        if(!empty($datos['email'])) $this->usuario->email = htmlspecialchars(strip_tags($datos['email']));
        if(!empty($datos['telefono'])) $this->usuario->telefono = htmlspecialchars(strip_tags($datos['telefono']));
        if(!empty($datos['direccion'])) $this->usuario->direccion = htmlspecialchars(strip_tags($datos['direccion']));

        if($this->usuario->actualizar()) {
            return ['mensaje' => 'Usuario actualizado con éxito'];
        }
        return ['error' => 'No se pudo actualizar el usuario'];
    }

    public function eliminar($id) {
        $this->usuario->id = $id;
        if($this->usuario->eliminar()) {
            return ['mensaje' => 'Usuario eliminado con éxito'];
        }
        return ['error' => 'No se pudo eliminar el usuario'];
    }
}
?>