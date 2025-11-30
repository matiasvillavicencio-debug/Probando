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
    <title>Blue Sky Summer - Página Sobre Nosotros</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <?php include 'componentes/header2.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Sobre nosotros</h1>
            <p>Blue Sky Summer nació con el objetivo de inspirar momentos alegres y refrescantes. <br> Creemos en los pequeños detalles, en la calidad y en crear experiencias que te acompañen en cada temporada.</p>
            <span> <a href="home.php">Inicio</a><i class="bx bx-right-arrow-alt"></i>Sobre nosotros </span>
        </div>
    </div>
    <div class="chef">
        <div class="box-container">
            <div class="box">
                <div class="heading">
                    <span>Alex Doe</span>
                    <h1>Masterchef</h1>
                    <img src="image/separator-img.png">
                </div>
                <p>Con más de diez años de experiencia en la creación de postres artesanales, Alex Doe aporta a Blue Sky Summer su pasión por los sabores frescos y las combinaciones creativas. Cree firmemente en que un buen helado puede transformar un momento cualquiera en un recuerdo especial.</p>
                <div class="flex-btn">
                    <a href="" class="btn">Explora nuestro menu</a>
                    <a href="menu.php" class="btn">Visita nuestra tienda</a>
                </div>
            </div>
            <div class="box">
                <img src="image/ceaf.png">
            </div>
        </div>
    </div>

    <div class="story">
        <div class="heading">
            <h1>Nuestra historia</h1>
            <img src="image/separator-img.png">
        </div>
        <div>
            <p>Blue Sky Summer nació con la idea de capturar la alegría y frescura del verano en cada helado. Empezamos como un pequeño proyecto artesanal, inspirados por sabores naturales y momentos que merecen recordarse. Con dedicación y creatividad, seguimos trabajando para ofrecer experiencias dulces que transmitan la misma sensación de un cielo azul en un día perfecto.</p>
            <a href="menu.php" class="btn">Nuestros servicios</a>
        </div>
    </div>
    <div class="container">
        <div class="box-container">
            <div class="img-box">
                <img src="image/about.png">
            </div>
            <div class="box">
                <div class="heading">
                    <h1>Llevando el helado a nuevas alturas</h1>
                    <img src="image/separator-img.png">
                </div>
                <p>En Blue Sky Summer creemos que un helado puede ser mucho más que un postre: puede ser una experiencia. Por eso innovamos constantemente con nuevas recetas, ingredientes frescos y presentaciones únicas que elevan cada sabor. Nuestro objetivo es sorprenderte en cada visita y demostrar que siempre hay una forma diferente —y deliciosa— de disfrutar el verano.</p>
                <a href="" class="btn">Leer más</a>
            </div>
        </div>
    </div>

    <div class="team">
        <div class="heading">
            <span>Nuestro equipo</span>
            <h1>Calidad y pasión en nuestros servicios</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="box-container">
            <div class="box">
                <img src="image/team-1.jpg" class="img">
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h2>Ralph Johnson</h2>
                    <p>Chef de café</p>
                </div>
            </div>
            <div class="box">
                <img src="image/team-2.jpg" class="img">
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h2>Fiona Johnson</h2>
                    <p>Pastelera</p>
                </div>
            </div>
            <div class="box">
                <img src="image/team-3.jpg" class="img">
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h2>Tom Knelltonns</h2>
                    <p>Panadero</p>
                </div>
            </div>
        </div>
    </div>

    <div class="standers">
        <div class="detail">
            <div class="heading">
                <h1>Nuestros estándares</h1>
                <img src="image/separator-img.png">
            </div>
            <p>Siempre que vengo, todo sabe fresco y hecho con cariño.</p>
            <i class="bx bxs-heart"></i>
            <p>La calidad se nota en cada sabor. Nunca decepcionan.</p>
            <i class="bx bxs-heart"></i>
            <p>Blue Sky Summer es sinónimo de frescura y buen servicio.</p>
            <i class="bx bxs-heart"></i>
            <p>El mejor helado que he probado, y siempre consistente.</p>
            <i class="bx bxs-heart"></i>
            <p>Atención increíble y productos que superan expectativas.</p>
            <i class="bx bxs-heart"></i>
        </div>
    </div>

<div class="testimonial">
    <div class="heading">
        <h1>Testimonios</h1>
        <img src="image/separator-img.png">
    </div> 
    <div class="testimonial-container">
        <div class="slide-row" id="slide">

            <div class="slide-col">
                <div class="user-text">
                    <p>Zean Doan es analista de negocios, emprendedor, propietario de medios de comunicación e inversor. También es conocido como autor de libros superventas.</p>
                    <h2>Zen</h2>
                    <p>Autor</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial1.jpg">
                </div>
            </div>

            <div class="slide-col">
                <div class="user-text">
                    <p>Marco Rivas es diseñador creativo y consultor de marcas, reconocido por su enfoque innovador en identidad visual y experiencias digitales.</p>
                    <h2>Marcos</h2>
                    <p>Autor</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial2.jpg">
                </div>
            </div>

            <div class="slide-col">
                <div class="user-text">
                    <p>Laura González es especialista en marketing digital y creadora de contenido, destacada por su trabajo en estrategias de crecimiento y posicionamiento online.</p>
                    <h2>Laura</h2>
                    <p>Autora</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial3.jpg">
                </div>
            </div>

            <div class="slide-col">
                <div class="user-text">
                    <p>Ana Torres es consultora empresarial y conferencista, reconocida por inspirar a nuevos emprendedores con su enfoque práctico y motivacional.</p>
                    <h2>Ana</h2>
                    <p>Autora</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial4.jpg">
                </div>
            </div>

        </div>
    </div>

    <div class="indicator">
        <span class="btn1 active"></span>
        <span class="btn1"></span>
        <span class="btn1"></span>
        <span class="btn1"></span>
    </div>
</div>

<div class="mission">
    <div class="box-container">
        <div class="box">
                    <div class="heading">
            <h1>Nuestra misión</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="detail">
            <div class="img-box">
                <img src="image/mission.webp">
            </div>
            <div>
                <h2>Chocolate mexicano</h2>
                <p>Capas de caramelos de malvavisco con formas de — conejitos, pollitos y sencillas flores — conforman un regalo memorable en una caja adornada con cintas.</p>
            </div>
        </div>
        <div class="detail">
            <div class="img-box">
                <img src="image/mission1.webp">
            </div>
            <div>
                <h2>Vainilla con miel</h2>
                <p>Capas de caramelos de malvavisco con formas de — conejitos, pollitos y sencillas flores — conforman un regalo memorable en una caja adornada con cintas.</p>
            </div>
        </div>
        <div class="detail">
            <div class="img-box">
                <img src="image/mission0.jpg">
            </div>
            <div>
                <h2>Trocitos de menta</h2>
                <p>Capas de caramelos de malvavisco con formas de — conejitos, pollitos y sencillas flores — conforman un regalo memorable en una caja adornada con cintas.</p>
            </div>
        </div>
        <div class="detail">
            <div class="img-box">
                <img src="image/mission2.webp">
            </div>
            <div>
                <h2>Sorbete de frambuesa</h2>
                <p>Capas de caramelos de malvavisco con formas de — conejitos, pollitos y sencillas flores — conforman un regalo memorable en una caja adornada con cintas.</p>
                </div>
            </div>
        </div>
        <div class="box">
            <img src="image/form.png" class="img">
        </div>
    </div>
</div>



    <?php include 'componentes/footer.php'; ?>

    <script src="js/user_script.js"></script>
</body>
</html>