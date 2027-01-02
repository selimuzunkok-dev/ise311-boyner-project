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
        <a href="Products.php?gender=Kadın">KADIN</a>
        <a href="Products.php?gender=Erkek">ERKEK</a>
        <a href="Products.php">AYAKKABI &amp; ÇANTA</a>
        <a href="Products.php">KOZMETİK</a>
        <a href="Products.php">SAAT &amp; AKSESUAR</a>
        <a href="Products.php">SPOR &amp; OUTDOOR</a>
        <a href="Products.php">ÇOCUK</a>
        <a href="Products.php">EV &amp; YAŞAM &amp; ELEKTRONİK</a>
        <a class="red" href="Products.php">OLAY KASIM</a>
        <a href="Products.php">MARKALAR</a>
    </nav>
</div>
<?php
// Back link: the session keeps the addresses of the visited pages in order.
// "< Geri" opens the page before this one with back=1, and this page leaves the list.
$page = basename($_SERVER['PHP_SELF']);
$query = $_GET;
unset($query['back']);
$here = $page;
if (count($query) > 0) {
    $here = $page . "?" . http_build_query($query);
}
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = array();
}
$last = count($_SESSION['history']) - 1;
if (isset($_GET['back']) && $last > 0 && $_SESSION['history'][$last - 1] == $here) {
    // The user came with the back link: remove the page that was left
    array_pop($_SESSION['history']);
} elseif ($last >= 0 && explode("?", $_SESSION['history'][$last])[0] == $page) {
    // Same page again (for example with another filter): keep only the new address
    $_SESSION['history'][$last] = $here;
} else {
    $_SESSION['history'][] = $here;
}
$last = count($_SESSION['history']) - 1;
if ($last > 0) {
    $back = $_SESSION['history'][$last - 1];
    if (strpos($back, "?") === false) {
        $back = $back . "?back=1";
    } else {
        $back = $back . "&back=1";
    }
?>
<div class="wrap back"><a href="<?php echo htmlspecialchars($back); ?>">&lt; Geri</a></div>
<?php } ?>
