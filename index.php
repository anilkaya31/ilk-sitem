<?php
require_once 'header.php';
require_once 'whatsapp.php';
require_once 'background.php';
?>
<style>
    /* Slider Styles */
        .slider-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #2C3E50 100%);
            color: var(--white);
        }

        .slider-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease;
            height: 500px;
        }

        .slide {
            min-width: 100%;
            position: relative;
            overflow: hidden;
        }

        .slide-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(44, 62, 80, 0.2), rgba(44, 62, 80, 0.8));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            color: var(--white);
        }

        .slide-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-gold);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .slide-description {
            font-size: 1.2rem;
            max-width: 600px;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
        }

        .slide-btn {
            background: var(--primary-gold);
            color: var(--primary-dark);
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            box-shadow: var(--shadow);
        }

        .slide-btn:hover {
            background: var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: var(--white);
        }

        .slider-controls {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
        }

        .slider-dot.active {
            background: var(--primary-gold);
            transform: scale(1.2);
        }

        .slider-arrows {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            transform: translateY(-50%);
            z-index: 10;
        }

        .slider-arrow {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
            cursor: pointer;
            transition: var(--transition);
            backdrop-filter: blur(5px);
        }

        .slider-arrow:hover {
            background: var(--primary-gold);
            color: var(--primary-dark);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .slider {
                height: 400px;
            }
            
            .slide-title {
                font-size: 2rem;
            }
            
            .slide-description {
                font-size: 1rem;
            }
            
            .slider-arrow {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }

        @media (max-width: 576px) {
            .slider {
                height: 350px;
            }
            
            .slide-title {
                font-size: 1.8rem;
            }
            
            .slide-description {
                font-size: 0.9rem;
            }
        }
</style>
    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">Hizmetlerimiz</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-img">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div class="service-content">
                            <h3>Makine Üretimi</h3>
                            <p>Özel ihtiyaçlarınıza yönelik yüksek kaliteli endüstriyel makinelerin üretimi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-img">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="service-content">
                            <h3>Teknik Servis</h3>
                            <p>7/24 kesintisiz teknik destek ve bakım hizmetleri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="service-card">
                        <div class="service-img">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <div class="service-content">
                            <h3>Yedek Parça</h3>
                            <p>Orijinal ve yüksek kaliteli yedek parça temini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  


    <!-- Why Us Section -->
    <section id="why-us" class="why-us-section">
        <div class="container">
            
            <h2 class="section-title" style="color: white;">Neden Bizi Seçmelisiniz?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature">
                        <i class="fas fa-award"></i>
                        <h3>Kalite Garantisi</h3>
                        <p>Ürünlerimiz uluslararası kalite standartlarına uygundur.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature">
                        <i class="fas fa-clock"></i>
                        <h3>Zamanında Teslimat</h3>
                        <p>Siparişlerinizi belirlenen sürelerde teslim ediyoruz.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature">
                        <i class="fas fa-hand-holding-usd"></i>
                        <h3>Uygun Fiyat</h3>
                        <p>Kaliteli hizmeti en uygun fiyatlarla sunuyoruz.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- References Section -->
    <section id="references" class="references-section">
        <div class="container">
            <h2 class="section-title">Referanslarımız</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="reference-item">
                        <h3>?+</h3>
                        <p>Proje Tamamlandı</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="reference-item">
                        <h3>?+</h3>
                        <p>Mutlu Müşteri</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="reference-item">
                        <h3>5+</h3>
                        <p>Yıl Deneyim</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="reference-item">
                        <h3>7/24</h3>
                        <p>Teknik Destek</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="slider-section">
        <div class="container">
             
            
            <div class="slider-container">
                <div class="slider">
                    <div class="slide">
                        <img src="src/img/03.jpg" alt="Makine Üretimi" class="slide-img">
                        <div class="slide-overlay">
                            <h3 class="slide-title">Endüstriyel Makine Üretimi</h3>
                            <p class="slide-description">Özel ihtiyaçlarınıza yönelik yüksek kaliteli endüstriyel makinelerin üretimi.</p>
                            
                        </div>
                    </div>
                    
                    <div class="slide">
                        <img src="src/img/p17.jpg" alt="Teknik Servis" class="slide-img">
                        <div class="slide-overlay">
                            <h3 class="slide-title">7/24 Teknik Servis</h3>
                            <p class="slide-description">Kesintisiz teknik destek ve bakım hizmetleri.</p>
                            <a href="iletisim.php" class="slide-btn">İletişim</a>
                        </div>
                    </div>
                    
                    <div class="slide">
                        <img src="src/img/p20.jpeg" alt="Yedek Parça" class="slide-img">
                        <div class="slide-overlay">
                             <h3 class="slide-title">Endüstriyel Makine Üretimi</h3>
                            <p class="slide-description">Özel ihtiyaçlarınıza yönelik yüksek kaliteli endüstriyel makinelerin üretimi.</p>
                            <a href="makineler.php" class="slide-btn">Makinalarımız</a>
                        </div>
                    </div>
                    
                    
                </div>
                
                <div class="slider-arrows">
                    <div class="slider-arrow prev">
                        <i class="fas fa-chevron-left"></i>
                    </div>
                    <div class="slider-arrow next">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
                
                <div class="slider-controls">
                    <div class="slider-dot active"></div>
                    <div class="slider-dot"></div>
                    <div class="slider-dot"></div>
                    
                </div>
            </div>
        </div>
    </section>
    <script>
       document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.slider');
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.querySelector('.prev');
            const nextBtn = document.querySelector('.next');
            
            let currentSlide = 0;
            let slideInterval;
            const intervalTime = 5000; // 5 saniyede bir geçiş
            
            // Slider'ı başlat
            function startSlider() {
                slideInterval = setInterval(() => {
                    nextSlide();
                }, intervalTime);
            }
            
            // Sonraki slayta geç
            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                updateSlider();
            }
            
            // Önceki slayta geç
            function prevSlide() {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                updateSlider();
            }
            
            // Slider'ı güncelle
            function updateSlider() {
                slider.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Aktif noktayı güncelle
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });
                
                // Oto geçişi sıfırla
                clearInterval(slideInterval);
                startSlider();
            }
            
            // Nokta tıklamalarını dinle
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentSlide = index;
                    updateSlider();
                });
            });
            
            // Ok tuşlarını dinle
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);
            
            // Klavye ok tuşları ile kontrol
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') prevSlide();
                if (e.key === 'ArrowRight') nextSlide();
            });
            
            // Fare slayer üzerine gelince otomatik geçişi durdur
            slider.addEventListener('mouseenter', () => {
                clearInterval(slideInterval);
            });
            
            // Fare slayer'dan ayrılınca otomatik geçişi başlat
            slider.addEventListener('mouseleave', startSlider);
            
            // Touch events for mobile
            let touchStartX = 0;
            let touchEndX = 0;
            
            slider.addEventListener('touchstart', e => {
                touchStartX = e.changedTouches[0].screenX;
                clearInterval(slideInterval);
            });
            
            slider.addEventListener('touchend', e => {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
                startSlider();
            });
            
            function handleSwipe() {
                const minSwipeDistance = 50;
                const distance = touchStartX - touchEndX;
                
                if (Math.abs(distance) < minSwipeDistance) return;
                
                if (distance > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
            }
            
            // Slider'ı başlat
            startSlider();
        });
    </script>
     
<?php
require_once 'footer.php'; 
?>