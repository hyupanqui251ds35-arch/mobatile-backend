<?php

namespace App\Http\Controllers;

use App\Models\Despacho;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DespachoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'      => ['nullable', 'date_format:Y-m-d'],
            'repartidor' => ['nullable', 'integer'],
        ]);

        $usuario      = $request->user();
        $esRepartidor = $usuario->tieneRol('repartidor');
        $dia          = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))
            : today();

        $repartidores = User::where('rol', 'repartidor')->orderBy('name')->get();
        $repartidorId = $esRepartidor
            ? $usuario->id
            : $request->input('repartidor');

        $despachos = Despacho::query()
            ->with(['pedido.cliente', 'pedido.detalles.producto', 'repartidor'])
            ->whereHas('pedido', fn ($q) => $q->where('estado', '!=', 'cancelado'))
            ->where(function ($q) use ($dia) {
                $q->whereDate('fecha_hora_entrega', $dia->toDateString())
                  ->orWhere(function ($q2) use ($dia) {
                      $q2->whereNull('fecha_hora_entrega')
                         ->whereDate('created_at', $dia->toDateString());
                  });
            })
            ->when($repartidorId, fn ($q) => $q->where('repartidor_id', $repartidorId))
            ->orderBy('fecha_hora_entrega')
            ->get();

        return view('despachos.index', [
            'dia'          => $dia,
            'anterior'     => $dia->copy()->subDay(),
            'siguiente'    => $dia->copy()->addDay(),
            'repartidores' => $repartidores,
            'repartidorId' => $repartidorId,
            'esRepartidor' => $esRepartidor,
            'despachos'    => $despachos,
        ]);
    }
}