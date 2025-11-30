<header>
    <div class="logo">
        <img src="../image/logo.png" width="150">
    </div>
    <div class="right"> 
        <div class="bx bxs-user" id="user-btn"></div>
        <div class="toggle-btn"><i class="bx bx-menu"></i></div>
    </div>
    <div class="profile-detail">
        <?php 
        $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
        $select_profile->execute([$seller_id]);

        if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        

        ?>
        <div class="profile">
            <img src="../upload_files/<?= $fetch_profile['image']; ?>" class="logo-img" width="100">
            <p><?= $fetch_profile['name']; ?></p>
            <div class="flex-btn">
                <a href="profile.php" class="btn">Perfil</a>
                <a href="../componentes/admin_logout.php" onclick="return confirm('¿Cerrar sesión en este sitio web?');" class="btn">Cerrar sesión</a>
            </div>
        </div>
        <?php } ?>
    </div>
</header>
<div class="sidebar-container">
    <div class="sidebar">
        <?php 
        $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
        $select_profile->execute([$seller_id]);

        if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        

        ?>
        <div class="profile">
            <img src="../upload_files/<?= $fetch_profile['image']; ?>" class="logo-img" width="100">
            <p><?= $fetch_profile['name']; ?></p>
        </div>
        <?php } ?>
        <h5>Menu</h5>
        <div class="navbar">
            <ul>
               <li><a href="dashboard.php"><i class="bx bxs-home-smile"></i>Dashboard</a></li> 
               <li><a href="add_products.php"><i class="bx bxs-shopping-bags"></i>Añadir producto</a></li> 
               <li><a href="view_product.php"><i class="bx bxs-food-menu"></i>Mirar producto</a></li> 
               <li><a href="user_accounts.php"><i class="bx bxs-user-detail"></i>Cuentas</a></li> 
               <li><a href="../componentes/admin_logout.php" onclick="return confirm('Cerrar sesión en este sitio web');"><i class="bx bx-log-out"></i>Cerrar sesión</a></li> 
            </ul>
        </div>
    </div>
</div>