<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Despacho extends Model
{
    use HasFactory;

    protected $fillable = [
        'pedido_id',
        'repartidor_id',
        'modalidad',
        'punto_encuentro',
        'fecha_hora_entrega',
        'agencia',
        'destino',
        'codigo_seguimiento',
        'estado_envio',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora_entrega' => 'datetime',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function repartidor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repartidor_id');
    }
}
