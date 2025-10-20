<?php
require_once '../../controllers/LibroController.php';
$libroController = new LibroController();
$libros = $libroController->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Libros - Biblioteca Municipal</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Biblioteca Municipal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="lista.php">Libros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../usuarios/lista.php">Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../prestamos/lista.php">Préstamos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2>Lista de Libros</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="crear.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Libro
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editorial</th>
                        <th>Año</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($libros as $libro): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($libro['id']); ?></td>
                        <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                        <td><?php echo htmlspecialchars($libro['editorial']); ?></td>
                        <td><?php echo htmlspecialchars($libro['anio_publicacion']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $libro['estado'] == 'disponible' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst(htmlspecialchars($libro['estado'])); ?>
                            </span>
                        </td>
                        <td>
                            <a href="editar.php?id=<?php echo $libro['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="eliminar.php?id=<?php echo $libro['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este libro?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>


</body>
</html>