<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
        header('location:login.php');
    }

    if(isset($_POST['place_order'])){

        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $number = $_POST['number'];
        $number = filter_var($number, FILTER_SANITIZE_STRING);

        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_STRING);

        $address = $_POST['flat'].', '.$_POST['street'].', '.$_POST['city'].', '.$_POST['country'].', '.$_POST['pin'];
        $address = filter_var($address, FILTER_SANITIZE_STRING);

        $address_type = $_POST['address_type'];
        $address_type = filter_var($address_type, FILTER_SANITIZE_STRING);

        $method = $_POST['method'];
        $method = filter_var($method, FILTER_SANITIZE_STRING);

        $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
        $verify_cart->execute([$user_id]);

        if(isset($_GET['get_id'])){

            $get_product = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
            $get_product->execute([$_GET['get_id']]);

            if($get_product->rowCount() > 0){
                while($fetch_p = $get_product->fetch(PDO::FETCH_ASSOC)){
                    $seller_id = $fetch_p['seller_id'];

                    $insert_order = $conn->prepare("INSERT INTO `orders`(id, user_id, seller_id, name, number, email, address, address_type, method, product_id, price, qty) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
                    $insert_order->execute([uniqid(), $user_id, $seller_id, $name, $number, $email, $address, $address_type, $method, $fetch_p['id'], $fetch_p['price'], 1]);

                    header('location:order.php');
                }
            }else{
                $warning_msg[] = 'Algo salió mal';
            }
        }elseif($verify_cart->rowCount() > 0){
            while($f_cart = $verify_cart->fetch(PDO::FETCH_ASSOC)){
                $s_products = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
                $s_products->execute([$f_cart['product_id']]);
                $f_product = $s_products->fetch(PDO::FETCH_ASSOC);

                $seller_id = $f_product['seller_id'];
                
                $insert_order = $conn->prepare("INSERT INTO `orders`(id, user_id, seller_id, name, number, email, address, address_type, method, product_id, price, qty) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
                    $insert_order->execute([uniqid(), $user_id, $seller_id, $name, $number, $email, $address, $address_type, $method, $f_cart['product_id'], $f_cart['price'], $f_cart['qty']]);
            }
            if($insert_order){

                $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
                $delete_cart->execute([$user_id]);
                header('location:order.php');
            }
        }else{
            $warning_msg[] = 'Algo salió mal';
        }
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Verificar pedido</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Verificar pedido</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Verificar pedido</span>
        </div>
    </div>
    <div class="checkout">
        <div class="heading">
            <h1>Resumen del pago</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="row">
            <form action="" method="post" class="register">
                <input type="hidden" name="p_id" value="<?= $get_id; ?>">
                <h3>Detalles de facturación</h3>
                <div class="flex">
                    <div class="box">
                        <div class="input-field">
                            <p>Tu nombre <span>*</span></p>
                            <input type="text" name="name" required maxlength="50" placeholder="Ingresa tu nombre" class="input">
                        </div>
                        <div class="input-field">
                            <p>Tu número <span>*</span></p>
                            <input type="number" name="number" required maxlength="10" placeholder="Ingresa tu número de telefono" class="input">
                        </div>
                        <div class="input-field">
                            <p>Tu email <span>*</span></p>
                            <input type="email" name="email" required maxlength="50" placeholder="Ingresa tu email" class="input">
                        </div>
                        <div class="input-field">
                            <p>Método de pago <span>*</span></p>
                            <select name="method" class="input">
                                <option value="Pagar con delivery">Pagar con delivery</option>
                                <option value="Tarjeta de crédito o débito">Tarjeta de crédito o débito</option>
                                <option value="Banco en línea">Banco en línea</option>
                                <option value="Mercado Pago">Mercado Pago</option>
                                <option value="Modo">Modo</option>
                            </select>
                        </div>
                        <div class="input-field">
                            <p>Tipo de dirección <span>*</span></p>
                            <select name="address_type" class="input">
                                <option value="Hogar">Hogar</option>
                                <option value="Oficina">Oficina</option>
                            </select>
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Dirección Línea 01 <span>*</span></p>
                            <input type="text" name="flat" required maxlength="50" placeholder="Por ejemplo, el nombre del piso o del edificio" class="input">
                        </div>
                        <div class="input-field">
                            <p>Dirección Línea 02 <span>*</span></p>
                            <input type="text" name="street" required maxlength="50" placeholder="Por ejemplo, el nombre de una calle" class="input">
                        </div>
                        <div class="input-field">
                            <p>Nombre de la ciudad <span>*</span></p>
                            <input type="text" name="city" required maxlength="50" placeholder="Por ejemplo, el nombre de una ciudad" class="input">
                        </div>
                        <div class="input-field">
                            <p>Nombre del país <span>*</span></p>
                            <input type="text" name="country" required maxlength="50" placeholder="Por ejemplo, el nombre de un país" class="input">
                        </div>
                        <div class="input-field">
                            <p>Código de PIN <span>*</span></p>
                            <input type="number" name="pin" required maxlength="6" min="0" placeholder="Por ejemplo, 020103" class="input">
                        </div>
                    </div>
                </div>
                <button type="submit" name="place_order" class="btn">Realizar pedido</button>
            </form>

            <div class="summary">
                <h3>Mi bolso</h3>
                <div class="box-container">
                    <?php 
                      $grand_total = 0;
                      if(isset($_GET['get_id'])){

                        $select_get = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                        $select_get->execute([$_GET['get_id']]);

                        while($fetch_get = $select_get->fetch(PDO::FETCH_ASSOC)){
                            $sub_total = $fetch_get['price'];
                            $grand_total+=$sub_total;
                    
                    ?>
                    <div class="flex">
                      <img src="upload_files/<?= $fetch_get['image']; ?>" class="image">
                      <div>
                         <h3 class="name"><?= $fetch_get['name']; ?></h3>
                         <p class="price">$<?= $fetch_get['price']; ?>/-</p>
                      </div>
                    </div>
                    <?php 
                            }
                      }else{
                        $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                        $select_cart->execute([$user_id]);

                        if($select_cart->rowCount() > 0){
                            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                                $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                                $select_products->execute([$fetch_cart['product_id']]);
                                $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                                $sub_total = ($fetch_cart['qty'] * $fetch_products['price']);
                                $grand_total += $sub_total;
                                
                    ?>
                    <div class="flex">
                      <img src="upload_files/<?= $fetch_products['image']; ?>" class="image">
                      <div>
                         <h3 class="name"><?= $fetch_products['name']; ?></h3>
                         <p class="price">$<?= $fetch_products['price']; ?> X <?= $fetch_cart['qty']; ?></p>
                      </div>
                    </div>
                    <?php 
                            }
                         }else{
                            echo '<p class="empty">Tu carrito está vacío</p>';
                         }
                      }
                    ?>
                </div>
                <div class="grand-total">
                    <span>Importe total a pagar:</span>
                    <p>$<?= $grand_total; ?>/-</p>
                </div>
            </div>
        </div>
    </div>


    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="/js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>