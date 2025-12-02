<?php
include("conexionBD.php");

// Escapar las variables para mayor seguridad
$correo = mysqli_real_escape_string($conexion, $_POST['txtcorreo']);
$password = mysqli_real_escape_string($conexion, $_POST['txtpassword']);

// Consulta
$consulta = "SELECT * FROM personas WHERE correo='$correo' AND password='$password'";
$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// Verificar si existe usuario
if (mysqli_num_rows($resultado) > 0) {
    header("Location: ../cliente/Dashboard.php");
    exit();
} else {
    echo "<script>
            alert('Error de login');
            window.location.href='../cliente/PaginaInicio.php';
            </script>";
}
?>
