<?php
require_once 'header.php';
require_once 'whatsapp.php';
?>
<div class="container-fluid"style="background: linear-gradient(135deg, #000000ff 0%, #cfdef3 100%);font-family: 'Roboto', Arial, sans-serif;margin: 0;padding: 0;" >
<style>
/* Featured Machines Section */
       
        
        .featured-machines .section-title {
            color: var(--white);
        }
        
        .machine-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            transition: var(--transition);
            height: 450px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow);
        }
        
        .machine-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .machine-img {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .machine-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .machine-card:hover .machine-img img {
            transform: scale(1.05);
        }
        
        .machine-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent);
            color: var(--white);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .machine-content {
            padding: 1.5rem;
        }
        
        .machine-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            color: var(--white);
        }
        
        .machine-description {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 1.2rem;
            line-height: 1.6;
        }
        
        .machine-specs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 1rem;
        }
        
        .spec {
            text-align: center;
            flex: 1;
        }
        
        .spec-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--white);
            display: block;
        }
        
        .spec-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .machine-button {
            display: block;
            text-align: center;
            background: var(--accent);
            color: var(--white);
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .machine-button:hover {
            background: var(--primary-gold);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        .view-all {
            text-align: center;
            margin-top: 3rem;
        }
        
        .btn-view-all {
            background: transparent;
            color: var(--white);
            border: 2px solid var(--white);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-view-all:hover {
            background: var(--white);
            color: var(--primary-dark);
        }
</style>
<body>
    <br>
    <br>
    <br>
    <br>
    <br>
    
    <!-- Featured Machines Section -->
    <section class="featured-machines">
        <div class="container">
            <h2 class="contact-title">Çikolata Üretim Makineleri</h2>
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/cikolata_mak1.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Çikolata Kaplama Makinesi</h3>

                           <br><br><br><br>

                            <a href="makine_cikolata.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                <!-- Makine 2 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/bilyelicikolatadegirmeni1.png" alt="Plastik Enjeksiyon Makinesi">
                            <div class="machine-badge">Popüler</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Bilyeli Çikolata Değirmeni</h3>
                                                      <br> <br><br><br>
                            
                            <a href="bilyeli_cikolata_degirmeni.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                <!-- Makine 3 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/stok-tanki.png" alt="Otomatik Paketleme Makinesi">
                            <div class="machine-badge">Özel Üretim</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Çikolata Stok Tankı</h3>
                           

                                                       <br><br><br><br>

                            <a href="cikolatastoktanki.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
  
    <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/cikolata-drop.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Çikolata Drop Hattı</h3>
                           
                           <br><br><br><br>
                            
                            <a href="cikolatadrophatti.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                <!-- Makine 2 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/cikolatadepozitor1.jpg" alt="Plastik Enjeksiyon Makinesi">
                            <div class="machine-badge">Popüler</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Çikolata Depozito Makinesi</h3>
                          
                            
                                                       <br><br><br><br>
                            
                            <a href="cikolatadepozitor.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                <!-- Makine 3 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/onhazirlamamakinesi.jpg" alt="Plastik Enjeksiyon Makinesi">
                            <div class="machine-badge">Özel Üretim</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Ön Hazırlama Mikseri</h3>
                          
                                                      <br><br><br><br>
                            
                            <a href="onhazirlamamikseri.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
   <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/yagtanki.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Yağ Eritme Tankı</h3>
                           
                           <br><br><br><br>
                            
                            <a href="yageritmetanki.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                <!-- Makine 2 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/doldurmamak.png" alt="Plastik Enjeksiyon Makinesi">
                            <div class="machine-badge">Popüler</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Çikolata Dolum Makinesi</h3>
                           
                            
                                                       <br><br><br><br>

                            <a href="cikolatadolummak.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                <!-- Makine 3 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/pudra.png">
                            <div class="machine-badge">Özel Üretim</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Pudra Şeker Değirmeni</h3>
                            
                            
                                                       <br><br><br><br>

                            <a href="pudradegirmeni.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
       <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/cikolatasonmak.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Çikolata Temperleme Makinesi</h3>
                           
                           <br><br><br><br>
                            
                            <a href="cikolatatemperleme.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
               
            
            
            
        </div>
        <br>
        <br>
        
    <br>
    <br>
        <h2 class="contact-title">Kek Üretim Hattı</h2>
        <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/KEK1.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Planet mikser</h3>
                           
                           <br><br><br><br>

                            <a href="planetmixer.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190509.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Kek Hamur Mikseri</h3>
                           
                           <br><br><br><br>

                            <a href="kekhamur.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190539.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title"> Tava yağlama</h3>
                           
                           <br><br><br><br>

                            <a href="tavayaglama.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190600.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Kapsül Koyma</h3>
                           
                           <br><br><br><br>
                            
                            <a href="kapsulkoyma.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190620.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Kek Hamur Depozitörü</h3>
                           
                           <br><br><br><br>

                            <a href="kekhamurdepozitor.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190649.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Fırın Giriş Ünitesi</h3>

                           <br><br><br><br>

                            <a href="firingirisunitesi.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190721.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Fırın Çıkış Ünitesi</h3>
                           
                           <br><br><br><br>

                            <a href="firincikisunutesi.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190801.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Vakumlu kek alma</h3>
                           
                           <br><br><br><br>

                            <a href="vakumlukekalma.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190842.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Eksenel Tava Çevirme</h3>
                           
                           <br><br><br><br>

                            <a href="ekseneltavacevirme.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190906.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Tava yıkama kurutma</h3>
                           
                           <br><br><br><br>

                            <a href="tava_yikama_kurutma.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190927.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Tava Konveyörü</h3>
                           
                           <br><br><br><br>

                            <a href="tava_konveyoru.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 190949.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Sos Enjeksiyon Makinesi</h3>
                           
                           <br><br><br><br>

                            <a href="sos_enjeksiyon.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-18 191011.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title"> Tava İçi Enjeksiyon Makinesi</h3>
                           
                           <br><br><br><br>

                            <a href="tava_ici_enjeksiyon.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                
                
                
               
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
   
        <h2 class="contact-title">Soğutma Grubu</h2>
        <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 023315.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Soğutma Tüneli</h3>
                           
                           <br><br><br><br>

                            <a href="sogutma_tuneli.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 023344.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Soğutma Konveyörü</h3>
                           
                           <br><br><br><br>

                            <a href="sogutma_konveyoru.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 
                
                
                
               
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
    <h2 class="contact-title">Paketleme Grubu</h2>
        <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 025046.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Bar Besleme ve Dağıtım Sistemi</h3>

                           <br><br><br><br>

                            <a href="bar_besleme.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 025105.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Sürekli Akış Dağıtım Sistemi</h3>
                           
                           <br><br><br><br>

                            <a href="surekli_akış.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 025129.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Gofret Blok Besleme Sistemi</h3>
                           
                           <br><br><br><br>

                            <a href="gofret_blok.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 025200.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">On-Edge Besleme Sistemi</h3>
                           
                           <br><br><br><br>

                            <a href="on_edge_besleme.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 025225.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Diagonal Konveyor</h3>
                           
                           <br><br><br><br>

                            <a href="diagonal_konveyor.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 025247.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Yatay Ambalaj Makinesi</h3>
                           
                           <br><br><br><br>

                            <a href="yatay_ambalaj.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 
                
                
                
               
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
    <h2 class="contact-title">Gofret Üretim Hattı</h2>
        <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 034701.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Gofret Hamur Mikseri</h3>

                           <br><br><br><br>

                            <a href="gofret_hamur.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 034720.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Gofret Fırını</h3>
                           
                           <br><br><br><br>

                            <a href="gofret_firini.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 034905.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Yaprak Soğutma Konveyörü</h3>
                           
                           <br><br><br><br>

                            <a href="gofret_yaprak.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 035015.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Krema Mikseri</h3>
                           
                           <br><br><br><br>

                            <a href="krema_mikseri.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 035109.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Krema Sürüm Makinesi</h3>
                           
                           <br><br><br><br>

                            <a href="krema_surumu.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 042404.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Blok Soğutma Dolabı</h3>
                           
                           <br><br><br><br>

                            <a href="blok_sogutma.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 042527.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Gofret Kesim Makinası</h3>
                           
                           <br><br><br><br>

                            <a href="gofret_kesim.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 042618.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Gofret Kondisyonlama Tüneli</h3>
                           
                           <br><br><br><br>

                            <a href="gofret_kondisyonlama.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 042643.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Gofret Kalıbı</h3>
                           
                           <br><br><br><br>

                            <a href="gofret_kalibi.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                 
                
                
                
               
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
        <h2 class="contact-title">Bisküvi Üretim Hattı</h2>
        <section class="featured-machines">
        <div class="container">
            
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/sandvic.fw.png" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Sandviç Bisküvi Makinası</h3>
                           
                           <br><br><br><br>
                            
                            <a href="sandivic.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>

                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/onhazirlamamakinesi.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Ön Hazırlama Mikseri</h3>
                           
                           <br><br><br><br>

                            <a href="on_hazirlama.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 044449.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Şurup Pişirme Tankı</h3>
                           
                           <br><br><br><br>

                            <a href="surup_pisirme.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 044615.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Şurup Dinlendirme Tankı</h3>
                           
                           <br><br><br><br>

                            <a href="surup_dinlendirme.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 044634.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Jelatin Tankı</h3>
                           
                           <br><br><br><br>

                            <a href="jelatin_tanki.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>
                <!-- Makine 1 -->
                <div class="col">
                    <div class="machine-card">
                        <div class="machine-img">
                            <img src="src/img/Ekran görüntüsü 2025-09-22 044701.jpg" alt="CNC Freze Makinesi">
                            <div class="machine-badge">Yeni</div>
                        </div>
                        <div class="machine-content">
                            <h3 class="machine-title">Stok Tankı</h3>
                           
                           <br><br><br><br>

                            <a href="stok_tanki.php" class="machine-button">Detaylı İncele</a>
                        </div>
                    </div>
                </div>



                 
                
                
                
               
            </div>
            
            
            
        </div>
    </section>
    <br>
    <br>
    

</section>

<?php
require_once 'footer.php';
?>