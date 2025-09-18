<?php

namespace App\Filament\Resources\JuicioResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fecha;
use Filament\Tables\Columns\Select;

class FechasRelationManager extends RelationManager
{
    protected static string $relationship = 'fechas';

    protected static ?string $title = 'Fechas Programadas del Juicio';

    protected static ?string $modelLabel = 'Fecha';

    protected static ?string $pluralModelLabel = 'Fechas';

     // Sobrescribir el método canAccess para control granular
     public static function canAccess(): bool
     {
         // Verificar si el usuario tiene acceso al relation manager
         return auth()->user()->hasAnyRole(['Administrador', 'Abogado']);
     }
 
     // Método personalizado para verificar permisos específicos
     protected function hasPermission(string $action): bool
     {
         $user = auth()->user();
         
         return match($action) {
             'create', 'update', 'delete' => $user->hasRole('Administrador') || $user->hasRole('Abogado'),
             'view' => $user->hasAnyRole(['Administrador', 'Abogado']),
             default => false
         };
     }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DateTimePicker::make('fecha')
                    ->label('Fecha')
                    ->required()
                    ->native(false)
                    ->format('Y-m-d H:i:s'),
                Forms\Components\TextInput::make('titulo')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('observaciones')
                    ->label('Observaciones')
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\Select::make('color')
                    ->label('Prioridad')
                    ->options([
                        '#1cff00' => 'Baja',
                        '#fffc00' => 'Media',
                        '#ff0000' => 'Alta',
                    ]),
            ]);
    }


    public function table(Table $table): Table
    {

        /** @var \App\Models\User */
        $user = auth()->user();

        return $table
            ->recordTitleAttribute('titulo')
            ->columns([
                Tables\Columns\TextColumn::make('fecha')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('observaciones')
                    ->label('Observaciones')
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 100) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\ColorColumn::make('color')
                    ->label('Prioridad'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->form([
                        Forms\Components\DateTimePicker::make('fecha')
                            ->label('Fecha')
                            ->required()
                            ->native(false)
                            ->format('Y-m-d H:i:s'),
                        Forms\Components\TextInput::make('titulo')
                            ->label('Título')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('observaciones')
                            ->label('Observaciones')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('color')
                            ->label('Prioridad')
                            ->options([
                                '#1cff00' => 'Baja',
                                '#fffc00' => 'Media',
                                '#ff0000' => 'Alta',
                            ]),
                    ])
                    ->icon('heroicon-o-calendar')
                    ->label('Agregar Fecha')
                    ->visible(fn () => $user->hasRole('Administrador') || $user->hasRole('Juridico'))
                    ->authorize('create'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn () => $user->hasRole('Administrador') || $user->hasRole('Juridico'))
                    ->authorize('update')
                    ->label('Editar Fecha'),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => $user->hasRole('Administrador') || $user->hasRole('Juridico'))
                    ->authorize('delete')
                    ->label('Eliminar Fecha'),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ])
            ->defaultSort('fecha', 'asc');
    }
}