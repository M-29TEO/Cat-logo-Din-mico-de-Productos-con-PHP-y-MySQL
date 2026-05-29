<?php
// datos de conexión 
$servidor = "sql111.infinityfree.com";
$usuario = "if0_42029377";
$password = "2910m3castro23";
$base_datos = "if0_42029377_mensajes";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificar si hay error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir los datos del formulario
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$mensaje = $_POST['mensaje'];

// Guardar en la tabla "mensajes"
$sql = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "<!DOCTYPE html>";
    echo "<html>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<title>Mensaje enviado</title>";
    echo "<link rel='stylesheet' href='../css/estilos.css'>";
    echo "</head>";
    echo "<body>";
    echo "<header>";
    echo "<h1>¡Mensaje enviado!</h1>";
    echo "<nav>";
    echo "<a href='../index.html'>Inicio</a>";
    echo "<a href='../contacto.html'>Contacto</a>";
    echo "</nav>";
    echo "</header>";
    echo "<main>";
    echo "<h2>¡Gracias $nombre!</h2>";
    echo "<p>Tu mensaje ha sido guardado correctamente.</p>";
    echo "<p><strong>Tu mensaje fue:</strong></p>";
    echo "<p>'$mensaje'</p>";
    echo "<br>";
    echo "<a href='../contacto.html'>← Volver al formulario</a>";
    echo "</main>";
    echo "<footer>";
    echo "<p>Creado por [Tu Nombre] - 2026</p>";
    echo "</footer>";
    echo "</body>";
    echo "</html>";
} else {
    echo "Error al guardar: " . $conexion->error;
}

$conexion->close();
?>