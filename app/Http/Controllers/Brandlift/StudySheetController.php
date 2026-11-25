<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brandlift\AutomateSheetRequest;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftStudy;
use App\Services\CampaignNameFormatter;
use App\Services\GoogleWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class StudySheetController extends Controller
{
    /**
     * Automate Google Sheet cloning and folder generation
     */
    public function automateSheet(AutomateSheetRequest $request, GoogleWorkspaceService $googleService, CampaignNameFormatter $names): JsonResponse
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        try {
            $market = $request->input('market');
            $campaignName = $request->input('campaign_name');
            $newFileName = $names->campaignName($market, $request->input('client_name'), $campaignName);

            // Validar si ya existe un estudio activo
            $existingActiveStudy = BrandliftStudy::where('campaign_name', $newFileName)
                ->where('status', '!=', 'inactive')
                ->where('cm360_pushed', true)
                ->first();

            if ($existingActiveStudy) {
                return response()->json([
                    'success' => false,
                    'duplicate' => true,
                    'message' => __("Ya existe un Brand Lift activo registrado con el nombre ':name' para este cliente y mercado.", ['name' => $campaignName]),
                ], 409);
            }

            // 1. Encontrar o crear la carpeta del mercado
            $marketFolderId = $googleService->findOrCreateMarketFolder($market);

            // 2. Duplicar el template en esa carpeta
            $newSheetId = $googleService->duplicateTemplate($newFileName, $marketFolderId);

            return response()->json([
                'success' => true,
                'sheet_id' => $newSheetId,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error en automatización de Google Workspace: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => __('Error al crear el Sheet: :error', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Vincular o generar hoja de cálculo de Google Sheets para un estudio.
     */
    public function linkSheet(Request $request, BrandliftStudy $study, GoogleWorkspaceService $googleService): JsonResponse
    {
        Gate::authorize('update', $study);

        $sheetIdOrUrl = trim((string) ($request->input('sheet_id') ?? $request->input('sheet_url_or_id', '')));

        if (! empty($sheetIdOrUrl)) {
            // Extraer ID si es URL completa
            if (preg_match('/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $sheetIdOrUrl, $matches)) {
                $sheetId = $matches[1];
            } else {
                $sheetId = $sheetIdOrUrl;
            }
        } else {
            // Generar automáticamente; campaign_name ya tiene el formato completo
            try {
                $marketFolderId = $googleService->findOrCreateMarketFolder($study->market);
                $sheetId = $googleService->duplicateTemplate($study->campaign_name, $marketFolderId);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('Error al crear la hoja de cálculo en Google Drive: :error', ['error' => $e->getMessage()]),
                ], 500);
            }
        }

        $newStatus = $study->cm360_pushed ? 'pushed' : ($study->status === 'error' ? 'created' : $study->status);

        $study->update([
            'sheet_id' => $sheetId,
            'status' => $newStatus,
            'error_message' => null,
        ]);

        BrandliftEditLog::create([
            'brandlift_study_id' => $study->id,
            'user_id' => auth()->id(),
            'changes_made' => [
                'action' => 'link_sheet',
                'description' => __('Hoja de cálculo vinculada: :id', ['id' => $sheetId]),
                'user_name' => auth()->user()?->name ?? 'Usuario',
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => __('¡Hoja de Google Sheets vinculada exitosamente!'),
            'sheet_id' => $sheetId,
            'sheet_url' => "https://docs.google.com/spreadsheets/d/{$sheetId}",
            'study' => $study->fresh(),
        ]);
    }
}
