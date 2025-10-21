<?php
$mensaje= "";
    //Mostrar ID del producto
    if(isset($_POST['btnAccion']))
    {
        switch($_POST['btnAccion'])
        {
            case 'Agregar':
            if(is_numeric(openssl_decrypt($_POST['id'], COD, KEY))){
                $ID= openssl_decrypt($_POST['id'], COD, KEY);
                $mensaje.="OK ID correcto".$ID. "<br/>";

            }else{
                $mensaje.= "ID incorrecto".$ID. "<br/>";}
            //Mostrar nombre del producto
            if(is_string(openssl_decrypt($_POST['nombre'], COD, KEY))){
                $NOMBRE= openssl_decrypt($_POST['nombre'], COD, KEY);
                $mensaje.="Ok NOMBRE ".$NOMBRE."<br/>";
            }else{ $mensaje.="Algo pasa con el nombre"."<br/>"; break;}

            //Mostrar cantidad del producto
            if(is_string(openssl_decrypt($_POST['cantidad'], COD, KEY))){
                $CANTIDAD= openssl_decrypt($_POST['cantidad'], COD, KEY);
                $mensaje.="Ok CANTIDAD ".$CANTIDAD."<br/>";
            }else{ $mensaje.="Algo pasa con la cantidad"."<br/>"; break;}

            //Mostrar precio del producto
            if(is_string(openssl_decrypt($_POST['precio'], COD, KEY))){
                $PRECIO= openssl_decrypt($_POST['precio'], COD, KEY);
                $mensaje.="Ok PRECIO ".$PRECIO."<br/>";
            }else{ $mensaje.="Algo pasa con precio"."<br/>"; break;}

            if(!isset($_SESSION['CARRITO'])){
                $producto=array(
                    'ID'=>$ID,
                    'NOMBRE'=>$NOMBRE,
                    'CANTIDAD'=> $CANTIDAD,
                    'PRECIO'=>$PRECIO
                );
                $_SESSION['CARRITO'][0]=$producto;
            } else {
                $encontrado = false;
            
                // Buscar si el producto ya está en el carrito
                foreach ($_SESSION['CARRITO'] as $indice => $prod) {
                    if ($prod['ID'] == $ID) {
                        // El producto ya existe, actualiza la cantidad
                        $_SESSION['CARRITO'][$indice]['CANTIDAD'] += $CANTIDAD;
                        $encontrado = true;
                        break;
                    }
                }
            
                // Si el producto no se encontró en el carrito, agrégalo
                if (!$encontrado) {
                    $producto=array(
                        'ID'=> $ID,
                        'NOMBRE'=> $NOMBRE,
                        'CANTIDAD'=> $CANTIDAD,
                        'PRECIO'=> $PRECIO
                    );
                    $_SESSION['CARRITO'][] = $producto;
                }
            }
            
            //$mensaje = print_r($_SESSION, true);
            break;

            case "Eliminar":
            // Código para eliminar productos
            if (is_numeric(openssl_decrypt($_POST['id'], COD, KEY))) {
                $ID = openssl_decrypt($_POST['id'], COD, KEY);
                $mensaje .= "OK ID correcto" . $ID . "<br/>";

                foreach ($_SESSION['CARRITO'] as $indice => $producto) {
                    if (isset($producto['ID']) && $producto['ID'] == $ID) {
                        unset($_SESSION['CARRITO'][$indice]);
                        echo "<script>alert('Elemento borrado...');</script>";
                    }
                }
            } else {
                $mensaje .= "ID incorrecto" . $ID . "<br/>";
            }
            break;
            
        }
    }
?>