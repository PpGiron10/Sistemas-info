<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productos1 extends Model
{
    protected $fillable =['nombre','precio','foto','estatus'];

    //un producto aparece en muchos pedidoDetalle
    public function pedidodetalle()
    {
        return $this->hasMany(PedidoDetalle::class);
    }
}
