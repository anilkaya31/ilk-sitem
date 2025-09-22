<?php
require_once 'header.php';
require_once 'whatsapp.php';

?>

    <style>
       
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1597852074816-d933c7d2b988?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .logo {
            max-width: 300px;
            margin-bottom: 30px;
        }
        
        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            font-weight: 300;
        }
        
        .hero-description {
            max-width: 800px;
            margin: 0 auto 40px;
            font-size: 1.1rem;
        }
        
        /* Section Common Styles */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            padding-bottom: 15px;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }
        
        section {
            padding: 5rem 0;
        }
        
        /* Services Section */
        .services-section {
            background: var(--white);
        }
        
        .service-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            transition: var(--transition);
            height: 100%;
            box-shadow: var(--shadow);
            border: none;
            text-align: center;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .service-img {
            height: 200px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
        }
        
        .service-content {
            padding: 2rem;
        }
        
        .service-content h3 {
            color: var(--primary-dark);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .service-content p {
            color: var(--text-light);
            margin-bottom: 0;
        }
        
        /* Why Us Section */
        .why-us-section {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-light) 100%);
            color: var(--white);
        }
        
        .why-us-section .section-title {
            color: var(--white);
        }
        
        .benefit-item {
            margin-bottom: 25px;
            padding-left: 30px;
            position: relative;
        }
        
        .benefit-item i {
            position: absolute;
            left: 0;
            top: 2px;
            color: var(--accent);
            font-size: 20px;
            background: var(--white);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .benefit-item h5 {
            color: var(--white);
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        
        .benefit-item p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 0;
        }
        
        /* Sectors Section */
        .sectors-section {
            background: var(--white);
        }
        
        .sector-item {
            background: var(--white);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-left: 4px solid var(--accent);
        }
        
        .sector-item:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .sector-item h5 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        
        .sector-item p {
            color: var(--text-light);
            margin-bottom: 0;
        }
        
        /* Mission Section */
        .mission-section {
            background: linear-gradient(135deg, var(--accent-dark) 0%, var(--accent) 100%);
            color: white;
            text-align: center;
            padding: 80px 0;
        }
        
        .mission-text {
            max-width: 800px;
            margin: 0 auto;
            font-size: 1.2rem;
            line-height: 1.8;
        }
        
        /* Contact Section */
        .contact-section {
            background: var(--white);
            text-align: center;
        }
        
        .contact-info {
            margin-bottom: 30px;
        }
        
        .contact-item {
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .contact-item i {
            color: var(--accent);
            margin-right: 10px;
            width: 20px;
        }
        
        .btn-primary {
            background: var(--accent);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            background: var(--accent-dark);
            transform: translateY(-2px);
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <img src="src/img/logo.jpg" alt="MARKFORCE Makine" class="logo">
            <p class="hero-description">MAKFORCE Makine, Karaman'da sanayi ve üretim sektörüne yönelik yüksek kalite standartlarında makineler üreten, yenilikçi ve çözüm odaklı bir mühendislik firmasıdır. Yerli üretim gücünü modern teknolojiyle birleştirerek, sanayi tesislerinin ihtiyaçlarına özel makine çözümleri sunar.</p>
            <a href="tel:+90 507 886 91 75" class="btn btn-primary">Hemen Arayın</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="contact-title" style="color:black;">Neden Bizi Seçmelisiniz?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-img">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div class="service-content">
                            <h3>Makine İmalatı</h3>
                            <p>Özel tasarım sanayi makineleri, üretim hattı ekipmanları, paketleme, taşıma, kesme, pres makineleri ve talebe özel otomasyon sistemleri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-img">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="service-content">
                            <h3>Ar-Ge ve Mühendislik Desteği</h3>
                            <p>Projeye özel makine tasarımı, teknik çizim ve prototip geliştirme, sürekli iyileştirme ve verimlilik çözümleri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-img">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="service-content">
                            <h3>Bakım ve Teknik Servis</h3>
                            <p>Satış sonrası destek, periyodik bakım hizmeti, yedek parça temini ve montaj.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section id="why-us" class="why-us-section">
        <div class="container">
            <h2 class="contact-title" >Neden Bizi Seçmelisiniz?</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <h5>Yerli üretim gücü</h5>
                        <p>Yerli üretimle ekonomik çözümler ve hızlı tedariğin avantajlarını sunuyoruz.</p>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <h5>Endüstriyel standartlara uygunluk</h5>
                        <p>Tüm makinelerimiz uluslararası endüstriyel standartlara uygun olarak üretilmektedir.</p>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <h5>Yüksek mühendislik kalitesi</h5>
                        <p>Deneyimli mühendis kadromuzla en karmaşık problemlere bile çözüm üretiyoruz.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <h5>Uzman ve deneyimli ekip</h5>
                        <p>Sektörde 10 yılı aşkın deneyime sahip uzman ekibimizle hizmet veriyoruz.</p>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <h5>Zamanında teslimat, hızlı servis</h5>
                        <p>Teslimatlarımızda zaman hassasiyetine önem veriyor, hızlı servis ağımızla yanınızdayız.</p>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <h5>Uygun maliyetli, uzun ömürlü çözümler</h5>
                        <p>Uzun ömürlü ve verimli makinelerle toplam sahip olma maliyetinizi düşürüyoruz.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sectors Section -->
    <section id="sectors" class="sectors-section">
        <div class="container">
            <h2 class="contact-title" style="color:black;">HİZMET VERDİĞİMİZ SEKTÖRLER</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="sector-item">
                        <h5>Gıda üretim tesisleri</h5>
                        <p>Gıda sektörüne özel hijyenik tasarım makineleri ve otomasyon çözümleri</p>
                    </div>
                    <div class="sector-item">
                        <h5>Tarım makineleri imalatı</h5>
                        <p>Modern tarım makineleri ve ekipmanları için özel çözümler</p>
                    </div>
                    <div class="sector-item">
                        <h5>Ambalaj ve paketleme sanayi</h5>
                        <p>Yüksek hızlı paketleme makineleri ve otomatik ambalajlama sistemleri</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="sector-item">
                        <h5>Metal işleme ve plastik sektörü</h5>
                        <p>CNC tezgahlar, kesme ve şekillendirme makineleri</p>
                    </div>
                    <div class="sector-item">
                        <h5>Özel üretim yapan fabrikalar</h5>
                        <p>İhtiyaca özel tasarlanmış üretim hatları ve makineler</p>
                    </div>
                    <div class="sector-item">
                        <h5>İlaç ve kimya endüstrisi</h5>
                        <p>Yüksek standartlara uygun özel proses ekipmanları</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <h2 class="contact-title" style="color:black;">Hedefimiz</h2>
            <p  style="color:black;">MARKFORCE Makine olarak hedefimiz; Türkiye'nin üretim gücüne katkı sağlayacak, dayanıklı, verimli ve teknolojik makineler üretmek. Yenilikçi mühendlik çözümlerimizle yerli sanayinin gelişimine destek olmak ve müşterilerimizin rekabet gücünü artırmak.</p>
        </div>
    </section>

   

   
    
<?php
require_once 'footer.php'; 
?>
