<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayfa Bulunamadı | Toprakçılar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* Error Page Styles */
        .error-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-light) 0%, #f1f8ff 100%);
        }

        .error-container {
            text-align: center;
            max-width: 800px;
            padding: 3rem;
            background: var(--white);
            border-radius: 20px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .error-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, 
                var(--primary-gold) 0%, 
                var(--accent) 35%, 
                var(--primary-gold) 70%, 
                var(--accent) 100%);
        }

        .error-code {
            font-size: 8rem;
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: 0;
            line-height: 1;
            text-shadow: 3px 3px 0px rgba(0,0,0,0.1);
            position: relative;
            display: inline-block;
        }

        .error-code::after {
            content: '';
            position: absolute;
            bottom: 15px;
            left: 0;
            width: 100%;
            height: 15px;
            background: linear-gradient(45deg, var(--primary-gold), var(--accent));
            opacity: 0.3;
            z-index: -1;
            border-radius: 10px;
        }

        .error-title {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin: 1.5rem 0;
        }

        .error-message {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .error-illustration {
            max-width: 300px;
            margin: 0 auto 2rem;
            position: relative;
        }

        .error-illustration i {
            font-size: 10rem;
            color: var(--primary-gold);
            opacity: 0.8;
        }

        .error-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .btn-error {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .btn-primary-error {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent) 100%);
            color: var(--white);
            box-shadow: var(--shadow);
        }

        .btn-primary-error:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: var(--white);
        }

        .btn-secondary-error {
            background: transparent;
            color: var(--primary-dark);
            border: 2px solid var(--primary-dark);
        }

        .btn-secondary-error:hover {
            background: var(--primary-dark);
            color: var(--white);
            transform: translateY(-3px);
        }

        /* Footer Styles */
        .error-footer {
            background: var(--primary-dark);
            color: var(--white);
            padding: 1.5rem 0;
            text-align: center;
        }

        .error-footer p {
            margin: 0;
            color: var(--primary-beige);
            font-size: 0.9rem;
        }

        /* Animation */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .error-illustration i {
            animation: float 4s ease-in-out infinite;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .error-code {
                font-size: 6rem;
            }
            
            .error-title {
                font-size: 2rem;
            }
            
            .error-message {
                font-size: 1rem;
            }
            
            .error-illustration i {
                font-size: 8rem;
            }
            
            .error-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-error {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .error-code {
                font-size: 4rem;
            }
            
            .error-title {
                font-size: 1.5rem;
            }
            
            .error-container {
                padding: 2rem 1.5rem;
            }
            
            .error-illustration i {
                font-size: 6rem;
            }
        }
    </style>
</head>
<body>
    <main class="error-section">
        <div class="error-container">
            <div class="error-illustration">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="error-code">404</h1>
            <h2 class="error-title">Sayfa Bulunamadı</h2>
            <p class="error-message">
                Aradığınız sayfa taşınmış, silinmiş veya adı değiştirilmiş olabilir. 
                Ana sayfaya dönerek aradığınız içeriğe ulaşmayı deneyebilirsiniz.
            </p>
            <div class="error-actions">
                <a href="index.php" class="btn-error btn-primary-error">
                    <i class="fas fa-home"></i> Ana Sayfaya Dön
                </a>
                
            </div>
        </div>
    </main>
    
    
    <script>
        // Basit bir yükleme efekti
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.error-code, .error-title, .error-message, .error-actions');
            elements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });
    </script>
</body>
</html>