<?php

namespace App\Livewire\Reportes;

use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Existencias extends Component
{
    use WithPagination;

    public $categoria = '';
    public $mostrarBajoStock = false;
    public $ordenarPor = 'nombre';
    public $direccion = 'asc';

    public function ordenar($campo)
    {
        if ($this->ordenarPor === $campo) {
            $this->direccion = $this->direccion === 'asc' ? 'desc' : 'asc';
        } else {
            $this->ordenarPor = $campo;
            $this->direccion = 'asc';
        }
    }

    public function render()
    {
        $query = Producto::where('activo', true);

        if ($this->categoria) {
            $query->where('categoria', $this->categoria);
        }

        if ($this->mostrarBajoStock) {
            $query->whereRaw('stock_actual <= stock_minimo');
        }

        $query->orderBy($this->ordenarPor, $this->direccion);

        $productos = $query->paginate(20);
        $categorias = Producto::whereNotNull('categoria')->distinct()->pluck('categoria');

        $totalProductos = Producto::where('activo', true)->count();
        $totalValor = Producto::where('activo', true)->sum(DB::raw('stock_actual * precio_compra'));
        $productosBajoStock = Producto::where('activo', true)->whereRaw('stock_actual <= stock_minimo')->count();

        return view('livewire.reportes.existencias', [
            'productos' => $productos,
            'categorias' => $categorias,
            'totalProductos' => $totalProductos,
            'totalValor' => $totalValor,
            'productosBajoStock' => $productosBajoStock,
        ]);
    }
}
