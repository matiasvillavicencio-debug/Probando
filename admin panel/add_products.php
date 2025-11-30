<?php 
    include '../componentes/connect.php';

    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

    if(isset($_POST['publish'])) {

        $id = unique_id();
        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $price = $_POST['price'];
        $price = filter_var($price, FILTER_SANITIZE_STRING);

        $description = $_POST['description'];
        $description = filter_var($description, FILTER_SANITIZE_STRING);

        $stock = $_POST['stock'];
        $stock = filter_var($stock, FILTER_SANITIZE_STRING);
        $status = 'active';

        $image = $_FILES['image']['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../upload_files/'.$image;

        $select_image = $conn->prepare("SELECT * FROM `products` WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if(isset($image)){
            if($select_image->rowCount() > 0){
                $warning_msg[] = 'Nombre de la imagen repetido';
            }elseif($image_size > 2000000){
                $warning_msg[] = 'Tamaño de la imagen es demasiado grande';
            }else{
                move_uploaded_file($image_tmp_name, $image_folder);
            }
        }else{
            $image = '';
        }

        if($select_image->rowCount() > 0 && $image != ''){
            $warning_msg[] = 'Por favor renombre la imagen';
        }else{
            $insert_product = $conn->prepare("INSERT INTO `products` (id, seller_id, name, price, image, stock, product_detail, status) VALUES(?,?,?,?,?,?,?,?)");
            $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
            $succes_msg[] = 'Producto insertado correctamente';
        }
    }

    if(isset($_POST['draft'])) {

        $id = unique_id();
        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $price = $_POST['price'];
        $price = filter_var($price, FILTER_SANITIZE_STRING);

        $description = $_POST['description'];
        $description = filter_var($description, FILTER_SANITIZE_STRING);

        $stock = $_POST['stock'];
        $stock = filter_var($stock, FILTER_SANITIZE_STRING);
        $status = 'deactive';

        $image = $_FILES['image']['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../upload_files/'.$image;

        $select_image = $conn->prepare("SELECT * FROM `products` WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if(isset($image)){
            if($select_image->rowCount() > 0){
                $warning_msg[] = 'Nombre de la imagen repetido';
            }elseif($image_size > 2000000){
                $warning_msg[] = 'Tamaño de la imagen es demasiado grande';
            }else{
                move_uploaded_file($image_tmp_name, $image_folder);
            }
        }else{
            $image = '';
        }

        if($select_image->rowCount() > 0 && $image != ''){
            $warning_msg[] = 'Por favor renombre la imagen';
        }else{
            $insert_product = $conn->prepare("INSERT INTO `products` (id, seller_id, name, price, image, stock, product_detail, status) VALUES(?,?,?,?,?,?,?,?)");
            $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
            $succes_msg[] = 'El producto se guardó como borrador correctamente.';
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Admin añadir productos</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <div class="main-container">
        <?php include '../componentes/admin_header.php'; ?>

        <section class="post-editor">
            <div class="heading">
                <h1>Añadir producto</h1>
                <img src="../image/separator-img.png">
            </div>

            <div class="form-container">
                <form action="" method="POST" enctype="multipart/form-data" class="register">
                    <div class="input-field">
                        <p>Nombre del producto <span>*</span></p>
                        <input type="text" name="name" maxlength="100" placeholder="Añadir el nombre del producto" required class="box">
                    </div>

                    <div class="input-field">
                        <p>Precio del producto <span>*</span></p>
                        <input type="number" name="price" maxlength="100" placeholder="Añadir el precio del producto" required class="box">
                    </div>

                    <div class="input-field">
                        <p>Detalles del producto <span>*</span></p>
                        <textarea name="description" required maxlength="1000" placeholder="Añadir detalles del producto" class="box"></textarea>
                    </div>

                    <div class="input-field">
                        <p>Stock del producto <span>*</span></p>
                        <input type="number" name="stock" maxlength="10" min="0" max="9999999999" placeholder="Añadir el stock del producto" required class="box">
                    </div>

                    <div class="input-field">
                        <p>Imagen del producto <span>*</span></p>
                        <input type="file" name="image" accept="image/*" required class="box">
                    </div>

                    <div class="flex-btn">
                        <input type="submit" name="publish" value="Añadir producto" class="btn">
                        <input type="submit" name="draft" value="Guardar como borrador" class="btn">
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../js/admin_script.js"></script>

    <?php include '../componentes/alert.php'; ?>
</body>
</html>