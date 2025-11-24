<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Create extends Component
{
    public $codigo;
    public $nombre;
    public $descripcion;
    public $precio_compra = 0;
    public $precio_venta = 0;
    public $stock_actual = 0;
    public $stock_minimo = 0;
    public $unidad_medida = 'unidad';
    public $categoria;
    public $activo = true;

    protected $rules = [
        'codigo' => 'required|string|max:255|unique:productos,codigo',
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'precio_compra' => 'required|numeric|min:0',
        'precio_venta' => 'required|numeric|min:0',
        'stock_actual' => 'required|integer|min:0',
        'stock_minimo' => 'required|integer|min:0',
        'unidad_medida' => 'required|string|max:50',
        'categoria' => 'nullable|string|max:255',
        'activo' => 'boolean',
    ];

    public function save()
    {
        $this->validate();

        $producto = Producto::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio_compra' => $this->precio_compra,
            'precio_venta' => $this->precio_venta,
            'stock_actual' => $this->stock_actual,
            'stock_minimo' => $this->stock_minimo,
            'unidad_medida' => $this->unidad_medida,
            'categoria' => $this->categoria,
            'activo' => $this->activo,
        ]);

        session()->flash('message', 'Producto creado correctamente.');
        return redirect()->route('productos.index');
    }

    public function render()
    {
        return view('livewire.productos.create');
    }
}
