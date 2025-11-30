<?php 
include 'componentes/connect.php';

if(isset($_COOKIE['user_id'])){
    $user_id = $_COOKIE['user_id'];
}else{
    header('location:login.php');
    exit;
}

$select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

$select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
$select_orders->execute([$user_id]);
$total_orders = $select_orders->rowCount();

$select_message = $conn->prepare("SELECT * FROM `message` WHERE user_id = ?");
$select_message->execute([$user_id]);
$total_message = $select_message->rowCount();


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de perfil de usuario</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Perfil</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Perfil</span>
        </div>
    </div>
    <section class="profile">
        <div class="heading">
            <h1>Detalles del perfil</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="details">
            <div class="user">
                <img src="upload_files/<?= $fetch_profile['image']; ?>">
                <h3><?= $fetch_profile['name']; ?></h3>
                <p>Usuario</p>
                <a href="update.php" class="btn">Actualizar perfil</a>
            </div>
            <div class="box-container">
                <div class="box">
                    <div class="flex">
                        <i class="bx bxs-folder-minus"></i>
                        <h3><?= $total_orders; ?></h3>
                    </div>
                    <a href="order.php" class="btn">Mirar pedidos</a>
                </div>
                <div class="box">
                    <div class="flex">
                        <i class="bx bxs-chat"></i>
                        <h3><?= $total_message; ?></h3>
                    </div>
                    <a href="message.php" class="btn">Mirar mensajes</a>
                </div>
            </div>
        </div>
    </section>



    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="/js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>