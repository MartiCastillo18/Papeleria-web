<?php
include 'global/config.php';
session_start();
include 'carrito.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
    main {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 0;
    }

    .carrito-container {
    width: 90%;
    max-width: 1800px; /* Limita el ancho total */
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
    }

    .carrito-container h3 {
    
    margin-bottom: 25px;
    }

    .table {
    margin: 0 auto;
    }

    .alert-success {
    margin-top: 20px;
    }

    .btn-lg {
    width: 100%;
    margin-top: 15px;
    }
    </style>

</head>
<body>
    <header>
        <?php
            include 'templates/nav.php';
        ?>
    </header>
    <main>
    <br>
    <div class="carrito-container">
    <h3>Lista del carrito</h3>
    <?php if(!empty($_SESSION['CARRITO'])) { ?>
    <table class="table table-light table-bordered">
        <tbody>
            <tr>
                <th width="40%">Descripcion</th>
                <th width="15%" class="text-center">Cantidad</th>
                <th width="20%" class="text-center">Precio</th>
                <th width="5%" >--</th>
            </tr>
            

            <?php $total = 0; ?>
            <?php foreach($_SESSION['CARRITO'] as $indice => $producto){ ?>
            <tr>
                <td width="40%"><?php echo isset($producto['NOMBRE']) ? $producto['NOMBRE'] : ''; ?></td> 
                <td width="15%" class="text-center"><?php echo isset($producto['CANTIDAD']) ? $producto['CANTIDAD'] : ''; ?></td> 
                <td width="20%" class="text-center">$<?php echo isset($producto['PRECIO']) ? $producto['PRECIO'] : ''; ?></td>
                <td width="5%">
                    
                <form action="" method="post">
                <input type="hidden" 
                name="id" 
                id="id" 
                value="<?php echo openssl_encrypt($producto['ID'], COD, KEY); ?>">
                
                    <button 
                    class="btn btn-danger" 
                    type="submit"
                    name="btnAccion"
                    value="Eliminar"
                    >Eliminar</button>
                </form>
            </td>
            </tr>
            <?php $total = $total + (isset($producto['PRECIO']) && isset($producto['CANTIDAD']) ? $producto['PRECIO'] * $producto['CANTIDAD'] : 0); ?>
            <?php }?>
            <tr>
                <td colspan="3" align="right"><h3>Total</h3></td>
                <td align="right"><h3>$<?php echo number_format($total, 2); ?></h3></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5"> 
                <form action="pagar.php" method="post">
                <div class="alert alert-success" role="alert">
                    <div class="form-group">
                        <label for="my-input">Correo de contacto: </label>
                        <input id="email" 
                        class="form-control" 
                        type="email" name="email"
                        placeholder="Por favor escribe tu correo"
                        required>
                    </div>
                    <small id="emailHelp"
                    class="form-text text-muted">
                    Los productos se enviaran a este correo
                    </small>
                </div>
                    <button class="btn btn-primary btn-lg" type="submit"
                    name="btnAccion"
                    value="proceder"
                    >Pagar</button>
                </form>
                </td>
            </tr>

        </tbody>
    </table>
    
    <?php }else{ ?>
    <div class="alert alert-success" role="alert">
        No hay productos en el carrito...
    </div>
    <?php } ?>
    </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>