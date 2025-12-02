<?php
include("conexionBD.php");
$email=$_POST['txtemail'];
$password=$_POST['txtpassword'];
$consulta="SELECT*FROM personas WHERE correo='$email' AND password='$password'";
$resultado=mysqli_query($conexion,$consulta);
$filas=mysqli_num_rows($resultado);
if ($filas) {
    header("location:../cliente/PaginaInicio.php");
} else {
    echo"<script>alert('error de login');windows.location='../cliente/PaginaInicio.php'</script>";
}
?>