<?php include("header.php"); ?>
<?php include("db.php"); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $numero_equipos = $_POST['numero_equipos'];
    $deporte = $_POST['deporte'];
    $etapas = $_POST['etapas'];

    $sql = "INSERT INTO torneos (nombre, numero_equipos, deporte, etapas) VALUES ('$nombre', '$numero_equipos', '$deporte', '$etapas')";
    mysqli_query($con, $sql);
    echo "Torneo creado con éxito";
}
?>

<h2>Crear Torneo</h2>
<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre del torneo" required>
    <input type="number" name="numero_equipos" placeholder="Número de equipos" required>
    <input type="text" name="deporte" placeholder="Deporte" required>
    <input type="number" name="etapas" placeholder="Número de etapas" required>
    <button type="submit">Crear</button>
</form>

<?php include("footer.php"); ?>
