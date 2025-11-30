<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }

    $pid = $_GET['pid'];

    include 'componentes/add_wishlist.php';
    include 'componentes/add_cart.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Detalles del producto</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Detalles del producto</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Detalles del producto</span>
        </div>
    </div>
    <section class="view_page">
        <div class="heading">
            <h1>Detalles del producto</h1>
            <img src="image/separator-img.png">
        </div>
        <?php 
            if($_GET['pid']){
                $pid = $_GET['pid'];
                $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                $select_products->execute([$pid]);

                if($select_products->rowCount() > 0){
                    while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){

                    
        ?>
        <form action="" method="post" class="box">
            <div class="img-box">
                <img src="upload_files/<?= $fetch_products['image']; ?>">
            </div>
            <div class="detail">
                <?php if($fetch_products['stock'] > 9){ ?>
                    <span class="stock" style="color: green;">En stock</span>
                <?php }elseif($fetch_products['stock'] == 0){ ?>
                     <span class="stock" style="color: red;">Agotado</span>
                <?php }else{ ?>
                    <span class="stock" style="color: red;">Date prisa, solo <?= $fetch_products['stock']; ?></span>
                <?php } ?>
                <p class="price">$<?= $fetch_products['price']; ?>/-</p>
                <div class="name"><?= $fetch_products['name']; ?></div>
                <p class="product-detail"><?= $fetch_products['product_detail']; ?></p>
                <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">
                <div class="button">
                    <button type="submit" name="add_to_wishlist" class="btn">Añadir a lista de deseados <i class="bx bx-heart"></i></button>
                    <input type="hidden" name="qty" value="1" min="0" class="quantity">
                    <button type="submit" name="add_to_cart" class="btn">Añadir al carrito <i class="bx bx-cart"></i></button>
                </div>
            </div>
        </form>
        <?php 
                    }
                }
            }
        ?>
    </section>
    <div class="products">
        <div class="heading">
            <h1>Productos similares</h1>
            <p>Porque sabemos que te puede gustar algo más de nuestra colección</p>
            <img src="image/separator-img.png">
        </div>
        <?php include 'componentes/shop.php'; ?>
    </div>



















    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="/js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>