<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JuicioResource\Pages;
use App\Filament\Resources\JuicioResource\RelationManagers;
use App\Filament\Resources\JuicioResource\RelationManagers\DocumentosRelationManager;
use App\Models\Juicio;
use App\Models\Acto;
use App\Models\Demandado;
use App\Models\User;
use App\Models\Fecha;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Models\Juzgado;
use App\Models\Estatus;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Hidden;
use App\Filament\Resources\JuicioResource\RelationManagers\FechasRelationManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Actions\Modal;      
use Filament\Infolists;
use Filament\Support\HtmlString;
use Illuminate\Support\Str;


class JuicioResource extends Resource
{
    protected static ?string $model = Juicio::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Jurídico';
    //protected static ?int $navigationSort = 1;
    protected static ?string $icon = 'heroicon-o-briefcase';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Complete los siguientes campos para el registro del juicio')
                    ->columns(2)
                    ->schema([
                        TextInput::make('num_expediente')
                            ->label('Número de Expediente')
                            ->required(),
                        DatePicker::make('inicio_juicio')
                            ->label('Fecha de Inicio del Juicio'),
                        Select::make('acto_reclamado_id')
                            ->options(Acto::all()->pluck('nombre', 'id'))
                            ->label('Acto Reclamado')
                            ->required(),
                        Select::make('demandado_id')
                            ->options(Demandado::all()->pluck('nombre', 'id'))
                            ->label('Demandado')
                            ->required(),
                        TextInput::make('demandante')
                            ->label('Demandante')
                            ->required(),
                        Select::make('estado_juicio_id')
                            ->options(Estatus::all()->pluck('nombre', 'id'))
                            ->label('Estado del Juicio')
                            ->required(),
                        Select::make('juzgado_tribunal_id')
                            ->options(Juzgado::all()->pluck('nombre', 'id'))
                            ->label('Juzgado o Tribunal')
                            ->required(),
                        Select::make('user_id')
                            ->options(User::role('Abogado')->get()->pluck('name', 'id'))
                            ->label('Abogado Asignado')
                            ->required(),
                    ]),
            ]);
            $action->createAnother(false)
                  ->label('Guardar');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Verificar que el usuario esté autenticado
        if (!$user) {
            // Si no hay usuario autenticado, no mostrar nada
            return $query->whereRaw('1 = 0');
        }

        // Aplicar filtros según el rol
        if ($user->hasRole('Administrador') || $user->hasRole('Juridico')) {
            // Administrador ve todos los juicios
            return $query;
        } elseif ($user->hasRole('Abogado')) {
            // Juridico y Abogado solo ven sus juicios asignados
            return $query->where('user_id', $user->id);
        }

        // Si no tiene un rol válido, no mostrar nada
        return $query->whereRaw('1 = 0');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('num_expediente')
                    ->wrap()
                    ->label('Número de Expediente')
                    ->searchable(),                                    
                TextColumn::make('actoReclamado.nombre')
                    ->wrap()
                    ->label('Acto Reclamado')
                    ->searchable(),
                TextColumn::make('demandado.nombre')
                    ->wrap()
                    ->label('Demandado')
                    ->searchable(),
                TextColumn::make('demandante')
                    ->wrap()
                    ->label('Demandante')
                    ->searchable(),
                TextColumn::make('estadoJuicio.nombre')
                    ->wrap()
                    ->label('Estado del Juicio')
                    ->searchable(),
                TextColumn::make('juzgadoTribunal.nombre')
                    ->wrap()
                    ->label('Juzgado o Tribunal')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->wrap()
                    ->label('Abogado Asignado')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([                
                EditAction::make(),                                
                Action::make('gestionar_fechas')
                    ->label('Agregar Fecha')
                    ->icon('heroicon-o-calendar')
                    ->color('success')
                    ->visible(auth()->user()->hasRole('Juridico') || auth()->user()->hasRole('Administrador'))
                    ->form([
                        // Campo oculto para el ID del juicio
                        Hidden::make('id_juicio')
                            ->default(fn ($record) => $record->id),
                            
                        TextInput::make('num_expediente')
                            ->disabled()
                            ->default(fn ($record) => $record->num_expediente)
                            ->label('Número de Expediente'),
                            
                        DateTimePicker::make('fecha')
                            ->default(now())
                            ->format('Y-m-d H:i:s')
                            ->label('Fecha')
                            ->required()
                            ->native(false),
                            
                        TextInput::make('titulo')
                            ->label('Título')
                            ->required(),
                            
                        Textarea::make('observaciones')
                            ->label('Observaciones')
                            ->required(),
                        // ColorPicker::make('color')
                        //     ->label('Color')
                        //     ->required(),   
                        Select::make('color')
                            ->options([
                                '#1cff00' => 'Baja',
                                '#fffc00' => 'Media',
                                '#ff0000' => 'Alta',                                
                            ])  
                            ->label('Prioridad')
                            ->required(),                            
                    ])
                    // Remover fillForm porque es para crear, no editar
                    ->action(function (array $data, $record) {
                        $record->fechas()->create([
                            'id_juicio' => $record->id, // Usar directamente el ID del record
                            'fecha' => $data['fecha'],
                            'titulo' => $data['titulo'],
                            'observaciones' => $data['observaciones'],
                            'color' => $data['color'],
                        ]);
                        
                        Notification::make()
                            ->title('Fecha agregada correctamente')
                            ->success()
                            ->send();
                    })
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            FechasRelationManager::class,
            DocumentosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJuicios::route('/'),
            'create' => Pages\CreateJuicio::route('/create'),
            'view' => Pages\ViewJuicio::route('/{record}'),
            'edit' => Pages\EditJuicio::route('/{record}/edit'),
            'fechas' => Pages\EditJuicio::route('/{record}/fechas'),
        ];
    }

    // Estos métodos usarán automáticamente la Policy
    public static function canCreate(): bool
    {
        return auth()->check() && auth()->user()->can('create', static::getModel());
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->check() && auth()->user()->can('update', $record);
    }

    public static function canView(Model $record): bool
    {
        return auth()->check() && auth()->user()->can('view', $record);
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->check() && auth()->user()->can('delete', $record);
    }
}
