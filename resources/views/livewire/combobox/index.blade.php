<div 
    class="relative" 
    x-data="{ 
        open: @entangle('show'),
        outsideClickListener: function() {
            window.addEventListener('click', (e) => {
                if (!this.$el.contains(e.target)) {
                    @this.dispatch('click-outside-{{ $comboId }}');
                }
            });
        }
    }"
    x-init="outsideClickListener()"
>
    <div class="relative">
        <!-- Input visible cuando hay un elemento seleccionado -->
        @if($selected)
        <div class="form-input flex items-center justify-between cursor-pointer" wire:click="toggleCombobox">
            <span>{{ $selected->{$display} }}</span>
            <span class="ml-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </span>
        </div>
        @else
        <!-- Input visible cuando no hay selección -->
        <div class="form-input flex items-center justify-between cursor-pointer" wire:click="toggleCombobox">
            <span class="text-gray-400">{{ $placeholder ?: 'Seleccionar...' }}</span>
            <span class="ml-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </span>
        </div>
        @endif
    </div>

    <!-- Dropdown del combobox -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-100" 
        x-transition:enter-start="transform opacity-0 scale-95" 
        x-transition:enter-end="transform opacity-100 scale-100" 
        x-transition:leave="transition ease-in duration-75" 
        x-transition:leave-start="transform opacity-100 scale-100" 
        x-transition:leave-end="transform opacity-0 scale-95" 
        class="absolute mt-1 w-full z-50 bg-white shadow-lg rounded-md py-1 max-h-60 overflow-auto"
    >
        <!-- Campo de búsqueda -->
        <div class="px-3 py-2">
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('descripcion') @enderror"
                placeholder="Buscar..."
                @click.stop
            >
        </div>

        <!-- Lista de resultados -->
        <div>
            @if(count($results) == 0 && !$showInitialResults)
                <div class="px-3 py-2 text-sm text-gray-500">No se encontraron resultados</div>
            @else
                @foreach($results as $result)
                    <div 
                        wire:key="result-{{ $result->id }}" 
                        wire:click="select({{ $result->id }})" 
                        class="px-3 py-2 hover:bg-gray-100 cursor-pointer text-sm"
                    >
                        {{ $result->{$display} }}
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>