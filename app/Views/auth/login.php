<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Licita Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #0f172a;
            --accent-gold: #fbbf24;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-dark);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 10px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-gold);
            color: white;
            box-shadow: none;
        }
        .btn-primary {
            background-color: var(--accent-gold);
            border: none;
            color: var(--primary-dark);
            font-weight: 700;
            padding: 0.75rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #f59e0b;
            transform: translateY(-2px);
        }
        .logo {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent-gold);
            text-align: center;
            margin-bottom: 2rem;
            display: block;
            text-decoration: none;
        }
        .text-muted {
            color: rgba(255, 255, 255, 0.6) !important;
        }
        a {
            color: var(--accent-gold);
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="login-card">
    <a href="/" class="logo">💰 LICITA PRO</a>
    
    <h4 class="text-white fw-bold mb-4">Bem-vindo de volta</h4>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post">
        <div class="mb-3">
            <label class="form-label text-white">E-mail</label>
            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label text-white">Senha</label>
            <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="d-grid mb-4">
            <button type="submit" class="btn btn-primary">Entrar no Sistema</button>
        </div>
    </form>

    <div class="text-center">
        <p class="text-muted small">Ainda não tem conta? <a href="<?= site_url('register') ?>">Cadastre-se grátis</a></p>
    </div>
</div>

</body>
</html>
