<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }

    include 'componentes/add_wishlist.php';
    include 'componentes/add_cart.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Buscar producto</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Resultados</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Resultados</span>
        </div>
    </div>
    
    <div class="products">
        <div class="heading">
            <h1>Resultados de búsqueda</h1>
            <img src="image/separator-img.png">
        </div>

        <div class="box-container">
            <?php 

                if(isset($_POST['search_product']) || isset($_POST['search_product_btn'])){

                    $search_products = $_POST['search_product'];

                    $select_products = $conn->prepare(
                        "SELECT * FROM `products` 
                         WHERE name LIKE ? 
                         AND status = ?"
                    );

                    $search_value = "%$search_products%";
                    $select_products->execute([$search_value, 'active']);

                    if($select_products->rowCount() > 0){

                        while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){

                            $product_id = $fetch_products['id'];
            ?>

            <form action="" method="post" class="box <?php if($fetch_products['stock'] == 0){echo 'disabled';} ?>">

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

                    <div class="button">
                        <div>
                            <h3 class="name"><?= $fetch_products['name']; ?></h3>
                        </div>
                        <div>
                            <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                            <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>
                            <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="bx bxs-show"></a>
                        </div>
                    </div>

                    <p class="price">Precio $<?= $fetch_products['price']; ?></p>

                    <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">

                    <div class="flex-btn">
                        <a href="checkout.php?get_id=<?= $fetch_products['id']; ?>" class="btn">Comprar</a>
                        <input type="number" name="qty" required min="1" value="1" max="99" class="qty box">
                    </div>
                </div>

            </form>

            <?php 
                        }
                    }else{
                        echo '
                        <div class="empty">
                            <p>No se encontraron productos</p>
                        </div>
                        ';
                    }

                }else{
                    echo '
                    <div class="empty">
                        <p>Por favor, realiza una búsqueda</p>
                    </div>
                    ';
                }
            ?>
        </div>
    </div>

    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="/js/user_script.js"></script>
    <?php include 'componentes/alert.php'; ?>

</body>
</html>
