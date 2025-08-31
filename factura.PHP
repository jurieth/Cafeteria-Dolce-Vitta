<?php
$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$metodo_pago = $_POST['metodo_pago'] ?? '';
$productos_json = $_POST['productos'] ?? '[]';
$productos = json_decode($productos_json, true);
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Factura de Pedido</title>
<style>
  /* aquí pegas TODO el mismo CSS que ya tienes sin cambiar nada */
</style>
</head>
<body>

<div class="factura-container">
  <h1>Factura de Pedido</h1>
  <h2>Pedido #: <?php echo 'PED' . rand(100000, 999999); ?></h2>

  <div class="info">
    <p><strong>Cliente:</strong> <?php echo htmlspecialchars($nombre); ?></p>
    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono); ?></p>
    <p><strong>Dirección de envío:</strong> <?php echo htmlspecialchars($direccion); ?></p>
    <p><strong>Método de pago:</strong> <?php echo htmlspecialchars($metodo_pago); ?></p>
  </div>

  <table>
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio unitario (L.)</th>
        <th>Subtotal (L.)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($productos as $producto): 
        $subtotal = $producto['cantidad'] * $producto['precio'];
        $total += $subtotal;
      ?>
        <tr>
          <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
          <td><?php echo $producto['cantidad']; ?></td>
          <td><?php echo number_format($producto['precio'], 2); ?></td>
          <td><?php echo number_format($subtotal, 2); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p class="total">Total a pagar: L. <?php echo number_format($total, 2); ?></p>
</div>

</body>
</html>