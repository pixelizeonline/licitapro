<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Licita Pro | Inteligência Avançada em Licitações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-dark: #020617;
            --primary: #fbbf24;
            --secondary: #3b82f6;
            --text-muted: #94a3b8;
            --glass: rgba(15, 23, 42, 0.8);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-dark);
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        @keyframes pulse-gold {
            0% { box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(251, 191, 36, 0); }
            100% { box-shadow: 0 0 0 0 rgba(251, 191, 36, 0); }
        }

        .navbar {
            padding: 1.5rem 0;
            background: transparent;
            backdrop-filter: blur(0px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar.scrolled {
            padding: 1rem 0;
            background: var(--glass);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-section {
            padding: 220px 0 120px;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 60%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            z-index: -1;
        }

        .badge-premium {
            background: rgba(251, 191, 36, 0.1);
            color: var(--primary);
            border: 1px solid rgba(251, 191, 36, 0.2);
            padding: 0.6rem 1.2rem;
            border-radius: 100px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2.5rem;
        }

        .hero-title {
            font-size: clamp(3rem, 8vw, 5.5rem);
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -3px;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-title span {
            color: var(--primary);
            -webkit-text-fill-color: var(--primary);
        }

        .hero-desc {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto 3rem;
            line-height: 1.6;
        }

        .cta-group {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            align-items: center;
        }

        .btn-main {
            background: var(--primary);
            color: var(--bg-dark);
            font-weight: 700;
            padding: 1.2rem 3rem;
            border-radius: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
            animation: pulse-gold 2s infinite;
        }

        .btn-main:hover {
            transform: translateY(-5px) scale(1.02);
            background: #fff;
            color: var(--bg-dark);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .btn-outline-custom {
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 1.2rem 3rem;
            border-radius: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: rgba(255,255,255,0.05);
            border-color: #fff;
        }

        /* Floating Dashboard Image Mockup */
        .dashboard-mockup {
            margin-top: 80px;
            position: relative;
            z-index: 1;
            perspective: 1000px;
        }

        .dashboard-img {
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.5);
            max-width: 100%;
            height: auto;
            transform: rotateX(5deg);
            transition: transform 0.5s ease;
        }

        .dashboard-img:hover {
            transform: rotateX(0deg);
        }

        /* Stats Section */
        .stats-grid {
            padding: 80px 0;
            background: rgba(15, 23, 42, 0.5);
            border-top: 1px solid rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 2px;
        }

        /* Features */
        .feature-box {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            padding: 4rem 3rem;
            border-radius: 40px;
            height: 100%;
            transition: all 0.4s ease;
        }

        .feature-box:hover {
            background: rgba(59, 130, 246, 0.05);
            border-color: var(--secondary);
            transform: translateY(-10px);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--secondary);
            margin-bottom: 2rem;
        }

        /* Pricing Card */
        .pricing-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            padding: 4rem 2rem;
            border-radius: 32px;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .pricing-card.popular {
            background: linear-gradient(180deg, rgba(251, 191, 36, 0.05) 0%, transparent 100%);
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .popular-badge {
            background: var(--primary);
            color: var(--bg-dark);
            padding: 0.5rem 2rem;
            font-weight: 800;
            font-size: 0.75rem;
            position: absolute;
            top: 30px;
            right: -30px;
            transform: rotate(45deg);
        }

        /* Footer */
        footer {
            padding: 100px 0 50px;
            background: #000;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            margin-right: 1rem;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--primary);
            color: var(--bg-dark);
            transform: scale(1.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">💰 <span class="accent-text" style="color:var(--primary)">LICITA</span>PRO</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="#features">Tecnologia</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#stats">Resultados</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#pricing">Planos</a></li>
                <li class="nav-item ms-lg-4"><a class="nav-link text-white fw-bold" href="<?= site_url('login') ?>">Entrar</a></li>
                <li class="nav-item ms-lg-3"><a class="btn btn-main py-2 px-4 shadow-sm" href="<?= site_url('register') ?>" style="font-size:0.8rem">Teste Grátis</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section text-center">
    <div class="container">
        <div class="badge-premium">
            <i class="bi bi-stars"></i> A NOVA ERA DA INTELIGÊNCIA EM LICITAÇÕES
        </div>
        <h1 class="hero-title">Domine o Mercado <span>Público</span> com Inteligência Sênior.</h1>
        <p class="hero-desc">O Licita Pro não é apenas um monitor. É o cérebro comercial da sua empresa, analisando milhares de licitações do PNCP em tempo real para encontrar onde o seu lucro está escondido.</p>
        
        <div class="cta-group">
            <a href="<?= site_url('register') ?>" class="btn-main">Começar Agora <i class="bi bi-arrow-right ms-2"></i></a>
            <a href="#features" class="btn-outline-custom">Ver Tecnologias</a>
        </div>

        <div class="dashboard-mockup">
            <svg class="dashboard-img" width="1000" height="500" viewBox="0 0 1000 500" style="background:#0f172a">
                <rect width="200" height="500" fill="#1e293b" />
                <rect x="220" y="20" width="760" height="150" rx="20" fill="#334155" />
                <rect x="220" y="190" width="370" height="290" rx="20" fill="#334155" />
                <rect x="610" y="190" width="370" height="290" rx="20" fill="#334155" />
                <text x="250" y="80" fill="#fbbf24" font-family="Outfit" font-size="24" font-weight="bold">Oportunidades em Tempo Real</text>
                <circle cx="50" cy="50" r="15" fill="#fbbf24" />
                <rect x="80" y="45" width="80" height="10" rx="5" fill="#334155" />
                <rect x="30" y="100" width="140" height="1" fill="#334155" />
            </svg>
        </div>
    </div>
</section>

<section id="stats" class="stats-grid text-center">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-3 stat-item">
                <h3>+10K</h3>
                <p>Licitações/Dia</p>
            </div>
            <div class="col-md-3 stat-item">
                <h3>R$ 4B</h3>
                <p>Volume Analisado</p>
            </div>
            <div class="col-md-3 stat-item">
                <h3>99.9%</h3>
                <p>Uptime do Monitor</p>
            </div>
            <div class="col-md-3 stat-item">
                <h3>5x</h3>
                <p>Mais Agilidade</p>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-5 mt-5">
    <div class="container py-5">
        <div class="text-center mb-5 pb-5">
            <h2 class="display-3 fw-bold">Por que o Licita Pro?</h2>
            <p class="text-muted fs-5">Tecnologia de ponta a favor do seu faturamento.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-box">
                    <div class="icon-circle"><i class="bi bi-lightning-charge-fill"></i></div>
                    <h4>Monitoramento Ultra-Rápido</h4>
                    <p class="text-muted">Nossos crawlers varrem o PNCP a cada 5 minutos. Seja o primeiro a saber quando uma oportunidade surge.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-box">
                    <div class="icon-circle" style="color:var(--primary); background:rgba(251,191,36,0.1)"><i class="bi bi-graph-up-arrow"></i></div>
                    <h4>Opportunity Score</h4>
                    <p class="text-muted">Não perca tempo com editais ruins. Nossa IA classifica cada licitação com um score de 0 a 100.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-box">
                    <div class="icon-circle" style="color:#10b981; background:rgba(16,185,129,0.1)"><i class="bi bi-file-earmark-arrow-down-fill"></i></div>
                    <h4>Exportação de Dados</h4>
                    <p class="text-muted">Exporte listas completas em CSV com um clique para alimentar seu CRM ou equipe comercial.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pricing" class="py-5 mt-5 mb-5">
    <div class="container py-5 text-center">
        <h2 class="display-4 fw-bold mb-5">Invista na sua Vitória</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="pricing-card">
                    <h5 class="text-muted mb-4">FREE</h5>
                    <h2 class="display-4 fw-bold mb-4">R$ 0</h2>
                    <ul class="list-unstyled text-start mb-5 text-muted">
                        <li class="mb-3"><i class="bi bi-check2 text-primary"></i> 10 buscas por dia</li>
                        <li class="mb-3"><i class="bi bi-check2 text-primary"></i> Filtros básicos</li>
                        <li class="mb-3"><i class="bi bi-x text-danger"></i> Sem monitoramento</li>
                    </ul>
                    <a href="<?= site_url('register') ?>" class="btn btn-outline-custom w-100">Começar Grátis</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pricing-card popular">
                    <div class="popular-badge">MAIS BUSCADO</div>
                    <h5 class="text-primary mb-4">PRO</h5>
                    <h2 class="display-4 fw-bold mb-4">R$ 297<small class="fs-6 text-muted">/mês</small></h2>
                    <ul class="list-unstyled text-start mb-5">
                        <li class="mb-3"><i class="bi bi-check2 text-primary"></i> Buscas Ilimitadas</li>
                        <li class="mb-3"><i class="bi bi-check2 text-primary"></i> Alertas em Tempo Real</li>
                        <li class="mb-3"><i class="bi bi-check2 text-primary"></i> Score de Oportunidades</li>
                        <li class="mb-3"><i class="bi bi-check2 text-primary"></i> Suporte Prioritário</li>
                    </ul>
                    <a href="<?= site_url('register') ?>" class="btn-main w-100">Assinar Agora</a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-center text-lg-start">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h3 class="fw-bold mb-4">💰 LICITAPRO</h3>
                <p class="text-muted">A plataforma definitiva para quem quer escalar as vendas para o governo federal, estados e municípios.</p>
                <div class="mt-4">
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="col-lg-2 ms-auto mb-4">
                <h5 class="fw-bold mb-4">Sistema</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><a href="<?= site_url('login') ?>" class="text-decoration-none text-muted">Login</a></li>
                    <li class="mb-2"><a href="<?= site_url('register') ?>" class="text-decoration-none text-muted">Cadastro</a></li>
                    <li class="mb-2"><a href="#features" class="text-decoration-none text-muted">Recursos</a></li>
                </ul>
            </div>
            <div class="col-lg-2 mb-4">
                <h5 class="fw-bold mb-4">Suporte</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">FAQ</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Contato</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Termos</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-5 opacity-10">
        <div class="text-center text-muted small">
            &copy; 2026 Licita Pro Inteligência Ltda. Todos os direitos reservados.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
</script>
</body>
</html>
