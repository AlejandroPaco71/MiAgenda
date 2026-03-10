<?php
	include("conecte.php");
	$el="DELETE FROM persona WHERE idpersona='".$_POST['idper']."'";
	$el=mysqli_query($conexion,$el);
	if ($el) {
    echo "<script>
            alert('Registro eliminado con éxito');
            window.location='index.php';
          </script>";
    exit();
}
?>