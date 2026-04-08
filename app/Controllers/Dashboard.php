<?php

namespace App\Controllers;

use App\Services\PncpService;
use App\Models\LicitacaoModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $service = new PncpService();
        $model = new LicitacaoModel();

        // Filtros da requisição
        $filtros = [
            'q' => $this->request->getGet('q'),
            'uf' => $this->request->getGet('uf'),
            'pagina' => $this->request->getGet('pagina') ?: 1
        ];

        // Busca na API
        $dados = $service->buscarContratacoes($filtros);

        // Se houver erro na API, podemos tentar buscar do banco (cache local)
        if (isset($dados['erro'])) {
            session()->setFlashdata('error', 'Falha ao conectar com o PNCP. Exibindo dados locais.');
            $licitacoes = $model->orderBy('data_publicacao', 'DESC')->limit(10)->find();
        } else {
            $licitacoes = $dados['data'] ?? [];
        }

        // Processamento adicional (Score)
        foreach ($licitacoes as &$l) {
            $l['score'] = $this->calcularScoreOportunidade($l);
            $l['status_badge'] = $this->getScoreBadge($l['score']);
        }

        return view('dashboard/index', [
            'licitacoes' => $licitacoes,
            'filtros' => $filtros,
            'totalPaginas' => $dados['totalPaginas'] ?? 1
        ]);
    }

    private function calcularScoreOportunidade($licitacao)
    {
        $score = 50; // Base

        // Valor alto = +score
        $valor = $licitacao['valorTotalEstimado'] ?? 0;
        if ($valor > 1000000) $score += 30;
        elseif ($valor > 100000) $score += 15;

        // Palavras estratégicas
        $objeto = mb_strtolower($licitacao['objetoCompra'] ?? '');
        $estrategeticas = ['software', 'ti', 'consultoria', 'tecnologia', 'inteligência'];
        foreach ($estrategeticas as $p) {
            if (strpos($objeto, $p) !== false) {
                $score += 10;
            }
        }

        return min($score, 100);
    }

    private function getScoreBadge($score)
    {
        if ($score >= 80) return ['label' => '🔥 Alta Oportunidade', 'class' => 'bg-danger'];
        if ($score >= 60) return ['label' => '⚡ Média', 'class' => 'bg-warning text-dark'];
        return ['label' => '❄️ Baixa', 'class' => 'bg-secondary'];
    }
}
