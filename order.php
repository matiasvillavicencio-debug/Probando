<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
        header('location:login.php');
    }


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de pedidos del usuario</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Mis pedidos</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Mis pedidos</span>
        </div>
    </div>
    <div class="orders">
        <div class="heading">
            <h1>Mis pedidos</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <?php 
                $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY date DESC");
                $select_orders->execute([$user_id]);

                if($select_orders->rowCount() > 0){
                    while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
                        $product_id = $fetch_orders['product_id'];

                        $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                        $select_products->execute([$product_id]);

                        if($select_products->rowCount() > 0){
                            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){

                            
            ?>
            <div class="box" <?php if($fetch_orders['status'] == 'canceled'){echo 'style = "border:2px solid red"';} ?>>
            <a href="view_order.php?get_id=<?= $fetch_orders['id']; ?>">
            <img src="upload_files/<?= $fetch_products['image']; ?>" class="image">
            <p class="date"> <i class="bx bxs-calender-alt"></i> <?= $fetch_orders['date']; ?></p>
            <div class="content">
                <img src="image/shape-19.png" class="shap">
                
                <div class="row">
                    <h3 class="name"><?= $fetch_products['name']; ?></h3>
                    <p class="price">Precio : $<?= $fetch_products['price']; ?>/-</p>
                    <p class="status" style="color: <?php if($fetch_orders['status'] == 'delivered'){echo "green";}elseif($fetch_orders['status'] == 'cancled'){echo "red";}else{echo "orange";} ?>"><?= $fetch_orders['status']; ?></p>
                </div>
            </div>
            </a>               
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