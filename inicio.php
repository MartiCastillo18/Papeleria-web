<?php
    session_start();
    include 'global/config.php';
    include 'global/conexion.php';
    include 'carrito.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style> 
            /* Estilos galeria */
        .gallery{
            display:flex;
            justify-content: center;
            align-items: flex-end;
            margin-top: 100px;
        }
        .gallery a{
            position: relative;
            margin: 10px;
        }
        .gallery img{
            width: 200px;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .gallery img:hover{
            transform: scale(1.1);
            background-image: #b5d3eb;
        }
        .gallery span{ 
            position: absolute ;
            top:-18%;
            left: 50%;
            transform: translateX(-50%); 
            color: rgb(14, 15, 32);
            font-size: 20px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(51, 51, 51, 0.5), 0 0 10px rgba(255, 255, 255, 0.5);
            z-index: 1;
            font-size: 15;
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
        <br>
        <br>
        <h1><center>Categorias de Productos</center></h1>
            <div class="gallery">
            <a href="escolares.php">
                <img src="pictures/escolares.jpg" alt="Imagen 1">
                <span>Escolares</span>
                </a>
            <a href="oficina.php" >
                <img src="pictures/oficina.jpg" class="col" alt="Imagen 1">
                <span>Oficina</span>
                </a>
            <a href="merceria.php">
                <img src="pictures/merceria.jfif" class="col" alt="Imagen 1">
                <span>Merceria</span>
                </a>
            <a href="artc_fiesta.php">
                <img src="pictures/fiesta.jpg" class="col" alt="Imagen 1">
                <span>Art. Fiesta</span>
                </a>
            </div><br>
        
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24159.300308778667!2d-97.53191760206865!3d25.82660934756437!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x866feb936ba6a877%3A0x36c744f5306f1f59!2sPapeler%C3%ADa%20Mercer%C3%ADa%20y%20Novedades%20Arcoiris!5e0!3m2!1ses-419!2smx!4v1682987207442!5m2!1ses-419!2smx" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <br>
    </main>
    <footer>
            <?php include 'templates/footer.php' ?>
    </footer>
</body>
</html>
