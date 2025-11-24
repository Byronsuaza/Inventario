<?php

namespace App\Livewire\Movimientos;

use App\Models\MovimientoStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $tipo = '';
    public $fechaDesde = '';
    public $fechaHasta = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'tipo' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = MovimientoStock::with(['producto', 'user']);

        if ($this->search) {
            $query->whereHas('producto', function ($q) {
                $q->where('codigo', 'like', '%' . $this->search . '%')
                  ->orWhere('nombre', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->tipo) {
            $query->where('tipo', $this->tipo);
        }

        if ($this->fechaDesde) {
            $query->whereDate('created_at', '>=', $this->fechaDesde);
        }

        if ($this->fechaHasta) {
            $query->whereDate('created_at', '<=', $this->fechaHasta);
        }

        $movimientos = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('livewire.movimientos.index', [
            'movimientos' => $movimientos,
        ]);
    }
}
