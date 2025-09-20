<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Smalot\PdfParser\Parser as PdfParser;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use App\Models\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class UploadController extends Controller
{
    /**
     * Maneja la subida y validación del archivo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:pdf,csv|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first('file')
            ], 422);
        }

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            if ($extension === 'csv') {
                // Validación para archivos CSV
                $requiredHeaders = ['nombre', 'correo', 'edad'];
                $csvHeaders = $this->getCsvHeaders($file);

                if (count($csvHeaders) !== count($requiredHeaders) || array_diff($requiredHeaders, $csvHeaders)) {
                    return response()->json([
                        'message' => 'El archivo CSV debe contener las columnas: nombre, correo, edad.'
                    ], 422);
                }
            } elseif ($extension === 'pdf') {
                // Validación para archivos PD
                $pageCount = $this->getPdfPageCount($file);

                if ($pageCount < 1 || $pageCount > 10) {
                    return response()->json([
                        'message' => 'El archivo PDF debe tener entre 1 y 10 páginas.'
                    ], 422);
                }
            }

            //Subir el archivo a Google Drive y guardar en la base de datos
            $googleDriveId = $this->uploadToGoogleDrive($file);

            // Guardar el registro en la base de datos
            $uploadedFile = new File();
            $uploadedFile->file_name = $file->getClientOriginalName();
            $uploadedFile->file_type = $extension;
            $uploadedFile->file_size = $file->getSize();
            $uploadedFile->google_drive_id = $googleDriveId;
            $uploadedFile->user_id = Auth::id(); 
            $uploadedFile->save();

            return response()->json([
                'message' => 'Archivo validado y subido a Google Drive con éxito.',
                'google_drive_id' => $googleDriveId,
            ], 200);

        } catch (\Exception $e) {
            // Manejar errores de procesamiento
            return response()->json([
                'message' => 'Error al procesar el archivo: ' . $e->getMessage()
            ], 500);
        }
    }

     /**
     * Obtiene la lista de archivos de Google Drive y retorna los detalles.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function listFiles()
    {
        $dbFiles = File::with('user')->get();

        // Creamos un mapa para un acceso rápido: 'google_drive_id' => 'user_name'
        $userMap = $dbFiles->mapWithKeys(function ($item) {
            return [$item->google_drive_id => $item->user->name ?? 'Usuario Desconocido'];
        })->toArray();

        // Obtenemos los IDs de los archivos que están en nuestra base de datos
        $dbFileIds = $dbFiles->pluck('google_drive_id')->toArray();
        $dbFileIds = array_flip($dbFileIds); // Invertimos el array para un acceso más rápido

        $clientId = env('GOOGLE_CLIENT_ID');
        $clientSecret = env('GOOGLE_CLIENT_SECRET');
        $refreshToken = env('GOOGLE_REFRESH_TOKEN');

        $client = new Client();
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');
        $client->addScope(Drive::DRIVE);
        
        $client->fetchAccessTokenWithRefreshToken($refreshToken);
        
        $driveService = new Drive($client);

        // Traemos todos los archivos del Drive, sin filtrar
        $results = $driveService->files->listFiles([
            'fields' => 'files(id, name, mimeType, webViewLink, size)',
            'q' => "'root' in parents"
        ]);
        
        $files = [];
        foreach ($results->getFiles() as $file) {
            // Verificamos si el ID del archivo de Google Drive existe en la base de datos
            if (isset($dbFileIds[$file->getId()])) {
                 $files[] = [
                    'id' => $file->getId(),
                    'name' => $file->getName(),
                    'mimeType' => $file->getMimeType(),
                    'webViewLink' => $file->getWebViewLink(),
                    'size' => $file->getSize(),
                    'user_name' => $userMap[$file->getId()] ?? 'N/A',
                ];
            }
        }
        
        return view('dashboard', ['files' => $files]);
    }

    /**
     * Sube el archivo a Google Drive y retorna su ID.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return string
     */
    private function uploadToGoogleDrive($file)
    {
        $clientId = env('GOOGLE_CLIENT_ID');
        $clientSecret = env('GOOGLE_CLIENT_SECRET');
        $refreshToken = env('GOOGLE_REFRESH_TOKEN');

        $client = new Client();
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');
        $client->addScope(Drive::DRIVE);
        
        $client->fetchAccessTokenWithRefreshToken($refreshToken);
        
        $driveService = new Drive($client);

        $fileMetadata = new DriveFile([
            'name' => $file->getClientOriginalName()
        ]);

        $content = file_get_contents($file->path());
        $mimeType = $file->getMimeType();

        $uploadedFile = $driveService->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $mimeType,
            'uploadType' => 'multipart'
        ]);

        return $uploadedFile->id;
    }

    /**
     * Obtiene los encabezados de un archivo CSV.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return array
     */
    private function getCsvHeaders($file)
    {
        $handle = fopen($file->path(), 'r');
        $headers = fgetcsv($handle, 0, ',');
        fclose($handle);
        return array_map('trim', $headers);
    }

    /**
     * Obtiene el número de páginas de un archivo PDF.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return int
     */
    private function getPdfPageCount($file)
    {
        $parser = new PdfParser();
        $pdf = $parser->parseFile($file->path());
        return count($pdf->getPages());
    }
}
