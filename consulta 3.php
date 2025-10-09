<?php
include_once("conexion.php");

$pagina = isset($_GET['pag']) && is_numeric($_GET['pag']) ? $_GET['pag'] : 1;
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>veterinaria</title>
 

    <link rel="icon" href="">
</head>
<body>
<div class="caja_popup2"> 
    <form class="contenedor_popup" method="POST">
    <center>    <table>
            <img src="img.jpg" alt="Logotipo de tu empresa" style="width:300px; height:200px;">

            <tr><th colspan="2" >Agregar id_paciente</th></tr>
          <tr> 
                <td>id_paciente:</td>
                <td><input type="number" name="txtpac" autocomplete="off" required></td>
            </tr>
            <tr> 
                <td>mascota:</td>
                <td><input type="text" name="txtmas" autocomplete="off" required></td>
            </tr>
            <tr> 
                <td>especie:</td>
                <td><input type="text" name="txtesp" autocomplete="off" required></td>
            </tr>
            <tr> 
                <td>raza:</td>
                <td><input type="time" name="txtraza" autocomplete="off" required></td>
            </tr>
            <tr> 
                <td>edad:</td>
                <td><input type="time" name="txtedad" autocomplete="off" required></td>
            </tr>
            <tr> 
                <td>dueño:</td>
                <td><input type="date" name="txtdueño" value="<?php echo date('Y-m-d'); ?>" required></td>
            </tr>
            <tr> 
                <td>telefono:</td>
                <td>$ <input type="number" name="txttelefono" step="0.01" min="0" autocomplete="off" required></td>
            </tr>
            <tr> 
                <td>fecha_ingreso:</td>
                <td>$ <input type="number" name="txtfecha" step="0.01" min="0" autocomplete="off" required></td>
            </tr>
            <tr>    
               <td colspan="2" style="text-align: center;">
                  <?php echo "<a href=\"index.php?pag=$pagina\" style='color:red;'>Cancelar</a>";?>
                   <input type="submit" name="btnregistrar" value="Registrar" onClick="javascript: return confirm('¿Deseas registrar este alquiler?');">
            </td>
            </tr>
        </table></center>
    </form>
</div>
</body>
</html>