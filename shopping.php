<?php
// shopping.php: details of one product (photos, price, colour, sizes) and "add to basket"
require 'config.php';
requireLogin();
$pageCss = 'shopping.css';

// Product id from the address (shopping.php?id=5)
$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

// The back link goes to the last product list the visitor saw
$backLink = 'products.php';
if (isset($_SESSION['last_list'])) {
    $backLink = $_SESSION['last_list'];
}

// Add to basket: runs when the form is sent
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $size = '';
    if (isset($_POST['size'])) {
        $size = mysqli_real_escape_string($conn, $_POST['size']);
    }

    // The size must belong to this product and must be in stock
    $sql = "SELECT size FROM product_sizes WHERE product_id = $id AND size = '$size' AND stock > 0";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 0) {
        header('Location: shopping.php?id=' . $id . '&error=size');
        exit;
    }

    // Take the size as it is written in the database
    $row = mysqli_fetch_assoc($result);
    $size = $row['size'];

    // One basket line per product + size, for example "12_38"
    $key = $id . '_' . $size;
    if (isset($_SESSION['basket'][$key])) {
        // Already in the basket: only the quantity grows
        $_SESSION['basket'][$key]['qty'] = $_SESSION['basket'][$key]['qty'] + 1;
    } else {
        $_SESSION['basket'][$key] = ['product_id' => $id, 'size' => $size, 'qty' => 1];
    }

    // Redirect, so refreshing the page does not add the product again
    header('Location: shopping.php?id=' . $id . '&added=1&size=' . $size);
    exit;
}

// Read the product with its brand and category names
$sql = "SELECT p.*, b.name AS brand_name, c.name AS category_name
        FROM products p
        JOIN brands b ON b.id = p.brand_id
        JOIN categories c ON c.id = p.category_id
        WHERE p.id = $id";
$result = mysqli_query($conn, $sql);

// Unknown id: show a short message with a link back, and stop here
if (mysqli_num_rows($result) == 0) {
    $pageTitle = 'Ürün bulunamadı';
    require 'includes/header.php';
    ?>
    <nav class="breadcrumb">
        <a href="index.php">Anasayfa</a>
        <span class="breadcrumb-sep">/</span>
        <a href="products.php">Outdoor Ayakkabı</a>
    </nav>
    <a class="back-link" href="<?php echo htmlspecialchars($backLink); ?>">&larr; Ürünlere dön</a>
    <p class="empty-state">Ürün bulunamadı.</p>
    <?php
    require 'includes/footer.php';
    exit;
}

$product = mysqli_fetch_assoc($result);

$pageTitle = $product['brand_name'] . ' ' . $product['name'];
require 'includes/header.php';
?>

<nav class="breadcrumb">
    <a href="index.php">Anasayfa</a>
    <span class="breadcrumb-sep">/</span>
    <a href="products.php">Outdoor Ayakkabı</a>
    <span class="breadcrumb-sep">/</span>
    <span><?php echo htmlspecialchars($product['name']); ?></span>
</nav>

<a class="back-link" href="<?php echo htmlspecialchars($backLink); ?>">&larr; Ürünlere dön</a>

<!-- Messages after "add to basket" (the redirect above puts added or error into the address) -->
<?php if (isset($_GET['added']) && isset($_GET['size'])) { ?>
    <p class="message message-success">
        Ürün sepete eklendi (beden: <?php echo htmlspecialchars($_GET['size']); ?>).
        <a href="summary.php">Sepete git</a>
    </p>
<?php } ?>
<?php if (isset($_GET['error'])) { ?>
    <p class="message message-error">Lütfen stokta olan bir beden seç.</p>
<?php } ?>

<!-- Photos on the left, product information on the right -->
<section class="row">

    <div class="col-half row">
        <!-- Small photos: a click shows that photo as the large one (see js/main.js) -->
        <div class="shop-thumbs">
            <?php
            $sql = "SELECT image_file FROM product_images WHERE product_id = $id ORDER BY sort_order";
            $imageResult = mysqli_query($conn, $sql);
            while ($image = mysqli_fetch_assoc($imageResult)) {
                ?>
                <img class="shop-thumb" src="images/products/<?php echo htmlspecialchars($image['image_file']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php } ?>
        </div>

        <!-- Large photo -->
        <div class="shop-main-image">
            <?php if ($product['badge'] != '') { ?>
                <span class="product-badge"><?php echo htmlspecialchars($product['badge']); ?></span>
            <?php } ?>
            <img id="mainImage" src="images/products/<?php echo htmlspecialchars($product['main_image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
    </div>

    <div class="col-half">
        <div class="shop-info">
            <h1 class="shop-title">
                <strong><?php echo htmlspecialchars($product['brand_name']); ?></strong>
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>

            <!-- Old price and discount only when the product is discounted -->
            <div class="price-block">
                <?php if ($product['old_price'] > $product['price']) { ?>
                    <span class="price-old"><?php echo formatPrice($product['old_price']); ?></span>
                    <span class="discount-badge"><?php echo formatPrice($product['old_price'] - $product['price']); ?> İndirim</span>
                <?php } ?>
                <span class="price-now"><?php echo formatPrice($product['price']); ?></span>
            </div>

            <!-- Rating: five stars, as many blue ones as the rounded rating -->
            <?php if ($product['rating'] > 0) { ?>
                <p class="shop-rating">
                    <?php
                    for ($star = 1; $star <= 5; $star++) {
                        if ($star <= round($product['rating'])) {
                            echo '<span class="shop-star shop-star-on">&#9733;</span> ';
                        } else {
                            echo '<span class="shop-star">&#9733;</span> ';
                        }
                    }
                    ?>
                    <span><?php echo number_format($product['rating'], 1, ',', '.'); ?> / 5</span>
                </p>
            <?php } ?>

            <p class="shop-color">Renk: <strong><?php echo htmlspecialchars($product['color']); ?></strong></p>

            <!-- Add to basket form, sent to this page -->
            <form method="post" action="shopping.php?id=<?php echo $id; ?>">
                <div class="field">
                    <label for="size">Beden</label>
                    <select id="size" name="size" required>
                        <option value="">Seç</option>
                        <?php
                        $sql = "SELECT size, stock FROM product_sizes WHERE product_id = $id ORDER BY id";
                        $sizeResult = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($sizeResult)) {
                            $sizeText = htmlspecialchars($row['size']);
                            if ($row['stock'] > 0) {
                                echo '<option value="' . $sizeText . '">' . $sizeText . '</option>';
                            } else {
                                echo '<option value="' . $sizeText . '" disabled>' . $sizeText . ' - Tükendi</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">SEPETE EKLE</button>
            </form>
        </div>
    </div>

</section>

<!-- Product information: features and description -->
<section class="shop-section">
    <h2 class="section-title">Ürün Bilgileri</h2>
    <div class="row">
        <div class="col-half">
            <h3 class="shop-subtitle">Ürün Özellikleri</h3>
            <dl class="shop-specs">
                <div>
                    <dt>Marka</dt>
                    <dd><?php echo htmlspecialchars($product['brand_name']); ?></dd>
                </div>
                <div>
                    <dt>Kategori</dt>
                    <dd><?php echo htmlspecialchars($product['category_name']); ?></dd>
                </div>
                <div>
                    <dt>Cinsiyet</dt>
                    <dd><?php echo htmlspecialchars($product['gender']); ?></dd>
                </div>
                <div>
                    <dt>Renk</dt>
                    <dd><?php echo htmlspecialchars($product['color']); ?></dd>
                </div>
            </dl>
        </div>
        <div class="col-half">
            <h3 class="shop-subtitle">Ürün Açıklaması</h3>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
