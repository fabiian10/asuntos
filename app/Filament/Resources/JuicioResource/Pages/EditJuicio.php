<?php

namespace App\Filament\Resources\JuicioResource\Pages;

use App\Filament\Resources\JuicioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use App\Models\Acto;
use App\Models\Demandado;
use App\Models\User;
use App\Models\Juzgado;
use App\Models\Estatus;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Hidden;
use App\Filament\Resources\JuicioResource\RelationManagers\FechasRelationManager;

class EditJuicio extends EditRecord
{
    protected static string $resource = JuicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //Actions\DeleteAction::make(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Modifique los campos que desee editar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('num_expediente')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->label('Número de Expediente')
                            ->required(),
                        DatePicker::make('inicio_juicio')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->label('Fecha de Inicio del Juicio'),
                        Select::make('acto_reclamado_id')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->options(Acto::all()->pluck('nombre', 'id'))
                            ->label('Acto Reclamado')
                            ->required(),
                        Select::make('demandado_id')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->options(Demandado::all()->pluck('nombre', 'id'))
                            ->label('Demandado')
                            ->required(),
                        TextInput::make('demandante')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->label('Demandante')
                            ->required(),
                        Select::make('estado_juicio_id')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->options(Estatus::all()->pluck('nombre', 'id'))
                            ->label('Estado del Juicio')
                            ->required(),
                        Select::make('juzgado_tribunal_id')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->options(Juzgado::all()->pluck('nombre', 'id'))
                            ->label('Juzgado o Tribunal')
                            ->required(),
                        Select::make('user_id')
                            //->disabled(auth()->user()->hasRole('Abogado'))
                            ->options(User::role('Abogado')->get()->pluck('name', 'id'))
                            ->label('Abogado Asignado')
                            ->required(),
                    ]),
            ]);
    }

    // public function getRelationManagers(): array
    // {
    //     return [
    //         FechasRelationManager::class,
    //     ];
    // }
}