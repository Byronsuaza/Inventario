<?php

namespace App\Livewire\Movimientos;

use App\Models\MovimientoStock;
use App\Models\Producto;
use App\Notifications\BajoStockNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Create extends Component
{
    public $producto_id;
    public $tipo = 'entrada';
    public $cantidad;
    public $motivo;
    public $observaciones;
    public $productoSeleccionado;

    protected $rules = [
        'producto_id' => 'required|exists:productos,id',
        'tipo' => 'required|in:entrada,salida,ajuste',
        'cantidad' => 'required|integer|min:1',
        'motivo' => 'nullable|string|max:500',
        'observaciones' => 'nullable|string',
    ];

    public function updatedProductoId($value)
    {
        if ($value) {
            $this->productoSeleccionado = Producto::find($value);
        } else {
            $this->productoSeleccionado = null;
        }
    }

    public function save()
    {
        $this->validate();

        $producto = Producto::findOrFail($this->producto_id);
        $stockAnterior = $producto->stock_actual;

        if ($this->tipo === 'salida' && $stockAnterior < $this->cantidad) {
            $this->addError('cantidad', 'No hay suficiente stock disponible. Stock actual: ' . $stockAnterior);
            return;
        }

        $stockNuevo = match($this->tipo) {
            'entrada' => $stockAnterior + $this->cantidad,
            'salida' => $stockAnterior - $this->cantidad,
            'ajuste' => $this->cantidad, // En ajuste, la cantidad es el nuevo stock
            default => $stockAnterior,
        };

        // Actualizar stock del producto
        $producto->stock_actual = $stockNuevo;
        $producto->save();

        // Crear movimiento
        $movimiento = MovimientoStock::create([
            'producto_id' => $this->producto_id,
            'user_id' => auth()->id(),
            'tipo' => $this->tipo,
            'cantidad' => $this->cantidad,
            'motivo' => $this->motivo,
            'observaciones' => $this->observaciones,
            'stock_anterior' => $stockAnterior,
            'stock_nuevo' => $stockNuevo,
        ]);

        // Verificar si hay bajo stock y enviar alerta
        $producto->refresh();
        if ($producto->tieneBajoStock()) {
            // Enviar notificación a administradores
            $administradores = \App\Models\User::where('role', 'administrador')->get();
            foreach ($administradores as $admin) {
                Notification::send($admin, new BajoStockNotification($producto));
            }
        }

        session()->flash('message', 'Movimiento de stock registrado correctamente.');
        
        // Resetear formulario
        $this->reset(['producto_id', 'cantidad', 'motivo', 'observaciones', 'productoSeleccionado']);
        $this->tipo = 'entrada';
    }

    public function render()
    {
        return view('livewire.movimientos.create', [
            'productos' => Producto::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }
}
