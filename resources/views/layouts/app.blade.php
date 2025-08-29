<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion d'Équipes Sportives</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
       /* ===== VARIABLES CSS ===== */
:root {
    /* Couleurs principales */
    --primary-color: #2563eb;
    --primary-hover: #1d4ed8;
    --secondary-color: #64748b;
    --accent-color: #f59e0b;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --info-color: #06b6d4;
    
    /* Couleurs de texte */
    --text-primary: #1f2937;
    --text-secondary: #6b7280;
    --text-light: #9ca3af;
    
    /* Arrière-plans */
    --bg-primary: #ffffff;
    --bg-secondary: #f8fafc;
    --bg-dark: #111827;
    --bg-overlay: rgba(255, 255, 255, 0.95);
    --bg-dark-overlay: rgba(17, 24, 39, 0.95);
    
    /* Bordures */
    --border-color: #e5e7eb;
    --border-hover: #d1d5db;
    
    /* Ombres */
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    
    /* Arrondis */
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    --radius-2xl: 1.5rem;
    
    /* Transitions */
    --transition-fast: 150ms ease;
    --transition-normal: 300ms ease;
    --transition-slow: 500ms ease;
}

/* ===== ARRIÈRE-PLAN AVEC BALLON ===== */
body {
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: var(--text-primary);
    min-height: 100vh;
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%),
        url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path d="M50 0 C70 0, 100 20, 100 50 C100 80, 80 100, 50 100 C20 100, 0 80, 0 50 C0 20, 30 0, 50 0 Z" fill="none" stroke="%23e5e7eb" stroke-width="0.5" stroke-dasharray="5,5"/><path d="M50 0 L50 100 M0 50 L100 50" stroke="%23e5e7eb" stroke-width="0.5" stroke-dasharray="3,3"/><circle cx="50" cy="50" r="10" fill="none" stroke="%23e5e7eb" stroke-width="0.5"/></svg>');
    background-size: 300px, 200px;
    background-position: center;
    z-index: -1;
    opacity: 0.4;
}

/* Overlay pour le contenu */
.content-overlay {
    background: var(--bg-overlay);
    backdrop-filter: blur(10px);
    border-radius: var(--radius-2xl);
    padding: 2rem;
    margin: 1rem;
    box-shadow: var(--shadow-lg);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* ===== RESET & BASE ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ===== TYPOGRAPHIE ===== */
h1, h2, h3, h4, h5, h6 {
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 0.5em;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

h1 { font-size: 3rem; }
h2 { font-size: 2.5rem; }
h3 { font-size: 2rem; }
h4 { font-size: 1.5rem; }
h5 { font-size: 1.25rem; }
h6 { font-size: 1.125rem; }

.lead {
    font-size: 1.25rem;
    color: var(--text-secondary);
    font-weight: 300;
}

/* ===== LAYOUT ===== */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* ===== NAVIGATION ===== */
.navbar {
    background: var(--bg-dark-overlay);
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow-lg);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.navbar-brand {
    font-weight: 800;
    font-size: 1.8rem;
    background: linear-gradient(135deg, #fff, #e5e7eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.nav-link {
    transition: var(--transition-fast);
    color: #e5e7eb !important;
    font-weight: 500;
}

.nav-link:hover {
    transform: translateY(-2px);
    color: #fff !important;
}

/* ===== CARTES ===== */
.card {
    background: var(--bg-overlay);
    backdrop-filter: blur(10px);
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-lg);
    transition: all var(--transition-normal);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow: hidden;
}

.card-hover {
    transition: all var(--transition-normal);
}

.card-hover:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--shadow-xl);
}

.card-header {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 1.5rem;
}

/* ===== BOUTONS ===== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.875rem 1.75rem;
    border-radius: var(--radius-xl);
    font-weight: 600;
    text-decoration: none;
    transition: all var(--transition-normal);
    border: none;
    cursor: pointer;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: var(--transition-normal);
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
    color: white;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, var(--secondary-color), #475569);
    color: white;
}

.btn-success {
    background: linear-gradient(135deg, var(--success-color), #059669);
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
}

.btn-warning {
    background: linear-gradient(135deg, var(--warning-color), #d97706);
    color: white;
}

.btn-info {
    background: linear-gradient(135deg, var(--info-color), #0891b2);
    color: white;
}

/* ===== FORMULAIRES ===== */
.form-control {
    width: 100%;
    padding: 0.875rem 1.25rem;
    border: 2px solid var(--border-color);
    border-radius: var(--radius-lg);
    background: var(--bg-overlay);
    backdrop-filter: blur(10px);
    transition: var(--transition-normal);
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    transform: translateY(-2px);
}

/* ===== TABLES ===== */
.table {
    width: 100%;
    background: var(--bg-overlay);
    backdrop-filter: blur(10px);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-md);
}

.table th {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
    padding: 1rem;
    font-weight: 600;
    color: var(--text-primary);
}

.table td {
    padding: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

/* ===== BADGES ===== */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: var(--radius-lg);
    font-weight: 500;
    font-size: 0.875rem;
}

.bg-primary { background: linear-gradient(135deg, var(--primary-color), var(--primary-hover)); }
.bg-success { background: linear-gradient(135deg, var(--success-color), #059669); }
.bg-danger { background: linear-gradient(135deg, var(--danger-color), #dc2626); }
.bg-warning { background: linear-gradient(135deg, var(--warning-color), #d97706); }
.bg-info { background: linear-gradient(135deg, var(--info-color), #0891b2); }

/* ===== ANIMATIONS ===== */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

.animate-fade-in-down {
    animation: fadeInDown 0.8s ease-out forwards;
}

.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out forwards;
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

/* ===== GRID ANIMATIONS ===== */
.grid > div {
    opacity: 0;
    animation: fadeInUp 0.6s ease-out forwards;
    animation-delay: calc(var(--index) * 0.1s);
}

.grid > div:nth-child(1) { --index: 1; }
.grid > div:nth-child(2) { --index: 2; }
.grid > div:nth-child(3) { --index: 3; }
.grid > div:nth-child(4) { --index: 4; }
.grid > div:nth-child(5) { --index: 5; }
.grid > div:nth-child(6) { --index: 6; }
.grid > div:nth-child(n+7) { --index: 7; }

/* ===== HERO SECTION ===== */
.hero-section {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(139, 92, 246, 0.9));
    color: white;
    padding: 4rem 0;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="5" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="8" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="70" r="6" fill="rgba(255,255,255,0.1)"/><circle cx="70" cy="30" r="4" fill="rgba(255,255,255,0.1)"/></svg>');
    background-size: 200px;
    animation: float 6s ease-in-out infinite;
}

/* ===== FOOTER ===== */
footer {
    background: var(--bg-dark-overlay);
    backdrop-filter: blur(10px);
    color: white;
    margin-top: 4rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .container {
        padding: 0 0.5rem;
    }
    
    h1 { font-size: 2.5rem; }
    h2 { font-size: 2rem; }
    h3 { font-size: 1.75rem; }
    
    .content-overlay {
        margin: 0.5rem;
        padding: 1.5rem;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        font-size: 0.875rem;
    }
}

/* ===== UTILITAIRES ===== */
.text-gradient {
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.border-gradient {
    border: 2px solid transparent;
    background: linear-gradient(var(--bg-overlay), var(--bg-overlay)) padding-box,
                linear-gradient(135deg, var(--primary-color), var(--accent-color)) border-box;
}

.shadow-custom {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

/* Effet de profondeur */
.depth-effect {
    position: relative;
}

.depth-effect::after {
    content: '';
    position: absolute;
    top: 10px;
    left: 10px;
    right: -10px;
    bottom: -10px;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    opacity: 0.1;
    border-radius: var(--radius-2xl);
    z-index: -1;
    transition: var(--transition-normal);
}

.depth-effect:hover::after {
    transform: translate(5px, 5px);
}
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-trophy"></i> SportManager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('equipes.index') }}">
                            <i class="fas fa-users"></i> Équipes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('competitions.index') }}">
                            <i class="fas fa-trophy"></i> Compétitions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('games.index') }}">
                            <i class="fas fa-calendar-alt"></i> Matches
                        </a>
                    </li>
                </ul>
                <div class="navbar-nav ms-auto">
                    @auth
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.equipes.index') }}">
                                    <i class="fas fa-users"></i> Équipes
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.competitions.index') }}">
                                    <i class="fas fa-trophy"></i> Compétitions
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.games.index') }}">
                                    <i class="fas fa-calendar-alt"></i> Matches
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.joueurs.index', 1) }}">
                                    <i class="fas fa-user"></i> Joueurs
                                </a></li>
                            </ul>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link">
                                <i class="fas fa-sign-out-alt"></i> Déconnexion
                            </button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Connexion Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    @auth
        <footer class="bg-dark text-white mt-5 py-3">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5>SportManager</h5>
                        <p>Plateforme de gestion sportive professionnelle</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.equipes.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-users"></i> Équipes
                            </a>
                            <a href="{{ route('admin.competitions.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-trophy"></i> Compétitions
                            </a>
                            <a href="{{ route('admin.games.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-calendar-alt"></i> Matches
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>