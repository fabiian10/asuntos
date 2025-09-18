<?php

namespace App\Livewire\Ui;

use Livewire\Attributes\Modelable;
use Livewire\Component;
use Illuminate\Support\Collection;

class Combobox extends Component
{
    #[Modelable]
    public $value;

    public $model;

    public $searchable = [];

    public int $limit = 10;

    public $search = '';

    public $show = false;

    public $placeholder = '';

    public $selected;

    public $display = '';

    public $results;

    // Agregamos un nombre para el evento que puede ser personalizado
    public $eventName = 'item-selected';

    // Agregamos un ID para poder identificar este combobox específico
    public $comboId = '';

    // Variable para controlar si se muestran todos los registros iniciales
    public $showInitialResults = false;

    protected function getListeners()
    {
        // Usamos el ID del combo para hacer el evento específico si se proporciona
        $resetEvent = $this->comboId ? "reset-combobox-{$this->comboId}" : 'reset-combobox';
        $clickOutsideEvent = "click-outside-{$this->comboId}";
        
        return [
            $resetEvent => 'resetCombobox',
            $clickOutsideEvent => 'handleClickOutside'
        ];
    }

    public function resetCombobox()
    {
        $this->value = null;
        $this->selected = null;
        $this->search = '';
        $this->results = collect([]);
        $this->show = false;
        $this->showInitialResults = false;
    }

    public function mount()
    {
        // Si no se proporciona un ID, generamos uno aleatorio
        if (empty($this->comboId)) {
            $this->comboId = 'combo-' . uniqid();
        }

        if ($this->value) {
            try {
                $result = $this->model::findOrFail($this->value);
                $this->selected = $result;
            } catch (\Exception $e) {
                // Si no se encuentra el valor, simplemente no seleccionamos nada
                $this->selected = null;
            }
        }

        // Inicializamos como una colección vacía
        $this->results = collect([]);
    }

    public function updatedSearch($value)
    {
        $this->loadResults($value);
    }

    // Método para cargar los resultados iniciales o filtrados
    public function loadResults($searchValue = '')
    {
        $query = $this->model::query();
        
        if (!empty($searchValue)) {
            // Si hay un término de búsqueda, filtramos los resultados
            if (empty($this->searchable) && !empty($this->display)) {
                $query->where($this->display, 'like', "%$searchValue%");
            } else {
                // Construimos la query con múltiples where para cada campo buscable
                $query->where(function($q) use ($searchValue) {
                    foreach ($this->searchable as $index => $search) {
                        if ($index === 0) {
                            $q->where($search, 'like', "%$searchValue%");
                        } else {
                            $q->orWhere($search, 'like', "%$searchValue%");
                        }
                    }
                });
            }
        }

        // Aseguramos que esto siempre sea una colección
        $this->results = $query->limit($this->limit)->get();
    }

    // Método para mostrar el combobox y cargar los registros iniciales
    public function toggleCombobox()
    {
        $this->show = !$this->show;
        
        if ($this->show && empty($this->search)) {
            // Si está mostrando el combobox y no hay búsqueda activa
            // cargamos los primeros 10 registros
            $this->loadResults();
            $this->showInitialResults = true;
        } else {
            $this->showInitialResults = false;
        }
    }

    // Método para manejar clics fuera del combobox
    public function handleClickOutside()
    {
        $this->show = false;
        $this->showInitialResults = false;
    }

    public function select($resultId)
    {
        $result = collect($this->results)->firstWhere('id', $resultId);
        
        if (!$result) {
            return;
        }

        $this->value = $result->id;
        $this->selected = $result;
        $this->show = false;
        $this->showInitialResults = false;
        $this->search = '';
        $this->results = collect([]); // Asegurar que sea una colección vacía
        
        // Emitir evento con el valor seleccionado y datos adicionales
        $eventData = [
            'id' => $result->id,
            'value' => $result->id,
            'display' => $result->{$this->display},
            'model' => class_basename($this->model),
            'comboId' => $this->comboId,
            'selected' => $result
        ];

        // Emitimos dos eventos: uno genérico y uno específico para este combobox
        $this->dispatch($this->eventName, $eventData);
        $this->dispatch("{$this->eventName}-{$this->comboId}", $eventData);
    }

    public function render()
    {
        return view('livewire.combobox.index');
    }
}