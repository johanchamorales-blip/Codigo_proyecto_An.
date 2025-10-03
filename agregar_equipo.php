<?php include("header.php"); ?>
<?php include("db.php"); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $integrantes = $_POST['integrantes'];
    $deporte = $_POST['deporte'];
    $torneo_id = $_POST['torneo_id'];
    $encargado = $_POST['encargado'];

    $sql = "INSERT INTO equipos (nombre, integrantes, deporte, torneo_id, encargado) VALUES ('$nombre','$integrantes','$deporte','$torneo_id','$encargado')";
    mysqli_query($con, $sql);
    echo "Equipo agregado con éxito";
}
?>

<h2>Agregar Equipo</h2>
<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre del equipo" required>
    <input type="number" name="integrantes" placeholder="Número de integrantes" required>
    <input type="text" name="deporte" placeholder="Deporte" required>
    <select name="torneo_id" required>
        <option value="">Seleccionar Torneo</option>
        <?php
        $result = mysqli_query($con, "SELECT * FROM torneos");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='".$row['id']."'>".$row['nombre']."</option>";
        }
        ?>
    </select>
    <input type="text" name="encargado" placeholder="Encargado / DT" required>
    <button type="submit">Agregar</button>
</form>

<?php include("footer.php"); ?>
