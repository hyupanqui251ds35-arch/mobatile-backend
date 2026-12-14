<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'user_id',
        'canal_venta',
        'descuento',
        'total',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'descuento' => 'decimal:2',
            'total'     => 'decimal:2',
        ];
    }

    // Valores exactos según las restricciones CHECK de PostgreSQL
    public const CANALES = ['whatsapp', 'tiktok', 'web', 'feria'];

    public const ESTADOS = ['pendiente', 'confirmado', 'en_preparacion', 'enviado', 'entregado', 'cancelado'];
    public const ACTIVOS = ['pendiente', 'confirmado', 'en_preparacion', 'enviado'];

    // Máquina de transiciones (RF12 / RN06): entregado y cancelado quedan bloqueados
    public const TRANSICIONES = [
        'pendiente'      => ['confirmado', 'cancelado'],
        'confirmado'     => ['en_preparacion', 'cancelado'],
        'en_preparacion' => ['enviado', 'cancelado'],
        'enviado'        => ['entregado', 'cancelado'],
        'entregado'      => [],
        'cancelado'      => [],
    ];

    public const ACCIONES = [
        'confirmado'     => 'Confirmar pedido',
        'en_preparacion' => 'Pasar a preparación',
        'enviado'        => 'Marcar como enviado',
        'entregado'      => 'Confirmar entrega',
        'cancelado'      => 'Cancelar pedido',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    public function despacho(): HasOne
    {
        return $this->hasOne(Despacho::class, 'pedido_id');
    }

    public function esEditable(): bool
    {
        return in_array($this->estado, ['pendiente', 'confirmado'], true);
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->whereIn('estado', self::ACTIVOS);
    }

    public function scopeDelDia(Builder $consulta, CarbonInterface $dia): void
    {
        $consulta->whereBetween('created_at', [
            $dia->copy()->startOfDay(),
            $dia->copy()->endOfDay(),
        ]);
    }

    // Autorización a nivel de consulta: el repartidor solo ve sus pedidos asignados
    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if ($usuario->tieneRol('repartidor')) {
            $consulta->whereHas('despacho', function (Builder $q) use ($usuario) {
                $q->where('repartidor_id', $usuario->id);
            });
        }
    }
}
