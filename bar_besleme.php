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

    <h1 class="makine-title" style="float:none;">Sürekli Akış Dağıtım Sistemi</h1>
    <!-- Slider Başlangıç -->
    <div id="makineSlider" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="src/img/Ekran görüntüsü 2025-09-22 025105.jpg" class="d-block w-100" alt="Kek Hamur Depozitörü 1"style="height:100%;width:100%;">
            </div>
            <div class="carousel-item">
                <img src="src/img/Ekran görüntüsü 2025-09-22 025105.jpg" class="d-block w-100" alt="Kapsül Koyma 2"style="height:100%;width:100%;">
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
<p>Bir konveyör üzerinde sıralı veya dağınık vaziyette gelen ürünler açılı vaziyette bant üzerine yerleştirilmiş kılavuzlar vasıtasıyla birçok eşit kanala bölünürler. Daha sonra ürünler açılı şekilde yerleştirilmiş tahrikli bir ya da iki bandın kılavuzluğunda hizalanır. Kanalize edilmiş ürün sıraları, ambalaj makinelerine ürünleri taşıyan, birçok yönlendirme bölümünün olduğu ana banda geçer. Dağıtım- besleme sistemi genelde dolum veya kaplama hattından gelen ürünler için kullanılır.

Bu sistem öncelikle beslemek istenilen makine sayısına göre ürün akışını kanallara böler. Bu üzerine sabit bölücüler yerleştirilmiş plakalarla donatılmış bantların hızları artırılarak sağlanır. Ürünler daha sonra dikey olarak montajı yapılmış motor tahrikli bantların bulunduğu hızlı bant üzerine taşınır. Bu sıra halinde gelen ürünlerin ilgili makinenin kapasitesine göre dağıtılmasını sağlar. </p>
    </div>
    <div class="makine-specs">
        <h3>Teknik Özellikler</h3>
        <ul>
            <p>Ürün Detayları Bulunmamaktadır.</p>
        </ul>
    </div>
    <a href="iletisim.php" class="makine-contact-btn">Bize ulaşın</a>
</div>
<!-- Makine Detayları Bitiş -->

<?php
    include 'footer.php';
?>