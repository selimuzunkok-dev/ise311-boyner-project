<?php
// Shopping.php: shows one product with its photos and details, and adds it to the basket.
include "Config.php";

// Only logged-in users can see this page
if (!isset($_SESSION['user'])) {
    header("Location: Index.php");
    exit;
}

// Read the selected product, or go back to the list if it does not exist
$id = 0;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
if (mysqli_num_rows($result) == 0) {
    header("Location: Products.php");
    exit;
}
$row = mysqli_fetch_assoc($result);

// Add the selected product and size to the basket, for example key "18_38"
if (isset($_POST['size']) && $_POST['size'] != "") {
    $size = intval($_POST['size']);
    $key = $id . "_" . $size;
    if (isset($_SESSION['basket'][$key])) {
        $_SESSION['basket'][$key]++;
    } else {
        $_SESSION['basket'][$key] = 1;
    }
    $_SESSION['size'][$key] = $size;
    header("Location: Summary.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Boyner Spor &amp; Outdoor - Ürün</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
    // Show the clicked small photo as the large photo
    function showPhoto(number) {
        var photo = document.getElementById("photo" + number);
        document.getElementById("mainPhoto").setAttribute("src", photo.getAttribute("src"));
    }
    </script>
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
    <a class="back" href="Products.php">&larr; Ürünlere dön</a>

    <!-- Product photos -->
    <div class="half">
        <img id="mainPhoto" class="main-photo" src="images/products/<?php echo $row['image1']; ?>" alt="Ürün görseli">
        <img id="photo1" class="small-photo" src="images/products/<?php echo $row['image1']; ?>" alt="Görsel 1" onclick="showPhoto(1)">
        <img id="photo2" class="small-photo" src="images/products/<?php echo $row['image2']; ?>" alt="Görsel 2" onclick="showPhoto(2)">
        <img id="photo3" class="small-photo" src="images/products/<?php echo $row['image3']; ?>" alt="Görsel 3" onclick="showPhoto(3)">
    </div>

    <!-- Product details and the add to basket form -->
    <div class="half">
        <p class="brand"><?php echo $row['brand']; ?></p>
        <h1><?php echo $row['name']; ?></h1>
        <p class="price"><?php echo number_format($row['price'], 2); ?> TL</p>
        <p>Renk: <strong><?php echo $row['color']; ?></strong></p>
        <form method="post" action="Shopping.php?id=<?php echo $id; ?>">
            <label>Beden</label>
            <select name="size" required>
                <option value="">Seç</option>
                <?php if ($row['gender'] == "Kadın") { ?>
                    <option>36</option>
                    <option>37</option>
                    <option>38</option>
                    <option>39</option>
                    <option>40</option>
                <?php } else { ?>
                    <option>40</option>
                    <option>41</option>
                    <option>42</option>
                    <option>43</option>
                    <option>44</option>
                    <option>45</option>
                <?php } ?>
            </select>
            <input class="button" type="submit" value="Sepete Ekle">
        </form>
        <h2>Ürün Açıklaması</h2>
        <p><?php echo $row['description']; ?></p>
    </div>
</div>

<div id="footer">ISE311 Team 1 · Atılım Üniversitesi · 2026 · Ders projesidir, Boyner ile bağlantılı değildir.</div>

</body>
</html>
