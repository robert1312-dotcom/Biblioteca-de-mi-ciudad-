<?php
require_once '../../controllers/PrestamoController.php';
$prestamoController = new PrestamoController();
$prestamos = $prestamoController->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Préstamos</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Lista de Préstamos</h2>
        <a href="crear.php" class="btn btn-primary mb-3">Registrar Nuevo Préstamo</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Libro</th>
                    <th>Fecha Préstamo</th>
                    <th>Fecha Devolución</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($prestamos as $prestamo): ?>
                <tr>
                    <td><?php echo htmlspecialchars($prestamo['id']); ?></td>
                    <td><?php echo htmlspecialchars($prestamo['usuario_nombre'] . ' ' . $prestamo['usuario_apellido']); ?></td>
                    <td><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></td>
                    <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                    <td><?php echo htmlspecialchars($prestamo['fecha_devolucion']); ?></td>
                    <td><?php echo htmlspecialchars($prestamo['estado']); ?></td>
                    <td>
                        <?php if($prestamo['estado'] == 'prestado'): ?>
                            <a href="devolver.php?id=<?php echo $prestamo['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('¿Confirmar la devolución del libro?')">Devolver</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="../index.php" class="btn btn-secondary">Volver al Inicio</a>
    </div>
</body>
</html>