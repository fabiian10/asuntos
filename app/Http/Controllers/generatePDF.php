<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class generatePDF extends Controller
{
    public function ticketReport($id)
    {
        $ticket = Ticket::find($id);
        $pdf = App::make('dompdf.wrapper');
        $image = public_path('images/ticket.jpeg');
        $fecha = Carbon::now();
        $fecha = 'Morelia Michoacán a '.$fecha->locale('es')->translatedFormat('j \d\e F \d\e\l Y');
        $pdf->loadView('pdf.report_pdf', compact('ticket','image','fecha')); // Pass the variable $record to the blade file
        return $pdf->stream(); // renders the PDF in the browser
    }
}
