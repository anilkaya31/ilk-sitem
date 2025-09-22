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

    <h1 class="makine-title" style="float:none;">Kek Hamur Depozitörü</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/Ekran görüntüsü 2025-09-18 190620.png" class="d-block w-100" alt="Kek Hamur Depozitörü 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/Ekran görüntüsü 2025-09-18 190620.png" class="d-block w-100" alt="Kapsül Koyma 2"style="height:100%;width:100%;">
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
<p>Kek tavalarının seçilen gramajda hamur ile dolumunu sağlayan ünitedir.
Gramaj hassasiyeti servo eksen ile kontrol edilir. Hamur hazne bölmeleri yapılarak mozaik desenli kek hamuru dolumu yapılabilmektedir.  </p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Kapasite   	4 Kw</li>
            <li>Genişlik	1350 mm</li>
            <li>Boy	1600 mm</li>
            <li>Yükseklik	1800 mm</li>
            <li>Basma Kapasitesi	 12 Piston/s</li>
            
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>