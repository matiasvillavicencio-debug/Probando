<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }

    if(isset($_GET['get_id'])){
        $get_id = $_GET['get_id'];
    }else{
        $get_id = '';
        header('location:order.php');
    }

    if(isset($_POST['cancle'])){

        $update_order = $conn->prepare("UPDATE `orders` SET status = ? WHERE id = ?");
        $update_order->execute(['cancled', $get_id]);

        header('location:order.php');
    }


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Detalles del pedido</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Detalles del pedido</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Detalles del pedido</span>
        </div>
    </div>

    <div class="order-detail">
        <div class="heading">
            <h1>Detalles de mi pedido</h1>
            <p>Aquí puedes ver toda la información relacionada con tu compra</p>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <?php 
                $grand_total = 0;
                $select_order = $conn->prepare("SELECT * FROM `orders` WHERE id = ? LIMIT 1");
                $select_order->execute([$get_id]);

                if($select_order->rowCount() > 0){
                    
                    while($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)){
                        $select_product = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
                        $select_product->execute([$fetch_order['product_id']]);
                        if($select_product->rowCount() > 0){
                            while($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)){
                                $sub_total = ($fetch_order['price']* $fetch_order['qty']);
                                $grand_total += $sub_total;
                            
            ?>
            <div class="box">
                <div class="col">
                    <p class="title"> <i class="bx bxs-calendar-alt"></i><?= $fetch_order['date']; ?> </p>
                    <img src="upload_files/<?= $fetch_product['image']; ?>" class="image">
                    <p class="price">$<?= $fetch_product['price']; ?>/-</p>
                    <h3 class="name"><?= $fetch_product['name']; ?></h3>
                    <p class="grand-total">Importe total a pagar : <span>$<?= $grand_total; ?>/-</span></p>
                </div>
                <div class="col">
                    <p class="title">Dirección de envio</p>
                    <p class="user"><i class="bx bxs-user"></i><?= $fetch_order['name']; ?></p>
                    <p class="user"><i class="bx bxs-phone"></i><?= $fetch_order['number']; ?></p>
                    <p class="user"><i class="bx bxs-envelope"></i><?= $fetch_order['email']; ?></p>
                    <p class="user"><i class="bx bxs-map"></i><?= $fetch_order['address']; ?></p>
                    <p class="status" style="color: <?php if($fetch_order['status'] == 'delivered'){echo "green";}elseif($fetch_order['status'] == 'cancled'){echo "red";}else{echo "orange";} ?>"><?= $fetch_order['status']; ?></p>
                    <?php if($fetch_order['status'] == 'cancled'){ ?>
                     <a href="checkout.php?get_id=<?= $fetch_product['id']; ?>" class="btn" style="line-height: 3;">Volver a pedir</a>
                    <?php }else{ ?>
                    <form action="" method="post" >
                        <button type="submit" name="cancle" class="btn" onclick="return confirm('¿Desea cancelar este producto?');">Cancelar</button>
                    </form>
                    <?php } ?>
                </div>
            </div>
            <?php 
                            }
                        }
                    }
                }else{
                    echo '<p class="empty">Aún no se ha realizado ningún pedido</p>';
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