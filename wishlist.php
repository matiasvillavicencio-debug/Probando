<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
    $user_id = $_COOKIE['user_id'];
    }else{
        header('location:login.php');
        exit;
    }

    include 'componentes/add_cart.php';

    if(isset($_POST['delete_item'])){

        $wishlist_id = $_POST['wishlist_id'];
        $wishlist_id = filter_var($wishlist_id, FILTER_SANITIZE_STRING);

        $verify_delete = $conn->prepare("SELECT * FROM `wishlist` WHERE id = ?");
        $verify_delete->execute([$wishlist_id]);

        if($verify_delete->rowCount() > 0){

          $delete_wishlist_id = $conn->prepare("DELETE FROM `wishlist` WHERE id = ?"); 
          $delete_wishlist_id->execute([$wishlist_id]);
          $succes_msg[] = 'Artículo eliminado de la lista de deseos'; 
        }else{
            $warning_msg[] = 'Artículo ya eliminado';
        }
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de mi lista de deseos</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Mi lista de deseos</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Mi lista de deseos</span>
        </div>
    </div>
    <div class="products">
        <div class="heading">
            <h1>Mi lista de deseos</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <?php
                $grand_total = 0; 

                $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
                $select_wishlist->execute([$user_id]);

                if($select_wishlist->rowCount() > 0){
                    while($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)){

                        $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                        $select_products->execute([$fetch_wishlist['product_id']]);

                        if($select_products->rowCount() > 0){
                            $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                        
            ?>
            <form action="" method="post" class="box <?php if($fetch_products['stock'] == 0){ echo "disabled";} ?>">
            <input type="hidden" name="wishlist_id" value="<?= $fetch_wishlist['id']; ?>">
            <img src="upload_files/<?= $fetch_products['image']; ?>" class="image">
            <?php if($fetch_products['stock'] > 9){?>
                <span class="stock" style="color: green;">En stock</span>
            <?php }elseif($fetch_products['stock'] == 0){ ?>
                <span class="stock" style="color: red;">Agotado</span>
            <?php }else{ ?>
                <span class="stock" style="color: red;">Date prisa, solo <?= $fetch_products['stock']; ?> </span>
            <?php } ?>
            <div class="content">
                <img src="image/shape-19.png" class="shap">
                <div class="button">
                    <div><h3><?= $fetch_products['name']; ?></h3></div>
                    <div>
                        <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                        <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="bx bxs-show"></a>
                        <button type="submit" name="delete_item" onclick="return confirm('¿Deseas eliminarlo de tu lista?');"><i class="bx bx-x"></i></button>
                    </div>
                </div>
                <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">
                <div class="flex">
                    <p class="price">Precio $<?= $fetch_products['price']; ?>/-</p>
                </div>
                <div class="flex">
                    <input type="hidden" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty">
                    <a href="checkout.php?get_id=<?= $fetch_products['id']; ?>" class="btn">Comprar</a>
                </div>
            </div>
            </form>
            <?php 
                    $grand_total+= $fetch_wishlist['price'];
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
    </div>



















    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>