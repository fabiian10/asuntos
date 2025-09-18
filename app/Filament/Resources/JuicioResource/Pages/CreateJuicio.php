<?php

namespace App\Filament\Resources\JuicioResource\Pages;

use App\Filament\Resources\JuicioResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CancelAction;
use Filament\Actions;

class CreateJuicio extends CreateRecord
{
    protected static string $resource = JuicioResource::class;

       
    public function getHeading(): string
    {
        return 'Registrar Nuevo Juicio';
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
                ->url('/juicios/juicios'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }    
}
