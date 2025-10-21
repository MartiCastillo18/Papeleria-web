<?php
    include 'global/config.php';
    include 'global/conexion.php';
    session_start();
    include 'carrito.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .container-items {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); 
        gap: 30px;
        max-width: 1550px; 
        margin: 0 auto; 
        padding: 20px;
        }

        .item {
        border-radius: 10px;
        background-color: #fff;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s;
        }

        .item:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        transform: translateY(-5px);
        }

        .item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
        transition: all 0.5s;
        }

        .item:hover img {
        transform: scale(1.1);
        }

        .info-product {
        padding: 15px 20px;
        line-height: 1.6;
        display: flex;
        flex-direction: column;
        gap: 10px;
        }

        .price {
        font-size: 18px;
        font-weight: 900;
        }

        .info-product button {
        border: none;
        background-color: #000;
        color: #fff;
        padding: 12px;
        cursor: pointer;
        border-radius: 5px;
        transition: 0.3s;
        }

        .info-product button:hover {
        background-color: #333;
        }
    </style>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <header>
        <?php
            include 'templates/nav.php';
        ?>
    </header>
    <main>
        <h1>Poductos Articulos de fiesta</h1>
        <?php
        $id_categoria = 4; 

        $sentencia = $pdo->prepare("
            SELECT p.*, c.categoria
            FROM tb_productos p
            JOIN tb_categorias c ON p.id_categoria = c.id_categoria
            WHERE p.id_categoria = :id_categoria
        ");
        $sentencia->bindParam(":id_categoria", $id_categoria, PDO::PARAM_INT);
        $sentencia->execute();
        $listaProductos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        //print_r($listaProductos);
        ?>

        <div class="container-items">
        <div class="container-items">
        <?php foreach($listaProductos as $producto){ ?>
            <div class="item">
                <figure>
                    <img
                        src="<?php echo $producto['imagen']; ?>"
                        alt="<?php echo $producto['producto']; ?>"
                    />
                </figure>
                <div class="info-product">
                    <h2><?php echo $producto['producto']; ?></h2>
                    <p class="price">$<?php echo number_format($producto['precio'], 2); ?></p>

                    <form action="" method="post">
                        <input type="hidden" name="id" value="<?php echo openssl_encrypt($producto['id_product'], COD, KEY); ?>">
                        <input type="hidden" name="nombre" value="<?php echo openssl_encrypt($producto['producto'], COD, KEY); ?>">
                        <input type="hidden" name="precio" value="<?php echo openssl_encrypt($producto['precio'], COD, KEY); ?>">
                        <input type="hidden" name="cantidad" value="<?php echo openssl_encrypt(1, COD, KEY); ?>">
                        <button type="submit" name="btnAccion" value="Agregar">Añadir al carrito</button>
                    </form>

                </div>
            </div>
        <?php } ?>
        </div>
    </main>
    <footer>
        <?php include 'templates/footer.php' ?>
    </footer>
</body>
</html>