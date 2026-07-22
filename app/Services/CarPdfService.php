<?php

namespace App\Services;

use App\Models\Car;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CarPdfService
{
    /**
     * Generate a specification sheet PDF for a car and save it to storage.
     *
     * @param Car $car
     * @return string The relative path of the saved PDF file.
     */
    public function generateAndSave(Car $car): string
    {
        $filePath = "cars/specs/car-{$car->id}-spec.pdf";

        // Ensure directories exist
        if (!Storage::disk('public')->exists('cars/specs')) {
            Storage::disk('public')->makeDirectory('cars/specs');
        }

        // Load necessary relations
        $car->load(['brand', 'category', 'specifications', 'features_list', 'images']);

        // Render the view to PDF and pass the service helper
        $pdf = Pdf::loadView('store.cars.pdf_report', [
            'car' => $car,
            'pdfService' => $this
        ])
        ->setPaper('a4', 'portrait')
        ->setOption('isRemoteEnabled', true);

        // Save file content
        $pdfContent = $pdf->output();
        Storage::disk('public')->put($filePath, $pdfContent);

        return $filePath;
    }

    /**
     * Resolve the absolute local path for a stored image.
     *
     * @param string|null $path
     * @return string|null
     */
    public function getCleanImagePath(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        // Strip url prefixes if any
        $path = str_replace(url('storage') . '/', '', $path);
        $path = str_replace(asset('storage') . '/', '', $path);
        $path = ltrim($path, '/');

        // Strip 'storage/' prefix if present
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        $absolutePath = Storage::disk('public')->path($path);

        if (file_exists($absolutePath)) {
            return $absolutePath;
        }

        return null;
    }
}
