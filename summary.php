<?php
// summary.php: the basket. Shows the lines, changes quantities, deletes lines and shows the total.
require 'config.php';
requireLogin();

// The basket is kept in the session; start with an empty one
if (!isset($_SESSION['basket'])) {
    $_SESSION['basket'] = [];
}

// Runs when a "+", "-" or "Sil" button is pressed
if (isset($_POST['key']) && isset($_POST['action'])) {
    $key = $_POST['key'];
    $action = $_POST['action'];

    // Only a line that is in the basket can be changed
    if (isset($_SESSION['basket'][$key])) {
        $qty = $_SESSION['basket'][$key]['qty'];

        if ($action == 'increase') {
            $_SESSION['basket'][$key]['qty'] = $qty + 1;
        } elseif ($action == 'decrease' && $qty > 1) {
            $_SESSION['basket'][$key]['qty'] = $qty - 1;
        } elseif ($action == 'delete') {
            unset($_SESSION['basket'][$key]);
        }
    }

    // Redirect, so refreshing the page does not repeat the action
    header('Location: summary.php');
    exit;
}

// The back link goes to the last product list the visitor saw
$backLink = 'products.php';
if (isset($_SESSION['last_list'])) {
    $backLink = $_SESSION['last_list'];
}

// These are added up while the lines are printed
$basketAmount = 0;   // prices before discount
$savings = 0;        // discounts
$total = 0;          // what the customer pays

$pageCss = 'summary.css';
$pageTitle = 'Sepetim';
require 'includes/header.php';
?>

<nav class="breadcrumb">
    <a href="index.php">Anasayfa</a>
    <span class="breadcrumb-sep">/</span>
    <span>Sepetim</span>
</nav>

<a class="back-link" href="<?php echo htmlspecialchars($backLink); ?>">&larr; Alışverişe devam et</a>

<?php if (count($_SESSION['basket']) == 0) { ?>

    <!-- Empty basket -->
    <div class="empty-state">
        <img src="images/site/icon-bag.svg" alt="" width="100" height="100">
        <h1 class="page-title">Sepetin boş görünüyor</h1>
        <p>Outdoor ayakkabı ve botlara göz atmaya ne dersin?</p>
        <a class="btn btn-primary" href="products.php">ALIŞVERİŞE BAŞLA</a>
    </div>

<?php } else { ?>

    <h1 class="page-title">Sepetim <span class="page-title-count"><?php echo basketCount(); ?> ürün</span></h1>

    <!-- Basket lines on the left, order summary on the right -->
    <div class="row">

        <div class="basket-list">
            <?php
            foreach ($_SESSION['basket'] as $key => $line) {
                // Read the product of this line
                $sql = "SELECT p.*, b.name AS brand_name
                        FROM products p
                        JOIN brands b ON b.id = p.brand_id
                        WHERE p.id = " . (int) $line['product_id'];
                $result = mysqli_query($conn, $sql);
                $product = mysqli_fetch_assoc($result);

                // List price = the old price when the product is discounted
                $listPrice = $product['price'];
                if ($product['old_price'] > $product['price']) {
                    $listPrice = $product['old_price'];
                }

                $lineTotal = $product['price'] * $line['qty'];
                $basketAmount = $basketAmount + $listPrice * $line['qty'];
                $savings = $savings + ($listPrice - $product['price']) * $line['qty'];
                $total = $total + $lineTotal;
                ?>
                <div class="basket-line">
                    <a class="basket-line-image" href="shopping.php?id=<?php echo $product['id']; ?>">
                        <img src="images/products/<?php echo htmlspecialchars($product['main_image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </a>

                    <div class="basket-line-text">
                        <a class="basket-line-name" href="shopping.php?id=<?php echo $product['id']; ?>">
                            <strong><?php echo htmlspecialchars($product['brand_name']); ?></strong>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                        <p class="basket-line-variant"><?php echo htmlspecialchars($product['color']); ?> / <?php echo htmlspecialchars($line['size']); ?></p>
                        <p class="basket-line-price">Birim fiyat: <?php echo formatPrice($product['price']); ?></p>
                    </div>

                    <!-- Quantity: one small form for each button -->
                    <div class="basket-qty">
                        <form method="post" action="summary.php">
                            <input type="hidden" name="key" value="<?php echo htmlspecialchars($key); ?>">
                            <input type="hidden" name="action" value="decrease">
                            <button type="submit">&minus;</button>
                        </form>

                        <span class="basket-qty-number"><?php echo $line['qty']; ?></span>

                        <form method="post" action="summary.php">
                            <input type="hidden" name="key" value="<?php echo htmlspecialchars($key); ?>">
                            <input type="hidden" name="action" value="increase">
                            <button type="submit">+</button>
                        </form>
                    </div>

                    <!-- Line total and the delete button (js/main.js asks before deleting) -->
                    <div class="basket-line-end">
                        <p class="basket-line-total"><?php echo formatPrice($lineTotal); ?></p>
                        <form class="delete-form" method="post" action="summary.php">
                            <input type="hidden" name="key" value="<?php echo htmlspecialchars($key); ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="basket-delete">Sil</button>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Order summary -->
        <aside class="basket-summary">
            <h2 class="basket-summary-title">Sipariş Özeti</h2>

            <p class="basket-summary-row">
                <span>Sepet Tutarı</span>
                <strong><?php echo formatPrice($basketAmount); ?></strong>
            </p>

            <?php if ($savings > 0) { ?>
                <p class="basket-summary-row">
                    <span>Kazancın</span>
                    <strong class="basket-green">-<?php echo formatPrice($savings); ?></strong>
                </p>
            <?php } ?>

            <p class="basket-summary-row">
                <span>Kargo</span>
                <strong class="basket-green">Ücretsiz</strong>
            </p>

            <p class="basket-summary-row basket-summary-total">
                <span>Toplam</span>
                <strong><?php echo formatPrice($total); ?></strong>
            </p>
        </aside>

    </div>

<?php } ?>

<?php require 'includes/footer.php'; ?>
