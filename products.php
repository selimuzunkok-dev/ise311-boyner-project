<?php
// products.php: the product list with search, filters and sorting.
// The choices are in the address, for example products.php?q=terrex&gender[]=Kadın&sort=price_asc
require 'config.php';
requireLogin();

// Remember this list, so the other pages can link back to the same filtered list
$_SESSION['last_list'] = $_SERVER['REQUEST_URI'];

$q = '';
$genders = [];
$brands = [];
$categories = [];
$sort = '';

// Search text
if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
}

// Gender checkboxes: text values, so they are escaped for the SQL
if (isset($_GET['gender'])) {
    foreach ($_GET['gender'] as $value) {
        $genders[] = mysqli_real_escape_string($conn, $value);
    }
}

// Brand and category checkboxes: the values are ids, so they are turned into numbers
if (isset($_GET['brand'])) {
    foreach ($_GET['brand'] as $value) {
        $brands[] = (int) $value;
    }
}
if (isset($_GET['category'])) {
    foreach ($_GET['category'] as $value) {
        $categories[] = (int) $value;
    }
}

if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
}

// Build the query step by step. WHERE 1=1 is always true, so every filter can start with AND.
$sql = "SELECT p.*, b.name AS brand_name
        FROM products p
        JOIN brands b ON b.id = p.brand_id
        WHERE 1=1";

if ($q != '') {
    $safeQ = mysqli_real_escape_string($conn, $q);
    $sql = $sql . " AND (p.name LIKE '%$safeQ%' OR b.name LIKE '%$safeQ%')";
}

// implode joins the array items, for example ('Erkek', 'Kadın') or (1, 10)
if (count($genders) > 0) {
    $sql = $sql . " AND p.gender IN ('" . implode("', '", $genders) . "')";
}
if (count($brands) > 0) {
    $sql = $sql . " AND p.brand_id IN (" . implode(", ", $brands) . ")";
}
if (count($categories) > 0) {
    $sql = $sql . " AND p.category_id IN (" . implode(", ", $categories) . ")";
}

if ($sort == 'price_asc') {
    $sql = $sql . " ORDER BY p.price ASC, p.id";
} elseif ($sort == 'price_desc') {
    $sql = $sql . " ORDER BY p.price DESC, p.id";
} else {
    $sql = $sql . " ORDER BY p.id";
}

$result = mysqli_query($conn, $sql);
$productCount = mysqli_num_rows($result);

$pageCss = 'products.css';
$pageTitle = 'Outdoor Ayakkabı';
require 'includes/header.php';
?>

<nav class="breadcrumb">
    <a href="index.php">Anasayfa</a>
    <span class="breadcrumb-sep">/</span>
    <span>Outdoor Ayakkabı</span>
</nav>

<a class="back-link" href="index.php">&larr; Ana sayfaya dön</a>

<!-- One GET form holds the search box, the filters and the sort list -->
<form id="filterForm" method="get" action="products.php">
    <div class="row">

        <!-- Left column: the filters -->
        <aside class="products-filters">

            <div class="products-filter">
                <h2 class="products-filter-title">Cinsiyet</h2>
                <label class="check-row">
                    <input type="checkbox" name="gender[]" value="Erkek" <?php if (in_array('Erkek', $genders)) { echo 'checked'; } ?>>
                    <span>Erkek</span>
                </label>
                <label class="check-row">
                    <input type="checkbox" name="gender[]" value="Kadın" <?php if (in_array('Kadın', $genders)) { echo 'checked'; } ?>>
                    <span>Kadın</span>
                </label>
            </div>

            <!-- $headerBrands is the list of all brands, read in header.php -->
            <div class="products-filter">
                <h2 class="products-filter-title">Marka</h2>
                <?php foreach ($headerBrands as $brand) { ?>
                    <label class="check-row">
                        <input type="checkbox" name="brand[]" value="<?php echo $brand['id']; ?>" <?php if (in_array($brand['id'], $brands)) { echo 'checked'; } ?>>
                        <span><?php echo htmlspecialchars($brand['name']); ?></span>
                    </label>
                <?php } ?>
            </div>

            <div class="products-filter">
                <h2 class="products-filter-title">Ürün Çeşidi</h2>
                <?php
                $sql = "SELECT id, name FROM categories ORDER BY id";
                $categoryResult = mysqli_query($conn, $sql);
                while ($category = mysqli_fetch_assoc($categoryResult)) {
                    ?>
                    <label class="check-row">
                        <input type="checkbox" name="category[]" value="<?php echo $category['id']; ?>" <?php if (in_array($category['id'], $categories)) { echo 'checked'; } ?>>
                        <span><?php echo htmlspecialchars($category['name']); ?></span>
                    </label>
                <?php } ?>
            </div>

            <a class="products-clear" href="products.php">Filtreleri temizle</a>

        </aside>

        <!-- Right column: title, sort list, search box and the products -->
        <div class="products-main">

            <div class="section-head">
                <h1 class="page-title">Outdoor Ayakkabı
                    <span class="page-title-count"><?php echo $productCount; ?> Sonuç</span>
                </h1>
                <select name="sort">
                    <option value="">Önerilen Sıralama</option>
                    <option value="price_asc" <?php if ($sort == 'price_asc') { echo 'selected'; } ?>>Fiyat - Düşükten Yükseğe</option>
                    <option value="price_desc" <?php if ($sort == 'price_desc') { echo 'selected'; } ?>>Fiyat - Yüksekten Düşüğe</option>
                </select>
            </div>

            <div class="products-search">
                <img src="images/site/icon-search.svg" alt="" width="20" height="20">
                <input type="text" name="q" placeholder="Ürün adı veya marka ara…" value="<?php echo htmlspecialchars($q); ?>">
                <button type="submit" class="btn btn-primary">Filtrele</button>
            </div>

            <?php if ($productCount > 0) { ?>
                <div class="product-grid">
                    <?php
                    while ($product = mysqli_fetch_assoc($result)) {
                        renderProductCard($product);
                    }
                    ?>
                </div>
            <?php } else { ?>
                <p class="empty-state">Seçimlerine uygun sonuç bulamadık.</p>
            <?php } ?>

        </div>

    </div>
</form>

<?php require 'includes/footer.php'; ?>
