<?php

namespace App\Filament\Resources\JuicioResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Documentos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Estatus;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Get;
use Filament\Tables\Columns\SelectColumn;
use Closure;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Section;


class DocumentosRelationManager extends RelationManager
{
    protected static string $relationship = 'documentos';

    public function getHeading(): string
    {
        return 'Subir Documento';
    }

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
                Forms\Components\Select::make('estado_juicio_id')
                    ->options(Estatus::all()->pluck('nombre', 'id'))
                    ->label('Rubro')
                    ->required(),   
                Forms\Components\DatePicker::make('fecha_entrega')
                    ->label('Fecha de Recepción')
                    ->required(),
                Forms\Components\Textarea::make('descripcion')
                    ->required()
                    ->rows(2),          
                    Forms\Components\FileUpload::make('ruta')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(1024 * 1024 * 5)
                    ->disk('ftp')
                    ->directory('documentos')
                    ->visibility('public')
                    ->getUploadedFileNameForStorageUsing(
                        function (TemporaryUploadedFile $file): string {
                            // Obtener el id_juicio del modelo padre (Juicio)
                            $idJuicio = $this->getOwnerRecord()?->id ?? 'temp';
                            
                            return 'Juicio' . $idJuicio . '_' . now()->format('Y-m-d_H-i-s') . '_documento.pdf';
                        }
                    )
                    ->openable()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        /** @var \App\Models\User */
        $user = auth()->user();

        return $table
            ->recordTitleAttribute('descripcion')
            ->columns([
                Tables\Columns\TextColumn::make('fecha_entrega')
                    ->label('Fecha de Entrega')
                    ->searchable(),
                Tables\Columns\TextColumn::make('estadoJuicio.nombre')
                    ->label('Rubro')
                    ->searchable()
                    ->disabled(),
                Tables\Columns\ImageColumn::make('ruta')
                    ->label('Documento')
                    ->defaultImageUrl(asset('images/PDF.png')),
                Tables\Columns\TextColumn::make('descripcion')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->visible(fn () => $user->hasRole('Administrador') || $user->hasRole('Juridico'))
                    ->authorize('create')
                    ->label('Subir Documento')
                    ->icon('heroicon-o-document-text')
                    ->color('primary')
                    ->size('lg')
                    ->modalHeading('Subir Documento')
                    ->modalSubmitActionLabel('Subir Documento')
                    ->modalCancelActionLabel('Cancelar'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn () => $user->hasRole('Administrador') || $user->hasRole('Juridico'))
                    ->authorize('update'),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => $user->hasRole('Administrador') || $user->hasRole('Juridico'))
                    ->authorize('delete'),
                Tables\Actions\Action::make('viewDocument')
                    ->label('Ver Documento')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn ($record) => $record->ruta ? route('documents.view', $record->id) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => !empty($record->ruta))
                    ->authorize('view'),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    private function checkForDuplicateFile($file, $record, $set)
    {
        if (!$file instanceof TemporaryUploadedFile) {
            return;
        }
        
        $ftpDisk = Storage::disk('ftp');
        $baseFileName = $record->id . '-' . $file->getClientOriginalName();
        $filePath = 'documentos/' . $baseFileName;
        
        if ($ftpDisk->exists($filePath) && $record->ruta !== $filePath) {
            $set('file_conflict_message', "Ya existe un archivo llamado: {$baseFileName}");
        } else {
            $set('file_conflict_message', null);
        }
    }

    // MÉTODO PARA MANEJAR EL GUARDADO FINAL (Opción 4)
    protected function handleRecordCreation(array $data): Model
    {
        if (!empty($data['duplicate_action']) && $data['duplicate_action'] !== 'cancel') {
            $data = $this->processDuplicateFile($data);
        }
        
        return parent::handleRecordCreation($data);
    }

    private function processDuplicateFile(array $data): array
    {
        $file = $data['ruta'];
        $record = $this->record;
        
        if (!$file instanceof TemporaryUploadedFile || !$record) {
            return $data;
        }
        
        $ftpDisk = Storage::disk('ftp');
        $baseFileName = $record->id . '-' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        
        switch ($data['duplicate_action']) {
            case 'replace':
                // Eliminar el archivo existente
                $oldFilePath = 'documentos/' . $baseFileName . '.' . $extension;
                if ($ftpDisk->exists($oldFilePath)) {
                    $ftpDisk->delete($oldFilePath);
                }
                break;
                
            case 'version':
                // Crear nueva versión
                $version = $this->getNextAvailableVersion($ftpDisk, 'documentos', $baseFileName, $extension);
                $data['nombre_archivo_original'] = $file->getClientOriginalName();
                // El nombre se manejará automáticamente con el versionado
                break;
        }
        
        return $data;
    }
}
