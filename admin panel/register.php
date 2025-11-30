<?php 
    include '../componentes/connect.php';

    if(isset($_POST['submit'])){

        $id = unique_id();
        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_STRING);

        $pass = sha1($_POST['pass']);
        $pass = filter_var($pass, FILTER_SANITIZE_STRING);

        $cpass = sha1($_POST['cpass']);
        $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

        $image = $_FILES['image'] ['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id(). '.' .$ext;
        $image_size = $_FILES['image'] ['size'];
        $image_tmp_name = $_FILES['image'] ['tmp_name'];
        $image_folder = '../upload_files/' .$rename;

        $select_seller = $conn->prepare("SELECT * FROM `sellers` WHERE email = ?");
        $select_seller->execute([$email]);

        if($select_seller->rowCount() > 0){
            $warning_msg[] = 'El correo electrónico ya existe';
        }else{
            if($pass != $cpass){
                $warning_msg[] = 'La contraseña no coincide';
            }else{
                $insert_seller = $conn->prepare("INSERT INTO `sellers` (id, name, email, password, image) VALUES(?, ?, ?, ?, ?)");
                $insert_seller->execute([$id, $name, $email, $cpass, $rename]);
                move_uploaded_file($image_tmp_name, $image_folder);
                $succes_msg[] = '¡Nuevo vendedor registrado! por favor inicia sesión ahora';
            }
        }
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de registro de Vendedor</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body>

    <div class="form-container">
        <form action="" method="post" enctype="multipart/form-data" class="register">
            <h3>Registrate ahora</h3>
            <div class="flex">
                <div class="col">
                    <div class="input-field">
                        <p>Tu nombre <span>*</span></p>
                        <input type="text" name="name" placeholder="Ingresa tu nombre" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Tu email <span>*</span></p>
                        <input type="email" name="email" placeholder="Ingresa tu email" maxlength="50" required class="box">
                    </div>
                </div>
                <div class="col">
                    <div class="input-field">
                        <p>Tu contraseña <span>*</span></p>
                        <input type="password" name="pass" placeholder="Ingresa tu contraseña" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Confirmar contraseña <span>*</span></p>
                        <input type="password" name="cpass" placeholder="Confirma tu contraseña" maxlength="50" required class="box">
                    </div>
                </div>
            </div>
            <div class="input-field">
                <p>Tu perfil <span>*</span></p>
                <input type="file" name="image" accept="image/*" required class="box">
            </div>
                <p class="link">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a> </p>
                <input type="submit" name="submit" value="Registrate ahora" class="btn">
        </form>
    </div>









<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="../js/script.js"></script>

<?php include '../componentes/alert.php'; ?>


</body>
</html>