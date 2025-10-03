<?php include("header.php"); ?>
<?php include("db.php"); ?>

<div class="container mt-5">

    <h2 class="mb-4 text-white">Torneos en juego</h2>
    
    <div class="row">
        <?php
        $result = mysqli_query($con, "SELECT * FROM torneos");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow" style="background-color:#1e1e1e; color:white; border: 2px solid #ff6600;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['nombre']; ?></h5>
                        <p class="card-text"><?php echo $row['deporte']; ?></p>
                        <a href="ver_torneo.php?id=<?php echo $row['id']; ?>" class="btn" style="background-color:#ff6600; color:white;">Ver detalles</a>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<?php include("footer.php"); ?>
