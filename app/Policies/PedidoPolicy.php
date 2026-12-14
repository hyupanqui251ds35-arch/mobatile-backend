<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PedidoPolicy
{
    public function view(User $user, Pedido $pedido): Response
    {
        return $this->permitirSiEsSuyo($user, $pedido);
    }

    public function cambiarEstado(User $user, Pedido $pedido): Response
    {
        return $this->permitirSiEsSuyo($user, $pedido);
    }

    private function permitirSiEsSuyo(User $user, Pedido $pedido): Response
    {
        if ($user->tieneRol('administrador', 'ventas')) {
            return Response::allow();
        }

        $esSuyo = $user->tieneRol('repartidor')
            && (int) $pedido->despacho?->repartidor_id === (int) $user->id;

        return $esSuyo
            ? Response::allow()
            : Response::deny('Este pedido no está asignado a tu ruta de reparto.');
    }
}