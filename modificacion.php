<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>para la modificacion</title>
	<link rel="stylesheet" href="css/stilosAdiciona.css">
</head>
<body>
	<div class="container">

	<form action="modificacion2.php" method="POST" id="form">

	<h1>modifica registro de persona</h1><br>
		<label >IDPERSONA</label>
		<input type="number" name="idper"><br>
		<label >NOMBRE:</label>
		<input type="text" name="nom" id="nom"><br>
		<label >APELLIDO PATERNO:</label>
		<input type="text" name="pat" id="pat"><br>
		<label >APELLIDO MATERNO:</label>
		<input type="text" name="mat" id="mat"><br>
		<label >FECHA DE NACIMIENTO:</label>
		<input type="date" name="fech" id="fech"><br>

	<input type="submit" value="modifique" class="btn">
	</form>
	</div>
	<script src="js/modificar.js"></script>

</body>
<footer><h3>Derechos reservados|| By: Alejandro Tomas Paco Mamani</h3></footer>
</html>