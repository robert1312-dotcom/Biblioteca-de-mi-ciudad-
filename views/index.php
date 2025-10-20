<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Municipal</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Biblioteca Municipal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="libros/lista.php">Libros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="usuarios/lista.php">Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="prestamos/lista.php">Préstamos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h2>Bienvenido a la Biblioteca Municipal</h2>
                <p class="lead">Sistema de gestión de préstamos de libros</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-book"></i> Libros</h5>
                        <p class="card-text">Gestiona el catálogo de libros disponibles.</p>
                        <a href="libros/lista.php" class="btn btn-primary">Ver Libros</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users"></i> Usuarios</h5>
                        <p class="card-text">Administra los usuarios registrados.</p>
                        <a href="usuarios/lista.php" class="btn btn-primary">Ver Usuarios</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-handshake"></i> Préstamos</h5>
                        <p class="card-text">Gestiona los préstamos de libros.</p>
                        <a href="prestamos/lista.php" class="btn btn-primary">Ver Préstamos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>
</html>