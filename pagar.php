<?php
    session_start();
    include 'global/config.php';
    include 'global/conexion.php';
    include 'carrito.php';
    include 'templates/nav.php'
?>

<?php
if ($_POST) {
    $total = 0;
    $Correo = $_POST['email'];
    
    // Calcular el total de la venta
    foreach ($_SESSION['CARRITO'] as $indice => $producto) {
        $total = $total + ($producto['PRECIO'] * $producto['CANTIDAD']);
    }

    // Insertar la venta en la tabla tblventas
    $sentencia = $pdo->prepare("INSERT INTO `tb_ventas` 
                                (`id_venta`, `fecha`, `correo`, `total`) 
                                VALUES (NULL, NOW(), :correo, :total);");

    $sentencia->bindParam(":correo", $Correo);
    $sentencia->bindParam(":total", $total);
    $sentencia->execute();

    // Obtener el ID de la última venta insertada
    $idVenta = $pdo->lastInsertId();

    // Insertar los detalles de la venta en la tabla tbldetallesventa
    foreach ($_SESSION['CARRITO'] as $indice => $producto) {
        $sentencia = $pdo->prepare("INSERT INTO 
            `tb_detallesventas` (`id_dtll_venta`, `id_venta`, `id_product`, `precio_unitario`, `cantidad`) 
            VALUES (NULL, :id_venta, :id_product, :precio_unitario, :cantidad);");

        $sentencia->bindParam(":id_venta", $idVenta);
        $sentencia->bindParam(":id_product", $producto['ID']);
        $sentencia->bindParam(":precio_unitario", $producto['PRECIO']);
        $sentencia->bindParam(":cantidad", $producto['CANTIDAD']);
        $sentencia->execute();
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="jumbotron text-center">
        <h1 class="display-4">¡Ehorabuena! Su compa ha sido exitosa</h1>
        <hr class="my-4">
        <p class="lead"> A finalizado su compra, su total de pagar es:
            <h4>$<?php echo number_format($total,2); ?></h4>
        </p>
        <p>Se le enviara su recibo en un instante <br/>
        <strong>(Para aclaraciones: papeleria.merceria.arcoiris@gmail.com)</strong>
        </p>
        <br>
        <a class="btn btn-primary btn-lg" href="inicio.php">Volver al inicio</a>
    </div>
    <?php unset($_SESSION['CARRITO']); ?>
</body>
</html>

