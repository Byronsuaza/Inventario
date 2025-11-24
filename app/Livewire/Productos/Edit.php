<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Edit extends Component
{
    public Producto $producto;
    public $codigo;
    public $nombre;
    public $descripcion;
    public $precio_compra;
    public $precio_venta;
    public $stock_actual;
    public $stock_minimo;
    public $unidad_medida;
    public $categoria;
    public $activo;

    public function mount($id)
    {
        $this->producto = Producto::findOrFail($id);
        $this->codigo = $this->producto->codigo;
        $this->nombre = $this->producto->nombre;
        $this->descripcion = $this->producto->descripcion;
        $this->precio_compra = $this->producto->precio_compra;
        $this->precio_venta = $this->producto->precio_venta;
        $this->stock_actual = $this->producto->stock_actual;
        $this->stock_minimo = $this->producto->stock_minimo;
        $this->unidad_medida = $this->producto->unidad_medida;
        $this->categoria = $this->producto->categoria;
        $this->activo = $this->producto->activo;
    }

    protected function rules()
    {
        return [
            'codigo' => 'required|string|max:255|unique:productos,codigo,' . $this->producto->id,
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
    }

    public function update()
    {
        $this->validate();

        $this->producto->update([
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

        session()->flash('message', 'Producto actualizado correctamente.');
        return redirect()->route('productos.index');
    }

    public function render()
    {
        return view('livewire.productos.edit');
    }
}
