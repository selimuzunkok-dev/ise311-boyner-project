<?php
// Summary.php: lists the basket, changes the quantities, deletes products and shows the total.
include "Config.php";

// Only logged-in users can see this page
if (!isset($_SESSION['user'])) {
    header("Location: Index.php#giris");
    exit;
}

// Increase the quantity of a basket line (the key is product id and size, for example "18_38")
if (isset($_GET['increase'])) {
    $key = $_GET['increase'];
    if (isset($_SESSION['basket'][$key])) {
        $_SESSION['basket'][$key]++;
    }
    header("Location: Summary.php");
    exit;
}

// Decrease the quantity and remove the line when it reaches 0
if (isset($_GET['decrease'])) {
    $key = $_GET['decrease'];
    if (isset($_SESSION['basket'][$key])) {
        $_SESSION['basket'][$key]--;
        if ($_SESSION['basket'][$key] == 0) {
            unset($_SESSION['basket'][$key]);
        }
    }
    header("Location: Summary.php");
    exit;
}

// Delete a line from the basket
if (isset($_GET['delete'])) {
    $key = $_GET['delete'];
    unset($_SESSION['basket'][$key]);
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
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

<?php include "Header.php"; ?>

<main class="wrap">
    <div class="crumb"><a href="Index.php">Anasayfa</a><span>/</span>Sepetim</div>
    <h1>Sepetim</h1>

    <?php if (count($_SESSION['basket']) == 0) { ?>
        <p class="empty">Sepetiniz boş. <a href="Products.php">Ürünlere göz atın.</a></p>
    <?php } else { ?>

        <div class="basket">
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
                foreach ($_SESSION['basket'] as $key => $quantity) {
                    $id = intval($key);
                    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
                    $row = mysqli_fetch_assoc($result);
                    $lineTotal = $row['price'] * $quantity;
                    $total = $total + $lineTotal;
                ?>
                <tr>
                    <td><img class="basket-photo" src="images/products/<?php echo $row['image1']; ?>" alt="Ürün görseli"></td>
                    <td><b><?php echo $row['brand']; ?></b> <?php echo $row['name']; ?></td>
                    <td><?php echo $_SESSION['size'][$key]; ?></td>
                    <td><?php echo number_format($row['price'], 2, ",", "."); ?> TL</td>
                    <td>
                        <a class="amount" href="Summary.php?decrease=<?php echo $key; ?>">-</a><?php echo $quantity; ?><a class="amount" href="Summary.php?increase=<?php echo $key; ?>">+</a>
                    </td>
                    <td><?php echo number_format($lineTotal, 2, ",", "."); ?> TL</td>
                    <td><a class="delete" href="Summary.php?delete=<?php echo $key; ?>">Sil</a></td>
                </tr>
                <?php } ?>
            </table>

            <!-- Order summary -->
            <div class="total-box">
                <h3>Sipariş Özeti</h3>
                <p class="total">Toplam: <?php echo number_format($total, 2, ",", "."); ?> TL</p>
                <a class="dark" href="Products.php">ALIŞVERİŞE DEVAM ET</a>
            </div>
        </div>
    <?php } ?>
</main>

<?php include "Footer.php"; ?>

</body>
</html>
