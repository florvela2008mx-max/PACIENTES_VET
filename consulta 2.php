<?php
include_once("conexion.php");


$mensaje = "";
$error = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    if (isset($_POST['id_a_eliminar']) && !empty($_POST['id_a_eliminar'])) {
        $id_a_eliminar = $_POST['id_a_eliminar'];

       
        $id_a_eliminar = mysqli_real_escape_string($conn, $id_a_eliminar);

        $sql = "DELETE FROM pacientes_clinica WHERE id_paciente = '$id_a_eliminar'";

       
        if (mysqli_query($conn, $sql)) {
            $mensaje = "Registro eliminado correctamente.";

          
            header("Location: " . $_SERVER['PHP_SELF']);
            exit(); 
        } else {
            $error = "Error al eliminar el registro: " . mysqli_error($conn);
        }
    } else {
        $error = "ID no proporcionado.";
    }
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <img src="img.jpg" alt="Logotipo de tu empresa" style="width:300px; height:200px;"> <title>Eliminar Registro</title>
   
    <style>
        .mensaje {
            color: green;
            margin-bottom: 10px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Eliminar Registro</h1>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <?php if ($error != ""): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="id_a_eliminar">ID del registro a eliminar:</label>
        <input type="number" id="id_a_eliminar" name="id_a_eliminar" required>
        <button type="submit">Eliminar</button>
    </form>

      <button onclick="location.href='Index.php'">volver al inicio</button>

    <?php
   
    mysqli_close($conn);
    ?>
</body>
</html>

