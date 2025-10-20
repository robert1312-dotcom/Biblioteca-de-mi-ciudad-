<?php
require_once '../../controllers/LibroController.php';
$libroController = new LibroController();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resultado = $libroController->crear($_POST);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Libro - Biblioteca Municipal</title>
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
        <div class="row">
            <div class="col-md-12">
                <h2>Nuevo Libro</h2>
                <form method="POST" class="mt-3">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    <div class="mb-3">
                        <label for="autor" class="form-label">Autor</label>
                        <input type="text" class="form-control" id="autor" name="autor" required>
                    </div>
                    <div class="mb-3">
                        <label for="editorial" class="form-label">Editorial</label>
                        <input type="text" class="form-control" id="editorial" name="editorial">
                    </div>
                    <div class="mb-3">
                        <label for="anio_publicacion" class="form-label">Año de Publicación</label>
                        <input type="number" class="form-control" id="anio_publicacion" name="anio_publicacion">
                    </div>
                    <div class="mb-3">
                        <label for="imagen" class="form-label">URL de la Imagen</label>
                        <input type="url" class="form-control" id="imagen" name="imagen">
                    </div>
                    <div class="mb-3">
                        <a href="lista.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Libro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


</body>
</html>