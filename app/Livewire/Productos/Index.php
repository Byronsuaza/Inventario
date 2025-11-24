<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $categoria = '';
    public $showInactive = false;
    public $showLowStock = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'categoria' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoria()
    {
        $this->resetPage();
    }

    public function toggleStatus($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->activo = !$producto->activo;
        $producto->save();

        session()->flash('message', 'Estado del producto actualizado correctamente.');
    }

    public function delete($id)
    {
        $producto = Producto::findOrFail($id);
        
        if ($producto->movimientos()->count() > 0) {
            session()->flash('error', 'No se puede eliminar el producto porque tiene movimientos de stock asociados.');
            return;
        }

        $producto->delete();
        session()->flash('message', 'Producto eliminado correctamente.');
    }

    public function render()
    {
        $query = Producto::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('codigo', 'like', '%' . $this->search . '%')
                  ->orWhere('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoria) {
            $query->where('categoria', $this->categoria);
        }

        if ($this->showLowStock) {
            $query->whereRaw('stock_actual <= stock_minimo');
        }

        if (!$this->showInactive) {
            $query->where('activo', true);
        }

        $productos = $query->orderBy('nombre')->paginate(10);
        $categorias = Producto::whereNotNull('categoria')->distinct()->pluck('categoria');

        return view('livewire.productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
        ]);
    }
}
