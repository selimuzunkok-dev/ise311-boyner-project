<?php
// Top of every page: from <!DOCTYPE html> to the opening <main>.
// The page sets $pageTitle before it requires this file.

// Read all brands once (the menu, the footer and the filters on products.php list them)
$headerBrands = [];
$headerSql = "SELECT id, name FROM brands ORDER BY name";
$headerResult = mysqli_query($conn, $headerSql);
while ($headerRow = mysqli_fetch_assoc($headerResult)) {
    $headerBrands[] = $headerRow;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Boyner Outdoor</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/<?php echo $pageCss; ?>">
</head>
<body>

<!-- Row 1: logo, search box, user links and basket -->
<header>
    <div class="wrapper header-main">
        <a class="logo" href="index.php">BOYNER</a>

        <form class="search-form" method="get" action="products.php">
            <button type="submit"><img src="images/site/icon-search.svg" alt="Ara" width="24" height="24"></button>
            <input type="text" name="q" placeholder="Hadi gel aradığını hızlıca bulalım…"
                   value="<?php if (isset($_GET['q'])) { echo htmlspecialchars($_GET['q']); } ?>">
        </form>

        <div class="header-links">
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a class="header-link" href="index.php">
                    <img src="images/site/icon-user.svg" alt="" width="30" height="30">
                    <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                </a>
                <a class="header-link" href="logout.php">Çıkış Yap</a>
            <?php } else { ?>
                <a class="header-link" href="index.php">
                    <img src="images/site/icon-user.svg" alt="" width="30" height="30">
                    Giriş Yap
                </a>
            <?php } ?>
            <a class="header-link" href="summary.php">
                <img src="images/site/icon-bag.svg" alt="" width="30" height="30">
                Sepetim
                <span class="basket-count"><?php echo basketCount(); ?></span>
            </a>
        </div>
    </div>
</header>

<!-- Row 2: the menu. Only "Kadın", "Erkek" and "Spor & Outdoor" are links. -->
<nav class="main-menu">
    <ul class="wrapper main-menu-list">
        <li><a href="products.php?gender[]=Kadın">Kadın</a></li>
        <li><a href="products.php?gender[]=Erkek">Erkek</a></li>
        <li><span>Ayakkabı &amp; Çanta</span></li>
        <li><span>Kozmetik</span></li>
        <li><span>Saat &amp; Aksesuar</span></li>

        <!-- The panel under this item opens with CSS when the mouse is over it -->
        <li class="menu-dropdown">
            <a href="products.php">Spor &amp; Outdoor</a>
            <div class="dropdown-panel">
                <div class="wrapper dropdown-columns">
                    <div>
                        <p class="dropdown-title">Kategoriler</p>
                        <a href="products.php?category[]=1">Outdoor Ayakkabı</a>
                        <a href="products.php?category[]=2">Outdoor Bot</a>
                        <a href="products.php">Tüm Ürünler</a>
                    </div>
                    <div class="dropdown-brands">
                        <p class="dropdown-title">Markalar</p>
                        <?php foreach ($headerBrands as $headerBrand) { ?>
                            <a href="products.php?brand[]=<?php echo $headerBrand['id']; ?>"><?php echo htmlspecialchars($headerBrand['name']); ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </li>

        <li><span>Çocuk</span></li>
        <li><span>Ev &amp; Yaşam &amp; Elektronik</span></li>
        <li><span>Hediye</span></li>
        <li><span class="menu-sale">Outlet</span></li>
        <li><span>Markalar</span></li>
    </ul>
</nav>

<main class="wrapper">
