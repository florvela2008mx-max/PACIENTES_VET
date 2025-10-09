<?php
include_once("conexion.php");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de pacientes</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="browser-window">
        <div class="top-bar">
            <div class="circles">
                <div class="circle circle-red"></div>
                <div class="circle circle-yellow"></div>
                <div class="circle circle-green"></div>
            </div>
            <div class="address-bar"></div>
            <div class="right-icons"></div>
        </div>
        <div class="content">
            <h1>Lista de pacientes_vet</h1>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>mascota</th>
                        <th>especie</th>
                        <th>raza</th>
                        <th>edad</th>
                        <th>dueño</th>
                        <th>telefono</th>
                        <th>fecha_ingreso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = mysqli_query($conn, "SELECT * FROM pacientes_vet");
                    while ($pacientes = mysqli_fetch_assoc($sql)) {
                        echo "<tr>";
                        echo "<td>".$pacientes['id_paciente']."</td>";
                        echo "<td>".$pacientes['mascota']."</td>";
                        echo "<td>".$pacientes['especie']."</td>";
                        echo "<td>".$pacientes['raza']."</td>";
                        echo "<td>".$pacientes['edad']."</td>";
                        echo "<td>".$pacientes['dueño']."</td>";
                        echo "<td>".$pacientes['telefono']."</td>"; 
                        echo "<td>".$pacientes['fecha_ingreso'] ."</td>"; 
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
              <button onclick="location.href='Index.php'">volver a inicio</button>
        </div>
    </div>
</body>
</html>