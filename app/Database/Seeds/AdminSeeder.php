<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UsuarioModel;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $model = new UsuarioModel();

        $data = [
            'nome'   => 'Root Admin',
            'email'  => 'root@licitapro.com.br',
            'senha'  => 'root123', // Será hasheada automaticamente pelo beforeInsert do Model
            'plano'  => 'premium',
            'limite_consultas' => 999999,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Verifica se já existe
        if (!$model->where('email', $data['email'])->first()) {
            $model->insert($data);
        }
    }
}
