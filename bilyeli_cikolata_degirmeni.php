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

    <h1 class="makine-title" style="float:none;">Çikolata Kaplama Makinası</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/bilyelicikolatadegirmeni1.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/bilyelicikolatadegirmeni2.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 2"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/bilyelicikolatadegirmeni3.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 3"style="height:100%;width:100%;">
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
<p>Bilyalı Çikolata Değirmeni çikolatanın inceltilmesinde kullanılır ve ürünün işlem esnasında sürekli sirkülasyon edilmesi sonucunda ürünün homojen bir şekilde öğütülmesini sağlar.</p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Ana Motor Gücü: 22 Kw</li>
            <li>Transform Pompa Gücü: 2,2 Kw</li>
            <li>Rezistans Gücü	: 9 Kw</li>
            <li>Genişlik	: 2200 mm</li>
            <li>Boy	: 2000 mm</li>
            <li>Kapasite	: 500 kg</li>
            <li>Genişlik	: 2200 mm</li>
            <li>Yükseklik	: 2680 mm</li>
            <li>Toplam Güç	: 33 Kw</li>
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>