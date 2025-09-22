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

    <h1 class="makine-title" style="float:none;">Tava yağlama</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/Ekran görüntüsü 2025-09-18 190539.png" class="d-block w-100" alt="Tava yağlama 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/Ekran görüntüsü 2025-09-18 190539.png" class="d-block w-100" alt="Tava yağlama 2"style="height:100%;width:100%;">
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
<p>Kek tavalarının kolaylıkla boşaltılması ve kekin yapışmaması için tavaların yağlanması gerekmektedir. Kek üretim aşamasının ilk             süreci olan bu ünitede tava gözlerine uygun ve yayılmış bir yağ püskürtme şarttır. Aynı zamanda yağ sarfiyatının fazla                             olmaması ve yağın yanmaması için tava gözlerinin dışına yağ temasının önlenmesi önemlidir
Yağlama sisteminin etkin olabilmesi için tava yerleşimine uygun bir şekilde nozul seçimi yapılır.
Hava ve yağ oranları ayarlanabilir özelliktedir.
Her gözde  sensörlerden ikaz alarak hava ile karışıp püskürtme sağlanmaktadır.
Yağ deposu paslanmaz CrNi malzemeden imal edilmektedir.
Buhar emme sistemi ve partikül filtresi ile savrulan yağın geri dönüşü sağlanmıştır.
Yağlama sistemi ayrı bir şase üzerinde bağımsız bir şekilde imal edilmektedir.
 </p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <li>Genişlik	2000 mm
            <li>Boy	4000 mm</li>
            <li>Yükseklik	2200 mm</li>
            <li>Toplam Güç	10 Kw</li>
            
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>