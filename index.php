<?php
// index.php: welcome page and login
require 'config.php';

$username = '';
$loginError = '';

// Login: runs when the form is sent
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == '' || $password == '') {
        $loginError = 'Kullanıcı adını ve şifreni girmelisin.';
    } else {
        // Find the user in the database
        $safeUsername = mysqli_real_escape_string($conn, $username);
        $sql = "SELECT id, password_hash, full_name FROM users WHERE username = '$safeUsername'";
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);

        // The user must exist and the password must match the hash in the database
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header('Location: products.php');
            exit;
        } else {
            $loginError = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}

$pageCss = 'index.css';
$pageTitle = 'Ana Sayfa';
require 'includes/header.php';
?>

<nav class="breadcrumb">
    <a href="index.php">Anasayfa</a>
</nav>

<?php if (isset($_SESSION['user_id'])) { ?>
    <a class="back-link" href="products.php">Alışverişe başla &rarr;</a>
<?php } ?>

<h1 class="page-title">Spor &amp; Outdoor</h1>

<!-- Welcome text and photos on the left, login form on the right -->
<section class="welcome">
    <div class="welcome-left">
        <h2 class="welcome-title">Biz de seni bekliyorduk</h2>
        <p>Doğaya uygun ayakkabı ve botları keşfetmeye başla!</p>
        <div class="welcome-photos">
            <?php for ($i = 1; $i <= 8; $i++) { ?>
                <img src="images/site/collage-<?php echo $i; ?>.jpg" alt="">
            <?php } ?>
        </div>
    </div>

    <div class="welcome-right">
        <?php if (isset($_SESSION['user_id'])) { ?>

            <!-- Logged in: welcome message instead of the form -->
            <div class="login-box">
                <h2 class="login-heading">Hoş geldin, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
                <p class="login-note">Girişin yapıldı. Outdoor ayakkabı ve botlara göz atabilir, beğendiklerini sepetine ekleyebilirsin.</p>
                <a class="btn btn-primary btn-block" href="products.php">Alışverişe Başla &rarr;</a>
                <a class="btn btn-block" href="summary.php">Sepetime Git</a>
            </div>

        <?php } else { ?>

            <!-- Login form, sent to this page -->
            <form class="login-box" id="loginForm" method="post" action="index.php">
                <h2 class="login-heading">Giriş Yap</h2>

                <div class="field" id="usernameField">
                    <label for="username">Kullanıcı Adı</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
                    <p class="field-message">Kullanıcı adını girmelisin</p>
                </div>

                <div class="field" id="passwordField">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password">
                    <p class="field-message">Şifreni girmelisin</p>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Giriş Yap</button>

                <?php if ($loginError != '') { ?>
                    <p class="message message-error"><?php echo $loginError; ?></p>
                <?php } ?>

                <p class="login-note">Üyelik sayfası yoktur. Veritabanında kayıtlı kullanıcı adı ve şifre ile giriş yapılır.</p>
            </form>

        <?php } ?>
    </div>
</section>

<!-- Four tiles that open the product list with one filter chosen -->
<section class="home-section">
    <h2 class="section-title">Kategoriler</h2>
    <div class="row">
        <a class="tile" href="products.php?category[]=1">
            <span class="tile-image"><img src="images/site/tile-outdoor-ayakkabi.jpg" alt="Outdoor Ayakkabı"></span>
            Outdoor Ayakkabı
        </a>
        <a class="tile" href="products.php?category[]=2">
            <span class="tile-image"><img src="images/site/tile-outdoor-bot.jpg" alt="Outdoor Bot"></span>
            Outdoor Bot
        </a>
        <a class="tile" href="products.php?gender[]=Kadın">
            <span class="tile-image"><img src="images/site/tile-kadin.jpg" alt="Kadın"></span>
            Kadın
        </a>
        <a class="tile" href="products.php?gender[]=Erkek">
            <span class="tile-image"><img src="images/site/tile-erkek.jpg" alt="Erkek"></span>
            Erkek
        </a>
    </div>
</section>

<!-- Campaign banner, the whole banner is one link -->
<a class="banner" href="products.php">
    <span class="banner-text">
        Outdoor Ayakkabı &amp; Bot
        <span class="banner-title">%40'a Varan İndirim</span>
    </span>
    <img src="images/site/banner-1.jpg" alt="Outdoor ayakkabı">
    <img src="images/site/banner-2.jpg" alt="Outdoor bot">
    <span class="btn">Alışverişe Başla &rarr;</span>
</a>

<!-- The four products with the best rating -->
<section class="home-section">
    <div class="section-head">
        <h2 class="section-title">Öne Çıkanlar</h2>
        <a href="products.php">Tümünü İncele &rarr;</a>
    </div>
    <div class="product-grid">
        <?php
        $sql = "SELECT p.*, b.name AS brand_name
                FROM products p
                JOIN brands b ON b.id = p.brand_id
                ORDER BY p.rating DESC, p.id
                LIMIT 4";
        $result = mysqli_query($conn, $sql);
        while ($product = mysqli_fetch_assoc($result)) {
            renderProductCard($product);
        }
        ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
