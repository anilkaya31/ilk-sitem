<?php
require_once 'header.php';
require_once 'whatsapp.php';

?>

    <!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOPRAKÇILAR - Hakkımızda</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #2C3E50;
            --primary-gold: #C9A769;
            --primary-beige: #E8D9B5;
            --primary-light: #F8F9FA;
            --accent: #4ECDC4;
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
            --white: #FFFFFF;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--primary-light);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* About Hero Section */
        .about-hero {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #2C3E50 100%);
            color: var(--white);
            padding: 6rem 0 4rem;
            text-align: center;
        }

        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-gold);
        }

        .about-hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            color: var(--primary-beige);
        }

        /* About Content */
        .about-content {
            padding: 5rem 0;
        }

        .about-section {
            margin-bottom: 5rem;
        }

        .about-img {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .about-img:hover {
            transform: scale(1.02);
        }

        .about-text h2 {
            color: var(--primary-light);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 1.5rem;
        }

        .about-text h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary-gold);
        }

        .about-text p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 1.5rem 0;
        }

        .feature-list li {
            margin-bottom: 0.8rem;
            padding-left: 30px;
            position: relative;
            color: var(--text-light);
        }

        .feature-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--primary-gold);
            font-weight: bold;
        }

        /* Values Section */
        .values-section {
            background: var(--primary-light);
            padding: 5rem 0;
        }

        .value-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--white);
            font-size: 2rem;
        }

        .value-card h3 {
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .value-card p {
            color: var(--text-light);
        }

        /* Team Section */
        .team-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #2C3E50 100%);
            color: var(--white);
        }

        .team-section h2 {
            color: var(--primary-gold);
            text-align: center;
            margin-bottom: 3rem;
        }

        .team-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            overflow: hidden;
            text-align: center;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-left: 30px; /* Soldan boşluk eklendi */
            margin-right: auto; /* Sağdan otomatik boşluk */
        }

        .team-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
        }

        .team-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .team-info {
            padding: 1.5rem;
        }

        .team-info h3 {
            color: var(--white);
            margin-bottom: 0.5rem;
        }

        .team-info p {
            color: var(--primary-beige);
            margin-bottom: 1rem;
        }

        .team-social {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .team-social a {
            color: var(--primary-beige);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .team-social a:hover {
            color: var(--primary-gold);
            transform: translateY(-3px);
        }

        /* CTA Section */
        .cta-section {
            padding: 5rem 0;
            text-align: center;
            background: var(--primary-light);
        }

        .cta-section h2 {
            color: var(--primary-dark);
            margin-bottom: 1.5rem;
        }

        .cta-section p {
            color: var(--text-light);
            max-width: 700px;
            margin: 0 auto 2rem;
            font-size: 1.1rem;
        }

        .btn-cta {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent) 100%);
            color: var(--white);
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.2rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            box-shadow: var(--shadow);
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: var(--white);
        }

        /* Kart Düzeni için Düzenlemeler */
        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Kartları ortalar */
            gap: 30px;
            margin-left: 40px; /* Soldan boşluk ekler */
            padding: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2.5rem;
            }
            
            .about-hero p {
                font-size: 1rem;
            }
            
            .about-content, .values-section, .team-section, .cta-section {
                padding: 3rem 0;
            }
            
            .about-section {
                margin-bottom: 3rem;
            }
            
            .about-img {
                margin-bottom: 2rem;
            }
            
            .card-container {
                margin-left: 15px;
                gap: 20px;
            }
            
            .team-card {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1>Hakkımızda</h1>
            <p>MAKFORCE Makine, Karaman'da sanayi ve üretim sektörüne yönelik yüksek kalite standartlarında makineler üreten, yenilikçi ve çözüm odaklı bir mühendislik firmasıdır. Yerli üretim gücünü modern teknolojiyle birleştirerek, sanayi tesislerinin ihtiyaçlarına özel makine çözümleri sunar.</p>
        </div>
    </section>
<div class="container-fluid"style="background: linear-gradient(135deg, #000000ff 0%, #cfdef3 100%);font-family: 'Roboto', Arial, sans-serif;margin: 0;padding: 0;" >
    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <div class="row about-section align-items-center">
                <div class="col-lg-6">
                    <div class="about-img">
                        <div class="about-img">
                        <img src="src/img/WhatsApp Görsel 2025-09-16 saat 18.25.12_33d56690.jpg" alt="Kalite Kontrol" class="img-fluid">
                    </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text">
                        <h2 background="white">Firmamız</h2>
                        <p>2020 yılından bu yana endüstriyel makineler sektöründe hizmet veren firmamız, geniş ürün yelpazesi ve uzman kadrosuyla sektörün öncü kuruluşlarından biridir.</p>
                        <p>Yılların deneyimi ve sürekli gelişen teknolojiyi takip eden anlayışımızla, müşterilerimize en kaliteli ürün ve hizmetleri sunmaktayız.</p>
                        <p>MAKFORCE Makine, müşteri beklentileri ve gereksinimlerini karşılamak veya aşmak için ürün veya hizmetler sağlamanın öneminine inanan bir bilinçle çalışmaktadır. Bu, ürün veya hizmetin tüm yönlerinin yüksek kaliteli olduğundan emin olmayı gerektirir, kullanılan malzemeler ve bileşenlerden, tasarıma, üretim ve teslim sürecine kadar. Ayrıca, sürekli iyileştirmeye ve yeni teknolojiler ve işlemlere yatırım yapmaya istekli olmayı gerektirir. Kalite bilinci olan bir organizasyon olan Teknoland Makine kalite yönetim sistemleri ve prosedürlerini kuracak, çalışanları kalite standartları konusunda düzenli olarak eğiterek, müşterilerden geri bildirim alarak performansını sürekli iyileştirmektedir.
                        <ul class="feature-list">
                            <li>25+ Yıllık deneyim</li>
                            
                            <li>Uzman mühendis kadrosu</li>
                            <li>Kaliteli ve güvenilir hizmet</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row about-section align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="about-img">
                        <video controls class="video-fluid">
                            <source src="src/img/WhatsApp Video 2025-09-16 saat 18.04.04_8567b3f2.mp4" type="video/mp4">
                            Tarayıcınız video etiketini desteklemiyor.
                        </video>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="about-text">
                        <h2 background="white">Vizyonumuz</h2>
                        <p>Sektörde lider bir marka olarak, yenilikçi teknolojilerle donatılmış yüksek kaliteli endüstriyel makineler üretmek ve küresel pazarda Türkiye'yi temsil etmek vizyonumuzdur.</p>
                         <p>Ar-Ge çalışmalarına yaptığımız yatırımlarla sürekli olarak kendimizi geliştiriyor ve müşterilerimize en iyi çözümleri sunmayı hedefliyoruz.</p>
                         <p>Sektörde farklılıklar yaratarak dünyanın en iyileri arasında yer almak.
                    </div>
                </div>
            </div>

            <div class="row about-section align-items-center">
                <div class="col-lg-6">
                    <video controls class="video-fluid">
                            <source src="src/img/WhatsApp Video 2025-09-16 saat 18.07.02_71225d70.mp4" type="video/mp4">
                            Tarayıcınız video etiketini desteklemiyor.
                        </video>
                </div>
                <div class="col-lg-6">
                    <div class="about-text">
                        <h2 background="white">Misyonumuz</h2>
                        <p>Müşteri memnuniyetini ön planda tutarak, uluslararası standartlarda üretim yapmak ve sektördeki yenilikleri takip ederek müşterilerimize en uygun çözümleri sunmak misyonumuzdur.</p>
                        <p>Kaliteli ürün, zamanında teslimat ve uygun fiyat politikamızla sektördeki güvenilir marka olma özelliğimizi korumaktayız.</p>
                        <p>Değerli çalışanlarımızla birlikte koşulsuz müşteri memnuniyeti sağlamak, uluslararası kalite standartları çerçevesinde üretim yaparak, atıştırmalık sektörünün makine ve tesis ihtiyaçları konusunda Türk makinecilerinin dünyada güvenilir bir temsilcisi olmak.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="text-center section-title">Değerlerimiz</h2>
            <div class="row card-container"> <!-- card-container sınıfı eklendi -->
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <h3>Kalite</h3>
                        <p>Ürünlerimiz uluslararası kalite standartlarına uygun olarak üretilmekte ve sıkı kalite kontrol süreçlerinden geçmektedir.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Müşteri Memnuniyeti</h3>
                        <p>Müşterilerimizin ihtiyaçlarına en uygun çözümleri sunarak uzun vadeli iş birlikleri kurmayı hedefliyoruz.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3>Yenilikçilik</h3>
                        <p>Sektördeki gelişmeleri yakından takip ediyoruz.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2>Ekibimiz</h2>
            <div class="row card-container"> <!-- card-container sınıfı eklendi -->
                
                <div class="col-md-4 mb-4">
                    <div class="team-card">
                        <img src="src/img/Ekran görüntüsü 2025-09-18 145011.png" alt="Yönetici" class="team-img">
                        <div class="team-info">
                            <h3>Burhan Üzel</h3>
                            <p>Genel Müdür</p>
                            <div class="team-social">
                                <a href="https://wa.me/+905078869175"><i class="fab fa-whatsapp"></i></a>
                                <a href="error.php"><i class="fab fa-twitter"></i></a>
                                <a href="error.php"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Bizimle İletişime Geçin</h2>
            <p>Size özel çözümlerimiz hakkında daha fazla bilgi almak için iletişime geçmekten çekinmeyin. Uzman ekibimiz ihtiyaçlarınıza en uygun çözümleri sunmak için hazır.</p>
            <a href="iletisim.php" class="btn-cta">İletişim</a>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (navbar && window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else if (navbar) {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
    </div>
</body>
</html>
<?php
require_once 'footer.php'; 
?>