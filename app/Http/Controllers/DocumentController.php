<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Documento; // Reemplaza con tu modelo
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function viewDocument(Request $request, $id)
    {
        try {
            // Verificar permisos del usuario
            if (!Auth::check()) {
                abort(401, 'No autorizado');
            }

            // Buscar el documento en tu modelo
            $documento = Documento::findOrFail($id);
            
            // Verificar permisos específicos del documento
            // $this->authorize('view', $documento);

            $ftpDisk = Storage::disk('ftp');
            
            if (!$ftpDisk->exists($documento->ruta)) {
                abort(404, 'Documento no encontrado');
            }

            // Obtener el contenido del archivo
            $fileContent = $ftpDisk->get($documento->ruta);
            $fileName = basename($documento->ruta);
            $mimeType = $this->getMimeType($fileName);

            // Para PDFs, mostrar en el navegador
            if ($mimeType === 'application/pdf') {
                return response($fileContent)
                    ->header('Content-Type', $mimeType)
                    ->header('Content-Disposition', 'inline; filename="' . $fileName . '"')
                    ->header('Content-Length', strlen($fileContent))
                    ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                    ->header('Pragma', 'no-cache')
                    ->header('Expires', '0');
            }

            // Para otros tipos de archivo, forzar descarga
            return response($fileContent)
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"')
                ->header('Content-Length', strlen($fileContent));

        } catch (\Exception $e) {
            \Log::error('Error al visualizar documento: ' . $e->getMessage());
            abort(500, 'Error al cargar el documento');
        }
    }

    public function downloadDocument(Request $request, $id)
    {
        try {
            $documento = Documento::findOrFail($id);
            
            // Verificar permisos
            // $this->authorize('view', $documento);

            $ftpDisk = Storage::disk('ftp');
            
            if (!$ftpDisk->exists($documento->ruta)) {
                abort(404, 'Documento no encontrado');
            }

            $fileContent = $ftpDisk->get($documento->ruta);
            $fileName = basename($documento->ruta);
            $mimeType = $this->getMimeType($fileName);

            return response($fileContent)
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"')
                ->header('Content-Length', strlen($fileContent));

        } catch (\Exception $e) {
            \Log::error('Error al descargar documento: ' . $e->getMessage());
            abort(500, 'Error al descargar el documento');
        }
    }

    private function getMimeType($fileName)
    {
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'txt' => 'text/plain',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }

    // Método alternativo para archivos grandes usando streaming
    public function streamDocument(Request $request, $id)
    {
        $documento = Documento::findOrFail($id);
        $ftpDisk = Storage::disk('ftp');
        
        if (!$ftpDisk->exists($documento->ruta)) {
            abort(404, 'Documento no encontrado');
        }

        $fileName = basename($documento->ruta);
        $mimeType = $this->getMimeType($fileName);

        return new StreamedResponse(function () use ($ftpDisk, $documento) {
            $stream = $ftpDisk->readStream($documento->ruta);
            
            if ($stream) {
                while (!feof($stream)) {
                    echo fread($stream, 8192);
                    flush();
                }
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}