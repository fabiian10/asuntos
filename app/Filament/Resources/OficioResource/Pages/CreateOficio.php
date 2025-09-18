<?php

namespace App\Filament\Resources\OficioResource\Pages;

use App\Filament\Resources\OficioResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOficio extends CreateRecord
{
    protected static string $resource = OficioResource::class;

    public function getHeading(): string
    {
        return 'Registrar Nuevo Oficio';
    }

    protected function getFormActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Guardar')
                ->submit('Guardar'),
            Actions\CreateAction::make()
                ->label('Guardar y crear otro')
                ->color('gray')
                ->action('createAnother')
                ->keyBindings(['mod+shift+s']),
            Actions\CreateAction::make()
                ->label('Cancelar')
                ->color('danger')
                ->submit('Cancelar')
                ->url('/oficios'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }    
}
