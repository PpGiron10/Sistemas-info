<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoDetalle extends Model
{
    protected $fillable = ['pedido_id','producto_id','nombre','cantidad','subtotal'];

        //un pedidoDetalle pertenece a un pedido
        public function pedido()
        {
            return $this->belongsTo(Pedido::class);
        }
        //un Producto pertenece a un pedidoDetalle
        public function producto()
        {
            return $this->HasMany(Productos1::class);
        }

}
