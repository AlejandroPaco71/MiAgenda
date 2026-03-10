<?php
	include("conecte.php");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>reporte</title>
	<link rel="stylesheet" href="css/reporte.css">
</head>
<body>
	<center>
		<h2>Reporte de Personas</h2>
		<input type="text" id="buscador" placeholder="Buscar por nombre, apellido o ID...">
	</center>

		<div class="center">
		<table border="2">
			<tr>
				<th>ID</th>
				<th>nombre</th>
				<th>paterno</th>
				<th>materno</th>
				<th>Fecha de nacimiento</th>
			</tr>
			<?php
			$ls="select *from persona";
			$ls=mysqli_query($conexion,$ls);	
			while($r=mysqli_fetch_array($ls))
			{
			?>
			<tr>
				<td><?php echo $r[0];?></td>
				<td><?php echo $r[1];?></td>
				<td><?php echo $r[2];?></td>
				<td><?php echo $r[3];?></td>
				<td><?php echo $r[4];?></td>
			</tr>
			<?php
			}	
			?>

		</table>
		</div>
		<script src="js/reporte.js"></script>

</body>
<footer><h3>Derechos reservados|| By: Alejandro Tomas Paco Mamani</h3></footer>
</html>