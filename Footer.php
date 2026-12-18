<?php
// Footer.php: the link columns and the bottom line of every page (a * marks a bold link).
$footer = array(
    "BOYNER" => array("Kurumsal", "Mağazalar", "Keşfet", "Duyuru", "Sosyal Sorumluluk", "Kariyer", "Kurumsal Satış", "Toplu Satış", "Satıcılar", "Bilgi Güvenliği Politikası"),
    "KATEGORİLER" => array("Kadın", "Erkek", "Çocuk", "Spor & Outdoor", "Kozmetik", "Ev & Yaşam & Elektronik", "Erkek Ayakkabı", "Erkek Parfüm", "Kadın Parfüm", "Kadın Çanta", "Ayakkabı & Çanta", "Kadın Topuklu Ayakkabı", "Erkek Pantolon", "Çocuk Spor Ayakkabı", "Erkek Sneaker", "Kadın Sneaker", "Güneş Gözlüğü", "Erkek T-Shirt", "Kadın T-Shirt", "Erkek Mayo", "Plaj Giyim"),
    "MARKALAR" => array("Adidas", "Tommy Hilfiger", "Skechers", "Calvin Klein", "Nike", "Fabrika", "New Balance", "Guess", "Asics", "Puma", "Discovery Expedition", "Levis", "Burberry", "Altınyıldız Classics", "Clinique", "Buratti", "United Colors of Benetton", "Shiseido", "Jean Paul Gaultier", "Grimelange", "Tüm Markalar"),
    "ÖZEL SAYFALAR" => array("*OLAY KASIM", "*11.11", "Black Friday", "Yılbaşı", "Kelebek", "Babalar Günü", "Sevgililer Günü", "Boyner NOW", "Outlet", "Anneler Günü", "Okula Dönüş", "Hediye Önerileri", "Öğretmenler Günü", "Doğum Günü", "Ev Hediyeleri", "Düğün & Abiye Elbise", "Mezuniyet Elbisesi", "Kargo Bedava", "*HEDİYE KARTLARI", "*BOYNER MAG", "*AĞAÇLAR FISILDIYOR"),
    "YARDIM" => array("Bize Ulaşın", "İşlem Rehberi Ve Sıkça Sorulan Sorular", "Müşteri Hizmetleri", "Kampanyalar", "*444 29 67", "*0850 800 29 67", "*KOLAY İADE", "*SİPARİŞ TAKİBİ"),
    "Mobil Uygulamalar" => array()
);
?>
<footer>
<div class="links">
    <div class="columns">
        <?php
        foreach ($footer as $title => $items) {
            echo '<div class="column"><h4>' . $title . '</h4>';
            foreach ($items as $item) {
                if ($item[0] == "*") {
                    echo '<span class="b">' . substr($item, 1) . '</span>';
                } else {
                    echo '<span>' . $item . '</span>';
                }
            }
            if ($title == "BOYNER") {
                echo '<img src="images/index/etbis.webp" alt="ETBİS" width="72" height="85"><img src="images/index/trgo.webp" alt="TR GO" width="72" height="72">';
            }
            if ($title == "YARDIM") {
                echo '<div class="social ico"><i>&#xe9cb;</i><i>&#xe9f1;</i><i>&#xea95;</i><i>&#xea94;</i></div>';
            }
            if ($title == "Mobil Uygulamalar") {
                echo '<img src="images/index/appstore.webp" alt="App Store" height="32"><img src="images/index/google-play.webp" alt="Google Play" height="32"><img src="images/index/app-gallery.webp" alt="AppGallery" height="34">';
            }
            echo '</div>';
        }
        ?>
    </div>
</div>

<div class="bottom">
    <div class="wrap">
        <img src="images/index/boyner-group.webp" alt="Boyner Group" width="149" height="26">
        © 2026 Boyner Büyük Mağazacılık A.Ş.
        <nav><span>Üyelik Sözleşmesi</span><span>Site Kullanım ve Gizlilik Şartları</span><span>KVKK Aydınlatma Metni</span></nav>
    </div>
</div>
</footer>
