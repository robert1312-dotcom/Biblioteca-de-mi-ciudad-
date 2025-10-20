<?php
require_once '../../controllers/UsuarioController.php';
$usuarioController = new UsuarioController();

if (!isset($_GET['id'])) {
    header('Location: lista.php');
    exit;
}

$id = $_GET['id'];
$resultado = $usuarioController->eliminar($id);

header('Location: lista.php');
exit;
?>