<?php
include('db.php');
sesion_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiamos los datos para evitar inyecciones básicas
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $password = mysqli_real_escape_string($conexion, $_POST['password']);


    // Buscamos al usuario en la tabla
    $consulta = "SELECT * FROM usuarios WHERE nombre_usuario = '$usuario' AND password = '$password'";
    $resultado = mysqli_query($conexion, $consulta);

    if (mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_array($resultado);

        // Guardamos los datos en la sesión
        $_SESSION['usuario'] = $fila['nombre_usuario'];
        $_SESSION['nombre_real'] = $fila['nombre_real'];

        // Si todo está bien, lo mandamos al panel
        header("Location: panel_admin.php");
    } else {

        // Si falló, mandamos una alerta
        echo "<script>alert('Usuario o clave incorrectos'); window.location='login.html';</script>";
    }
}
mysqli_close($conexion);
?>