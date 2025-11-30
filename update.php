<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }

    $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
    $select_profile->execute([$user_id]);
    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

      if(isset($_POST['submit'])){
        $select_user = $conn->prepare("SELECT * FROM `users` WHERE id = ? LIMIT 1");
        $select_user->execute([$user_id]);
        $fetch_user = $select_user->fetch(PDO::FETCH_ASSOC);

        $prev_pass = $fetch_user['password'];
        $prev_image = $fetch_user['image'];

        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_STRING);

        if(!empty($name)){
            $update_name = $conn->prepare("UPDATE `users` SET name = ? WHERE id = ?");
            $update_name->execute([$name, $user_id]);
            $succes_msg[] = 'Nombre de usuario actualizado correctamente';
        }

        if(!empty($email)){
            $select_email = $conn->prepare("SELECT * FROM `users` WHERE id = ? AND email = ?");
            $select_email->execute([$user_id, $email]);

            if($select_email->rowCount() > 0){
                $warning_msg[] = 'El correo electrónico ya existe';
            }else{
                $update_email = $conn->prepare("UPDATE `users` SET email = ? WHERE id = ?");
                $update_email->execute([$email, $user_id]);
                $succes_msg[] = 'Correo electrónico actualizado correctamente';
            }
        }

        $image = $_FILES['image'] ['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id().'.'.$ext;
        $image_size = $_FILES['image'] ['size'];
        $image_tmp_name = $_FILES['image'] ['tmp_name'];
        $image_folder = 'upload_files/'.$rename;

        if(!empty($image)){
            if($image_size > 2000000){
                $warning_msg[] = 'La imagen es demasiado grande';
            }else{
                $update_image = $conn->prepare("UPDATE `users` SET `image` = ? WHERE id = ?");
                $update_image->execute([$rename, $user_id]);
                move_uploaded_file($image_tmp_name, $image_folder);

                if($prev_image != '' AND $prev_image != $rename){
                    unlink('upload_files/'.$prev_image);
                }
                $succes_msg[] = 'La imagen se actualizo correctamente';
            }
        }

        $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';

        $old_pass = sha1($_POST['old_pass']);
        $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);

        $new_pass = sha1($_POST['new_pass']);
        $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);

        $cpass = sha1($_POST['cpass']);
        $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

        if($old_pass != $empty_pass){
            if($old_pass != $prev_pass){
                $warning_msg[] = 'La contraseña anterior no coincide';
            }elseif($new_pass != $cpass){
                $warning_msg[] = 'La contraseña no coincide';
            }else{
                if($new_pass != $empty_pass){
                    $update_pass = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
                    $update_pass->execute([$cpass, $user_id]);
                    $succes_msg[] = 'Contraseña actualizada correctamente';
                }else{
                    $warning_msg[] = 'Por favor ingrese una nueva contraseña';
                }
            }
        }

    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de actualización del perfil de usuario</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Actualizar perfil</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Actualizar perfil</span>
        </div>
    </div>
    <section class="form-container">
        <div class="heading">
            <h1>Actualizar detalles del perfil</h1>
            <img src="image/separator-img.png">
        </div>
        <form action="" method="post" enctype="multipart/form-data" class="register">
            <div class="img-box">
                <img src="upload_files/<?= $fetch_profile['image']; ?>">
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Tu nombre <span>*</span></p>
                            <input type="text" name="name" placeholder="<?= $fetch_profile['name']; ?>" class="box">
                        </div>
                        <div class="input-field">
                            <p>Tu email <span>*</span></p>
                            <input type="email" name="email" placeholder="<?= $fetch_profile['email']; ?>" class="box">
                        </div>
                        <div class="input-field">
                            <p>Seleccionar imagen <span>*</span></p>
                            <input type="file" name="image" accept="image/*" class="box">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>Anterior contraseña <span>*</span></p>
                            <input type="password" name="old_pass" placeholder="Ingresa tu anterior contraseña" class="box">
                        </div>
                        <div class="input-field">
                            <p>Nueva contraseña <span>*</span></p>
                            <input type="password" name="new_pass" placeholder="Ingresa tu nueva contraseña" class="box">
                        </div>
                        <div class="input-field">
                            <p>Confirmar contraseña <span>*</span></p>
                            <input type="password" name="cpass" placeholder="Confirma tu contraseña" class="box">
                        </div>
                    </div>
                </div>
            </div>
            <input type="submit" name="submit" value="Actualizar perfil" class="btn">
        </form>
    </section>

    <?php include 'componentes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="/js/user_script.js"></script>

    <?php include 'componentes/alert.php'; ?>
</body>
</html>