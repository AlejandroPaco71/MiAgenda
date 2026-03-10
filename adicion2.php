<?php
	include("conecte.php");

	echo $nom=$_POST['nom'];
	echo $pat=$_POST['pat'];
	echo $mat=$_POST['mat'];
	echo $fech=$_POST['fech'];
	$re="INSERT INTO persona (nombre, paterno, materno, fechanacimiento) VALUES ('".$nom."','".$pat."','".$mat."','".$fech."')";
	$re=mysqli_query($conexion,$re);

	if ($re) {
    echo "<script>
            alert('Registro éxito');
            window.location='index.php';
          </script>";
    exit();
}


?>