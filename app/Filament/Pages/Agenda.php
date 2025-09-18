<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Fecha;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Actions;
use App\Filament\Widgets\CalendarWidget;

class Agenda extends Page
{   

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static string $view = 'filament.pages.agenda';
    
    protected static ?string $navigationGroup = 'Correspondencia';
    protected static ?int $navigationSort = 2;
     
}
