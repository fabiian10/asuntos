<?php

namespace App\Filament\Resources\JuicioResource\Pages;

use App\Filament\Resources\JuicioResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJuicios extends ListRecords
{
    protected static string $resource = JuicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
            Actions\CreateAction::make()
                ->label('Agregar Juicio')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->size('lg')
        ];
    }
}
