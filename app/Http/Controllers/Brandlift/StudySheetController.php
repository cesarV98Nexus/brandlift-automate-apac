<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brandlift\AutomateSheetRequest;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftStudy;
use App\Services\GoogleWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudySheetController extends Controller
{
    /**
     * Automate Google Sheet cloning and folder generation
     */
    public function automateSheet(AutomateSheetRequest $request, GoogleWorkspaceService $googleService): JsonResponse
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        try {
            $market = $request->input('market');
            $campaignName = $request->input('campaign_name');
            // Reemplazamos espacios en el cliente por guiones bajos si es necesario
            $clientName = str_replace(' ', '_', $request->input('client_name', 'Client'));

            $year = date('Y');
            $month = date('m');

            // Construimos: aaaa_mm_WMSCSLATAM_Mercado_cliente_campaña_brandlift_b
            $newFileName = "{$year}_{$month}_WMSCSLATAM_{$market}_{$clientName}_{$campaignName}_brandlift_b";

            // Validar si ya existe un estudio activo
            $existingActiveStudy = BrandliftStudy::where('campaign_name', $newFileName)
                ->where('status', '!=', 'inactive')
                ->where('cm360_pushed', true)
                ->first();

            if ($existingActiveStudy) {
                return response()->json([
                    'success' => false,
                    'duplicate' => true,
                    'message' => "Ya existe un Brand Lift activo registrado con el nombre '{$campaignName}' para este cliente y mercado.",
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
                'message' => 'Error al crear el Sheet: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Vincular o generar hoja de cálculo de Google Sheets para un estudio.
     */
    public function linkSheet(Request $request, int $id, GoogleWorkspaceService $googleService): JsonResponse
    {
        $study = BrandliftStudy::findOrFail($id);

        // Validar permisos de acceso (mercado y asignación OOO)
        $user = auth()->user();
        if ($user && ! $study->canBeAccessedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para modificar este estudio.',
            ], 403);
        }

        $sheetIdOrUrl = trim((string) ($request->input('sheet_id') ?? $request->input('sheet_url_or_id', '')));

        if (! empty($sheetIdOrUrl)) {
            // Extraer ID si es URL completa
            if (preg_match('/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $sheetIdOrUrl, $matches)) {
                $sheetId = $matches[1];
            } else {
                $sheetId = $sheetIdOrUrl;
            }
        } else {
            // Generar automáticamente
            try {
                $year = date('Y');
                $month = date('m');
                $clientName = str_replace(' ', '_', $study->client_name ?: 'Client');
                $fileName = "{$year}_{$month}_WMSCSLATAM_{$study->market}_{$clientName}_{$study->campaign_name}_brandlift_b";

                $marketFolderId = $googleService->findOrCreateMarketFolder($study->market);
                $sheetId = $googleService->duplicateTemplate($fileName, $marketFolderId);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al crear la hoja de cálculo en Google Drive: '.$e->getMessage(),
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
                'description' => "Hoja de cálculo vinculada: {$sheetId}",
                'user_name' => auth()->user()?->name ?? 'Usuario',
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => '¡Hoja de Google Sheets vinculada exitosamente!',
            'sheet_id' => $sheetId,
            'sheet_url' => "https://docs.google.com/spreadsheets/d/{$sheetId}",
            'study' => $study->fresh(),
        ]);
    }
}
