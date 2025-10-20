<?php
require_once '../../controllers/PrestamoController.php';
require_once '../../controllers/LibroController.php';

$prestamoController = new PrestamoController();
$libroController = new LibroController();

if (!isset($_GET['id'])) {
    header('Location: lista.php');
    exit;
}

$id = $_GET['id'];
$prestamo = $prestamoController->obtener($id);

if (isset($prestamo['error']) || $prestamo['estado'] !== 'prestado') {
    header('Location: lista.php');
    exit;
}

// Actualizar el estado del préstamo a 'devuelto'
$resultado = $prestamoController->actualizar($id, ['estado' => 'devuelto']);

if (!isset($resultado['error'])) {
    // Actualizar el estado del libro a 'disponible'
    $libroController->actualizar($prestamo['libro_id'], ['estado' => 'disponible']);
}

header('Location: lista.php');
exit;
?>