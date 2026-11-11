<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Models\BrandliftStudy;
use App\Services\LiquidId;

class PublicPreviewController extends Controller
{
    /**
     * Public responsive website simulation preview for sharing.
     */
    public function publicPreview(string|int $id)
    {
        $study = BrandliftStudy::findOrFailByLiquidId($id, ['questions', 'creatives']);

        return view('public-preview', compact('study'));
    }

    /**
     * Serve the raw HTML of a creative for embedding inside an iframe.
     */
    public function publicCreativeHtml(string|int $id, string|int|null $creativeId = null)
    {
        $study = BrandliftStudy::findOrFailByLiquidId($id, ['questions', 'creatives']);

        $html = null;
        if ($creativeId) {
            $realCreativeId = is_numeric($creativeId) ? (int) $creativeId : LiquidId::decode((string) $creativeId);
            $creative = $study->creatives->firstWhere('id', $realCreativeId);
            $html = $creative?->creative_html;
        }

        if (! $html) {
            $creative = $study->creatives->first();
            $html = $creative?->creative_html;
        }

        if (! $html) {
            $question = $study->questions->first();
            $html = $question?->creative_html;
        }

        if (! $html) {
            return response('<div style="font-family:sans-serif;padding:20px;text-align:center;color:#64748b;">Creativo no disponible</div>', 404);
        }

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
