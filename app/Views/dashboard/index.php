<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Licita Pro | Inteligência em Licitações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-dark: #0f172a;
            --accent-gold: #fbbf24;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --card-br: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .navbar {
            background-color: var(--primary-dark) !important;
            border-bottom: 3px solid var(--accent-gold);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .premium-card {
            background: white;
            border: none;
            border-radius: var(--card-br);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .premium-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        .sidebar {
            background: white;
            height: calc(100vh - 56px);
            border-right: 1px solid #e2e8f0;
            padding: 2rem 1rem;
        }

        .btn-primary {
            background-color: var(--primary-dark);
            border: none;
        }

        .btn-primary:hover {
            background-color: #1e293b;
        }

        .score-badge {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            padding: 0.5em 1em;
            border-radius: 99px;
        }

        .licitacao-valor {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .filter-section {
            background: white;
            border-radius: var(--card-br);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="#">💰 LICITA PRO</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-white-50 me-3">Bem-vindo, <strong>Usuário</strong></span>
            <div class="badge bg-warning text-dark me-3">PLANO PRO</div>
            <a href="#" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content -->
        <main class="col-12 px-md-4 py-4">
            
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">📊 Inteligência de Licitações</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-primary me-2">
                        <i class="bi bi-download"></i> Exportar CSV
                    </button>
                    <button type="button" class="btn btn-sm btn-primary">
                        <i class="bi bi-bell"></i> Meus Alertas
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-section shadow-sm">
                <form method="get" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label fw-600">Palavra-chave</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control" placeholder="Ex: Software, Construção, Limpeza..." value="<?= esc($filtros['q'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-600">Estado (UF)</label>
                        <select name="uf" class="form-select">
                            <option value="">Brasil (Todos)</option>
                            <?php 
                            $ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
                            foreach($ufs as $uf): ?>
                                <option value="<?= $uf ?>" <?= ($filtros['uf'] ?? '') == $uf ? 'selected' : '' ?>><?= $uf ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary w-100">Limpar</a>
                    </div>
                </form>
            </div>

            <!-- Charts Section -->
            <div class="row mb-4">
                <div class="col-md-7">
                    <div class="premium-card p-4">
                        <h5 class="fw-bold mb-4">Volume Financeiro por Mês (Estimado)</h5>
                        <canvas id="volumeChart" height="150"></canvas>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="premium-card p-4">
                        <h5 class="fw-bold mb-4">Licitações por Estado</h5>
                        <canvas id="statesChart" height="215"></canvas>
                    </div>
                </div>
            </div>

            <!-- Results -->
            <div class="row">
                <?php if(empty($licitacoes)): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5">
                            <i class="bi bi-search fs-1 mb-3 d-block"></i>
                            <h4>Nenhuma licitação encontrada</h4>
                            <p>Tente mudar seus filtros ou palavra-chave.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php foreach($licitacoes as $l): ?>
                    <div class="col-md-6 mb-4">
                        <div class="premium-card card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge <?= $l['status_badge']['class'] ?> score-badge">
                                        <?= $l['status_badge']['label'] ?>
                                    </span>
                                    <button class="btn btn-link p-0 text-muted"><i class="bi bi-star"></i></button>
                                </div>
                                <h5 class="card-title fw-bold mb-3"><?= esc($l['objetoCompra'] ?? 'Sem descrição') ?></h5>
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Órgao</small>
                                        <span class="fw-semibold"><?= esc($l['orgaoEntidade']['razaoSocial'] ?? '-') ?></span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="text-muted d-block">Local</small>
                                        <span class="fw-semibold"><i class="bi bi-geo-alt"></i> <?= esc($l['unidadeOrgao']['municipioNome'] ?? '-') ?> - <?= esc($l['unidadeOrgao']['ufSigla'] ?? '-') ?></span>
                                    </div>
                                </div>

                                <div class="p-3 bg-light rounded-3 mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-7">
                                            <small class="text-muted d-block">Valor Estimado</small>
                                            <span class="licitacao-valor">R$ <?= number_format($l['valorTotalEstimado'] ?? 0, 2, ',', '.') ?></span>
                                        </div>
                                        <div class="col-5 text-end">
                                            <small class="text-muted d-block">Publicação</small>
                                            <span class="fw-semibold"><?= date('d/m/Y', strtotime($l['dataPublicacaoPncp'])) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <a href="#" class="btn btn-outline-primary">Ver Detalhes Kompleto</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Volume Chart
    const ctxVolume = document.getElementById('volumeChart');
    new Chart(ctxVolume, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Volume (Miliões R$)',
                data: [12, 19, 3, 5, 2, 30],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // States Chart
    const ctxStates = document.getElementById('statesChart');
    new Chart(ctxStates, {
        type: 'bar',
        data: {
            labels: ['SP', 'RJ', 'MG', 'BA', 'PR'],
            datasets: [{
                label: 'Licitações',
                data: [150, 120, 100, 80, 70],
                backgroundColor: '#fbbf24'
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>
