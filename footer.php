
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toprakçılar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        /* ================== FOOTER ================== */
        footer {
            background: var(--primary-dark);
            color: var(--white);
            padding: 3rem 0 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Footer üstü çubuk - DÜZENLENMİŞ */
        footer::before {
            content: '';
            display: block;
            height: 8px;
            width: 100%;
            background: linear-gradient(90deg, 
                var(--primary-gold) 0%, 
                var(--accent) 35%, 
                var(--primary-gold) 70%, 
                var(--accent) 100%);
            position: absolute;
            top: 0;
            left: 0;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .footer-content {
            padding: 2rem 0;
        }

        .footer-section h3 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary-gold);
        }

        .footer-section p, .footer-section a {
            color: var(--primary-beige);
            margin-bottom: 0.8rem;
            display: block;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
            margin-top: 2rem;
        }

        .footer-bottom p {
            color: var(--primary-beige);
            margin: 0;
            text-align: center;
            font-size: 0.9rem;
        }

        /* Footer Social Icons */
        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 1rem;
        }

        .footer-social a {
            color: var(--primary-beige);
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .footer-social a:hover {
            color: var(--primary-gold);
            transform: translateY(-5px);
        }
                /* Fare takipçisi */
        .cursor-follower {
            position: fixed;
            top: 0;
            left: 0;
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%, -50%);
            transition: transform 0.1s ease;
            z-index: 9999;
            mix-blend-mode: difference;
        }
        
        .cursor-follower::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background: rgba(255, 215, 0, 0.7);
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="cursor-follower"></div>

    <!-- Diğer içerikler buraya gelecek -->

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row footer-content">
                <div class="col-lg-3">
                    <div class="footer-section">
                        <h3>MAKFORCE</h3>
                       
                        <img src="src/img/logo2.png" alt="Logo" width="120" class="mb-2">
                    </div>
                </div>
                <div class="col-lg-3 ">
                    <div class="footer-section">
                        <h3>Site</h3>
                        <a href="index.php">AnaSayfa</a>
                        <a href="servis.php">Servis</a>
                        <a href="makineler.php">Makineler</a>
                    </div>
                </div>
                <div class="col-lg-3 ">
                    <div class="footer-section">
                        <h3>Hakkımızda</h3>
                        <a href="iletisim.php">İletişim</a>
                        <a href="hakkimizda.php">Hakkımızda</a>
                    </div>
                </div>
                <div class="col-lg-3 ">
                    <div class="footer-section">
                        <h3>Sosyal Medya</h3>
                        <div class="footer-social">
                            <a href="error.php" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="error.php" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="error.php" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="error.php" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Tüm Hakları Saklıdır 2025 / Makforce Makine</p>
            </div>
        </div>
    </footer>

    

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Scroll to top functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
            
            // Navbar background change on scroll
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
     <script>
        document.addEventListener('DOMContentLoaded', function() {
            const follower = document.querySelector('.cursor-follower');
            
            // Fare hareketini izle
            document.addEventListener('mousemove', function(e) {
                // Yuvarlağın pozisyonunu güncelle
                follower.style.transform = `translate(${e.clientX - 15}px, ${e.clientY - 15}px)`;
            });
            
            // Butonların üzerine gelindiğinde yuvarlağı büyüt
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', () => {
                    follower.style.width = '40px';
                    follower.style.height = '40px';
                });
                
                button.addEventListener('mouseleave', () => {
                    follower.style.width = '30px';
                    follower.style.height = '30px';
                });
            });
            
            // Kartların üzerine gelindiğinde yuvarlağın rengini değiştir
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    follower.style.background = 'rgba(255, 215, 0, 0.3)';
                });
                
                card.addEventListener('mouseleave', () => {
                    follower.style.background = 'rgba(255, 255, 255, 0.5)';
                });
            });
        });
    </script>
</body>
</html>