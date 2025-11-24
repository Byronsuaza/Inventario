<?php

namespace App\Livewire\Alertas;

use App\Models\Producto;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class BajoStock extends Component
{
    use WithPagination;

    public function enviarAlertas($productoId)
    {
        $producto = Producto::findOrFail($productoId);
        
        if ($producto->tieneBajoStock()) {
            $administradores = \App\Models\User::where('role', 'administrador')->get();
            foreach ($administradores as $admin) {
                $admin->notify(new \App\Notifications\BajoStockNotification($producto));
            }
            
            session()->flash('message', 'Alertas enviadas correctamente.');
        }
    }

    public function render()
    {
        $productos = Producto::where('activo', true)
            ->whereRaw('stock_actual <= stock_minimo')
            ->orderBy('stock_actual', 'asc')
            ->paginate(15);

        return view('livewire.alertas.bajo-stock', [
            'productos' => $productos,
        ]);
    }
}
