<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brandlift\SendTagsEmailRequest;
use App\Http\Requests\Brandlift\StoreStudyTagsRequest;
use App\Mail\BrandliftTagsMail;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftStudy;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StudyTagController extends Controller
{
    /**
     * Guarda los tags y resultados devueltos por CM360 en la base de datos.
     */
    public function storeTags(StoreStudyTagsRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $study = $request->study();

                // Actualizar status del study si fue exitoso
                $study->update([
                    'cm360_pushed' => true,
                    'cm360_pushed_at' => now(),
                    'status' => 'cm360_pushed',
                ]);

                foreach ($request->input('tags') as $tagData) {
                    $study->tags()->create([
                        'status' => $tagData['status'],
                        'question_number' => $tagData['question_number'] ?? null,
                        'creative_name' => $tagData['creative_name'] ?? null,
                        'tag_type' => $tagData['tag_type'] ?? null,
                        'placement_id' => $tagData['placement_id'] ?? null,
                        'tag_script' => $tagData['tag_script'] ?? null,
                        'error' => $tagData['error'] ?? null,
                    ]);
                }
            });

            return response()->json(['success' => true, 'message' => __('Tags guardados exitosamente.')]);
        } catch (\Exception $e) {
            Log::error('Error guardando tags: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => __('Error guardando tags.')], 500);
        }
    }

    /**
     * Send generated tags and campaign excel to multiple email recipients.
     */
    public function sendTagsEmail(BrandliftStudy $study, SendTagsEmailRequest $request): JsonResponse
    {
        $study->load(['questions', 'creatives', 'tags']);
        $user = auth()->user();

        // Parse emails (can be array or string with commas/spaces/semicolons/newlines)
        $rawEmails = $request->input('emails');
        $emailList = [];
        if (is_array($rawEmails)) {
            $emailList = $rawEmails;
        } else {
            $emailList = preg_split('/[\s,;]+/', (string) $rawEmails, -1, PREG_SPLIT_NO_EMPTY);
        }

        $validEmails = [];
        foreach ($emailList as $email) {
            $clean = trim($email);
            if (filter_var($clean, FILTER_VALIDATE_EMAIL)) {
                $validEmails[] = $clean;
            }
        }
        $validEmails = array_values(array_unique($validEmails));

        if (empty($validEmails)) {
            return response()->json([
                'success' => false,
                'message' => __('No se encontraron correos electrónicos válidos en la lista ingresada.'),
            ], 422);
        }

        $customMessage = $request->input('message') ?? __('Adjuntamos los tags generados para la implementación del estudio BrandLift.');

        try {
            $excelContent = $this->generateTagsExcel($study);
            $cleanCampaignName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $study->campaign_name);
            $filename = "Tags_BrandLift_{$cleanCampaignName}.xls";

            // Send email to all recipients
            Mail::to($validEmails)->send(new BrandliftTagsMail(
                study: $study,
                customMessage: $customMessage,
                excelContent: $excelContent,
                filename: $filename
            ));

            // Log the action
            BrandliftEditLog::create([
                'brandlift_study_id' => $study->id,
                'user_id' => auth()->id(),
                'changes_made' => [
                    'action' => 'send_tags',
                    'description' => __('Tags enviados por correo a: :emails', ['emails' => implode(', ', $validEmails)]),
                    'recipients' => $validEmails,
                    'user_name' => $user?->name ?? 'Usuario',
                    'timestamp' => now()->toIso8601String(),
                ],
            ]);

            return response()->json([
                'success' => true,
                'message' => __('Tags enviados exitosamente a :count destinatario(s).', ['count' => count($validEmails)]),
                'recipients' => $validEmails,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error sending tags email: '.$e->getMessage(), [
                'study_id' => $study->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('Hubo un error al enviar el correo con los tags: :error', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Generate standard Excel XML spreadsheet for tags.
     */
    public function generateTagsExcel(BrandliftStudy $study): string
    {
        $campaign = htmlspecialchars($study->campaign_name, ENT_XML1, 'UTF-8');
        $client = htmlspecialchars($study->client_name ?: 'N/A', ENT_XML1, 'UTF-8');
        $label = fn (string $text): string => htmlspecialchars(__($text), ENT_XML1, 'UTF-8');
        $market = htmlspecialchars($study->market_name.' ('.$study->market.')', ENT_XML1, 'UTF-8');
        $size = "{$study->creative_width}x{$study->creative_height}";
        $endDate = $study->end_date ? Carbon::parse($study->end_date)->format('d/m/Y') : 'N/A';
        $sheetUrl = $study->sheet_id ? "https://docs.google.com/spreadsheets/d/{$study->sheet_id}/edit" : 'N/A';
        $previewUrl = route('brandlift.public-preview', $study->liquid_id);

        $tags = $study->tags;

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>'."\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" '
            .'xmlns:o="urn:schemas-microsoft-com:office:office" '
            .'xmlns:x="urn:schemas-microsoft-com:office:excel" '
            .'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet" '
            .'xmlns:html="http://www.w3.org/TR/REC-html40">'."\n";

        $xml .= '<Styles>
          <Style ss:ID="Default" ss:Name="Normal">
           <Alignment ss:Vertical="Center"/>
           <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#000000"/>
          </Style>
          <Style ss:ID="Header">
           <Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1" ss:Color="#FFFFFF"/>
           <Interior ss:Color="#000050" ss:Pattern="Solid"/>
           <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
          </Style>
          <Style ss:ID="MetaLabel">
           <Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#000050"/>
           <Interior ss:Color="#F1F5F9" ss:Pattern="Solid"/>
          </Style>
          <Style ss:ID="MetaValue">
           <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#1E293B"/>
          </Style>
          <Style ss:ID="TagCell">
           <Font ss:FontName="Courier New" ss:Size="10" ss:Color="#0F172A"/>
           <Alignment ss:Vertical="Top" ss:WrapText="1"/>
          </Style>
         </Styles>'."\n";

        $xml .= '<Worksheet ss:Name="'.$label('Tags BrandLift').'">'."\n";
        $xml .= '<Table ss:DefaultRowHeight="20">'."\n";
        $xml .= '<Column ss:Width="140"/>'."\n";
        $xml .= '<Column ss:Width="220"/>'."\n";
        $xml .= '<Column ss:Width="100"/>'."\n";
        $xml .= '<Column ss:Width="130"/>'."\n";
        $xml .= '<Column ss:Width="450"/>'."\n";
        $xml .= '<Column ss:Width="250"/>'."\n";

        // Info Header
        $xml .= '<Row><Cell ss:StyleID="Header" ss:MergeAcross="5"><Data ss:Type="String">WPP MEDIA SOLUTIONS — BRANDLIFT TAGS</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Campaña:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$campaign.'</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Cliente:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$client.'</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Mercado:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$market.'</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Dimensiones:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$size.'</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Finaliza:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$endDate.'</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Hoja Respuestas:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$sheetUrl.'</Data></Cell></Row>'."\n";
        $xml .= '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">'.$label('Vista Previa:').'</Data></Cell><Cell ss:StyleID="MetaValue" ss:MergeAcross="4"><Data ss:Type="String">'.$previewUrl.'</Data></Cell></Row>'."\n";
        $xml .= '<Row></Row>'."\n";

        // Table Columns Header
        $xml .= '<Row ss:Height="25">'."\n";
        $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$label('Ítem / Pregunta').'</Data></Cell>'."\n";
        $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$label('Nombre Creativo').'</Data></Cell>'."\n";
        $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$label('Tipo Tag').'</Data></Cell>'."\n";
        $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$label('Placement ID').'</Data></Cell>'."\n";
        $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$label('Tag / Script').'</Data></Cell>'."\n";
        $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$label('URL de Vista Previa').'</Data></Cell>'."\n";
        $xml .= '</Row>'."\n";

        // Rows
        if ($tags && $tags->isNotEmpty()) {
            foreach ($tags as $tag) {
                $item = $tag->question_number ? __('Pregunta #:number', ['number' => $tag->question_number]) : __('General');
                $crName = htmlspecialchars((string) ($tag->creative_name ?: $study->campaign_name), ENT_XML1, 'UTF-8');
                $type = htmlspecialchars((string) ($tag->tag_type ?: 'Standard'), ENT_XML1, 'UTF-8');
                $placement = htmlspecialchars((string) ($tag->placement_id ?: 'N/A'), ENT_XML1, 'UTF-8');
                $script = htmlspecialchars((string) ($tag->tag_script ?: ''), ENT_XML1, 'UTF-8');

                $xml .= '<Row ss:Height="50">'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$item.'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$crName.'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$type.'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$placement.'</Data></Cell>'."\n";
                $xml .= '<Cell ss:StyleID="TagCell"><Data ss:Type="String">'.$script.'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$previewUrl.'</Data></Cell>'."\n";
                $xml .= '</Row>'."\n";
            }
        } else {
            foreach ($study->questions as $q) {
                $xml .= '<Row ss:Height="40">'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.__('Pregunta #:number', ['number' => $q->question_number]).'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$campaign.'_Q'.$q->question_number.'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">HTML5 In-App/Web</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">N/A</Data></Cell>'."\n";
                $xml .= '<Cell ss:StyleID="TagCell"><Data ss:Type="String">'.$label('Vista interactiva disponible en enlace de previsualización').'</Data></Cell>'."\n";
                $xml .= '<Cell><Data ss:Type="String">'.$previewUrl.'</Data></Cell>'."\n";
                $xml .= '</Row>'."\n";
            }
        }

        $xml .= '</Table>'."\n";
        $xml .= '</Worksheet>'."\n";
        $xml .= '</Workbook>';

        return $xml;
    }
}
