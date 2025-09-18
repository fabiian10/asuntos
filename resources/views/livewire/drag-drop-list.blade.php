<div class="w-full max-w-4xl mx-auto">
    @if(isset($items['id']))
        <ul wire:sortable="updateOrder" class="space-y-3">
            <li wire:sortable.item="{{ $items['id'] }}" wire:key="item-{{ $items['id'] }}"
                class="bg-[#432E54] shadow-lg rounded-lg overflow-hidden transition-all duration-200 hover:shadow-xl">
                <!-- Nivel 1 - Principal -->
                <div class="p-5">
                    <div class="flex justify-between items-center cursor-pointer group" 
                        wire:click="toggleItem({{ $items['id'] }})">
                        <span class="text-white text-lg font-bold tracking-wide group-hover:text-gray-200">
                            {{ $items['name'] }}
                        </span>
                        @if(count($items['children']) > 0)
                            <button class="focus:outline-none transform transition-transform duration-300 hover:scale-110">
                                @if(in_array($items['id'], $openItems))
                                    <svg class="w-6 h-6 text-white transform rotate-180 transition-all duration-300" 
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                @else
                                    <svg class="w-6 h-6 text-white transition-all duration-300" 
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                @endif
                            </button>
                        @endif
                    </div>
                    
                    <!-- Nivel 2 - Hijos -->
                    @if(in_array($items['id'], $openItems) && count($items['children']) > 0)
                        <div class="mt-4 pl-6 border-l-2 border-pink-300 space-y-3">
                            @foreach($items['children'] as $child)
                                <div class="bg-[#4B4376] rounded-lg p-3 transition-all duration-200 hover:bg-[#AE445A]">
                                    <div class="flex justify-between items-center cursor-pointer group" 
                                        wire:click="toggleItem({{ $child['id'] }})">
                                        <span class="text-gray-100 text-md font-medium group-hover:text-black">
                                            {{ $child['name'] }}
                                        </span>
                                        @if(count($child['children']) > 0)
                                            <button class="focus:outline-none transform transition-transform duration-300 hover:scale-110">
                                                @if(in_array($child['id'], $openItems))
                                                    <svg class="w-5 h-5 text-gray-200 transform rotate-180 transition-all duration-300" 
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                    </svg>
                                                @else
                                                    <svg class="w-5 h-5 text-black-200 transition-all duration-300" 
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        @endif
                                    </div>
                                    
                                    <!-- Nivel 3 - Nietos -->
                                    @if(in_array($child['id'], $openItems) && count($child['children']) > 0)
                                        <div class="pl-4 mt-3 text-black space-y-2 border-l border-pink-200">
                                            @foreach($child['children'] as $grandchild)
                                                <div class="bg-[#E8BCB9] rounded-md transition-all duration-200 hover:bg-[#9a2861]">
                                                    <div class="p-2 flex justify-between items-center cursor-pointer group"
                                                        wire:click="toggleItem({{ $grandchild['id'] }})">
                                                        <span class="text-black-100 text-sm group-hover:text-white">
                                                            {{ $grandchild['name'] }}
                                                        </span>
                                                        @if(count($grandchild['children']) > 0)
                                                            <button class="focus:outline-none transform transition-transform duration-300 hover:scale-110">
                                                                @if(in_array($grandchild['id'], $openItems))
                                                                    <svg class="w-4 h-4 text-black transform rotate-180 transition-all duration-300" 
                                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                                    </svg>
                                                                @else
                                                                    <svg class="w-4 h-4 text-black transition-all duration-300" 
                                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                                    </svg>
                                                                @endif
                                                            </button>
                                                        @endif
                                                    </div>

                                                    <!-- Nivel 4 - Bisnietos -->
                                                    @if(in_array($grandchild['id'], $openItems) && count($grandchild['children']) > 0)
                                                        <div class="pl-4 py-2 space-y-2 border-l border-pink-100">
                                                            @foreach($grandchild['children'] as $greatgrandchild)
                                                                <div class="bg-[#FFE5E5] p-2 rounded-md text-black text-xs transition-all duration-200 hover:bg-[#8fec82]">
                                                                    {{ $greatgrandchild['name'] }}
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </li>
        </ul>
    @endif
</div>