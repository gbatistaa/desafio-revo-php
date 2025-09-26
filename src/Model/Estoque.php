<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model as Eloquent;

class Estoque extends Eloquent
{
    protected $fillable = [
        'produto_id',
        'quantidade',
        'observacao'
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'id', 'produto_id');
    }
}
