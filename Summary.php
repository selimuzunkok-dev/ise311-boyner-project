<?php
// Summary.php: lists the basket, changes the quantities, deletes products and shows the total.
include "Config.php";

// Only logged-in users can see this page
if (!isset($_SESSION['user'])) {
    header("Location: Index.php");
    exit;
}

// Increase the quantity of a product
if (isset($_GET['increase'])) {
    $id = intval($_GET['increase']);
    if (isset($_SESSION['basket'][$id])) {
        $_SESSION['basket'][$id]++;
    }
    header("Location: Summary.php");
    exit;
}

// Decrease the quantity and remove the product when it reaches 0
if (isset($_GET['decrease'])) {
    $id = intval($_GET['decrease']);
    if (isset($_SESSION['basket'][$id])) {
        $_SESSION['basket'][$id]--;
        if ($_SESSION['basket'][$id] == 0) {
            unset($_SESSION['basket'][$id]);
        }
    }
    header("Location: Summary.php");
    exit;
}

// Delete a product from the basket
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    unset($_SESSION['basket'][$id]);
    header("Location: Summary.php");
    exit;
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Boyner Spor &amp; Outdoor - Sepet</title>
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
    <a class="back" href="Products.php">&larr; Alışverişe devam et</a>
    <h1>Sepetim</h1>

    <?php if (count($_SESSION['basket']) == 0) { ?>
        <p>Sepetiniz boş. <a href="Products.php">Ürünlere göz atın.</a></p>
    <?php } else { ?>

        <!-- Basket table -->
        <table>
            <tr>
                <th>Görsel</th>
                <th>Ürün</th>
                <th>Beden</th>
                <th>Fiyat</th>
                <th>Adet</th>
                <th>Tutar</th>
                <th>İşlem</th>
            </tr>
            <?php
            foreach ($_SESSION['basket'] as $id => $quantity) {
                $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
                $row = mysqli_fetch_assoc($result);
                $lineTotal = $row['price'] * $quantity;
                $total = $total + $lineTotal;
            ?>
            <tr>
                <td><img class="basket-photo" src="images/products/<?php echo $row['image1']; ?>" alt="Ürün görseli"></td>
                <td><strong><?php echo $row['brand']; ?></strong> <?php echo $row['name']; ?></td>
                <td><?php echo $_SESSION['size'][$id]; ?></td>
                <td><?php echo $row['price']; ?> TL</td>
                <td>
                    <a class="amount" href="Summary.php?decrease=<?php echo $id; ?>">-</a>
                    <?php echo $quantity; ?>
                    <a class="amount" href="Summary.php?increase=<?php echo $id; ?>">+</a>
                </td>
                <td><?php echo $lineTotal; ?> TL</td>
                <td><a href="Summary.php?delete=<?php echo $id; ?>">Sil</a></td>
            </tr>
            <?php } ?>
        </table>

        <p class="total">Toplam: <?php echo $total; ?> TL</p>
    <?php } ?>
</div>

<div id="footer">ISE311 Team 1 · Atılım Üniversitesi · 2026 · Ders projesidir, Boyner ile bağlantılı değildir.</div>

</body>
</html>
