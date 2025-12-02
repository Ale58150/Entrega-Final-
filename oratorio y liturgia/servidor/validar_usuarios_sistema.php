<?php
include("conexionBD.php");
$rol=$_POST['txtrol'];
$permisos=$_POST['txtpermisos'];
$estado=$_POST['txtestado'];
$fecha_creacion=$_POST['txtfecha_creacion'];
$fecha_actualizacion=$_POST['txtfecha_actualizacion'];
$consulta=" INSERT INTO usuarios_sistema (rol,permisos,estado,fecha_creacion,fecha_actualizacion) VALUES ('$rol','$permisos','$estado','$fecha_creacion','$fecha_actualizacion')";
$resultado=mysqli_query($conexion,$consulta);
if ($resultado) {
    echo "<script>
            alert('¡Registro exitoso!');
            window.location='../cliente/menu.php';
        </script>";
} else {
    echo "Error al insertar: " . mysqli_error($conexion);
}
?>