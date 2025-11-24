<?php

namespace App\Livewire\Reportes;

use App\Models\MovimientoStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Movimientos extends Component
{
    use WithPagination;

    public $fechaDesde;
    public $fechaHasta;
    public $tipo = '';
    public $producto_id = '';

    public function mount()
    {
        $this->fechaDesde = now()->startOfMonth()->format('Y-m-d');
        $this->fechaHasta = now()->format('Y-m-d');
    }

    public function render()
    {
        $query = MovimientoStock::with(['producto', 'user']);

        if ($this->fechaDesde) {
            $query->whereDate('created_at', '>=', $this->fechaDesde);
        }

        if ($this->fechaHasta) {
            $query->whereDate('created_at', '<=', $this->fechaHasta);
        }

        if ($this->tipo) {
            $query->where('tipo', $this->tipo);
        }

        if ($this->producto_id) {
            $query->where('producto_id', $this->producto_id);
        }

        $movimientos = $query->orderBy('created_at', 'desc')->paginate(20);

        $totalEntradas = MovimientoStock::where('tipo', 'entrada')
            ->when($this->fechaDesde, fn($q) => $q->whereDate('created_at', '>=', $this->fechaDesde))
            ->when($this->fechaHasta, fn($q) => $q->whereDate('created_at', '<=', $this->fechaHasta))
            ->sum('cantidad');

        $totalSalidas = MovimientoStock::where('tipo', 'salida')
            ->when($this->fechaDesde, fn($q) => $q->whereDate('created_at', '>=', $this->fechaDesde))
            ->when($this->fechaHasta, fn($q) => $q->whereDate('created_at', '<=', $this->fechaHasta))
            ->sum('cantidad');

        return view('livewire.reportes.movimientos', [
            'movimientos' => $movimientos,
            'totalEntradas' => $totalEntradas,
            'totalSalidas' => $totalSalidas,
            'productos' => \App\Models\Producto::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }
}
