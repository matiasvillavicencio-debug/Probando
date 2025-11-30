<header class="header">
    <section class="flex">
        <a href="home.php" class="logo"> <img src="image/logo.png" width="130px"></a>
        <nav class="navbar">
            <a href="home.php">Inicio</a>
            <a href="about-us.php">Nosotros</a>
            <a href="menu.php">Tienda</a>
            <a href="order.php">Pedidos</a>
            <a href="contact.php">Contactanos</a>
        </nav>
        <form action="search_product.php" method="post" class="search-form">
            <input type="text" name="search_product" placeholder="Buscar producto..." required maxlength="100">
            <button type="submit" class="bx bx-search-alt-2" id="search_product_btn"></button>
        </form>
        <div class="icons">
            <div class="bx bx-list-plus" id="menu-btn"></div>
            <div class="bx bx-search-alt-2" id="search-btn"></div>

            <?php 
                $count_wishlist_item = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
                $count_wishlist_item->execute([$user_id]);
                $total_wishlist_items = $count_wishlist_item->rowCount();
            ?>
            <a href="wishlist.php"><i class="bx bx-heart"></i><sup><?= $total_wishlist_items; ?></sup></a>
            <?php 
                $count_cart_item = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                $count_cart_item->execute([$user_id]);
                $total_cart_items = $count_cart_item->rowCount();
            ?>
            <a href="cart.php"><i class="bx bx-cart"></i><sup><?= $total_cart_items; ?></sup></a>
            <div class="bx bxs-user" id="user-btn"></div>
        </div>
        </div>
    </section>
</header>