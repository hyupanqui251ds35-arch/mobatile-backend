<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'fecha'  => ['nullable', 'date_format:Y-m-d'],
            'estado' => ['nullable', Rule::in(Pedido::ESTADOS)],
            'canal'  => ['nullable', Rule::in(Pedido::CANALES)],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in'         => 'El estado del filtro no es válido.',
            'canal.in'          => 'El canal de venta no es válido.',
        ]);

        $pedidos = Pedido::query()
            ->visiblesPara($request->user())
            ->with(['cliente', 'despacho.repartidor'])
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('canal'),
                fn ($q) => $q->where('canal_venta', $request->input('canal')))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('cliente', function ($c) use ($buscar) {
                    $c->where(function ($c) use ($buscar) {
                        $c->where('nombres', 'ilike', "%$buscar%")
                        ->orWhere('dni', 'like', "$buscar%");
                    });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $pedido = new Pedido([
            'cliente_id'  => $request->query('cliente'),
            'canal_venta' => 'whatsapp',
            'descuento'   => 0,
        ]);

        return view('pedidos.create', $this->datosFormulario($pedido));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePedidoRequest $request)
    {
        $pedido = DB::transaction(function () use ($request) {
            $datos     = $request->validated();
            $producto  = Producto::lockForUpdate()->findOrFail($datos['producto_id']);
            $cantidad  = (int) $datos['cantidad'];
            $subtotal  = $producto->precio * $cantidad;
            $descuento = (float) ($datos['descuento'] ?? 0);
            $total     = $subtotal - $descuento;

            $pedido = Pedido::create([
                'cliente_id'  => $datos['cliente_id'],
                'user_id'     => $request->user()->id,
                'canal_venta' => $datos['canal_venta'],
                'descuento'   => $descuento,
                'total'       => $total,
                'estado'      => 'pendiente',
            ]);

            $pedido->detalles()->create([
                'producto_id'     => $producto->id,
                'cantidad'        => $cantidad,
                'precio_unitario' => $producto->precio,
                'subtotal'        => $subtotal,
            ]);

            $pedido->despacho()->create([
                'repartidor_id'      => $datos['repartidor_id'] ?? null,
                'modalidad'          => $datos['modalidad'],
                'punto_encuentro'    => $datos['modalidad'] === 'cusco_local' ? $datos['punto_encuentro'] : null,
                'fecha_hora_entrega' => $datos['modalidad'] === 'cusco_local' ? $datos['fecha_hora_entrega'] : null,
                'agencia'            => $datos['modalidad'] === 'encomienda_nacional' ? $datos['agencia'] : null,
                'destino'            => $datos['modalidad'] === 'encomienda_nacional' ? $datos['destino'] : null,
                'estado_envio'       => 'por_despachar',
            ]);

            // Descuenta stock automáticamente
            $producto->decrement('stock', $cantidad);

            return $pedido;
        });

        return redirect()->route('pedidos.show', $pedido)
            ->with('ok', "Pedido #{$pedido->id} registrado correctamente. Stock actualizado.");
    }

    private function datosFormulario(Pedido $pedido): array
    {
        return [
            'pedido'       => $pedido,
            'clientes'     => Cliente::orderBy('nombres')->get(),
            'productos'    => Producto::activos()->orderBy('nombre')->get(),
            'repartidores' => User::where('rol', 'repartidor')->orderBy('name')->get(),
            'canales'      => Pedido::CANALES,
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        Gate::authorize('view', $pedido);

        $pedido->load(['cliente', 'vendedor', 'detalles.producto', 'despacho.repartidor']);

        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        if (! $pedido->esEditable()) {
            return $this->rechazarEdicion($pedido);
        }

        $pedido->load(['detalles', 'despacho']);

        return view('pedidos.edit', $this->datosFormulario($pedido));
    }

    public function update(UpdatePedidoRequest $request, Pedido $pedido)
    {
        if (! $pedido->esEditable()) {
            return $this->rechazarEdicion($pedido);
        }

        DB::transaction(function () use ($request, $pedido) {
            $datos         = $request->validated();
            $detalleActual = $pedido->detalles()->first();

            // 1. Devolver stock del producto anterior antes de aplicar el nuevo
            if ($detalleActual) {
                Producto::whereKey($detalleActual->producto_id)
                    ->increment('stock', $detalleActual->cantidad);
            }

            // 2. Bloquear y descontar el nuevo producto/cantidad
            $producto  = Producto::lockForUpdate()->findOrFail($datos['producto_id']);
            $cantidad  = (int) $datos['cantidad'];
            $subtotal  = $producto->precio * $cantidad;
            $descuento = (float) ($datos['descuento'] ?? 0);
            $total     = $subtotal - $descuento;

            $pedido->update([
                'cliente_id'  => $datos['cliente_id'],
                'canal_venta' => $datos['canal_venta'],
                'descuento'   => $descuento,
                'total'       => $total,
            ]);

            $pedido->detalles()->delete();
            $pedido->detalles()->create([
                'producto_id'     => $producto->id,
                'cantidad'        => $cantidad,
                'precio_unitario' => $producto->precio,
                'subtotal'        => $subtotal,
            ]);

            $pedido->despacho()->updateOrCreate(
                ['pedido_id' => $pedido->id],
                [
                    'repartidor_id'      => $datos['repartidor_id'] ?? null,
                    'modalidad'          => $datos['modalidad'],
                    'punto_encuentro'    => $datos['modalidad'] === 'cusco_local' ? $datos['punto_encuentro'] : null,
                    'fecha_hora_entrega' => $datos['modalidad'] === 'cusco_local' ? $datos['fecha_hora_entrega'] : null,
                    'agencia'            => $datos['modalidad'] === 'encomienda_nacional' ? $datos['agencia'] : null,
                    'destino'            => $datos['modalidad'] === 'encomienda_nacional' ? $datos['destino'] : null,
                ]
            );

            $producto->decrement('stock', $cantidad);
        });

        return redirect()->route('pedidos.show', $pedido)
            ->with('ok', 'Pedido actualizado correctamente.');
    }

    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        Gate::authorize('cambiarEstado', $pedido);

        $nuevo = $request->validate([
            'estado' => ['required', Rule::in(Pedido::ESTADOS)],
        ], [
            'estado.required' => 'Indica el nuevo estado.',
            'estado.in'       => 'El estado indicado no es válido.',
        ])['estado'];

        if (! in_array($nuevo, $pedido->transicionesPermitidas(), true)) {
            return back()->with('error',
                "No se puede pasar de «{$pedido->estado}» a «{$nuevo}».");
        }

        DB::transaction(function () use ($pedido, $nuevo) {
            // Si se cancela, devolvemos automáticamente el stock al inventario
            if ($nuevo === 'cancelado') {
                foreach ($pedido->detalles as $detalle) {
                    Producto::whereKey($detalle->producto_id)
                        ->increment('stock', $detalle->cantidad);
                }
                $pedido->despacho()?->update(['estado_envio' => 'cancelado']);
            } elseif ($nuevo === 'enviado') {
                $pedido->despacho()?->update(['estado_envio' => 'en_ruta']);
            } elseif ($nuevo === 'entregado') {
                $pedido->despacho()?->update(['estado_envio' => 'entregado']);
            }

            $pedido->update(['estado' => $nuevo]);
        });

        return back()->with('ok', "El pedido #{$pedido->id} ahora está en estado: {$nuevo}.");
    }

    private function rechazarEdicion(Pedido $pedido)
    {
        return redirect()->route('pedidos.show', $pedido)
            ->with('error', 'Un pedido en preparación, enviado, entregado o cancelado ya no se puede editar.');
    }
   
}
