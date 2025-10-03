

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Torneos</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #121212;
      color: #f5f5f5;
    }

    .navbar {
      background-color: #1f1f1f;
      border-bottom: 2px solid #ff4500;
    }

    .navbar-brand {
      color: #ff4500 !important;
      font-weight: bold;
    }

    .btn-custom {
      background-color: #ff4500;
      color: #fff;
      border: none;
    }

    .btn-custom:hover {
      background-color: #e63900;
      color: #fff;
    }

    h1 {
      color: #ff6347;
    }

    p {
      color: #ddd;
    }

    footer {
      background-color: #1f1f1f;
      color: #bbb;
      padding: 15px;
      text-align: center;
      margin-top: 30px;
      border-top: 2px solid #ff4500;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php"> Torneos</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-light" href="crear_torneo.php">Crear Torneo</a></li>
          <li class="nav-item"><a class="nav-link text-light" href="agregar_equipo.php">Agregar Equipo</a></li>
          <li class="nav-item"><a class="nav-link text-light" href="registrar_partido.php">Registrar Partido</a></li>
          <li class="nav-item"><a class="nav-link text-light" href="listar_torneos.php">Visualizar Torneos</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenido -->
  <div class="container text-center mt-5">
    <h1>Bienvenido al sistema de torneos deportivos</h1>
    <p>Gestiona torneos, equipos y clasificaciones de manera sencilla.</p>
    <a href="listar_torneos.php" class="btn btn-custom mt-3">Ver Torneos</a>
  </div>

  <!-- Footer -->
  <footer>
    <p>© 2025 Sistema de Torneos Deportivos</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


