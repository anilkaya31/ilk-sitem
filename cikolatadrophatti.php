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

    <h1 class="makine-title" style="float:none;">Çikolata Drop Hattı</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/cikolatadropmak1.jpg" class="d-block w-100" alt="Çikolata Kaplama Makinası 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/cikolatadropmak1.jpg" class="d-block w-100" alt="Çikolata Kaplama Makinası 2"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/cikolatadropmak1.jpg" class="d-block w-100" alt="Çikolata Kaplama Makinası 3"style="height:100%;width:100%;">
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
<p> Kapasiye göre 1 ve ya 2 adet CV serisi dolum depozitörü ve soğutma tünelinden oluşmaktadır.
- Depozitörler ve soğutma tüneli AISI 304 malzemedendir.
- Farklı çaplarda damla ve ya pul çikolata olarak üretilebilir</p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Genişlik :	1300 mm</li>
            <li>Boy :	12000 mm</li>
            <li>Kapasite :	500 kg/saat</li>
            <li>Yükseklik :	1800 mm</li>
            <li>Toplam Güç :	20 Kw</li>
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>