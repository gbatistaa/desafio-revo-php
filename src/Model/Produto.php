<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model as Eloquent;

class Produto extends Eloquent
{
    protected $fillable = [
        'nome',
        'descricao',
        'preco'
    ];

    public function estoque()
    {
        return $this->hasMany(Estoque::class, 'produto_id', 'id');
    }

    public function getEstoqueAtualAttribute()
    {
        return $this->estoque->sum('quantidade');
    }

    public function getLinkEditarEstoqueAttribute()
    {
        return "/editar_estoque.php?id=$this->id";
    }
}
