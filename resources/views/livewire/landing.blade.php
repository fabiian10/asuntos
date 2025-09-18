<div>
    <header class="bg-white/95 shadow-md fixed top-0 left-0 w-full z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo200.svg') }}" alt="Logo" class="h-10 mr-3">
                    <span class="text-xl font-bold text-gray-800">Subdirección de Soporte Técnico e Informática</span>
                </div>
                <a href="{{ url('admin') }}" class="bg-[#131212] hover:bg-[#500333] text-white font-bold py-2 px-6 rounded-lg focus:outline-none focus:shadow-outline">
                    Iniciar Sesión
                </a>
            </div>
        </div>
    </header>

    <div class="min-h-screen pt-16" style="background-color: #262F5A;">
        <div class="container mx-auto px-4 py-12">
            <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-xl p-8">
                <div class="flex items-center space-x-3 mb-6 justify-center">
                <svg height="24" width="54" xmlns="http://www.w3.org/2000/svg">
                    <image height="24" width="44" href="/images/ticket.svg" />
                </svg>
                    <h2 class="text-2xl font-bold text-gray-800">Solicitud de Servicio Técnico</h2>
                </div>

                <form wire:submit.prevent="solicitud">
                    @if (session()->has('message'))
                        <div x-data="{ show: true }" 
                            x-init="setTimeout(() => show = false, 10000)" 
                            x-show="show"
                            class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                            {{ session('message') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nombre
                            </label>
                            <input
                                type="text"
                                wire:model="nombre"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nombre_solicitante') @enderror"
                            />
                            @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Apellido Paterno
                            </label>
                            <input
                                type="text"
                                wire:model="ap_paterno"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('appaterno') @enderror"
                            />
                            @error('ap_paterno') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Apellido Materno
                            </label>
                            <input
                                type="text"
                                wire:model="ap_materno"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('apmaterno') @enderror"
                            />
                            @error('ap_materno') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Cuartel
                            </label>
                            <select
                                wire:model="cuartel_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('cuartel') @enderror"
                            >
                                <option value="">Seleccione un cuartel</option>
                                @foreach($cuarteles as $cuartel)
                                    <option value="{{ $cuartel->id }}">{{ $cuartel->nombre }}</option>
                                @endforeach
                            </select>
                            @error('cuartel_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Fecha
                            </label>
                            <input
                                type="text"
                                wire:model="fecha_creacion"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('fecha_creacion') @enderror"
                                readonly disabled
                            />
                            @error('fecha_creacion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Correo Electrónico
                            </label>
                            <input
                                type="email"
                                wire:model="email"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') @enderror"
                            />
                            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>                    
                    </div>
                    <br />                    
                    @use('App\Models\Ur')

                    <!-- Uso básico -->
                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="ur_id">Selecciona tu UR</label>
                        <livewire:ui.combobox 
                            :model="Ur::class"
                            :searchable="['nombre']"
                            :display="'nombre'"
                            :placeholder="'Buscar unidad...'"
                            :comboId="'ur-selector'"
                            :eventName="'ur-selected'"
                            wire:key="combobox-ur"
                        />
                        @error('ur_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>                    
                    <br />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Descripción del Problema
                        </label>
                        <textarea
                            wire:model="descripcion"
                            rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('descripcion') @enderror"
                        ></textarea>
                        @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror                        
                    </div>
                    <div class="col-span-3 flex justify-center mt-8">
                        <button
                            id="inicio"
                            type="submit"
                            class="bg-[#500333] hover:bg-[#971168] text-white font-bold py-2 px-6 rounded-lg focus:outline-none focus:shadow-outline"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-75"
                            wire:target="solicitud"
                        >                        
                            <span wire:loading.remove wire:target="solicitud">Enviar Solicitud</span>
                            <span wire:loading wire:target="solicitud">Enviando...</span>
                        </button>
                    </div>                                                                      
                </form>                
            </div>
        </div>
    </div>
    <footer class="fixed bottom-0 right-0 p-4">
        <div class="flex items-right space-x-3">
            <img src="{{ asset('images/Estrella.png') }}" class="h-40 mr-15s">
        </div>
    </footer>
</div>
