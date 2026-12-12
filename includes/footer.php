<?php
// Bottom of every page: closes <main>, prints the footer and loads the JavaScript file.
// $headerBrands comes from header.php.
?>
</main>

<footer class="site-footer">

    <div class="wrapper footer-columns">
        <div class="footer-column">
            <h2 class="footer-title">Boyner Outdoor</h2>
            <p>ISE311 Internet Programming</p>
            <p>Team 1 dönem projesi</p>
            <p>Atılım Üniversitesi, 2026</p>
        </div>

        <div class="footer-column">
            <h2 class="footer-title">Kategoriler</h2>
            <a href="products.php?category[]=1">Outdoor Ayakkabı</a>
            <a href="products.php?category[]=2">Outdoor Bot</a>
            <a href="products.php?gender[]=Kadın">Kadın</a>
            <a href="products.php?gender[]=Erkek">Erkek</a>
        </div>

        <div class="footer-column footer-brands">
            <h2 class="footer-title">Markalar</h2>
            <?php foreach ($headerBrands as $headerBrand) { ?>
                <a href="products.php?brand[]=<?php echo $headerBrand['id']; ?>"><?php echo htmlspecialchars($headerBrand['name']); ?></a>
            <?php } ?>
        </div>

        <div class="footer-column">
            <h2 class="footer-title">Sayfalar</h2>
            <a href="index.php">Ana Sayfa</a>
            <a href="products.php">Ürünler</a>
            <a href="summary.php">Sepetim</a>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="wrapper">
            <p><strong>ISE311 Team 1 &middot; Ders Projesi</strong> &copy; 2026. Ders projesidir, Boyner ile bağlantılı değildir.</p>
        </div>
    </div>

</footer>

<script src="js/main.js"></script>
</body>
</html>
<?php
mysqli_close($conn);
