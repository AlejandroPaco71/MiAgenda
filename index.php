<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>web3 con bd</title>
	<link rel="stylesheet" href="css/styles.css">
</head>
<body>
	<center>
	<table border="2" cellpadding="2">
		<tr>
			<td><h1>MI AGENDA</h1></td>
		</tr>
		<tr>
			<td><a href="adicion.php" onclick="confirmar(event, 'Adición')">Adición</a></td>
			
		</tr>
		<tr>
			<td><a href="modificacion.php" onclick="confirmar(event, 'Modificación')">Modificación</a></td>
		</tr>
		<tr>
			<td><a href="eliminacion.php" onclick="confirmar(event, 'Eliminacion')">Eliminacion</a></td>
		</tr>
		<tr>
			<td><a href="reporte.php" onclick="confirmar(event, 'Reporte')">Reporte</a></td>
		</tr>

	</table>
	</center>
	<script src="js/inde.js"></script>

</body>
<footer><h3>Derechos reservados|| By: Alejandro Tomas Paco Mamani</h3></footer>
</html>