<?php
include("db.php");

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "ID no válido";
    exit;
}

$id = intval($_GET['id']);
$res = mysqli_query($con, "SELECT * FROM equipos e 
                            LEFT JOIN clasificacion c ON e.id=c.equipo_id 
                            WHERE e.id=$id");
if($row = mysqli_fetch_assoc($res)){
    $nombre = $row['nombre'];
    $encargado = $row['encargado'];
    $partidos_jugados = $row['partidos_jugados'] ?? 0;
    $partidos_ganados = $row['partidos_ganados'] ?? 0;
    $empates = $row['empates'] ?? 0;
    $partidos_perdidos = $row['partidos_perdidos'] ?? 0;
    $puntos_anotados = $row['puntos_anotados'] ?? 0;
    $puntos_recibidos = $row['puntos_recibidos'] ?? 0;
    $diferencia_puntos = $row['diferencia_puntos'] ?? 0;
    $faltas = $row['faltas'] ?? 0;
    $puntos_totales = $row['puntos_totales'] ?? 0;
    $torneo_id = $row['torneo_id'];
} else {
    echo "Equipo no encontrado";
    exit;
}

if(isset($_POST['guardar'])){
    $nombre = mysqli_real_escape_string($con, $_POST['nombre']);
    $encargado = mysqli_real_escape_string($con, $_POST['encargado']);
    $partidos_jugados = intval($_POST['partidos_jugados']);
    $partidos_ganados = intval($_POST['partidos_ganados']);
    $empates = intval($_POST['empates']);
    $partidos_perdidos = intval($_POST['partidos_perdidos']);
    $puntos_anotados = intval($_POST['puntos_anotados']);
    $puntos_recibidos = intval($_POST['puntos_recibidos']);
    $diferencia_puntos = intval($_POST['diferencia_puntos']);
    $faltas = intval($_POST['faltas']);
    $puntos_totales = intval($_POST['puntos_totales']);

 
    mysqli_query($con, "UPDATE equipos SET nombre='$nombre', encargado='$encargado' WHERE id=$id");

    
    mysqli_query($con, "UPDATE clasificacion SET 
        partidos_jugados=$partidos_jugados,
        partidos_ganados=$partidos_ganados,
        empates=$empates,
        partidos_perdidos=$partidos_perdidos,
        puntos_anotados=$puntos_anotados,
        puntos_recibidos=$puntos_recibidos,
        diferencia_puntos=$diferencia_puntos,
        faltas=$faltas,
        puntos_totales=$puntos_totales
        WHERE equipo_id=$id");

    header("Location: ver_torneo.php?id=".$torneo_id);
    exit;
}

?>

<?php include("header.php"); ?>

<div class="container mt-5 text-white">
    <h2 class="mb-4">Editar Equipo</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $nombre; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Encargado</label>
            <input type="text" name="encargado" class="form-control" value="<?php echo $encargado; ?>" required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Partidos Jugados</label>
                <input type="number" name="partidos_jugados" class="form-control" value="<?php echo $partidos_jugados; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Ganados</label>
                <input type="number" name="partidos_ganados" class="form-control" value="<?php echo $partidos_ganados; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Empates</label>
                <input type="number" name="empates" class="form-control" value="<?php echo $empates; ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Perdidos</label>
                <input type="number" name="partidos_perdidos" class="form-control" value="<?php echo $partidos_perdidos; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Puntos Anotados</label>
                <input type="number" name="puntos_anotados" class="form-control" value="<?php echo $puntos_anotados; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Puntos Recibidos</label>
                <input type="number" name="puntos_recibidos" class="form-control" value="<?php echo $puntos_recibidos; ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Diferencia</label>
                <input type="number" name="diferencia_puntos" class="form-control" value="<?php echo $diferencia_puntos; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Faltas</label>
                <input type="number" name="faltas" class="form-control" value="<?php echo $faltas; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Puntos Totales</label>
                <input type="number" name="puntos_totales" class="form-control" value="<?php echo $puntos_totales; ?>">
            </div>
        </div>

        <button type="submit" name="guardar" class="btn" style="background-color:#ff4500; color:white;">Guardar Cambios</button>
        <a href="ver_torneo.php?id=<?php echo $torneo_id; ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include("footer.php"); ?>
