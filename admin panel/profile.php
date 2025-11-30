<?php 
    include '../componentes/connect.php';

    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

    $select_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ?");
    $select_products->execute([$seller_id]);
    $total_products = $select_products->rowCount();

    $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ?");
    $select_orders->execute([$seller_id]);
    $total_orders = $select_orders->rowCount();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Perfil del vendedor</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <div class="main-container">
        <?php include '../componentes/admin_header.php'; ?>
    <section class="seller-profile">
        <div class="heading">
            <h1>Detalles del perfil</h1>
            <img src="../image/separator-img.png">
        </div>
        <div class="details">
            <div class="seller">
                <img src="../upload_files/<?= $fetch_profile['image']; ?>">
                <h3 class="name"><?= $fetch_profile['name']; ?></h3>
                <span>Vendedor</span>
                <a href="update.php" class="btn">Actualizar perfil</a>
            </div>
            <div class="flex">
                <div class="box">
                    <span><?= $total_products; ?></span>
                    <p>Productos totales</p>
                    <a href="view_product.php" class="btn">Mirar productos</a>
                </div>
                <div class="box">
                    <span><?= $total_orders; ?></span>
                    <p>Total de pedidos realizados</p>
                    <a href="admin_order.php" class="btn">Mirar pedidos</a>
                </div>
            </div>
        </div>
    </section>
    </div>









<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="../js/admin_script.js"></script>

<?php include '../componentes/alert.php'; ?>


</body>
</html>