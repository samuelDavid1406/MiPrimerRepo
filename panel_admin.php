<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title> Panel de Control | Diansvid C.A. </title>
        <style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: #f0f2f5; }
            .sidebar { width: 260px; background: #2c3e50; color: white; height: 100vh; padding: 20px; position: fixed; }
            .main { margin-left: 300px; padding: 40px; width: 100%; }
            .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
            .btn-salir { background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        </style>
</head>
<body>

        <div class="sidebar">
            <h2> Diansvid C.A. </h2>
            <p> Bienvenido, <b><?php echo $_SESSION['nombre_real']; ?></b> </p>
            <hr>
            <nav>
                <p> Menú de Gestión </p>
                <ul style="list-style: none; padding: 0;">
                    <li> Ver Pedidos </li>
                    <li> Actualizar Servicios </li>
                </lu>
            </nav>
            <br>
            <a href="logout.php" class="brn-salir"> Cerrar Sesión </a>
        </div>

        <div class="main">
            <div class="card">
                <hi> Panel Administrativo </hi>
                <p> Desde aqui podrás gestionar la visibilidad digital de la empresa. </p>
                <hr>
                <h3> Datos de la Empresa: </h3>
                <lu>
                    <li><b>RIF?:</b> J-40327528 </li>
                    <li><b>Ubicación:</b> San Agustín del Norte, Caracas. </li>
                    <li><b>Servicios:</b> Trazado, Corte, Ojal y Botón. </li>
                </lu>
            </div>
        </div>

</body>
</html>