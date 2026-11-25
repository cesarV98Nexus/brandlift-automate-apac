<?php

namespace App\Services;

use App\Models\BrandliftStudy;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

/**
 * Builds the HTML5 ZIPs expected by ad servers and DSPs (one ZIP with an index.html per creative).
 * Returned paths are temporary files that the caller must delete.
 */
class CreativePackager
{
    public function __construct(
        private CampaignNameFormatter $names,
        private ClickTagInjector $clickTags
    ) {}

    public function packageCreative(string $html): string
    {
        $path = $this->tempPath();
        $this->writeZip($path, ['index.html' => $html]);

        return $path;
    }

    /**
     * One ZIP holding a ready-to-upload ZIP per variant of the study.
     */
    public function packageStudy(BrandliftStudy $study): string
    {
        $width = $study->creative_width ?? 300;
        $height = $study->creative_height ?? 250;
        $files = [];

        foreach ($this->studyCreatives($study) as $segment => $html) {
            $creativeZip = $this->packageCreative($this->clickTags->inject($html));
            $files[$this->names->creativeName($study->campaign_name, $segment, $width, $height).'.zip'] = file_get_contents($creativeZip);
            unlink($creativeZip);
        }

        if ($files === []) {
            throw new RuntimeException(__('El estudio no tiene creativos HTML almacenados.'));
        }

        $path = $this->tempPath();
        $this->writeZip($path, $files);

        return $path;
    }

    /**
     * @return array<string, string> Name segment (variant key or Q{n}) => HTML
     */
    private function studyCreatives(BrandliftStudy $study): array
    {
        $creatives = $study->creatives()->get()->filter(fn ($creative) => filled($creative->creative_html));

        if ($creatives->isNotEmpty()) {
            return $creatives
                ->mapWithKeys(fn ($creative) => [($creative->variant_key ?: "Q{$creative->question_number}") => $creative->creative_html])
                ->all();
        }

        // Studies saved before every variant was persisted only kept the first creative on their questions.
        return $study->questions()->get()
            ->filter(fn ($question) => filled($question->creative_html))
            ->mapWithKeys(fn ($question) => ["Q{$question->question_number}" => $question->creative_html])
            ->all();
    }

    /**
     * @param  array<string, string>  $files  Entry name => contents
     */
    private function writeZip(string $path, array $files): void
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Could not create zip file: {$path}");
        }

        foreach ($files as $name => $contents) {
            $zip->addFromString($name, $contents);
        }

        $zip->close();
    }

    private function tempPath(): string
    {
        $directory = storage_path('app/temp');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        return $directory.'/'.Str::uuid().'.zip';
    }
}
