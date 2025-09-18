<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use App\Models\Evento;
use App\Filament\Resources\EventoResource;
use Filament\Forms;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\Grid;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Saade\FilamentFullCalendar\Actions\CreateAction;
use Saade\FilamentFullCalendar\Actions\EditAction;
use Saade\FilamentFullCalendar\Actions\DeleteAction;
use Saade\FilamentFullCalendar\Actions\ViewAction;

class CalendarWidget extends FullCalendarWidget
{
    public Model | string | null $model = Evento::class;

    public static function canView(): bool
    {
        return false; // Evita que se muestre en el dashboard
    }
    
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected function headerActions(): array
    {
        return [
            CreateAction::make()
                ->modalHeading('Crear Evento')
                ->modalDescription('')
                ->form([
                    Grid::make(2)
                        ->schema([
                            Forms\Components\TextInput::make('titulo')
                                ->required()
                                ->label('Título'),
                            Forms\Components\TextInput::make('id_usuario')
                                ->hidden()
                                ->default(Auth::id()),
                            Forms\Components\Textarea::make('descripcion')
                                ->label('Descripción')
                                ->columnSpanFull(),
                            Forms\Components\DateTimePicker::make('start_at')
                                ->required()
                                ->label('Fecha de inicio'),
                            Forms\Components\DateTimePicker::make('end_at')
                                ->required()
                                ->label('Fecha de fin'),
                            Forms\Components\Select::make('color')
                                ->options([
                                    '#1cff00' => 'Baja',
                                    '#fffc00' => 'Media',
                                    '#ff0000' => 'Alta',                                
                                ])  
                                ->label('Prioridad')
                                ->required(),
                            Forms\Components\TextInput::make('estado')
                                ->default(1)
                                ->hidden()                            
                        ])
                ])
                ->action(function (array $data, $record) {
                    Evento::create([
                        'id_usuario' => Auth::id(),
                        'titulo' => $data['titulo'],
                        'descripcion' => $data['descripcion'],
                        'start_at' => $data['start_at'],
                        'end_at' => $data['end_at'],
                        'color' => $data['color'],
                        'estado' => 1,
                    ]);
                    
                    Notification::make()
                        ->title('Evento creado correctamente')
                        ->success()
                        ->send();
                })
        ];
    }
 
    protected function viewAction(): Action
    {
        return ViewAction::make();
    }

    public function fetchEvents(array $fetchInfo): array
    {
        $userId = Auth::id();
        
        $query = Evento::query()
        ->where('start_at', '>=', $fetchInfo['start'])
        ->where('end_at', '<=', $fetchInfo['end'])
        ->where('estado', '1');

        // Si no es administrador, filtrar por usuario
        if (!auth()->user()->hasRole('Administrador')) {
            $query->where('id_usuario', Auth::id());
        }

        return $query->get()
            ->map(
                fn (Evento $evento) => [
                    'id' => $evento->id,
                    'title' => $evento->titulo,
                    'color' => $evento->color,
                    'start' => $evento->start_at,
                    'end' => $evento->end_at,                    
                ]
            )
            ->all();
    }

    public function getFormSchema(): array
    {
        return [
            Grid::make(2)
                ->schema([
                    Forms\Components\TextInput::make('titulo')
                        ->required()
                        ->label('Título'),
                    Forms\Components\DateTimePicker::make('start_at')
                        ->required()
                        ->label('Fecha de inicio'),
                    Forms\Components\DateTimePicker::make('end_at')
                        ->required()
                        ->label('Fecha de fin'),
                    Forms\Components\Textarea::make('descripcion')
                        ->label('Descripción')
                        ->columnSpanFull(),
                    Forms\Components\Select::make('color')
                        ->options([
                            '#1cff00' => 'Baja',
                            '#fffc00' => 'Media',
                            '#ff0000' => 'Alta',                                
                        ])  
                        ->label('Prioridad')
                        ->required(),
                ])
        ];
    }

    protected function modalActions(): array
    {
        return [
            EditAction::make()
                ->mountUsing(
                    function (Evento $record, Forms\Form $form, array $arguments) {
                        // Verificar que el usuario solo pueda editar sus propios eventos
                        if ($record->id_usuario !== Auth::id() && !auth()->user()->hasRole('Administrador')) {
                            Notification::make()
                                ->title('No tienes permisos para editar este evento')
                                ->danger()
                                ->send();
                            return;
                        }

                        $form->fill([
                            'titulo' => $record->titulo,
                            'descripcion' => $record->descripcion,
                            'start_at' => $arguments['event']['start'] ?? $record->start_at,
                            'end_at' => $arguments['event']['end'] ?? $record->end_at,
                            'color' => $record->color,
                        ]);
                    }
                )
                ->action(function (Evento $record, array $data) {
                    // Verificar permisos antes de actualizar
                    if ($record->id_usuario !== Auth::id() && !auth()->user()->hasRole('Administrador')) {
                        Notification::make()
                            ->title('No tienes permisos para editar este evento')
                            ->danger()
                            ->send();
                        return;
                    }

                    $record->update($data);
                    
                    Notification::make()
                        ->title('Evento actualizado correctamente')
                        ->success()
                        ->send();
                }),
            DeleteAction::make()
                ->action(function (Evento $record) {
                    // Verificar que el usuario solo pueda eliminar sus propios eventos
                    if ($record->id_usuario !== Auth::id() && !auth()->user()->hasRole('Administrador')) {
                        Notification::make()
                            ->title('No tienes permisos para eliminar este evento')
                            ->danger()
                            ->send();
                        return;
                    }

                    $record->delete();
                    
                    Notification::make()
                        ->title('Evento eliminado correctamente')
                        ->success()
                        ->send();
                }),
        ];
    }
}