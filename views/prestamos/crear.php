<?php
require_once '../../controllers/PrestamoController.php';
require_once '../../controllers/LibroController.php';
require_once '../../controllers/UsuarioController.php';

$prestamoController = new PrestamoController();
$libroController = new LibroController();
$usuarioController = new UsuarioController();

$libros = $libroController->listar();
$usuarios = $usuarioController->listar();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resultado = $prestamoController->crear($_POST);
    if (!isset($resultado['error'])) {
        header('Location: lista.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Préstamo</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Registrar Nuevo Préstamo</h2>
        <form method="POST">
            <div class="form-group">
                <label for="usuario_id">Usuario:</label>
                <select class="form-control" id="usuario_id" name="usuario_id" required>
                    <option value="">Seleccione un usuario</option>
                    <?php foreach($usuarios as $usuario): ?>
                        <option value="<?php echo $usuario['id']; ?>">
                            <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="libro_id">Libro:</label>
                <select class="form-control" id="libro_id" name="libro_id" required>
                    <option value="">Seleccione un libro</option>
                    <?php foreach($libros as $libro): ?>
                        <?php if($libro['estado'] == 'disponible'): ?>
                            <option value="<?php echo $libro['id']; ?>">
                                <?php echo htmlspecialchars($libro['titulo']); ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="fecha_prestamo">Fecha de Préstamo:</label>
                <input type="date" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label for="fecha_devolucion">Fecha de Devolución:</label>
                <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion" value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Registrar Préstamo</button>
            <a href="lista.php" class="btn btn-secondary">Volver a la lista</a>
        </form>
    </div>
</body>
</html>