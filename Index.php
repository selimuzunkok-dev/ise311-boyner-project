<?php
// Index.php: welcome page, a copy of boyner.com.tr/spor-outdoor-x-c5, with the login window.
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

// Product card: photo, brand + name, price (and the discount, if there is one)
function product($p) {
    echo '<a class="card" href="Products.php"><img src="images/index/' . $p[0] . '" alt="' . $p[1] . '">';
    echo '<span class="info"><span class="name"><b>' . $p[1] . '</b> ' . $p[2] . '</span><i class="ico">&#xe9e2;</i></span>';
    if (isset($p[4])) {
        echo '<span>' . $p[3] . '</span><span class="label">' . $p[4] . '</span><span>Sepette<b>' . $p[5] . '</b></span>';
    } else {
        echo '<b>' . $p[3] . '</b>';
    }
    echo '</a>';
}

// Big photo on the left, title and products on the right
function photoProducts($photo, $title, $text, $products) {
    echo '<section class="w5"><div class="w5-photo"><a class="frame" href="Products.php"><img src="images/index/' . $photo . '" alt="' . $title . '"></a></div>';
    echo '<div class="w5-products"><div><h2>' . $title . '</h2><p>' . $text . '</p><a class="more" href="Products.php">TÜMÜNÜ İNCELE<i class="ico">&#xe92c;</i></a></div>';
    echo '<div class="slider"><div class="track">';
    foreach ($products as $p) {
        product($p);
    }
    echo '</div><a class="next ico" href="Products.php">&#xe911;</a></div></div></section>';
}

// Four cards with a photo and a short text under a title
function collection($subtitle, $title, $cards) {
    echo '<section class="coll"><p>' . $subtitle . '</p><h2 class="title">' . $title . '</h2><div class="slider"><div class="track">';
    foreach ($cards as $photo => $text) {
        echo '<a href="Products.php"><img src="images/index/' . $photo . '" alt="' . $text . '"><span>' . $text . '</span></a>';
    }
    echo '</div><a class="next ico" href="Products.php">&#xe911;</a></div></section>';
}

// Text and a button on the left, photo on the right, inside a dark frame
function campaign($photo, $subtitle, $title, $button) {
    echo '<section class="w6"><div class="w6-box"><div class="w6-text"><p>' . $subtitle . '</p><h2 class="title">' . $title . '</h2>';
    echo '<a class="more button" href="Products.php">' . $button . '<i class="ico">&#xe93b;</i></a></div><img src="images/index/' . $photo . '" alt="' . $title . '"></div></section>';
}

// Wide photo
function banner($photo) {
    echo '<section class="banner"><a href="Products.php"><img src="images/index/' . $photo . '" alt="Kampanya"></a></section>';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Spor</title>
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body>

<?php include "Header.php"; ?>

<main class="wrap">
    <div class="crumb"><a href="Index.php">Anasayfa</a><span>/</span>Spor</div>
    <h1>Spor</h1>

    <!-- Categories -->
    <div class="categories">
        <a href="Products.php"><img src="images/index/sneaker.jpg" alt="Sneaker">Sneaker</a>
        <a href="Products.php"><img src="images/index/dis-giyim.jpg" alt="Dış Giyim">Dış Giyim</a>
        <a href="Products.php"><img src="images/index/polar-grubu.jpg" alt="Polar Grubu">Polar Grubu</a>
        <a href="Products.php"><img src="images/index/yagmur-grubu.jpg" alt="Yağmur Grubu">Yağmur Grubu</a>
        <a href="Products.php"><img src="images/index/kosu.jpg" alt="Koşu &amp; Antrenman">Koşu &amp; Antrenman</a>
        <a href="Products.php"><img src="images/index/esofman.jpg" alt="Eşofman Takımı">Eşofman Takımı</a>
        <a href="Products.php"><img src="images/index/sweatshirt.jpg" alt="Sweatshirt">Sweatshirt</a>
        <a href="Products.php"><img src="images/index/takim-sporlari.jpg" alt="Takım Sporları">Takım Sporları</a>
        <a href="Products.php?category=Outdoor+Ayakkabı"><img src="images/index/outdoor-ayakkabi.jpg" alt="Outdoor Ayakkabı">Outdoor Ayakkabı</a>
        <a href="Products.php"><img src="images/index/spor-aksesuarlar.jpg" alt="Spor Aksesuarları">Spor Aksesuarları</a>
    </div>

    <!-- Four photos of the season -->
    <section class="coll season">
        <p>Sezonun Ritmini Yakala</p>
        <h2 class="title">Sezonun Vazgeçilmez Parçaları Boyner'de!</h2>
        <div class="track">
            <a href="Products.php"><img src="images/index/sezon-tshirt.jpg" alt="T-shirt &amp; Polo T-shirt"></a>
            <a href="Products.php?category=Outdoor+Ayakkabı"><img src="images/index/sezon-outdoor-ayakkabi.jpg" alt="Outdoor Ayakkabı &amp; Trekking"></a>
            <a href="Products.php"><img src="images/index/sezon-esofman.jpg" alt="Eşofman Takımı &amp; Sweatshirt"></a>
            <a href="Products.php"><img src="images/index/sezon-ceket.jpg" alt="Ceket &amp; Yağmurluk"></a>
        </div>
    </section>

    <?php
    photoProducts("outdoor-ruhu.gif", "Macera Seni Çağırıyor", "Favori Outdoor Ürünlerini Keşfet!", array(
        array("5003416685-072.jpg", "The North Face", "M YUMIORI FULL ZIP Gri Erkek Spor Mont", "6.249 TL"),
        array("5003311926-001.jpg", "Merrell", "Moab Speed 2 Gore-Tex Erkek Outdoor Ayakkabısı J037513", "12.699,99 TL", "%9 İndirim", "11.499 TL"),
        array("3515720405921-2003667848-0.jpg", "Millet", "UBIC 30 Sırt Çantası MIS2267 N0247", "10.449,05 TL", "%33 İndirim", "7.000,86 TL"),
        array("5003315579-001.jpg", "Helly Hansen", "HH..12011_HHA.990_FULLZIP Siyah Dik Yaka Erkek Polar Sweatshırt", "3.490 TL", "%15 İndirim", "2.949 TL")
    ));

    collection("Harekete Geçiren Markaları", "Şimdi Keşfet!", array(
        "adidas.jpg" => "%25'e Varan İndirim",
        "nike.jpg" => "%20'ye Varan İndirim",
        "under-armour.jpg" => "%25'e Varan İndirim",
        "skechers.jpg" => "%30'a Varan İndirim"
    ));

    campaign("adidas-kampanya.jpg", "Adidas Seçkisinde:", "Avantajlı Fiyatları Keşfet!", "SENİN İÇİN ÇİZİK ATTIK");

    photoProducts("ikonik-sneaker.gif", "BİR SNEAKER'DAN FAZLASI", "Her dönemin favorisi, her stilin vazgeçilmezi.", array(
        array("5003347891-061.jpg", "Nike", "HJ5228-009 NIKE V5 RNR Gri Erkek Lifestyle Ayakkabı", "5.599 TL", "%6 İndirim", "5.249 TL"),
        array("5003096660-115.jpg", "New Balance", "530 MR530S Beyaz - Mavi Kadın Lifestyle Ayakkabı", "7.499 TL"),
        array("5003398358-020.jpg", "Adidas", "IF6491 HANDBALL SPEZIAL W Gri Kadın Lifestyle Ayakkabı", "7.499 TL", "%28 İndirim", "5.349 TL"),
        array("5003422266-100.jpg", "Asics", "1203A537-026 GEL-KAYANO 14 Gümüş Erkek Lifestyle Ayakkabı", "11.699 TL")
    ));

    campaign("sehirden-uzak.jpg", "Kış Tatilinin Favori Ürünleri", "Seni Bekliyor!", "ALIŞVERİŞE BAŞLA");

    collection("MACERAYA HAZIRSAN", "BAŞ-LI-YO-RUZ!", array(
        "columbia.jpg" => "%55'e Varan İndirim",
        "helly-hansen.jpg" => "Sürpriz İndirimler",
        "salomon.jpg" => "%25'e Varan İndirim",
        "the-north-face.jpg" => "Sürpriz İndirimler"
    ));

    banner("banner-2.jpg");

    photoProducts("stanley.jpg", "Stanley: Maksimum Dayanıklılık", "Her güne, her ana hazır.", array(
        array("5003383222-682.jpg", "Stanley", "Pembe Termos The Transit Fliptop Mug 0.47L", "2.599 TL"),
        array("5003377328-400.jpg", "Stanley", "Mavi Termos The IceFlow™ Flip Straw 2.0 0.89L", "3.429 TL"),
        array("5003378820-400.jpg", "Stanley", "Mavi Termos The Transit Fliptop Mug 0.47L", "2.599 TL"),
        array("5003406467-700.jpg", "Stanley", "Sarı Termos The IceFlow™ Flip Straw 0.89L", "3.329 TL")
    ));

    collection("Keşfetmeye Başla!", "Hareketin Ritmini Yakala", array(
        "champion.jpg" => "Alışverişe Başla",
        "hoka.jpg" => "%30'a Varan İndirim",
        "brooks.jpg" => "%35'e Varan İndirim",
        "everlast.jpg" => "Şimdi İncele"
    ));

    collection("Bunlar Oyunun Bi' Parçası", "Performansını Destekleyen Parçalar!", array(
        "termos.jpg" => "Her An Yanında",
        "canta.jpg" => "Rotayı Oluştur",
        "kislik-aksesuar.jpg" => "Kışın Tamamlayıcısı",
        "corap.webp" => "Her Adımda Konfor"
    ));

    banner("banner-3.jpg");
    ?>

    <!-- Three photos -->
    <section class="w16">
        <div class="track">
            <a href="Products.php"><img src="images/index/kesif-trekking.jpg" alt="Trekking"></a>
            <a href="Products.php"><img src="images/index/kesif-dagcilik.jpg" alt="Dağcılık"></a>
            <a href="Products.php"><img src="images/index/kesif-kamp.jpg" alt="Kamp"></a>
        </div>
    </section>

    <!-- Sneakers of the season -->
    <section class="w10">
        <h2 class="title">SEZONUN FAV SNEAKER'LARI ⬇️</h2>
        <div class="slider">
            <div class="track">
                <div class="intro">
                    <div class="count">535</div>
                    <p>HEMEN KEŞFET!</p>
                    <a class="more" href="Products.php">KEŞFET<i class="ico">&#xe92c;</i></a>
                </div>
                <?php
                product(array("5003249332-020.jpg", "New Balance", "530 MR530C Gri Kadın Lifestyle Ayakkabı", "7.499 TL"));
                product(array("5003292442-001.jpg", "Nike", "HJ5228-004 NIKE V5 RNR Siyah - Gri Erkek Lifestyle Ayakkabı HJ5228-004 NIKE V5 RNR", "5.599 TL"));
                product(array("5003422244-100.jpg", "Asics", "1203A537-110 W GEL-KAYANO 14 Beyaz Kadın Lifestyle Ayakkabı", "11.699 TL"));
                product(array("5003342270-020.jpg", "Adidas", "KI6821 SPIRITAIN 2000 Gri Kadın Lifestyle Ayakkabı", "4.849 TL", "3000 TL'ye 500 TL, 5000 TL'ye 1000 TL İndirim", "4.349 TL"));
                product(array("5003406142-271.jpg", "Nike", "HQ2056-108 W NIKE AIR MAX MOTO 2K Krem Kadın Lifestyle Ayakkabı", "7.799 TL", "%17 İndirim", "6.399 TL"));
                ?>
            </div>
            <a class="next ico" href="Products.php">&#xe911;</a>
        </div>
    </section>

    <?php
    collection("Yeni Rotalar, Güçlü Ekipmanlar", "KEŞİF BAŞ-LA-SIN!", array(
        "kamp.webp" => "Kamp Ekipmanları",
        "paten-bisiklet.webp" => "Paten & Bisiklet",
        "dagcilik.webp" => "Dağcılık",
        "trekking.webp" => "Trekking"
    ));

    collection("Tarzını Yansıtan", "Sneaker'ları Keşfet!", array(
        "ikonik.jpg" => "Zamansız Adımlar",
        "renkli.webp" => "Tarzını Yansıt",
        "beyaz.jpg" => "Stilini Tamamla",
        "sokak-stili.webp" => "Hemen Keşfet"
    ));
    ?>

    <!-- Popular searches -->
    <div class="cloud">
        <h3>Popüler Aramalar</h3>
        <div>
            <a href="Products.php?search=Nike">Nike</a>
            <a href="Products.php?search=Adidas">Adidas</a>
            <a href="Products.php?search=Skechers">Skechers</a>
            <a href="Products.php?search=Tommy+Hilfiger">Tommy Hilfiger</a>
            <a href="Products.php?search=Discovery+Expedition">Discovery Expedition</a>
            <a href="Products.php?search=F+By+Fabrika">F By Fabrika</a>
            <a href="Products.php?search=Calvin+Klein+Jeans">Calvin Klein Jeans</a>
            <a href="Products.php?search=Tommy+Jeans">Tommy Jeans</a>
            <a href="Products.php?search=Levis">Levis</a>
            <a href="Products.php?search=Puma">Puma</a>
            <a href="Products.php?search=Fabrika">Fabrika</a>
        </div>
    </div>
</main>

<!-- Footer -->
<div class="wrap seo">
    <div class="seo-text">
        <p>Spor yapmak yalnızca fit vücuda sahip olmayı değil; bir yaşam tarzını simgeliyor. Bedenen ve ruhen insan sağlığını iyi etkileyen hatta düşünceleri bile değiştiren spor aslında olmazsa olmazımız. Sporu günlük hayatına dahil edenler, <u>spor giyim</u>in önemini en iyi bilenler. Sizi rahat hissettirecek, özgürce hareket edebileceğiniz parçalar artık günlük hayatta da sıklıkla tercih ediliyor. Spor yaparken kendinizi en iyi şekilde yansıtabileceğiniz spor giyim seçeneklerini Boyner’de bulabilirsiniz.</p>
        <h3>Spor Giyim Tarzı</h3>
        <p>Sizce de son günlerin yükselişini spor giyim tarzı yakalamıyor mu?Eskiden spor giyim yalnızca sporculara özgü bir tarz gibi düşünülse de artık hepimizin dolabında en az birkaç tane spor giysi var. Üstelik oldukça devingen giyim trendleri, farklı tarzları birleştirip herkesin stiline dahil olabilecek ürünlerin ortaya çıkmasını sağlıyor.</p>
        <p>Erkek ve <u>kadın spor giyim</u> denildiğinde en sık tercih edilen ürün t-shirtler. Moda evreninin belki de en zamansız parçalarından olan t-shirtler, gardıropların temel nesnesi. Hem her anın kurtarıcısı hem de her tarza hitap eden t-shirtler sayısız renk, desen, model ve slimfit, regular ya da oversize gibi kalıplara sahipler. Kısacası mutlaka her tarzın bir t-shirt’ü var.</p>
        <p>Eşofmanlar, spor giyimin en önemli parçalarından. Rahat bir eşofman altının rahatlığı başka hangi pantolonda var? Spor giyim tarzının ana kombin parçalarından birisi olan …</p>
    </div>
    <span class="more">Devamını Gör<i class="ico">&#xe920;</i></span>
</div>
<?php include "Footer.php"; ?>

<!-- Login window -->
<div id="giris" class="login <?php if ($error != "") { echo "open"; } ?>">
    <div class="login-box">
        <a class="close" href="Index.php">&times;</a>
        <?php if (isset($_SESSION['user'])) { ?>
            <h2>Hesabım</h2>
            <p>Hoş geldin, <?php echo $_SESSION['user']; ?></p><br>
            <a class="dark" href="Products.php">ALIŞVERİŞE BAŞLA</a>
            <a href="Index.php?logout=1">Çıkış Yap</a>
        <?php } else { ?>
            <h2>Giriş Yap</h2>
            <form method="post" action="Index.php">
                <input type="text" name="username" placeholder="Kullanıcı Adı" required>
                <input type="password" name="password" placeholder="Şifre" required>
                <input class="dark" type="submit" value="GİRİŞ YAP">
            </form>
            <p class="error"><?php echo $error; ?></p>
            <p class="note">Üyelik sayfası yoktur. Veritabanında kayıtlı kullanıcı adı ve şifre ile giriş yapılır.</p>
        <?php } ?>
        <p class="note">ISE311 Team 1 ders projesidir, Boyner ile bağlantılı değildir.</p>
    </div>
</div>

</body>
</html>
