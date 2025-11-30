<?php 
    include 'componentes/connect.php';

    if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Sky Summer - Página de inicio</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="slider-container">
        <div class="slider">
            <div class="slideBox active">
                <div class="textBox">
                    <h1>Nos enorgullecemos de <br> nuestros sabores excepcionales</h1>
                    <a href="menu.php" class="btn">Comprar ahora</a>
                </div>
                <div class="imgBox">
                    <img src="image/slider.jpg">
                </div>
            </div>
            <div class="slideBox">
                <div class="textBox">
                    <h1>Los postres fríos son mi tipo de <br> comida reconfortante</h1>
                    <a href="menu.php" class="btn">Comprar ahora</a>
                </div>
                <div class="imgBox">
                    <img src="image/slider0.jpg">
                </div>
            </div>
        </div>
        <ul class="controls">
            <li onclick="nextSlide();" class="next"><i class="bx bx-right-arrow-alt"></i></li>
            <li onclick="prevSlide();" class="prev"><i class="bx bx-left-arrow-alt"></i></li>
        </ul>
    </div>

    <div class="service">
        <div class="box-container">
            <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/services.png" class="img1">
                        <img src="image/services1.png" class="img2">
                    </div>
                </div>
                <div class="detail">
                    <h4>Delivery</h4>
                    <span>100% seguro</span>
                </div>
            </div>
            <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/services2.png" class="img1">
                        <img src="image/services3.png" class="img2">
                    </div>
                </div>
                <div class="detail">
                    <h4>Pago</h4>
                    <span>100% seguro</span>
                </div>
            </div>
            <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/services5.png" class="img1">
                        <img src="image/services6.png" class="img2">
                    </div>
                </div>
                <div class="detail">
                    <h4>Soporte</h4>
                    <span>24*7 horas</span>
                </div>
            </div>
            <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/services7.png" class="img1">
                        <img src="image/services8.png" class="img2">
                    </div>
                </div>
                <div class="detail">
                    <h4>Devoluciones</h4>
                    <span>24*7 Devoluciones gratuitas</span>
                </div>
            </div>
            <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/service.png" class="img1">
                        <img src="image/service1.png" class="img2">
                    </div>
                </div>
                <div class="detail">
                    <h4>Entregas</h4>
                    <span>100% seguras</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="categories">
        <div class="heading">
            <h1>Características de las categorías</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <div class="box">
                <img src="image/categories.jpg">
                <a href="menu.php" class="btn">Coco</a>
            </div>
            <div class="box">
                <img src="image/categories0.jpg">
                <a href="menu.php" class="btn">Chocolate</a>
            </div>
            <div class="box">
                <img src="image/categories2.jpg">
                <a href="menu.php" class="btn">Fresa</a>
            </div>
            <div class="box">
                <img src="image/categories1.jpg">
                <a href="menu.php" class="btn">Cono</a>
            </div>
        </div>
    </div>
    <img src="image/menu-banner.jpg" class="menu-banner">
    <div class="taste">
        <div class="heading">
            <span>Gustos</span>
            <h1>Compra cualquier helado y llévate otro gratis</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <div class="box">
                <img src="image/taste.webp">
                <div class="detail">
                    <h2>Edulcorantes naturales</h2>
                    <h1>Vainilla</h1>
                </div>
            </div>
            <div class="box">
                <img src="image/taste0.webp">
                <div class="detail">
                    <h2>Edulcorantes naturales</h2>
                    <h1>Matcha</h1>
                </div>
            </div>
            <div class="box">
                <img src="image/taste1.webp">
                <div class="detail">
                    <h2>Edulcorantes naturales</h2>
                    <h1>Arándanos</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="ice-container">
        <div class="overlay"></div>
        <div class="detail">
            <h1>El helado es más barato que <br> la terapia para el estrés</h1>
            <p>Garantizado para mejorar tu día en 5 cucharadas</p>
            <a href="menu.php" class="btn">Compra ahora</a>
        </div>
    </div>
    <div class="taste2">
        <div class="t-banner">
    <div class="overlay"></div>

    <div class="detail">
        <h1>Encuentra tu sabor favorito de helado</h1>
        <p>¡Invítalos a un delicioso capricho y envíales también un poco de la suerte irlandesa!</p>
        <a href="menu.php" class="btn">Compra ahora</a>
    </div>

</div>

        <div class="box-container">
            <div class="box">
                <div class="box-overlay"></div>
                <img src="image/type.avif">
                <div class="box-details fadeIn-bottm">
                    <div class="detail">
                        <h1>Arandanos</h1>
                        <p>Encuentra tu sabor favorito de helado</p>
                        <a href="menu.php" class="btn">Explora más</a>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="image/type1.png">
                <div class="box-details fadeIn-bottm">
                    <h1>Arandanos</h1>
                    <p>Encuentra tu sabor favorito de helado</p>
                    <a href="menu.php" class="btn">Explora más</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="image/type2.png">
                <div class="box-details fadeIn-bottm">
                    <h1>Arandanos</h1>
                    <p>Encuentra tu sabor favorito de helado</p>
                    <a href="menu.php" class="btn">Explora más</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="image/type0.avif">
                <div class="box-details fadeIn-bottm">
                    <h1>Arandanos</h1>
                    <p>Encuentra tu sabor favorito de helado</p>
                    <a href="menu.php" class="btn">Explora más</a>
                </div>
            </div>
            <div class="box">
                <div class="box-overlay"></div>
                <img src="image/type4.jpg">
                <div class="box-details fadeIn-bottm">
                    <h1>Arandanos</h1>
                    <p>Encuentra tu sabor favorito de helado</p>
                    <a href="menu.php" class="btn">Explora más</a>
                </div>
            </div>
        </div>
    </div>

    <div class="flavor">
        <div class="box-container">
            <img src="image/left-banner2.webp">
            <div class="detail">
                <h1>¡Oferta imperdible! ¡Hasta un <span>20% de descuento!</span> </h1>
                <p>Caducado</p>
                <a href="menu.php" class="btn">Compra ahora</a>
            </div>
        </div>
    </div>

    <div class="usage">
        <div class="heading">
            <h1>Cómo funciona</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="row">
            <div class="box-container">
                <div class="box">
                    <img src="image/icon.avif">
                    <div class="detail">
                        <h3>Bocha de helado</h3>
                        <p>Una porción perfecta para endulzar tu día</p>
                    </div>
                </div>
                <div class="box">
                    <img src="image/icon0.avif">
                    <div class="detail">
                        <h3>Bocha de helado</h3>
                        <p>Cremosa y deliciosa, ideal para cualquier momento</p>
                    </div>
                </div>
                <div class="box">
                    <img src="image/icon1.avif">
                    <div class="detail">
                        <h3>Bocha de helado</h3>
                        <p>Una porción perfecta para endulzar tu día</p>
                    </div>
                </div>
            </div>
            <img src="image/sub-banner.png" class="divider">
            <div class="box-container">
                <div class="box">
                    <img src="image/icon2.avif">
                    <div class="detail">
                        <h3>Bocha de helado</h3>
                        <p>Sabor suave que conquista desde el primer bocado</p>
                    </div>
                </div>
                <div class="box">
                    <img src="image/icon3.avif">
                    <div class="detail">
                        <h3>Bocha de helado</h3>
                        <p>Una porción perfecta para endulzar tu día</p>
                    </div>
                </div>
                <div class="box">
                    <img src="image/icon4.avif">
                    <div class="detail">
                        <h3>Bocha de helado</h3>
                        <p>Un toque dulce que siempre deja ganas de más</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pride">
        <div class="detail">
            <h1>Nos enorgullecemos de <br> nuestros sabores excepcionales</h1>
            <p>Cada sabor refleja nuestra pasión por crear helados únicos e inolvidables</p>
            <a href="menu.php" class="btn">Compra ahora</a>
        </div>
    </div>

    <?php include 'componentes/footer.php'; ?>

    <script src="js/user_script.js"></script>
</body>
</html>