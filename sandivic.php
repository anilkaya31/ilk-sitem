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

    <h1 class="makine-title" style="float:none;">Sandviç Bisküvi Makinası</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/sandvic.fw.png" class="d-block w-100" alt="Sandviç Bisküvi Makinası 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/sandvic2.fw.png" class="d-block w-100" alt="Çikolata Kaplama Makinası 2"style="height:100%;width:100%;">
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
<p>Ünite, tünel fırından gelen bisküvileri hizalayan bir konveyörden ve ters çevirme, doldurma ve bisküvi dizilerinin üzerine kapaklama/üzerine kapatma işlemlerinin gerçekleştiği bir konveyörden oluşmaktadır. Kapaklama işlemi, Venturi etkili emme vantuzları ile gerçekleştirilmektedir.Boşaltma mekanizması, kremaların kontrollü sıcaklıkta boşaltılması için ısıtılabilen, her döngü sonrasında kendini temizleyen bir manifold depozitörüne sahiptir.</p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
           <li>Genişlik                    	2200 mm</li>
           <li>Boy	6000mm</li>
           <li>Yükseklik	2000 mm</li>
           <li>Toplam Güç	 22Kw</li>
           <li>Kapasite	120-140 sıra sandwiç /dk</li>
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>