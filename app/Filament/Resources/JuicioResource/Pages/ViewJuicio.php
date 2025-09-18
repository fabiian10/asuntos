<?php

namespace App\Filament\Resources\JuicioResource\Pages;

use App\Filament\Resources\JuicioResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\JuicioResource\RelationManagers\FechasRelationManager;
use App\Filament\Resources\JuicioResource\RelationManagers\DocumentosRelationManager;

class ViewJuicio extends ViewRecord
{
    protected static string $resource = JuicioResource::class;

    public function getRelationManagers(): array
    {
        return [
            FechasRelationManager::class,
            DocumentosRelationManager::class,
        ];
    }
}