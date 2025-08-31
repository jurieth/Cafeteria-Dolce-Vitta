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

// Recibir ID del formulario
$id = isset($_POST['id']) ? $_POST['id'] : '';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar producto</title>
</head>
<body>
    <div class="login-container">
        <h2>Buscar producto por ID</h2>

        <form method="post" action="">
            <input type="text" name="id" id="id" placeholder="Ingrese el id del producto" 
                   required value="<?php echo htmlspecialchars($id); ?>">
            <button type="submit" name="buscar">Buscar</button>
        </form>

        <?php
        // Si se envió el formulario de búsqueda
        if ((isset($_POST['buscar']) || isset($_POST['actualizar'])) && $id != '') {
            $stmt = $conn->prepare("SELECT * FROM producto WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                if ($resultado->num_rows > 0) {
                    $fila = $resultado->fetch_assoc();
                    ?>
                    <form method="post" class="form-edit" action="">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($fila['id']); ?>">
                        <label>Nombre:</label>
                        <input type="text" name="nombre" required value="<?php echo htmlspecialchars($fila['nombre']); ?>">
                        <label>Precio:</label>
                        <input type="text" name="precio" required value="<?php echo htmlspecialchars($fila['precio']); ?>">
                        <label>Cantidad:</label>
                        <input type="text" name="cantidad" required value="<?php echo htmlspecialchars($fila['cantidad']); ?>">
                        <button type="submit" name="actualizar">Actualizar</button>
                    </form>
                    <?php
                } else {
                    echo "<p>No se encontró ningún producto con ese ID.</p>";
                }
                $stmt->close();
            } else {
                echo "<p>Error al preparar la consulta: " . $conn->error . "</p>";
            }
        }
        $conn->close();
        ?>

        <a href="Reservado.html" class="btn-volver">Ir al Inicio</a>
    </div>
</body>
</html>
