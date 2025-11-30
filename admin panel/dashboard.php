<?php 
    include '../componentes/connect.php';

    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <div class="main-container">
        <?php include '../componentes/admin_header.php'; ?>
    <section class="dashboard">
        <div class="heading">
            <h1>Dashboard</h1>
            <img src="../image/separator-img.png">
        </div>
        <div class="box-container">
            <div class="box">
                <h3>¡Bienvenido!</h3>
                <p><?= $fetch_profile['name']; ?></p>
                <a href="update.php" class="btn">Actualizar perfil</a>
            </div>
            <div class="box">
                <?php 
                  $select_message = $conn->prepare("SELECT * FROM `message`");
                  $select_message->execute();
                  $number_of_msg = $select_message->rowCount();
                ?>
                <h3><?= $number_of_msg; ?></h3>
                <p>Mensajes no leído</p>
                <a href="admin_message.php" class="btn">Ver mensaje</a>
            </div>
            <div class="box">
                <?php 
                  $select_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ?");
                  $select_products->execute([$seller_id]);
                  $number_of_products = $select_products->rowCount();
                ?>
                <h3><?= $number_of_products; ?></h3>
                <p>Productos añadidos</p>
                <a href="add_product.php" class="btn">Añadir producto</a>
            </div>
            <div class="box">
                <?php 
                  $select_active_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ? AND status = ?");
                  $select_active_products->execute([$seller_id, 'active']);
                  $number_of_active_products = $select_active_products->rowCount();
                ?>
                <h3><?= $number_of_active_products; ?></h3>
                <p>Productos activos totales</p>
                <a href="view_product.php" class="btn">Productos activos</a>
            </div>
            <div class="box">
                <?php 
                  $select_deactive_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ? AND status = ?");
                  $select_deactive_products->execute([$seller_id, 'deactive']);
                  $number_of_deactive_products = $select_deactive_products->rowCount();
                ?>
                <h3><?= $number_of_deactive_products; ?></h3>
                <p>Productos desactivados totales</p>
                <a href="view_product.php" class="btn">Productos desactivados</a>
            </div>
            <div class="box">
                <?php 
                  $select_users = $conn->prepare("SELECT * FROM `users`");
                  $select_users->execute();
                  $number_of_users = $select_users->rowCount();
                ?>
                <h3><?= $number_of_users; ?></h3>
                <p>Cuentas del usuario</p>
                <a href="user_account.php" class="btn">Ver usuarios</a>
            </div>
            <div class="box">
                <?php 
                  $select_sellers = $conn->prepare("SELECT * FROM `sellers`");
                  $select_sellers->execute();
                  $number_of_sellers = $select_sellers->rowCount();
                ?>
                <h3><?= $number_of_sellers; ?></h3>
                <p>Cuenta de vendedores</p>
                <a href="user_account.php" class="btn">Ver vendedores</a>
            </div>
            <div class="box">
                <?php 
                  $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ?");
                  $select_orders->execute([$seller_id]);
                  $number_of_orders = $select_orders->rowCount();
                ?>
                <h3><?= $number_of_orders; ?></h3>
                <p>Pedidos totales realizados</p>
                <a href="admin_order.php" class="btn">Pedidos totales</a>
            </div>
            <div class="box">
                <?php 
                  $select_confirm_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ? AND status = ?");
                  $select_confirm_orders->execute([$seller_id, 'en proceso']);
                  $number_of_confirm_orders = $select_confirm_orders->rowCount();
                ?>
                <h3><?= $number_of_confirm_orders; ?></h3>
                <p>Total de pedidos confirmados</p>
                <a href="admin_order.php" class="btn">Confirmar pedidos</a>
            </div>
            <div class="box">
                <?php 
                  $select_canceled_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ? AND status = ?");
                  $select_canceled_orders->execute([$seller_id, 'Cancelado']);
                  $number_of_canceled_orders = $select_canceled_orders->rowCount();
                ?>
                <h3><?= $number_of_confirm_orders; ?></h3>
                <p>Total de pedidos cancelados</p>
                <a href="admin_order.php" class="btn">Pedidos cancelados</a>
            </div>
        </div>
    </section>
    </div>









<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="../js/admin_script.js"></script>

<?php include '../componentes/alert.php'; ?>


</body>
</html>