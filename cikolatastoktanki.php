<?php
    require_once "header.php";
    require_once "whatsapp.php";
?>
<style>
    body {
    background: linear-gradient(135deg, #000000ff 0%, #cfdef3 100%);
    font-family: 'Roboto', Arial, sans-serif;
    margin: 0;padding: 0;
    }
</style>
    <br>
    <br>
    <br>
<div class="makine-detay-container">

    <h1 class="makine-title" style="float:none;">Çikolata Stok Tankı</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/cikolatatank.jpg" class="d-block w-100" alt="Çikolata Kaplama Makinası 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/cikolatatank.jpg" class="d-block w-100" alt="Çikolata Kaplama Makinası 2"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/cikolatatank.jpg" class="d-block w-100" alt="Çikolata Kaplama Makinası 3"style="height:100%;width:100%;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#makineSlider" data-bs-slide="prev" style="background-color:gray;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Önceki</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#makineSlider" data-bs-slide="next" style="background-color:gray;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sonraki</span>
        </button>
    </div>
    <!-- Slider Bitiş -->
    <div class="makine-info">
<p>Çikolatanın dinlenmesi, stoklanması ve istenilen yere ürünün iletilmesini sağlayan makinedir.</p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Kapasite :	1000 kg	- 2000 kg</li>
            <li>Karıştırıcı Motor Gücü :	1.5 Kw -	2.2 Kw</li>
            <li>Transfer Pompası Motor Gücü :	2.2 Kw -	2.2 Kw</li>
            <li>Rezistans Gücü :	9 Kw	- 9 Kw</li>
            <li>Toplam Güç:	14 Kw -	14 Kw</li>
            <li>Genişlik :	1800 mm	- 1800 mm</li>
            <li>Boy :	2000 mm	- 2100 mm</li>
            <li>Yükseklik	:2200 mm - 2500 mm</li>
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>