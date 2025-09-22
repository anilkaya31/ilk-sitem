<?php
    require_once "header.php";
    require_once "whatsapp.php";
?>
<div class="container-fluid"style="background: linear-gradient(135deg, #000000ff 0%, #cfdef3 100%);font-family: 'Roboto', Arial, sans-serif;margin: 0;padding: 0;" >
    <br>
    <br>
    <br>
<div class="makine-detay-container">

    <h1 class="makine-title" style="float:none;">Çikolata Kaplama Makinası</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/cikolata_mak1.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/cikolata_mak2.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 2"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/cikolata_mak3.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 3"style="height:100%;width:100%;">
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
    ° Atıştırmalık ürün kategorisindeki tüm ürünlerin çikolata kaplamasında kullanılan makinedir
    <br>
° Sadece alt üst veya alt üst kaplama yapabilmektedir.
<br>
° Hassas ve eşit kaplama yapılabilmesi amaçlanmıştır.
<br>
° İhtiyaca göre makine kapasitesi belirlenir.
<br>
° Kaplama malzemeleri arasında hızlı ve esnek geçişe izin veren çıkarılabilir bir alt bölüm ile tasarlanmıştır.
<br>
° Gelişmiş mühendislik ve yenilikçi tasarım sayesinde yüksek kalitede kaplama işlevi sağlar.
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Genişlik:  600-1600 mm</li>
            <li>Bow:  3000 mm</li>
            <li>Yükseklik:  2300 mm</li>
            <li>Toplam Güç:  20 KW</li>
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>

<!-- Makine Detayları Bitiş -->
</div>
<?php
    include 'footer.php';
?>