<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "cafeteria";

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $base_datos, 3307);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recibir datos del formulario
$nombre            = $_POST['nombre'];
$descripcion       = $_POST['descripcion'];
$categoria         = $_POST['categoria'];
$unidad_medida     = $_POST['unidad_medida'];
$cantidad_disponible = $_POST['cantidad_disponible'];
$precio_compra     = $_POST['precio_compra'];
$precio_venta      = $_POST['precio_venta'];
$fecha_ingreso     = $_POST['fecha_ingreso'];
$fecha_vencimiento = $_POST['fecha_vencimiento'];

// Insertar en la base de datos
$sql = $conn->prepare("INSERT INTO producto(
    nombre, descripcion, categoria, unidad_medida, cantidad_disponible, 
    precio_compra, precio_venta, fecha_ingreso, fecha_vencimiento
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$sql->bind_param(
    "ssssiddss",
    $nombre,
    $descripcion,
    $categoria,
    $unidad_medida,
    $cantidad_disponible,
    $precio_compra,
    $precio_venta,
    $fecha_ingreso,
    $fecha_vencimiento
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro Exitoso</title>
</head>
<body>

<?php
if ($sql->execute()) {
    echo "<h2>✅ Registro exitoso</h2>";

    // Consultar todos los registros
    $resultado = $conn->query("SELECT * FROM producto");

    if ($resultado->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Unidad de Medida</th>
                <th>Cantidad Disponible</th>
                <th>Precio Compra</th>
                <th>Precio Venta</th>
                <th>Fecha Ingreso</th>
                <th>Fecha Vencimiento</th>
              </tr>";
        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>
                    <td>{$fila['nombre']}</td>
                    <td>{$fila['descripcion']}</td>
                    <td>{$fila['categoria']}</td>
                    <td>{$fila['unidad_medida']}</td>
                    <td>{$fila['cantidad_disponible']}</td>
                    <td>{$fila['precio_compra']}</td>
                    <td>{$fila['precio_venta']}</td>
                    <td>{$fila['fecha_ingreso']}</td>
                    <td>{$fila['fecha_vencimiento']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay registros aún.</p>";
    }
} else {
    echo "❌ Error: " . $sql->error;
}

$sql->close();
$conn->close();
?>
<a href="producto.php" class="btn-volver">← Volver</a>

</body>
</html>
