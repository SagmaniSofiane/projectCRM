<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Votre Entreprise</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --success-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }

        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-wrapper {
            width: 100%;
            padding: 15px;
        }

        .login-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .row {
            margin: 0;
        }

        .brand-section {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-content {
            max-width: 400px;
        }

        .company-logo {
            width: 70px;
            height: 70px;
        
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--primary-color);
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .brand-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .brand-description {
            font-size: 16px;
            opacity: 0.8;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .testimonial {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 1.6;
        }

        .testimonial-author {
            font-weight: 600;
            font-size: 14px;
        }

        .login-form-section {
            padding: 40px;
            background-color: white;
        }

        .login-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #6c757d;
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--dark-color);
        }

        .form-control {
            height: 50px;
            border-radius: 10px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }

        .input-group-text {
            background-color: transparent;
            border-right: none;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            color: #6c757d;
        }

        .password-toggle {
            background-color: transparent;
            border-left: none;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            color: #6c757d;
        }

        .password-input {
            border-left: none;
            border-right: none;
            border-radius: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .form-check-label {
            font-size: 14px;
            color: #6c757d;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .forget-link {
            font-size: 14px;
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .forget-link:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .btn-login {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            height: 50px;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .divider-line {
            flex-grow: 1;
            height: 1px;
            background-color: #dee2e6;
        }

        .divider-text {
            padding: 0 15px;
            color: #6c757d;
            font-size: 14px;
        }

        .social-logins {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background-color: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .google-btn:hover {
            background-color: #DB4437;
            color: white;
            border-color: #DB4437;
        }

        .facebook-btn:hover {
            background-color: #4267B2;
            color: white;
            border-color: #4267B2;
        }

        .twitter-btn:hover {
            background-color: #1DA1F2;
            color: white;
            border-color: #1DA1F2;
        }

        .register-link {
            text-align: center;
            font-size: 14px;
            color: #6c757d;
        }

        .register-link a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .brand-section {
                display: none;
            }
        }

        @media (max-width: 575.98px) {
            .login-form-section {
                padding: 30px 20px;
            }

            .form-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-row .form-check {
                margin-bottom: 10px;
            }
        }

        /* Animation */
        .login-card {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <!-- Notifications -->
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="card login-card">
                <div class="row g-0">
                    <!-- Brand section (left side) -->
                    <div class="col-lg-6 d-none d-lg-block">
                        <div class="brand-section">
                            <div class="brand-content">
                                <div class="company-logo">
                                      <img src="/public/img/Picture1.png" alt="">
                               <h2 style="margin-left:300px;font-size:50px; color:white">DevoSoft</h2>
                                </div>
                                <h1 class="brand-title">Customer Relationship Management</h1>
                                <p class="brand-description">
                                    Plateforme de gestion intégrée pour optimiser vos opérations commerciales et améliorer la productivité de votre équipe.
                                </p>
                                <div class="testimonial">
                                    <p class="testimonial-text">
                                        "Cette plateforme a changé notre façon de travailler. La qualité de notre travail s’est considérablement améliorée depuis la mise en œuvre de ce programme."
                                    </p>
                                    <p class="testimonial-author">
                                        - Hicham Rguina, Directrice des Opérations
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Login form section (right side) -->
                    <div class="col-lg-6">
                        <div class="login-form-section">
                            <div class="login-header">
                                <h2 class="login-title">Connexion</h2>
                                <p class="login-subtitle">Connectez-vous pour accéder à votre espace personnel</p>
                            </div>

                            <form method="POST" action="{{ url('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="email" class="form-label">Adresse email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="exemple@domaine.com" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password" class="form-label">Mot de passe</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" name="password" id="password" class="form-control password-input @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                        <button class="input-group-text password-toggle" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                                    </div>
                                    <a href="" class="forget-link">Mot de passe oublié?</a>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-login">
                                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                    </button>
                                </div>
                            </form>

                            <div class="divider">
                                <div class="divider-line"></div>
                                <span class="divider-text">ou connectez-vous avec</span>
                                <div class="divider-line"></div>
                            </div>

                            <div class="social-logins">
                                <a href="" class="social-btn google-btn" title="Connexion avec Google">
                                    <i class="fab fa-google"></i>
                                </a>
                                <a href="" class="social-btn facebook-btn" title="Connexion avec Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="" class="social-btn twitter-btn" title="Connexion avec Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>

                            <div class="register-link">
                                <p>Vous n'avez pas de compte? <a href="">Créer un compte</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Auto-dismiss alerts after 5 seconds
        window.addEventListener('DOMContentLoaded', () => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
