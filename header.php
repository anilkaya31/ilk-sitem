<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Markforce Makine: Çikolata, gıda, ambalaj ve tarım sektörleri için endüstriyel makineler. Ar-Ge, imalat, bakım ve teknik servis. Karaman'da uzman ekip ile kaliteli çözümler.">
    <meta name="keywords" content="çikolata makineleri, gıda makineleri, ambalaj makineleri, tarım makineleri, endüstriyel makineler, makine imalatı, teknik servis, Karaman makine firması, Markforce Makine">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="ANIL KAYA & Bedirhan Aktas">
    <title>MakForce Makine</title>
    <link rel="icon" href="src/img/logo.jpg" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Harici CSS (1. Yöntem) -->
    <link rel="stylesheet" href="src/css/styles.css">
</head>
<body>
    <style>/* Mega Menu Stilleri */
        /* Mega Menu Stilleri */
        .mega-menu {
            position: absolute;
            left: 0;
            width: 100%;
            background: #2C3E50;
            box-shadow: 0 5px 20px rgba(255, 255, 255, 0.1);
            padding: 2rem;
            display: none;
            z-index: 1000;
            border-top: 3px solid #4ECDC4;
            border-radius: 0 0 10px 10px;
        }
        
        .nav-item.dropdown:hover .mega-menu {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .mega-menu-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .mega-menu-col h4 {
            color: white;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #4ECDC4;
            font-size: 1.2rem;
        }
        
        .mega-menu-col ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mega-menu-col ul li {
            margin-bottom: 0.7rem;
        }
        
        .mega-menu-col ul li a {
            color: #ffffff;
            text-decoration: none;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        
        .mega-menu-col ul li a:hover {
            color: #4ECDC4;
            transform: translateX(5px);
        }
        
        .mega-menu-col ul li a i {
            margin-right: 10px;
            color: #4ECDC4;
            font-size: 0.9rem;
        }
        
        .mega-menu-image {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }
        
        .mega-menu-image:hover {
            transform: translateY(-5px);
        }
        
        .mega-menu-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        /* Responsive Tasarım */
        @media (max-width: 992px) {
            .mega-menu {
                position: static;
                display: none;
                width: 100%;
                box-shadow: none;
                padding: 1rem;
                border-radius: 0;
                background: #2C3E50 !important; /* Bu satır sorunu çözüyor */
            }
            
            .nav-item.dropdown:hover .mega-menu {
                display: none;
            }
            
            .mega-menu.active {
                display: block;
            }
            
            .mega-menu-content {
                grid-template-columns: 1fr;
            }
            
            .navbar-dark .navbar-nav .nav-link {
                padding: 0.8rem 1rem;
            }
        }</style>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">

           <a href="index.php"> <img src="src/img/logo2.png" alt="Logo" width="120" class="mb-2"></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">AnaSayfa</a>
                    </li>
                    
                      <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="makineler.php" role="button" id="makinelerDropdown">Makineler</a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-col">
                                <ul>
                                    <li><a href="cikolata.php"><i class="fas fa-chevron-right"></i>Çikolata Üretim Makineleri</a></li>
                                </ul>
                            </div>
                            <div class="mega-menu-col">
                                <ul>
                                    <li><a href="kek.php"><i class="fas fa-chevron-right"></i> Kek Üretim Hattı</a></li>
                                </ul>
                            </div>
                            <div class="mega-menu-col">
                                <ul>
                                    <li><a href="sogutma.php"><i class="fas fa-chevron-right"></i>Soğutma Grubu</a></li>
                                </ul>
                            </div>
                            <div class="mega-menu-col">
                                <ul>
                                    <li><a href="paketleme.php"><i class="fas fa-chevron-right"></i>Paketleme Grubu</a></li>
                                </ul>
                            </div>
                            <div class="mega-menu-col">
                                <ul>
                                    <li><a href="gofret.php"><i class="fas fa-chevron-right"></i>Gofret Üretim Hattı</a></li>
                                </ul>
                            </div>
                            <div class="mega-menu-col">
                                <ul>
                                    <li><a href="biskuvi.php"><i class="fas fa-chevron-right"></i> Bisküvi Üretim Hattı</a></li>
                                </ul>
                            </div>
                            <div class="mega-menu-col">
                                
                                <div class="text-center mt-3">
                                    <a href="makineler.php" class="btn btn-primary" style="color: white; background: rgba(44, 62, 80, 0.95);">Tüm Makineler</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                    <li class="nav-item">
                        <a class="nav-link" href="hakkimizda.php">Hakkımızda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="servis.php">Servis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="iletisim.php">İletişim</a>
                    </li>
                </ul>
            </div>
        </div>
</nav>
<script>
       // Mega menüyü yönetmek için fonksiyon
    function setupMegaMenu() {
        const dropdownToggle = document.querySelector('#makinelerDropdown');
        const megaMenu = document.querySelector('.mega-menu');
        
        if (window.innerWidth < 992) {
            // Mobil görünüm
            dropdownToggle.setAttribute('data-bs-toggle', 'dropdown');
            dropdownToggle.classList.add('dropdown-toggle');
            megaMenu.classList.add('dropdown-menu');
            
            // Bootstrap dropdown event'lerini dinle
            const dropdown = new bootstrap.Dropdown(dropdownToggle);
        } else {
            // Masaüstü görünüm
            dropdownToggle.removeAttribute('data-bs-toggle');
            dropdownToggle.classList.remove('dropdown-toggle');
            megaMenu.classList.remove('dropdown-menu');
            
            // Hover ile açılma/kapanma
            dropdownToggle.parentElement.addEventListener('mouseenter', () => {
                megaMenu.style.display = 'block';
            });
            
            dropdownToggle.parentElement.addEventListener('mouseleave', () => {
                megaMenu.style.display = 'none';
            });
        }
    }

    // Sayfa yüklendiğinde ve yeniden boyutlandırıldığında çalıştır
    document.addEventListener('DOMContentLoaded', setupMegaMenu);
    window.addEventListener('resize', setupMegaMenu);
    </script>
