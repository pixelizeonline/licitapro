<?php

namespace App\Models;

use CodeIgniter\Model;

class LicitacaoModel extends Model
{
    protected $table            = 'licitacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'numero_controle', 'orgao', 'objeto', 'valor_estimado', 
        'data_publicacao', 'uf', 'municipio', 'raw_json', 'created_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // No updated_at for this table
}
