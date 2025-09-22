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

    <h1 class="makine-title" style="float:none;">Yatay Ambalaj Makinesi</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/Ekran görüntüsü 2025-09-22 025247.jpg" class="d-block w-100" alt="Kek Hamur Depozitörü 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/Ekran görüntüsü 2025-09-22 025247.jpg" class="d-block w-100" alt="Kapsül Koyma 2"style="height:100%;width:100%;">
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
<p>Yatay paketlemek makinesi her türlü tekli ve blok tipi ürünlerin paketleme işlemini dokunmatik panel üzerinden PLC elektronik kontrol sistemi ile kumada ederek hızlı ve seri şekilde işlev sunmaktadır
Nevon Yatay Ambalaj Makinesi 20 yıllık tecrübeye dayanarak sürekli gelişme inovasyon ve teknik gelişmelere yön verir.
Güvenilir, dayanıklı ,sıkı ,çekici, mükemmel bir paketleme imkanı sağlar.
Yüksek performans seviyesi, daha az gürültü, ayarlanabilir hız kontrolü rahat ve kolay temizlik faaliyetlerini gerçekleştirir.
Kapasite ambalaj malzemesinin cinsine sıcak yapıştırma mı soğuk yapıştırma mı olduğu yapıştırma şekline ve ürünün boyutlarına göre değişkenlik gösterebilir.
Üretim hacmimize göre daha yüksek kapasitelerde paketleme makinesi tasarlamamız mümkündür.
Üretim hattımızı paketleme makinesi ile senkronize ederek paketleme süreçlerinde otomatik ürün besleme sistemleri geliştirmek mümkündür</p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Max Bobin Eni	300 mm</li>
            <li>Max Bobin Çapı	500 mm</li>
            <li>Bobin İç Çapı	min 60-max 75 mm</li>
            <li>Kapasite (soğuk yapıştırma)	 600 dev/dk</li>
            <li>Kapasite (sıcak yapıştırma)	110-175 dev/dk</li>
            <li>Paket Eni	min 15 mm-max 100 mm</li>
            <li>Paket  Boyu	 min 45-max 300 mm</li>
            <li>Paket Yüksekliği	 min 10-max 80 mm</li>
            <li>Makine Eni	 1920 mm</li>
            <li>Makine Boyu	 8600 mm</li>
            <li>Makine Yüksekliği	 2150 mm</li>

        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>