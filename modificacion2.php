<?PHP
	include("conecte.php");
	$m="UPDATE persona SET nombre ='".$_POST['nom']."',paterno='".$_POST['pat']."',materno='".$_POST['mat']."',fechanacimiento='".$_POST['fech']."' WHERE idpersona ='".$_POST['idper']."'";
	$m=mysqli_query($conexion,$m);

	if ($m) {
    echo "<script>
            alert('Registro modificado con éxito');
            window.location='index.php';
          </script>";
    exit();}
?>