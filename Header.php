<?php
// Header.php: the header and the menu of every page (logo, search box, icons).
?>
<div class="topbar">
    <div class="wrap top">
        <a class="logo" href="Index.php"><img src="images/index/logo.svg" alt="BoynerLogo" width="176" height="24"></a>
        <form class="search" action="Products.php">
            <i class="ico">&#xea4c;</i>
            <input type="text" name="search" placeholder="Hadi gel aradığını hızlıca bulalım..." value="<?php if (isset($_GET['search'])) { echo htmlspecialchars($_GET['search']); } ?>">
        </form>
        <div class="icons">
            <div class="account">
                <a class="ico" href="Index.php#giris">&#xe900;</a>
                <div class="dropdown">
                    <?php if (isset($_SESSION['user'])) { ?>
                        <p class="hello">Hoş geldin, <?php echo $_SESSION['user']; ?></p>
                        <a class="dark" href="Summary.php">SEPETİM</a>
                        <hr>
                        <a class="row" href="Products.php"><i class="ico">&#xea4c;</i>Ürünler</a>
                        <a class="row" href="Index.php?logout=1"><i class="ico">&#xe900;</i>Çıkış Yap</a>
                    <?php } else { ?>
                        <a class="dark" href="Index.php#giris">GİRİŞ YAP</a>
                        <p>Hesabın yok mu?<a href="Index.php#giris">Üye ol</a></p>
                        <hr>
                        <a class="row" href="Index.php#giris"><i class="ico">&#xe9b4;</i>Sipariş Takip</a>
                        <a class="row" href="Index.php#giris"><i class="ico">&#xea36;</i>Destek Yardım</a>
                    <?php } ?>
                </div>
            </div>
            <a class="ico" href="Index.php#giris">&#xe9e1;</a>
            <a class="ico" href="Summary.php">&#xe971;</a>
        </div>
    </div>
</div>
<div class="menubar">
    <nav class="wrap menu">
        <a class="red" href="Products.php">ÇILGIN KELEBEK</a>
        <a href="Products.php">KADIN</a>
        <a href="Products.php">ERKEK</a>
        <a href="Products.php">AYAKKABI &amp; ÇANTA</a>
        <a href="Products.php">KOZMETİK</a>
        <a href="Products.php">SAAT &amp; AKSESUAR</a>
        <a href="Products.php">SPOR &amp; OUTDOOR</a>
        <a href="Products.php">ÇOCUK</a>
        <a href="Products.php">EV &amp; YAŞAM &amp; ELEKTRONİK</a>
        <a href="Products.php">HEDİYE</a>
        <a class="red" href="Products.php">OUTLET</a>
        <a href="Products.php">MARKALAR</a>
    </nav>
</div>
