<!DOCTYPE html>
<html>
<head>
             <meta charset="UTF-8">
             <title>Ticket {{ $ticket->id }}</title>
             <style>
             @page {
             size: 8.5in 5.5in landscape;
             margin: 0; /* Quitamos todos los márgenes */
             }

             body {
             margin: 0;
             padding: 0;
             width: 8.5in;
             height: 5.5in;
             overflow: hidden;
             }

             .ticket-container {
             position: relative;
             width: 100%;
             height: 100%;
             display: flex;
             justify-content: center;
             align-items: center;
             }

             .ticket-image {
             width: 100%;
             height: 100%;
             object-fit: contain; /* Cambiamos a contain para evitar recortes */
             position: absolute;
             top: 0;
             left: 0;
             }

             .form-field {
             position: absolute;
             font-family: Arial, sans-serif;
             font-size: 9pt;
             z-index: 1; /* Aseguramos que el texto esté sobre la imagen */
             }

             /* Ajustamos las posiciones para que coincidan con la imagen completa */
             .field-tecnico { top: 25%; left: 12%; }
             .field-fecha { top: 20%; right: 5%; }
             .field-nombre { top: 32%; left: 12%; }
             .field-area { top: 37%; left: 20%; }
             .field-equipo { top: 41%; left: 18%; }
             .field-problema { top: 46%; left: 22%; width: 80%; }
             .field-intervencion { top: 54%; left: 24%; width: 70%; }
             </style>
             </head>
             <body>
             <div class="ticket-container">
                <img src="images/ticket.jpeg" class="ticket-image" alt="Template">

                <div class="form-field field-tecnico">{{ $ticket->user->name }}</div>
                <div class="form-field field-fecha">{{ $fecha }}</div>
                <div class="form-field field-nombre">{{ $ticket->nombre.' '.$ticket->ap_paterno.' '. $ticket->ap_materno }}</div>
                <div class="form-field field-area">{{ $ticket->ur->nombre }}</div>
                <div class="form-field field-equipo">{{ $ticket->estado->nombre }}</div>
                <div class="form-field field-problema">{{ $ticket->descripcion }}</div>
                @foreach ($ticket->respuestas as $respuesta)
                    @if ($ticket->estado_actual === $respuesta->estado_id)
                    <div class="form-field field-intervencion">{{ $respuesta->respuesta }}</div>
                    @endif
                @endforeach

             </div>
</body>
</html>
