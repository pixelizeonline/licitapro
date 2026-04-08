<?php

namespace App\Services;

use App\Models\AlertaModel;
use App\Models\LicitacaoModel;

class AlertaService
{
    /**
     * Verifica se novas licitações coincidem com os alertas cadastrados pelos usuários
     */
    public function processarAlertas()
    {
        $alertaModel = new AlertaModel();
        $licitacaoModel = new LicitacaoModel();

        // Pega todos os alertas ativos
        $alertas = $alertaModel->findAll();

        foreach ($alertas as $alerta) {
            // Busca licitações recentes que batem com os critérios
            $matches = $licitacaoModel->where('uf', $alerta['uf'])
                                      ->like('objeto', $alerta['palavra_chave'])
                                      ->where('valor_estimado >=', $alerta['valor_min'])
                                      ->limit(5)
                                      ->find();

            if (!empty($matches)) {
                $this->enviarAlertaSimulado($alerta['usuario_id'], $matches);
            }
        }
    }

    protected function enviarAlertaSimulado($usuarioId, $licitacoes)
    {
        // Simulação de envio (Escrita em log)
        $count = count($licitacoes);
        log_message('info', "ALERTA: Usuário #{$usuarioId} tem {$count} novas licitações para monitorar.");
        
        foreach ($licitacoes as $l) {
            log_message('debug', "- Match: {$l['numero_controle']} | {$l['objeto']}");
        }
    }
}
