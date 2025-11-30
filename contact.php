<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }

    if(isset($_POST['send_message'])){
        if($user_id != ''){
            
            $id = unique_id();
            $name = $_POST['name'];
            $name = filter_var($name, FILTER_SANITIZE_STRING);

            $email = $_POST['email'];
            $email = filter_var($email, FILTER_SANITIZE_STRING);

            $subject = $_POST['subject'];
            $subject = filter_var($subject, FILTER_SANITIZE_STRING);

            $message = $_POST['message'];
            $message = filter_var($email, FILTER_SANITIZE_STRING);

            $verify_message = $conn->prepare("SELECT * FROM `message` WHERE user_id = ? AND name = ? AND email = ? AND subject = ? AND message = ?");
            $verify_message->execute([$user_id, $name, $email, $subject, $message]);

            if($verify_message->rowCount() > 0){
                $warning_msg[] = 'El mensaje ya existe';
            }else{
                $insert_message = $conn->prepare("INSERT INTO `message`(id, user_id, name, email, subject, message) VALUES(?, ?, ?, ?, ?, ?)");
                $insert_message->execute([$id, $user_id, $name, $email, $subject, $message]);

                $succes_msg[] = 'Comentario insertado correctamente';
            }
        }else{
            $warning_msg[] = 'Por favor inicia sesión primero';
        }
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de contacto</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Contactanos</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Contactanos</span>
        </div>
    </div>
    <div class="services">
        <div class="heading">
            <h1>Nuestros servicios</h1>
            <p>Con solo unos clics podrás hacer tu reserva online y ahorrar tiempo y dinero</p>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <div class="box">
                <img src="image/0.png">
                <div>
                    <h1>Envío rápido y gratuito</h1>
                    <p>Llevamos tu pedido a donde estés, ¡sin costo y sin complicaciones!</p>
                </div>
            </div>
            <div class="box">
                <img src="image/1.png">
                <div>
                    <h1>Garantía de devolución</h1>
                    <p>Si no estás satisfecho, te devolvemos tu dinero sin preguntas</p>
                </div>
            </div>
            <div class="box">
                <img src="image/2.png">
                <div>
                    <h1>Soporte en linea 24/7</h1>
                    <p>Hablá con nosotros en cualquier momento, estamos acá para vos.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="form-container">
        <div class="heading">
            <h1>Escríbenos</h1>
            <p>Estamos aquí para ayudarte. Envíanos tu consulta y te responderemos pronto</p>
            <img src="image/separator-img.png">
        </div>
        <form action="" method="post" class="register">
            <div class="input-field">
                <label for="">Nombre <sup>*</sup></label>
                <input type="text" name="name" required placeholder="Ingresa tu nombre" class="box">
            </div>
            <div class="input-field">
                <label for="">Email <sup>*</sup></label>
                <input type="email" name="email" required placeholder="Ingresa tu email" class="box">
            </div>
            <div class="input-field">
                <label for="">Sujeto <sup>*</sup></label>
                <input type="text" name="subject" required placeholder="Razón..." class="box">
            </div>
            <div class="input-field">
                <label for="">Comentario <sup>*</sup></label>
                <textarea name="message" cols="30" rows="10" required placeholder="" class="box"></textarea>
            </div>
            <button type="submit" name="send_message" class="btn">Enviar mensaje</button>
        </form>
    </div>

    <div class="address">
        <div class="heading">
            <h1>Nuestros datos de contacto</h1>
            <p>Estamos aquí para ayudarte. Envíanos tu consulta y te responderemos pronto</p>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <div class="box">
                <i class="bx bxs-map"></i>
                <div>
                    <h4>Dirección</h4>
                    <p>Avenida Santa Fe 2450 <br> Palermo, Buenos Aires</p>
                </div>
            </div>
            <div class="box">
                <i class="bx bxs-phone-incoming"></i>
                <div>
                    <h4>Número de telefono</h4>
                    <p>1128309520</p>
                    <p>1139402852</p>
                </div>
            </div>
            <div class="box">
                <i class="bx bxs-envelope"></i>
                <div>
                    <h4>Email</h4>
                    <p>matias.villavicencio@davinci.edu.ar</p>
                    <p>blueskysummer@hotmail.com</p>
                </div>
            </div>
        </div>
    </div>







    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>