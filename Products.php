<?php
// Products.php: lists the 30 products with search, two filters and price sorting.
include "Config.php";

// Only logged-in users can see this page
if (!isset($_SESSION['user'])) {
    header("Location: Index.php#giris");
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
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

<?php include "Header.php"; ?>

<main class="wrap">
    <div class="crumb"><a href="Index.php">Anasayfa</a><span>/</span><a href="Index.php">Spor</a><span>/</span>Outdoor Ayakkabı &amp; Bot</div>
    <h1>Outdoor Ayakkabı &amp; Bot <span>(<?php echo $count; ?> Ürün)</span></h1>

    <!-- Filters and sorting (the search text comes from the search box in the header) -->
    <form class="filters" method="get" action="Products.php">
        <input type="hidden" name="search" value="<?php if (isset($_GET['search'])) { echo htmlspecialchars($_GET['search']); } ?>">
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
        <input class="dark" type="submit" value="FİLTRELE">
    </form>

    <?php if ($count == 0) { ?>
        <p class="empty">Ürün bulunamadı.</p>
    <?php } ?>

    <!-- Product cards -->
    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <a class="card" href="Shopping.php?id=<?php echo $row['id']; ?>">
                <img src="images/products/<?php echo $row['image1']; ?>" alt="Ürün görseli">
                <span class="info"><span class="name"><b><?php echo $row['brand']; ?></b> <?php echo $row['name']; ?></span><i class="ico">&#xe9e2;</i></span>
                <b><?php echo number_format($row['price'], 2, ",", "."); ?> TL</b>
            </a>
        <?php } ?>
    </div>
</main>

<?php include "Footer.php"; ?>

</body>
</html>
