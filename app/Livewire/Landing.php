<?php

namespace App\Livewire;

use App\Models\Cuartel;
use App\Models\Ticket as Solicitud;
use App\Models\Ur;
use Livewire\Component;

class Landing extends Component
{
    public $nombre;
    public $ap_paterno;
    public $ap_materno;
    public $fecha_creacion;
    public $descripcion;
    public $ur_id; // Este será el valor que obtendremos del combobox
    public $cuartel_id;
    public $email;
    public $estado_actual;
    public $modulo_origen;
    public $cuarteles;

    protected $rules = [
        'nombre' => 'required|min:3',
        'ap_paterno' => 'required',
        'ap_materno' => 'required',
        'fecha_creacion' => 'required|date',
        'descripcion' => 'required|max:150',
        'ur_id' => 'required',
        'cuartel_id' => 'required',
        'email' => 'required|email',        
    ];

    protected $messages = [
        'nombre.required' => 'El campo nombre es obligatorio.',
        'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
        'ap_paterno.required' => 'El campo apellido paterno es obligatorio.',
        'ap_materno.required' => 'El campo apellido materno es obligatorio.',
        'fecha_creacion.required' => 'El campo fecha es obligatorio.',
        'fecha_creacion.date' => 'El campo fecha debe ser una fecha válida.',
        'descripcion.required' => 'El campo descripción es obligatorio.',
        'descripcion.max' => 'La descripción no debe exceder los 150 caracteres.',
        'ur_id.required' => 'Este campo es obligatorio.',
        'cuartel_id.required' => 'El campo cuartel es obligatorio.',
        'email.required' => 'Tu email es necesario para enviarte el estatus de tu ticket.',
        'email.email' => 'El correo electrónico debe ser válido.',
    ];
    
    // Escuchar eventos del combobox
    protected function getListeners()
    {
        return [
            'ur-selected' => 'setUrId'
            //'cuartel-selected' => 'setCuartelId'
        ];
    }
    
    // Esta función será llamada cuando el combobox emita el evento
    public function setUrId($data)
    {
        $this->ur_id = $data['id'];
    }

    // public function setCuartelId($data)
    // {
    //     $this->cuartel_id = $data['id'];
    // }
    
    public function mount()
    {
        $this->fecha_creacion = now()->format('Y-m-d H:i:s');
        $this->estado_actual = "3";
        $this->modulo_origen = "1";
        $this->cuarteles = Cuartel::all();
    }

    public function resetFields()
    {
        // Guardamos el estado_actual actual para restaurarlo después
        $estado_actual = $this->estado_actual;
        $fecha = now()->format('Y-m-d H:i:s');
        
        // Reseteamos todos los campos
        $this->reset([
            'nombre', 
            'ap_paterno', 
            'ap_materno', 
            'descripcion',
            'email'
        ]);

        $this->dispatch('reset-combobox-ur-selector');
        //$this->dispatch('reset-combobox-cuartel-selector');
        
        // Restauramos los valores que deben mantenerse
        $this->estado_actual = $estado_actual;
        $this->fecha_creacion = $fecha;
        
        // También necesitamos resetear el combobox, lo haremos emitiendo un evento
        $this->dispatch('reset-combobox');
    }

    public function solicitud()
    {
        $this->validate();
        
        $solicitud = new Solicitud();
        $solicitud->nombre = $this->nombre;
        $solicitud->ap_paterno = $this->ap_paterno;
        $solicitud->ap_materno = $this->ap_materno;
        $solicitud->descripcion = $this->descripcion;
        $solicitud->ur_id = $this->ur_id;
        $solicitud->cuartel_id = $this->cuartel_id;
        $solicitud->email = $this->email;
        $solicitud->estado_actual = $this->estado_actual;
        $solicitud->modulo_origen = $this->modulo_origen;        

        $solicitud->save();

        session()->flash('message', 'El ticket con ID #' . $solicitud->id . ' se generó exitosamente.');        
        
        // Llamamos a nuestro método para resetear campos
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.landing');
    }
}