<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 text-white">
    <div class="container mx-auto py-6 px-4">
        <div class="flex flex-col md:flex-row items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Tablero de Tickets de Servicio</h1>
                <p class="text-muted-foreground text-gray-400">
                    Monitoreo en tiempo real de tickets generados y asignados a agentes
                </p>
            </div>
            <div class="flex items-center mt-4 md:mt-0">
                <span class="inline-flex items-center rounded-md border border-gray-600 px-2 py-1 text-xs font-medium text-gray-400 mr-2">
                    Actualizado: {{ now()->setTimezone('America/Mexico_City')->format('H:i:s') }}
                </span>
                <div class="ml-4">
                    <select wire:model="selectedAgent" class="bg-slate-800 border border-slate-700 text-white rounded-md px-3 py-2 w-full md:w-[180px]">
                        <option value="all">Todos los agentes</option>
                        @foreach($this->agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3">
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-4">
                <div class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-sm font-medium">Nuevos</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                </div>
                <div class="text-2xl font-bold">{{ $this->ticketStats['new'] }}</div>
            </div>
            
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-4">
                <div class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-sm font-medium">En Progreso</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-yellow-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <div class="text-2xl font-bold">{{ $this->ticketStats['in_progress'] }}</div>
            </div>

            <div class="bg-slate-800 border border-slate-700 rounded-lg p-4">
                <div class="flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-sm font-medium">Resueltos</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <div class="text-2xl font-bold">{{ $this->ticketStats['closed'] }}</div>
            </div>
        </div>

        <div class="bg-slate-800 border border-slate-700 rounded-lg mt-6">
            <div class="p-4 border-b border-slate-700">
                <h3 class="text-lg font-semibold">Tickets de Servicio</h3>
            </div>
            <div class="p-4">
                <div class="mb-4 border-b border-slate-700 overflow-x-auto">
                    <nav class="flex flex-wrap md:flex-nowrap space-x-2 md:space-x-4">
                        <button wire:click="filterByStatus('all')" class="px-2 py-2 text-xs md:text-sm font-medium {{ $activeTab === 'all' ? 'text-white border-b-2 border-blue-500' : 'text-gray-400 hover:text-white' }}">
                            Todos
                        </button>
                        <button wire:click="filterByStatus('3')" class="px-2 py-2 text-xs md:text-sm font-medium {{ $activeTab === 'new' ? 'text-white border-b-2 border-blue-500' : 'text-gray-400 hover:text-white' }}">
                            Nuevos
                        </button>
                        <button wire:click="filterByStatus('1')" class="px-2 py-2 text-xs md:text-sm font-medium {{ $activeTab === 'in_progress' ? 'text-white border-b-2 border-blue-500' : 'text-gray-400 hover:text-white' }}">
                            En Proceso
                        </button>
                        <button wire:click="filterByStatus('5')" class="px-2 py-2 text-xs md:text-sm font-medium {{ $activeTab === 'closed' ? 'text-white border-b-2 border-blue-500' : 'text-gray-400 hover:text-white' }}">
                            Cerrados
                        </button>
                    </nav>
                </div>

                <div class="overflow-x-auto rounded-md border border-slate-700">
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-800">
                            <tr>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider cursor-pointer" wire:click="sortBy('id')">
                                    ID 
                                    @if ($sortColumn === 'id')
                                        @if ($sortDirection === 'asc')
                                            ↑
                                        @else
                                            ↓
                                        @endif
                                    @endif
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider hidden sm:table-cell">
                                    Solicitante
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">
                                    Descripción
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider hidden md:table-cell">
                                    UR
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider hidden lg:table-cell">
                                    Cuartel
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">
                                    Estado
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider hidden md:table-cell">
                                    Agente
                                </th>
                                <th scope="col" class="px-3 md:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider cursor-pointer" wire:click="sortBy('created_at')">
                                    Fecha
                                    @if ($sortColumn === 'created_at')
                                        @if ($sortDirection === 'asc')
                                            ↑
                                        @else
                                            ↓
                                        @endif
                                    @endif
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            @forelse($this->tickets as $ticket)
                                <tr class="hover:bg-slate-700/50 transition-colors">
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm font-medium">
                                        #{{ $ticket->id }}
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm hidden sm:table-cell">
                                        {{ $ticket->nombre }} {{ $ticket->ap_paterno }} {{ $ticket->ap_materno }}
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 text-xs md:text-sm">
                                        {{ Str::limit($ticket->descripcion, 30) }}
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm hidden md:table-cell">
                                        {{ $ticket->ur->nombre ?? 'N/A' }}
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm hidden lg:table-cell">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($ticket->cuartel->id === 1) bg-blue-100 text-blue-800
                                            @elseif($ticket->cuartel->id === 2) bg-green-100 text-green-800
                                            @elseif($ticket->cuartel->id === 3) bg-blue-100 text-red-800
                                            @elseif($ticket->cuartel->id === 4) bg-purple-100 text-purple-800
                                            @elseif($ticket->cuartel->id === 5) bg-pink-100 text-pink-800
                                            @elseif($ticket->cuartel->id === 6) bg-indigo-100 text-indigo-800
                                            @elseif($ticket->cuartel->id === 7) bg-teal-100 text-teal-800
                                            @elseif($ticket->cuartel->id === 8) bg-amber-100 text-amber-800
                                            @elseif($ticket->cuartel->id === 9) bg-lime-100 text-lime-800
                                            @elseif($ticket->cuartel->id === 10) bg-rose-100 text-rose-800
                                            @elseif($ticket->cuartel->id === 11) bg-cyan-100 text-cyan-800
                                            @elseif($ticket->cuartel->id === 12) bg-emerald-100 text-emerald-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ $ticket->cuartel->nombre ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($ticket->estado->id === 1) bg-blue-100 text-blue-800
                                            @elseif($ticket->estado->id === 6) bg-red-100 text-red-800
                                            @elseif($ticket->estado->id === 3) bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ $ticket->estado->nombre }}
                                        </span>
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm hidden md:table-cell">
                                        {{ $ticket->user->name }}
                                    </td>
                                    <td class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">
                                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-xs md:text-sm text-gray-400">
                                        No hay tickets que coincidan con los filtros seleccionados
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>