<?php

namespace App\Filament\Exports;

use App\Models\Ticket;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class TicketExporter extends Exporter
{
    protected static ?string $model = Ticket::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('nombre'),
            ExportColumn::make('ap_paterno')->label('Apellido Paterno'),
            ExportColumn::make('ap_materno')->label('Apellido Materno'),
            ExportColumn::make('descripcion'),
            ExportColumn::make('created_at')->label('Fecha de Creación'),
            ExportColumn::make('user.name')->label('Agente'),
            ExportColumn::make('ur.nombre')->label('UR'),
            ExportColumn::make('cuartel.nombre')->label('Cuartel'),
            ExportColumn::make('estado.nombre')->label('Estado'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your ticket export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
