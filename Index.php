<?php
// Index.php: welcome page with the login form.
include "Config.php";

// Log out
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: Index.php");
    exit;
}

// Log in with a user from the database
$error = "";
if (isset($_POST['username']) && isset($_POST['password'])) {
    $loginUsername = mysqli_real_escape_string($conn, $_POST['username']);
    $loginPassword = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$loginUsername'");
    $user = mysqli_fetch_assoc($result);
    if ($user && $user['password'] == $loginPassword) {
        $_SESSION['user'] = $user['full_name'];
        $_SESSION['basket'] = array();
        header("Location: Products.php");
        exit;
    } else {
        $error = "Kullanıcı adı veya şifre hatalı.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Boyner Spor &amp; Outdoor - Ana Sayfa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Menu -->
<div id="menu">
    <a class="logo" href="Index.php">BOYNER</a>
    <a href="Index.php">Ana Sayfa</a>
    <a href="Products.php">Ürünler</a>
    <a href="Summary.php"><img src="images/site/icon-bag.svg" alt="Sepet" width="20" height="20"> Sepet</a>
    <?php if (isset($_SESSION['user'])) { ?>
        <a href="Index.php?logout=1">Çıkış</a>
        <span>Hoş geldin, <?php echo $_SESSION['user']; ?></span>
    <?php } ?>
</div>

<div id="content">
    <h1>Spor &amp; Outdoor</h1>

    <!-- Welcome text and photos -->
    <div class="half">
        <h2>Biz de seni bekliyorduk</h2>
        <p>Boyner Spor &amp; Outdoor'da doğaya uygun ayakkabı ve botları keşfet!</p>
        <img class="collage" src="images/site/collage-1.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-2.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-3.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-4.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-5.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-6.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-7.jpg" alt="Outdoor">
        <img class="collage" src="images/site/collage-8.jpg" alt="Outdoor">
    </div>

    <!-- Login form, or a short note after login -->
    <div class="half login">
        <?php if (isset($_SESSION['user'])) { ?>
            <h2>Girişin yapıldı</h2>
            <p>Outdoor ayakkabı ve botlara göz atabilir, beğendiklerini sepetine ekleyebilirsin.</p>
            <a class="button" href="Products.php">Alışverişe Başla</a>
        <?php } else { ?>
            <h2>Giriş Yap</h2>
            <form method="post" action="Index.php">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" required>
                <label>Şifre</label>
                <input type="password" name="password" required>
                <input class="button" type="submit" value="Giriş Yap">
            </form>
            <p class="error"><?php echo $error; ?></p>
            <p>Üyelik sayfası yoktur. Veritabanında kayıtlı kullanıcı adı ve şifre ile giriş yapılır.</p>
        <?php } ?>
    </div>

    <!-- Category tiles -->
    <h2 class="clear">Kategoriler</h2>
    <a class="tile" href="Products.php?category=Outdoor+Ayakkabı"><img src="images/site/tile-outdoor-ayakkabi.jpg" alt="Outdoor Ayakkabı">Outdoor Ayakkabı</a>
    <a class="tile" href="Products.php?category=Outdoor+Bot"><img src="images/site/tile-outdoor-bot.jpg" alt="Outdoor Bot">Outdoor Bot</a>
    <a class="tile" href="Products.php?gender=Kadın"><img src="images/site/tile-kadin.jpg" alt="Kadın">Kadın</a>
    <a class="tile" href="Products.php?gender=Erkek"><img src="images/site/tile-erkek.jpg" alt="Erkek">Erkek</a>
</div>

<div id="footer">ISE311 Team 1 · Atılım Üniversitesi · 2026 · Ders projesidir, Boyner ile bağlantılı değildir.</div>

</body>
</html>
