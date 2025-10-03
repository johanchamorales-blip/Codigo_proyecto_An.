<?php include("header.php"); ?>
<?php include("db.php"); ?>

<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger'> No se recibió el ID del torneo.</div>";
    include("footer.php");
    exit;
}

$id = intval($_GET['id']); 

$torneo = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM torneos WHERE id=$id"));

if (!$torneo) {
    echo "<div class='alert alert-warning'> Torneo no encontrado.</div>";
    include("footer.php");
    exit;
}
?>


<div class="container mt-5 text-white" style="background-color:#121212; padding:20px; border-radius:10px;">
    <div class="card shadow-lg border-0 bg-dark text-white">
        <!-- Encabezado -->
        <div class="card-header text-center" style="background-color:#ff4500; color:white;">
            <h2 class="mb-0"> Torneo: <?php echo $torneo['nombre']; ?></h2>
        </div>

       
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover table-bordered align-middle text-center">
                    <thead style="background-color:#e63900; color:white;">
                        <tr>
                            <th>Equipo</th>
                            <th>Encargado</th>
                            <th>Partidos Jugados</th>
                            <th>Ganados</th>
                            <th>Empates</th>
                            <th>Perdidos</th>
                            <th>Puntos Anotados</th>
                            <th>Puntos Recibidos</th>
                            <th>Diferencia</th>
                            <th>Faltas</th>
                            <th>Puntos Totales</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT e.*, 
                                       c.partidos_jugados, c.partidos_ganados, c.empates, 
                                       c.partidos_perdidos, c.puntos_anotados, c.puntos_recibidos, 
                                       c.diferencia_puntos, c.faltas, c.puntos_totales 
                                FROM equipos e 
                                LEFT JOIN clasificacion c ON e.id = c.equipo_id 
                                WHERE e.torneo_id = $id
                                ORDER BY c.puntos_totales DESC, c.diferencia_puntos DESC, c.puntos_anotados DESC";

                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>".$row['nombre']."</td>
                                    <td>".$row['encargado']."</td>
                                    <td>".($row['partidos_jugados'] ?? 0)."</td>
                                    <td>".($row['partidos_ganados'] ?? 0)."</td>
                                    <td>".($row['empates'] ?? 0)."</td>
                                    <td>".($row['partidos_perdidos'] ?? 0)."</td>
                                    <td>".($row['puntos_anotados'] ?? 0)."</td>
                                    <td>".($row['puntos_recibidos'] ?? 0)."</td>
                                    <td>".($row['diferencia_puntos'] ?? 0)."</td>
                                    <td>".($row['faltas'] ?? 0)."</td>
                                    <td><strong style='color:#ff6347;'>".($row['puntos_totales'] ?? 0)."</strong></td>
                                    <td>
                                        <a href='editar_equipo.php?id=".$row['id']."' 
                                           class='btn btn-sm' 
                                           style='background-color:#ff4500; color:white;'>✏ Editar</a>
                                        <a href='eliminar_equipo.php?id=".$row['id']."' 
                                           class='btn btn-sm btn-danger'
                                           onclick=\"return confirm('¿Estás seguro de eliminar este equipo?');\">🗑 Eliminar</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
