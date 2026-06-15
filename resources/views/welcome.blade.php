<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Gestion Réclamations') }}</title>
    
    <!-- Link to our Pure Premium CSS Design System -->
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Local layout styles for the landing page */
        .landing-wrapper {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 2rem;
            box-sizing: border-box;
        }

        .bg-shape-1 {
            width: 600px;
            height: 600px;
            background: rgba(99, 102, 241, 0.4);
            top: -200px;
            left: -200px;
            animation: pulse-slow 10s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }

        .bg-shape-2 {
            width: 500px;
            height: 500px;
            background: rgba(16, 185, 129, 0.2);
            bottom: -150px;
            right: -100px;
            animation: pulse-slow 15s infinite alternate-reverse cubic-bezier(0.4, 0, 0.2, 1);
        }

        .bg-shape-3 {
            width: 400px;
            height: 400px;
            background: rgba(245, 158, 11, 0.15);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: pulse-slow 12s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }

        .content-container {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr;
            gap: 4rem;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .content-container {
                grid-template-columns: 1.2fr 0.8fr;
            }
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 600px;
        }

        .auth-card {
            padding: 3rem;
            text-align: center;
        }

        .auth-card i {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--primary) 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        header.navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 2rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 20;
            box-sizing: border-box;
        }

        .header-logo {
            font-size: 1.25rem;
            font-weight: 900;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--text-main);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .flex-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .flex-actions-col {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .auth-text-sm {
            margin-top: 2rem;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        
        .auth-text-sm a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s;
        }

        .light-mode .bg-shape-1 { background: rgba(99, 102, 241, 0.15); }
        .light-mode .bg-shape-2 { background: rgba(16, 185, 129, 0.1); }
        .light-mode .bg-shape-3 { background: rgba(245, 158, 11, 0.05); }

        .hero-gradient-text {
            background: linear-gradient(135deg, var(--text-main) 0%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .auth-text-sm a:hover {
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <div class="landing-wrapper">
        <!-- Abstract Animated Background -->
        <div class="bg-blur-shape bg-shape-1"></div>
        <div class="bg-blur-shape bg-shape-2"></div>
        <div class="bg-blur-shape bg-shape-3"></div>

        <!-- Header -->
        <header class="navbar show-anim" style="animation-delay: 0.1s;">
            <a href="#" class="header-logo">
                <div style="background: var(--primary); width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(99,102,241,0.4);">
                    <i class="fa-solid fa-bolt text-white"></i>
                </div>
                Gestion de Réclamation
            </a>
            @if (Route::has('login'))
                <div class="flex-actions">
                    <!-- Theme Toggle -->
                    <button onclick="toggleTheme()" class="btn-premium btn-glass !w-12 !h-12 !p-0 !rounded-xl">
                        <i id="theme-icon" class="fa-solid fa-moon"></i>
                    </button>

                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-premium btn-glass">Accéder au Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-premium btn-glass">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-premium btn-primary">Inscription</a>
                        @endif
                    @endauth
                </div>
            @endif
        </header>

        <!-- Main Content -->
        <div class="content-container">
            <!-- Left: Hero Copy -->
            <div class="show-anim" style="animation-delay: 0.3s;">
                <div class="glass-pill" style="margin-bottom: 2rem;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--secondary); display: inline-block; box-shadow: 0 0 10px var(--secondary);"></span>
                    Système V2.0 en ligne
                </div>
                <h1 class="hero-title text-[var(--text-main)]">
                    Gérez vos <br> 
                    <span class="hero-gradient-text">Réclamations</span> <br>
                    avec Élégance.
                </h1>
                <p class="hero-subtitle">
                    Notre nouvelle plateforme unifiée offre une expérience ultra-rapide et transparente. 
                    Suivez, traitez et résolvez les requêtes de vos clients dans un environnement sécurisé et moderne.
                </p>
                
                <div class="flex-actions">
                    <a href="#discover" class="btn-premium btn-glass" style="padding: 1rem 2rem;">
                        <i class="fa-solid fa-play"></i> Découvrir
                    </a>
                </div>
            </div>

            <!-- Right: Interactive Auth/Action Card -->
            <div class="show-anim" style="animation-delay: 0.5s;">
                <div class="glass-card auth-card">
                    <i class="fa-solid fa-shield-halved"></i>
                    
                    @auth
                        <h2 style="font-size: 1.5rem; font-weight: 900; margin-bottom: 0.5rem; margin-top:0; color: var(--text-main);">Bon retour, {{ auth()->user()->name }} !</h2>
                        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 2rem;">Accédez à votre espace de travail sécurisé.</p>
                        
                        <div class="flex-actions-col">
                            <a href="{{ url('/dashboard') }}" class="btn-premium btn-primary" style="padding: 1.25rem;">
                                Entrer dans le Dashboard <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem; background: none; margin: 0; color: inherit; -webkit-text-fill-color: currentcolor;"></i>
                            </a>
                        </div>
                    @else
                        <h2 style="font-size: 1.5rem; font-weight: 900; margin-bottom: 0.5rem; margin-top:0; color: var(--text-main);">Espace Sécurisé</h2>
                        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 2rem;">Identifiez-vous pour accéder à vos tickets.</p>
                        
                        <div class="flex-actions-col">
                            <a href="{{ route('login') }}" class="btn-premium btn-primary" style="padding: 1.25rem;">
                                Connexion au portail <i class="fa-solid fa-right-to-bracket" style="font-size: 0.8rem; background: none; margin: 0; color: inherit; -webkit-text-fill-color: currentcolor;"></i>
                            </a>
                        </div>
                        
                        <p class="auth-text-sm">
                            Nouveau client ? <a href="{{ route('register') }}">Créez un profil</a>
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script>
        // Theme management
        function toggleTheme() {
            const body = document.body;
            const icon = document.getElementById('theme-icon');
            
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            icon.className = isLight ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }

        // Initialize theme on load
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light') {
                document.body.classList.add('light-mode');
                setTimeout(() => {
                    const icon = document.getElementById('theme-icon');
                    if (icon) icon.className = 'fa-solid fa-sun';
                }, 10);
            }
        })();
    </script>
</body>
</html>
