<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\PncpService;
use App\Models\LicitacaoModel;

class SyncPncp extends BaseCommand
{
    protected $group       = 'LicitaPro';
    protected $name        = 'pncp:sync';
    protected $description = 'Sincroniza novas licitações do PNCP para o banco de dados local.';

    public function run(array $params)
    {
        CLI::write('Iniciando sincronização com PNCP...', 'yellow');

        $service = new PncpService();
        $model = new LicitacaoModel();

        // Busca licitações publicadas hoje (ou nas últimas 24h)
        $dados = $service->buscarContratacoes([
            'tamanhoPagina' => 50,
            'pagina' => 1
        ]);

        if (isset($dados['erro'])) {
            CLI::error("Erro na API: " . $dados['mensagem']);
            return;
        }

        $items = $dados['data'] ?? [];
        $count = 0;
        $duplicates = 0;

        foreach ($items as $item) {
            $numeroControle = $item['numeroControlePNCP'] ?? null;

            if (!$numeroControle) continue;

            // Evitar duplicidade
            $exists = $model->where('numero_controle', $numeroControle)->first();
            
            if ($exists) {
                $duplicates++;
                continue;
            }

            try {
                $model->insert([
                    'numero_controle' => $numeroControle,
                    'orgao' => $item['orgaoEntidade']['razaoSocial'] ?? 'N/A',
                    'objeto' => $item['objetoCompra'] ?? '',
                    'valor_estimado' => $item['valorTotalEstimado'] ?? 0,
                    'data_publicacao' => $item['dataPublicacaoPncp'],
                    'uf' => $item['unidadeOrgao']['ufSigla'] ?? null,
                    'municipio' => $item['unidadeOrgao']['municipioNome'] ?? null,
                    'raw_json' => json_encode($item)
                ]);
                $count++;
            } catch (\Exception $e) {
                CLI::error("Erro ao salvar {$numeroControle}: " . $e->getMessage());
            }
        }

        CLI::write("Sincronização concluída!", 'green');
        CLI::write("Salvos: {$count}", 'blue');
        CLI::write("Ignorados (duplicados): {$duplicates}", 'yellow');
    }
}
