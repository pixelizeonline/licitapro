<?php

namespace App\Services;

class PncpService
{
    protected $baseUrl = "https://pncp.gov.br/api/consulta/v1";

    /**
     * Busca contratações recentes no PNCP
     * 
     * @param array $filtros
     * @return array
     */
    public function buscarContratacoes($filtros = [])
    {
        $params = array_merge([
            'pagina' => 1,
            'tamanhoPagina' => 10,
            'tipoConsulta' => 'publicacao',
            'data' => date('Ymd') // date() uses current server time
        ], $filtros);

        // Mapeamento de filtros para parâmetros da API PNCP
        $apiParams = [
            'pagina' => $params['pagina'],
            'tamanhoPagina' => $params['tamanhoPagina']
        ];

        if (!empty($params['q'])) {
            $apiParams['termoBusca'] = $params['q'];
        }

        if (!empty($params['uf'])) {
            $apiParams['uf'] = strtoupper($params['uf']);
        }

        if (!empty($params['dataInicial'])) {
            $apiParams['dataInicial'] = $params['dataInicial'];
        }

        $query = http_build_query($apiParams);
        $url = "{$this->baseUrl}/contratacoes/{$params['tipoConsulta']}?{$query}";

        return $this->request($url);
    }

    /**
     * Busca detalhes de uma contratação específica
     */
    public function buscarDetalhesContratacao($cnpj, $ano, $sequencial)
    {
        $url = "{$this->baseUrl}/orgaos/{$cnpj}/compras/{$ano}/{$sequencial}";
        return $this->request($url);
    }

    /**
     * Busca itens de uma contratação
     */
    public function buscarItens($cnpj, $ano, $sequencial)
    {
        $url = "{$this->baseUrl}/orgaos/{$cnpj}/compras/{$ano}/{$sequencial}/itens?pagina=1&tamanhoPagina=100";
        return $this->request($url);
    }

    /**
     * Realiza a requisição via cURL com suporte a timeout e retry
     */
    protected function request($url, $retries = 3)
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: LicitaPro-Intelligence/1.0'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error || $httpCode >= 400) {
            if ($retries > 0) {
                usleep(500000); // Wait 0.5s before retry
                return $this->request($url, $retries - 1);
            }

            log_message('error', "PNCP API Error: [{$httpCode}] {$error} - URL: {$url}");
            return [
                'erro' => true,
                'codigo' => $httpCode,
                'mensagem' => $error ?: "Erro na requisição ({$httpCode})"
            ];
        }

        return json_decode($response, true);
    }
}
