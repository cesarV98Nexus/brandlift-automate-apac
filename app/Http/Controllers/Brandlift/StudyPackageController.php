<?php

namespace App\Http\Controllers\Brandlift;

use App\Enums\BrandliftPlatform;
use App\Http\Controllers\Controller;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftStudy;
use App\Services\CreativePackager;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Delivery of studies as downloadable HTML5 ZIPs, with no ad server integration.
 */
class StudyPackageController extends Controller
{
    /**
     * Mark a ZIP study as ready once its creatives are stored, closing the creation flow.
     */
    public function finalize(BrandliftStudy $study): JsonResponse
    {
        Gate::authorize('update', $study);

        if ($study->platform !== BrandliftPlatform::Zip) {
            return response()->json([
                'success' => false,
                'message' => __('Este brandlift no se entrega como ZIP.'),
            ], 422);
        }

        if (! $study->creatives()->whereNotNull('creative_html')->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('El estudio no tiene creativos HTML almacenados.'),
            ], 422);
        }

        $study->update(['status' => 'ready', 'error_message' => null]);

        BrandliftEditLog::create([
            'brandlift_study_id' => $study->id,
            'user_id' => auth()->id(),
            'changes_made' => [
                'action' => 'zip_ready',
                'description' => __('Creativos empaquetados en ZIP y listos para descargar'),
                'user_name' => auth()->user()?->name ?? 'Usuario',
                'timestamp' => now()->toIso8601String(),
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => __('ZIP listo para descargar.'),
            'download_url' => route('brandlift.download-zip', $study->liquid_id),
        ]);
    }

    /**
     * Download every creative variant of the study as ready-to-upload ZIPs.
     */
    public function download(BrandliftStudy $study, CreativePackager $packager): BinaryFileResponse|JsonResponse
    {
        Gate::authorize('view', $study);

        try {
            $path = $packager->packageStudy($study);
        } catch (RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->download($path, "{$study->campaign_name}.zip", ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend();
    }
}
