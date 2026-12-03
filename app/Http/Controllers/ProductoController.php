<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $buscar    = trim($request->input('buscar', ''));
        $categoria = $request->input('categoria');
        $estado    = $request->input('estado', 'activos');

        $productos = Producto::query()
            ->deCategoria($categoria)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'ilike', "%$buscar%")
                        ->orWhere('codigo', 'ilike', "%$buscar%")
                        ->orWhere('presentacion', 'ilike', "%$buscar%");
                });
            })
            ->withCount('detallePedidos')
            ->orderBy('codigo')
            ->paginate(10)
            ->withQueryString();

        return view('productos.index', compact('productos', 'buscar', 'categoria', 'estado'));
    }

    public function create()
    {
        return view('productos.create', ['producto' => new Producto()]);
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return redirect()->route('productos.show', $producto)
            ->with('ok', 'Producto registrado correctamente en el catálogo.');
    }

    public function show(Producto $producto)
    {
        $ventasRecientes = $producto->detallePedidos()
            ->with('pedido.cliente')
            ->latest()
            ->take(5)
            ->get();

        return view('productos.show', compact('producto', 'ventasRecientes'));
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return redirect()->route('productos.show', $producto)
            ->with('ok', 'Datos del producto actualizados.');
    }

    public function cambiarEstado(Producto $producto)
    {
        $producto->update(['activo' => ! $producto->activo]);

        if ($producto->activo) {
            return back()->with('ok', 'Producto activado y disponible para ventas.');
        }

        $pedidosPendientes = $producto->pedidos()
            ->whereIn('estado', ['pendiente', 'preparado'])
            ->count();

        $aviso = 'Producto desactivado: ya no estará disponible para nuevos pedidos (RN04).';
        if ($pedidosPendientes > 0) {
            $aviso .= " Tiene $pedidosPendientes pedido(s) en curso.";
        }

        return back()->with('ok', $aviso);
    }
}