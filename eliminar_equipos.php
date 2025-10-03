<?php
include("db.php");

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $res = mysqli_query($con, "SELECT torneo_id FROM equipos WHERE id=$id");
    $torneo_id = ($row = mysqli_fetch_assoc($res)) ? $row['torneo_id'] : 0;

    if(mysqli_query($con, "DELETE FROM equipos WHERE id=$id") &&
       mysqli_query($con, "DELETE FROM clasificacion WHERE equipo_id=$id")) {
        echo "OK"; 
    } else {
        echo "Error al eliminar: " . mysqli_error($con);
    }
} else {
    echo "ID no válido";
}
?>
