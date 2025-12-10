<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class B2cCustomerExportController extends Controller
{
    /**
     * Download the latest B2C customer export file
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\RedirectResponse
     */
    public function download()
    {
        if(!(Auth::check() && Auth::user()->isAdmin())){
            abort(404);
        }
        try {
            // Намираме най-новия експорт файл
            $files = Storage::files('exports');
            
            $exportFiles = array_filter($files, function ($file) {
                return strpos($file, 'b2c_customers_export_') !== false;
            });

            if (empty($exportFiles)) {
                return redirect()->back()->with('error', 'Няма наличен експорт файл. Моля, изчакайте докато се генерира.');
            }

            // Сортираме по дата на модификация (най-новият първи)
            usort($exportFiles, function ($a, $b) {
                return Storage::lastModified($b) - Storage::lastModified($a);
            });

            $latestFile = $exportFiles[0];
            
            if (!Storage::exists($latestFile)) {
                return redirect()->back()->with('error', 'Експорт файлът не е намерен.');
            }

            $fileName = basename($latestFile);
            
            return Storage::download($latestFile, $fileName, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);
        } catch (\Throwable $e) {
            Log::error('Грешка при изтегляне на B2C експорт', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()->with('error', 'Възникна грешка при изтегляне на файла. Моля, опитайте отново.');
        }
    }

    /**
     * List all available export files
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        try {
            $files = Storage::files('exports');
            
            $exportFiles = array_filter($files, function ($file) {
                return strpos($file, 'b2c_customers_export_') !== false;
            });

            $fileList = [];
            foreach ($exportFiles as $file) {
                try {
                    $fileList[] = [
                        'name' => basename($file),
                        'size' => Storage::size($file),
                        'created_at' => date('Y-m-d H:i:s', Storage::lastModified($file)),
                        'download_url' => route('b2c-customers.export.download')
                    ];
                } catch (\Throwable $e) {
                    Log::warning('Грешка при обработка на файл в списъка', [
                        'file' => $file,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Сортираме по дата (най-новият първи)
            usort($fileList, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });

            return response()->json([
                'success' => true,
                'files' => $fileList
            ]);
        } catch (\Throwable $e) {
            Log::error('Грешка при извличане на списък с експорти', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Възникна грешка при извличане на списъка.'
            ], 500);
        }
    }
}

