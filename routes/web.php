<?php

use App\Livewire\DragAndDrop;
use App\Http\Livewire\Landing;
use App\Http\Controllers\generatePDF;
use Filament\Notifications\Events\DatabaseNotificationsSent;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\DocumentController;

Route::get('/', function () {
    return redirect('/asuntos_internos');
});

Route::prefix('generate-pdf')->name('generate-pdf.')
    ->group(function () {
        Route::controller(generatePDF::class)->group(function () {
            Route::get('ticket-report/{record}', 'ticketReport')->name('ticket.report'); // Incident Reports
        });
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/documents/view/{id}', [DocumentController::class, 'viewDocument'])
        ->name('documents.view');
    
    Route::get('/documents/download/{id}', [DocumentController::class, 'downloadDocument'])
        ->name('documents.download');
        
    Route::get('/documents/stream/{id}', [DocumentController::class, 'streamDocument'])
        ->name('documents.stream');
});

Route::get('/documentos/download/{filename}', function ($filename) {
    $path = storage_path('app/private/documentos/' . $filename);
    return response()->download($path);
})->name('documentos.download');

// Route::get('/dashboard-tickets', function () {
//     return view('tickets');
// })->name('tickets.dashboard');
