<?php
// Functions used on more than one page

// Write a price the Turkish way: 5599 -> "5.599 TL", 1401.65 -> "1.401,65 TL"
function formatPrice($amount) {
    $text = number_format($amount, 2, ',', '.');
    $text = str_replace(',00', '', $text);
    return $text . ' TL';
}

// Number of items in the basket (sum of the quantities)
function basketCount() {
    $count = 0;
    if (isset($_SESSION['basket'])) {
        foreach ($_SESSION['basket'] as $line) {
            $count = $count + $line['qty'];
        }
    }
    return $count;
}

// Send visitors who are not logged in to the login page
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

// Print one product card. $p is a row of the products table with brand_name added.
function renderProductCard($p) {
    ?>
    <article class="product-card">
        <a class="product-card-image" href="shopping.php?id=<?php echo $p['id']; ?>">
            <?php if ($p['badge'] != '') { ?>
                <span class="product-badge"><?php echo htmlspecialchars($p['badge']); ?></span>
            <?php } ?>
            <img src="images/products/<?php echo htmlspecialchars($p['main_image']); ?>"
                 alt="<?php echo htmlspecialchars($p['name']); ?>">
        </a>
        <a class="product-card-text" href="shopping.php?id=<?php echo $p['id']; ?>">
            <span class="product-brand"><?php echo htmlspecialchars($p['brand_name']); ?></span>
            <span class="product-name"><?php echo htmlspecialchars($p['name']); ?></span>
        </a>
        <?php if ($p['rating'] > 0) { ?>
            <p class="product-rating">&#9733; <?php echo number_format($p['rating'], 1, ',', '.'); ?></p>
        <?php } ?>
        <div class="price-block">
            <?php if ($p['old_price'] > $p['price']) { ?>
                <span class="price-old"><?php echo formatPrice($p['old_price']); ?></span>
                <span class="discount-badge"><?php echo formatPrice($p['old_price'] - $p['price']); ?> İndirim</span>
            <?php } ?>
            <span class="price-now"><?php echo formatPrice($p['price']); ?></span>
        </div>
    </article>
    <?php
}
