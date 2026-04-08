<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PlanFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $plano = session()->get('user_plano');

        // Exemplo: Bloquear Exportação para usuários Free
        if ($plano === 'free' && strpos($request->getUri()->getPath(), 'exportar') !== false) {
            return redirect()->to('/dashboard')->with('error', 'A exportação de dados está disponível apenas nos planos PRO e PREMIUM.');
        }

        // Exemplo: Limite de buscas (poderia ser checado no controller, mas aqui é preventivo)
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
