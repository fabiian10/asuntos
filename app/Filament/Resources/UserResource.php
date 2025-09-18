<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Usuarios';
    protected static ?int $navigationSort = 3;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->required()
                        ->maxLength(255),
                    // TextInput::make('username')
                    //     ->label('Nombre de usuario')
                    //     ->required()
                    //     ->maxLength(255),
                    TextInput::make('password')
                        ->label('Contraseña')
                        ->required()
                        ->password()
                        ->revealable()
                        ->maxLength(100)
                        ->hiddenOn('edit'),
                    TextInput::make('password_confirmation')
                        ->label('Confirmar contraseña')
                        ->required()
                        ->password()
                        ->same('password')
                        ->revealable()
                        ->dehydrated(false)
                        ->maxLength(50)
                        ->hiddenOn('edit'),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('Roles')
                     ->getStateUsing(fn ($record) => $record->roles->isNotEmpty() ? $record->roles->pluck('name')->toArray() : 'Sin rol')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Administrador' => 'success',    // Rojo
                        'Agente' => 'warning',  // Amarillo
                        default => 'danger', // Color por defecto
                    })
                    ->sortable()
                    ->searchable(),
                    /* ->getStateUsing(fn ($record) => $record->roles->isNotEmpty() ? $record->roles->pluck('name') : 'Sin rol') // Convierte los roles en una cadena separada por comas
                        ->badge()
                        ->colors([
                            'success' => 'Administrador',
                            'warning' => 'Agente',
                            'danger' => 'Sin rol',
                        ]), */
            ])
            ->filters([
                SelectFilter::make('roles')
                ->label('Filtrar por Rol')
                ->relationship('roles', 'name')
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('Asignar Roles')
                    ->icon('heroicon-o-user-plus') // Ícono opcional
                    ->form(fn ($record) => [
                        Select::make('roles')
                            ->label('Selecciona los roles')
                            ->options(Role::pluck('name', 'name')) // Obtiene todos los roles
                            ->multiple() // Permite seleccionar más de un rol
                            ->default($record->roles->pluck('name')->toArray()) // Preselecciona los roles actuales
                            ->required(),
                    ])
                    ->action(function (array $data, $record) {
                        $record->syncRoles($data['roles']); // Asigna los roles seleccionados
                    })
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
