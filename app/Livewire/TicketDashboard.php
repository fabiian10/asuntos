<?php

namespace App\Livewire;

use App\Models\Ticket;
use App\Models\User;
use Livewire\Component;

class TicketDashboard extends Component
{
    public $selectedAgent = 'all';
    public $activeTab = 'all';
    public $sortColumn = 'updated_at';
    public $sortDirection = 'desc';

    protected $listeners = [
        'refreshTickets' => '$refresh',
        'filterByAgent',
        'filterByStatus'
    ];

    public function getListeners()
    {
        return [
            "echo:ticket-asignado,TicketAsignado" => 'refreshComponent'
        ];
    }

    public function mount()
    {
        // Inicialización del componente
    }

    public function filterByAgent($agentId)
    {
        $this->selectedAgent = $agentId;
    }

    public function filterByStatus($status)
    {
        $this->activeTab = $status;
    }

    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function getTicketsProperty()
    {
        $query = Ticket::query();

        // Excluir tickets cerrados
        $query->where('estado_actual', '!=', 5);

        // Filtrar por agente
        if ($this->selectedAgent !== 'all') {
            $query->where('user_id', $this->selectedAgent);
        }

        // Filtrar por estado
        if ($this->activeTab !== 'all') {
            $query->where('estado_actual', $this->activeTab);
        }

        // Ordenar
        $query->orderBy($this->sortColumn, $this->sortDirection);

        return $query->with(['user', 'ur', 'cuartel', 'estado', 'modulo'])->get();
    }

    public function getAgentsProperty()
    {
        return User::role('agente')->orderBy('name')->get();
    }

    public function getTicketStatsProperty()
    {
        return [
            'new' => Ticket::where('estado_actual', 3)->count(),
            'in_progress' => Ticket::where('estado_actual', 1)->count() + Ticket::where('estado_actual', 4)->count(),
            'closed' => Ticket::where('estado_actual', 5)->count(),
        ];
    }

    public function render()
    {
        return view('livewire.ticket-dashboard');
    }
}
