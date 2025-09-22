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

</section>

<?php
require_once 'footer.php';
?>