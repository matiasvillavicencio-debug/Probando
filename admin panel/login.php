<?php 
    include '../componentes/connect.php';

    if(isset($_POST['submit'])){

        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_STRING);

        $pass = sha1($_POST['pass']);
        $pass = filter_var($pass, FILTER_SANITIZE_STRING);

        $select_seller = $conn->prepare("SELECT * FROM `sellers` WHERE email = ? AND password = ?");
        $select_seller->execute([$email, $pass]);
        $row = $select_seller->fetch(PDO::FETCH_ASSOC);

       if($select_seller->rowCount() > 0){
            setcookie('seller_id', $row['id'], time() + 60*60*24*30, '/');
            header('location:dashboard.php');
       }else{
            $warning_msg[] = 'Email o contraseña incorrecta';
       }
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de inicio de sesión</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body>

    <div class="form-container">
        <form action="" method="post" enctype="multipart/form-data" class="login">
            <h3>Inicia sesión</h3>

            <div class="input-field">
                <p>Tu email <span>*</span></p>
                <input type="email" name="email" placeholder="Ingresa tu email" maxlength="50" required class="box">
            </div>

            <div class="input-field">
                <p>Tu contraseña <span>*</span></p>
                <input type="password" name="pass" placeholder="Ingresa tu contraseña" maxlength="50" required class="box">
            </div>
                <p class="link">¿No tienes una cuenta? <a href="register.php">Registrate</a> </p>
                <input type="submit" name="submit" value="Inicia sesión" class="btn">
        </form>
    </div>









<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="../js/script.js"></script>

<?php include '../componentes/alert.php'; ?>


</body>
</html>