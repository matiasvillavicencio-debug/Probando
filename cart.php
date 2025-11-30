<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = 'location:login.php';
    }

    if(isset($_POST['update_cart'])){

        $cart_id = $_POST['cart_id'];
        $cart_id = filter_var($cart_id, FILTER_SANITIZE_STRING);

        $qty = $_POST['qty'];
        $qty = filter_var($qty, FILTER_SANITIZE_STRING);

        $update_qty = $conn->prepare("UPDATE `cart` SET qty = ? WHERE id = ?");
        $update_qty->execute([$qty, $cart_id]);

        $succes_msg[] = 'Cantidad del carrito actualizada correctamente';
    }

    if(isset($_POST['delete_item'])){
        $cart_id = $_POST['cart_id'];
        $cart_id = filter_var($cart_id, FILTER_SANITIZE_STRING);

        $verify_delete_item = $conn->prepare("SELECT * FROM `cart` WHERE id = ?");
        $verify_delete_item->execute([$cart_id]);

        if($verify_delete_item->rowCount() > 0){

            $delete_cart_id = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
            $delete_cart_id->execute([$cart_id]);

            $succes_msg[] = 'Artículo del carrito eliminado correctamente';
        }else{
            $warning_msg[] = 'Artículo del carrito ya eliminado';
        }
    }

    if(isset($_POST['empty_cart'])){

        $verify_empty_item = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
        $verify_empty_item->execute([$user_id]);

        if($verify_empty_item->rowCount() > 0){

            $delete_cart_id = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
            $delete_cart_id->execute([$user_id]);

            $succes_msg[] = 'Vaciar el carrito correctamente';
        }else{
            $warning_msg[] = 'Tu carrito ya está vacío.';
        }

    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Carrito de compras</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Carrito</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Carrito</span>
        </div>
    </div>
    <div class="products">
        <div class="heading">
            <h1>Mi carrito de compras</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <?php 
                $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                $select_cart->execute([$user_id]);
                $grand_total = 0;

                if($select_cart->rowCount() > 0){
                    while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                        $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                        $select_products->execute([$fetch_cart['product_id']]);

                        if($select_products->rowCount() > 0){
                            $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                        
            ?>
            <form action="" method="post" class="box <?php if($fetch_products['stock'] == 0){echo 'disabled';} ?>">
                <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
                <img src="upload_files/<?= $fetch_products['image']; ?>" class="image">
                <?php if($fetch_products['stock'] > 9){ ?>
                    <span class="stock" style="color: green;">En stock</span>
                <?php }elseif($fetch_products['stock'] == 0){ ?>
                    <span class="stock" style="color: red;">Agotado</span>
                <?php }else{ ?>
                    <span class="stock" style="color: red;">Date prisa, solo <?= $fetch_products['stock']; ?></span>
                <?php } ?>
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h3 class="name"><?= $fetch_products['name']; ?></h3>
                    <div class="flex-btn">
                        <p class="price">Precio $<?= $fetch_products['price']; ?>/-</p>
                        <input type="number" name="qty" required min="1" value="<?= $fetch_cart['qty']; ?>" max="99" maxlength="2" class="box qty">
                        <button type="submit" name="update_cart" class="bx bxs-edit fa-edit box"></button>
                    </div>
                    <div class="flex-btn">
                        <p class="sub-total">Sub total : <span>$<?= $sub_total = ($fetch_cart['qty'] *$fetch_cart['price']); ?></span></p>
                        <button type="submit" name="delete_item" class="btn" onclick="return confirm('¿Desea eliminar este producto de su carrito?');">Borrar</button>
                    </div>
                </div>
            </form>
            <?php 
                        $grand_total += $sub_total; 
                        }else{
                            echo '
                <div class="empty">
                    <p>¡No se encontraron productos!</p>
                </div>
                    ';
                        }
                    }
                }else{
                    echo '
                <div class="empty">
                    <p>¡No hay productos añadidos!</p>
                </div>
                    ';
                }
            ?>
        </div>
        <?php if($grand_total != 0){ ?>
            <div class="cart-total">
                <p>Importe total a pagar : <span> $ <?= $grand_total; ?>/-</span></p>
                <div class="button">
                    <form action="" method="post" >
                        <button type="submit" name="empty_cart" class="btn" onclick="return confirm('¿Estás seguro de vaciar tu carrito?');">Vaciar carrito</button>
                    </form>
                    <a href="checkout.php" class="btn">Pasar por la caja</a>
                </div>
            </div>
        <?php } ?>
    </div>


    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="/js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>