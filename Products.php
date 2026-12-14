<?php
// Products.php: lists the 30 products with search, two filters and price sorting.
include "Config.php";

// Only logged-in users can see this page
if (!isset($_SESSION['user'])) {
    header("Location: Index.php");
    exit;
}

// Read the search text, the filters and the sort order from the address
$search = "";
$gender = "";
$category = "";
$sort = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}
if (isset($_GET['gender'])) {
    $gender = mysqli_real_escape_string($conn, $_GET['gender']);
}
if (isset($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
}
if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
}

// Build the query step by step
$sql = "SELECT * FROM products WHERE (name LIKE '%$search%' OR brand LIKE '%$search%')";
if ($gender != "") {
    $sql = $sql . " AND gender = '$gender'";
}
if ($category != "") {
    $sql = $sql . " AND category = '$category'";
}
if ($sort == "asc") {
    $sql = $sql . " ORDER BY price ASC";
} elseif ($sort == "desc") {
    $sql = $sql . " ORDER BY price DESC";
}
$result = mysqli_query($conn, $sql);
$count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Boyner Spor &amp; Outdoor - Ürünler</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Menu -->
<div id="menu">
    <a class="logo" href="Index.php">BOYNER</a>
    <a href="Index.php">Ana Sayfa</a>
    <a href="Products.php">Ürünler</a>
    <a href="Summary.php"><img src="images/site/icon-bag.svg" alt="Sepet" width="20" height="20"> Sepet</a>
    <a href="Index.php?logout=1">Çıkış</a>
    <span>Hoş geldin, <?php echo $_SESSION['user']; ?></span>
</div>

<div id="content">
    <a class="back" href="Index.php">&larr; Ana sayfaya dön</a>
    <h1>Outdoor Ayakkabı &amp; Bot</h1>

    <!-- Search, filters and sorting -->
    <form method="get" action="Products.php">
        <input type="text" name="search" placeholder="Ürün adı veya marka" value="<?php if (isset($_GET['search'])) { echo $_GET['search']; } ?>">
        <select name="gender">
            <option value="">Cinsiyet: Tümü</option>
            <option value="Kadın" <?php if ($gender == "Kadın") { echo "selected"; } ?>>Kadın</option>
            <option value="Erkek" <?php if ($gender == "Erkek") { echo "selected"; } ?>>Erkek</option>
        </select>
        <select name="category">
            <option value="">Kategori: Tümü</option>
            <option value="Outdoor Ayakkabı" <?php if ($category == "Outdoor Ayakkabı") { echo "selected"; } ?>>Outdoor Ayakkabı</option>
            <option value="Outdoor Bot" <?php if ($category == "Outdoor Bot") { echo "selected"; } ?>>Outdoor Bot</option>
        </select>
        <select name="sort">
            <option value="">Sıralama: Önerilen</option>
            <option value="asc" <?php if ($sort == "asc") { echo "selected"; } ?>>Fiyat: Düşükten Yükseğe</option>
            <option value="desc" <?php if ($sort == "desc") { echo "selected"; } ?>>Fiyat: Yüksekten Düşüğe</option>
        </select>
        <input class="button" type="submit" value="Filtrele">
    </form>

    <p><?php echo $count; ?> ürün</p>
    <?php if ($count == 0) { ?>
        <p>Ürün bulunamadı.</p>
    <?php } ?>

    <!-- Product cards -->
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="card">
            <a href="Shopping.php?id=<?php echo $row['id']; ?>"><img src="images/products/<?php echo $row['image1']; ?>" alt="Ürün görseli"></a>
            <p class="brand"><?php echo $row['brand']; ?></p>
            <p><a href="Shopping.php?id=<?php echo $row['id']; ?>"><?php echo $row['name']; ?></a></p>
            <p class="price"><?php echo number_format($row['price'], 2); ?> TL</p>
        </div>
    <?php } ?>
</div>

<div id="footer">ISE311 Team 1 · Atılım Üniversitesi · 2026 · Ders projesidir, Boyner ile bağlantılı değildir.</div>

</body>
</html>
