<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Ur; // Asegúrate de tener este modelo creado

class DragDropList extends Component
{
    public $items = [];
    public $openItems = [];

    public function mount()
    {
        // Obtener el item principal con id=1
        $rootItem = Ur::find(1);
        if ($rootItem) {
            $this->items = $this->buildTreeStructure($rootItem);
        }
    }

    private function buildTreeStructure($item)
    {
        // Obtener todos los hijos directos del item actual
        $children = Ur::where('id_padre', $item->id)->get();
        
        $treeItem = [
            'id' => $item->id,
            'name' => $item->nombre, // Asumiendo que la columna se llama 'nombre'
            'children' => []
        ];

        foreach ($children as $child) {
            $treeItem['children'][] = $this->buildTreeStructure($child);
        }

        return $treeItem;
    }

    public function toggleItem($itemId)
    {
        if (in_array($itemId, $this->openItems)) {
            $this->openItems = array_diff($this->openItems, [$itemId]);
        } else {
            $this->openItems[] = $itemId;
        }
    }

    public function updateOrder($orderedIds)
    {
        // Aquí puedes implementar la lógica para actualizar el orden si es necesario
    }

    public function render()
    {
        return view('livewire.drag-drop-list');
    }
}