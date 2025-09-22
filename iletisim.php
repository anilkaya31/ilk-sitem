<?php
require_once 'header.php';
require_once 'whatsapp.php';

?>  
<div class="container-fluid"style="background: linear-gradient(135deg, #000000ff 0%, #cfdef3 100%);font-family: 'Roboto', Arial, sans-serif;margin: 0;padding: 0;" >
   <!-- İletişim Bölümü -->
  <section class="contact-section">
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="container">
      <h1 class="contact-title">Bize Ulaşın</h1>

      <div class="row mb-5">
        <div class="col-md-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <h3 class="contact-subtitle">Adresimiz</h3>
            <p class="contact-text">HAMİDİYE MAH. 2166 SOK. 5/B TEKMARSAN <br>MERKEZ/KARAMAN</p>
          </div>
        </div>
        
        <div class="col-md-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <h3 class="contact-subtitle">Telefon</h3>
            <p class="contact-text">
              <a href="tel:+905078869175" class="contact-link">+90 507 886 91 75</a><br>
              <a href="tel:+905078869175" class="contact-link">+90 507 886 91 75</a>
            </p>
          </div>
        </div>
        
        <div class="col-md-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <h3 class="contact-subtitle">E-posta</h3>
            <p class="contact-text">
              <a href="mailto:info@selmanantika.com" class="contact-link">info@selmanantika.com</a><br>
              <a href="mailto:satis@selmanantika.com" class="contact-link">satis@selmanantika.com</a>
            </p>
          </div>
        </div>
      </div>
      
      <div class="row">
        
        
        <div class="col-lg-12">
          <h2 class="contact-title">Mağazamızı Ziyaret Edin</h2>
          <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d794.6562386095371!2d33.270239!3d37.185383!3m2!1i1024!2i768!4f13.1!5e0!3m2!1str!2str!4v1756929449861!5m2!1str!2str" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
      </div>
      
      <div class="row mt-5">
        <div class="col-12">
          <h2 class="contact-title">Çalışma Saatlerimiz</h2>
          <div class="row">
            <div class="col-md-6">
              <div class="contact-card">
                <div class="contact-icon">
                  <i class="far fa-clock"></i>
                </div>
                <h3 class="contact-subtitle">Hafta İçi</h3>
                <br>
             
                <p class="contact-text">08:00 - 10:00</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="contact-card">
                <div class="contact-icon">
                  <i class="far fa-clock"></i>
                </div>
                <h3 class="contact-subtitle">Cumartesi</h3>
                <h8 class="">Pazar Tatil</h8>
                <p class="contact-text">08:00 - 20:00</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <br>
    <br>  
    <br>
  </section>

  <!-- Scripts -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Form doğrulama ve gönderme
    document.addEventListener('DOMContentLoaded', function() {
      const contactForm = document.getElementById('contactForm');
      const formSuccess = document.getElementById('formSuccess');
      
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Form alanlarını temizle
        clearValidation();
        
        // Doğrulama kontrolü
        let isValid = true;
        
        // İsim doğrulama
        const firstName = document.getElementById('firstName');
        if (!firstName.value.trim()) {
          showError(firstName, 'firstNameFeedback', 'Lütfen adınızı giriniz.');
          isValid = false;
        }
        
        // Soyisim doğrulama
        const lastName = document.getElementById('lastName');
        if (!lastName.value.trim()) {
          showError(lastName, 'lastNameFeedback', 'Lütfen soyadınızı giriniz.');
          isValid = false;
        }
        
        // Email doğrulama
        const email = document.getElementById('email');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.value.trim()) {
          showError(email, 'emailFeedback', 'Lütfen e-posta adresinizi giriniz.');
          isValid = false;
        } else if (!emailPattern.test(email.value)) {
          showError(email, 'emailFeedback', 'Lütfen geçerli bir e-posta adresi giriniz.');
          isValid = false;
        }
        
        // Mesaj doğrulama
        const message = document.getElementById('message');
        if (!message.value.trim()) {
          showError(message, 'messageFeedback', 'Lütfen mesajınızı giriniz.');
          isValid = false;
        }
        
        // Form geçerliyse gönder
        if (isValid) {
          // Burada normalde form verileri sunucuya gönderilir
          // Simüle edilmiş başarılı gönderme
          setTimeout(function() {
            contactForm.reset();
            formSuccess.style.display = 'block';
            
            // Başarı mesajını 5 saniye sonra gizle
            setTimeout(function() {
              formSuccess.style.display = 'none';
            }, 5000);
          }, 1000);
        }
      });
      
      // Hata gösterimi
      function showError(input, feedbackId, message) {
        input.classList.add('is-invalid');
        document.getElementById(feedbackId).textContent = message;
      }
      
      // Doğrulama hatalarını temizle
      function clearValidation() {
        const inputs = contactForm.querySelectorAll('.is-invalid');
        inputs.forEach(input => {
          input.classList.remove('is-invalid');
        });
        
        formSuccess.style.display = 'none';
      }
      
      // Kartlara animasyon efekti
      const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
      };
      
      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = 1;
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);
      
      // Tüm kartları izle
      const cards = document.querySelectorAll('.contact-card');
      cards.forEach(card => {
        card.style.opacity = 0;
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
      });
    });
  </script>
</body>
</html>
  
<?php
require_once 'footer.php';
?>