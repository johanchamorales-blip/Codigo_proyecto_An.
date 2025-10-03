<?php include("header.php"); ?>
<?php include("db.php"); ?>

<?php

if (isset($_POST['registrar_partido'])) {
    $torneo_id = $_POST['torneo_id'];
    $equipo_local = $_POST['equipo_local'];
    $equipo_visitante = $_POST['equipo_visitante'];
    $puntos_local = $_POST['puntos_local'];
    $puntos_visitante = $_POST['puntos_visitante'];

    mysqli_query($con, "INSERT INTO partidos (torneo_id, equipo_local, equipo_visitante, puntos_local, puntos_visitante) 
                        VALUES ('$torneo_id','$equipo_local','$equipo_visitante','$puntos_local','$puntos_visitante')");

 
    function actualizarClasificacion($con, $equipo_id, $pj, $pg, $pe, $pp, $puntos_anotados, $puntos_recibidos, $puntos_totales, $faltas=0) {
        $check = mysqli_query($con, "SELECT * FROM clasificacion WHERE equipo_id=$equipo_id");
        if (mysqli_num_rows($check) > 0) {
            $sql = "UPDATE clasificacion SET 
                        partidos_jugados = partidos_jugados + $pj,
                        partidos_ganados = partidos_ganados + $pg,
                        empates = empates + $pe,
                        partidos_perdidos = partidos_perdidos + $pp,
                        puntos_anotados = puntos_anotados + $puntos_anotados,
                        puntos_recibidos = puntos_recibidos + $puntos_recibidos,
                        diferencia_puntos = (puntos_anotados + $puntos_anotados) - (puntos_recibidos + $puntos_recibidos),
                        puntos_totales = puntos_totales + $puntos_totales,
                        faltas = faltas + $faltas
                    WHERE equipo_id = $equipo_id";
        } else {
            $sql = "INSERT INTO clasificacion 
                        (equipo_id, partidos_jugados, partidos_ganados, empates, partidos_perdidos, puntos_anotados, puntos_recibidos, diferencia_puntos, puntos_totales, faltas) 
                    VALUES 
                        ($equipo_id, $pj, $pg, $pe, $pp, $puntos_anotados, $puntos_recibidos, ($puntos_anotados - $puntos_recibidos), $puntos_totales, $faltas)";
        }
        mysqli_query($con, $sql);
    }

 
    if ($puntos_local > $puntos_visitante) {
        actualizarClasificacion($con, $equipo_local, 1, 1, 0, 0, $puntos_local, $puntos_visitante, 3);
        actualizarClasificacion($con, $equipo_visitante, 1, 0, 0, 1, $puntos_visitante, $puntos_local, 0);
    } elseif ($puntos_local < $puntos_visitante) {
        actualizarClasificacion($con, $equipo_local, 1, 0, 0, 1, $puntos_local, $puntos_visitante, 0);
        actualizarClasificacion($con, $equipo_visitante, 1, 1, 0, 0, $puntos_visitante, $puntos_local, 3);
    } else {
        actualizarClasificacion($con, $equipo_local, 1, 0, 1, 0, $puntos_local, $puntos_visitante, 1);
        actualizarClasificacion($con, $equipo_visitante, 1, 0, 1, 0, $puntos_visitante, $puntos_local, 1);
    }

    echo "<div class='alert alert-success mt-3'>✅ Partido registrado y clasificación actualizada</div>";
}


if (isset($_POST['sumar_puntos'])) {
    $equipo_id = $_POST['equipo_id'];
    $goles_extra = $_POST['goles_extra'];

    $sql = "UPDATE clasificacion 
            SET puntos_anotados = puntos_anotados + $goles_extra, 
                diferencia_puntos = (puntos_anotados + $goles_extra) - puntos_recibidos 
            WHERE equipo_id = $equipo_id";
    mysqli_query($con, $sql);

    echo "<div class='alert alert-warning mt-3'>⚡ Se sumaron $goles_extra puntos al equipo seleccionado.</div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Partido</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #121212;
      color: #f5f5f5;
    }
    .card {
      background-color: #1e1e1e;
      border: 1px solid #ff4500;
    }
    .btn-custom {
      background-color: #ff4500;
      color: white;
    }
    .btn-custom:hover {
      background-color: #e63900;
    }
    h2 {
      color: #ff6347;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="row">
   
    <div class="col-md-6">
      <div class="card p-4 shadow">
        <h2 class="mb-3"> Registrar Partido</h2>
        <form method="POST">
          <input type="hidden" name="registrar_partido" value="1">

        
          <div class="mb-3">
            <label class="form-label">Selecciona Torneo</label>
            <select name="torneo_id" class="form-select" required>
              <option value="">-- Selecciona --</option>
              <?php
              $torneos = mysqli_query($con, "SELECT * FROM torneos");
              while($t = mysqli_fetch_array($torneos)) {
                echo "<option value='".$t['id']."'>".$t['nombre']."</option>";
              }
              ?>
            </select>
          </div>

      
          <div class="mb-3">
            <label class="form-label">Equipo Local</label>
            <select name="equipo_local" class="form-select" required>
              <option value="">-- Selecciona --</option>
              <?php
              $equipos = mysqli_query($con, "SELECT * FROM equipos");
              while($e = mysqli_fetch_array($equipos)) {
                echo "<option value='".$e['id']."'>".$e['nombre']."</option>";
              }
              ?>
            </select>
          </div>

   
          <div class="mb-3">
            <label class="form-label">Equipo Visitante</label>
            <select name="equipo_visitante" class="form-select" required>
              <option value="">-- Selecciona --</option>
              <?php
              mysqli_data_seek($equipos, 0);
              while($e = mysqli_fetch_array($equipos)) {
                echo "<option value='".$e['id']."'>".$e['nombre']."</option>";
              }
              ?>
            </select>
          </div>

          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Puntos Local</label>
              <input type="number" name="puntos_local" class="form-control" required>
            </div>
            <div class="col">
              <label class="form-label">Puntos Visitante</label>
              <input type="number" name="puntos_visitante" class="form-control" required>
            </div>
          </div>

          <button type="submit" class="btn btn-custom w-100">Registrar Partido</button>
        </form>
      </div>
    </div>

        </form>
      </div>
    </div>
  </div>
</div>



<?php include("footer.php"); ?>
</body>
</html>
