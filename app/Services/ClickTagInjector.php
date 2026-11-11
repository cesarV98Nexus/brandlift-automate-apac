<?php

namespace App\Services;

/**
 * Adds the `clickTag` declaration and click handler that CM360 and the DSP
 * audits expect in HTML5 creatives.
 */
class ClickTagInjector
{
    private const HANDLER = 'function handleClick(){window.open(clickTag,"_blank");}';

    public function inject(string $html, ?string $clickUrl = null): string
    {
        if ($this->isInjected($html)) {
            return $html;
        }

        $clickUrl ??= config('brandlift.click_url');
        $script = '<script type="text/javascript">var clickTag = "'.$clickUrl.'";'.self::HANDLER.'</script>';

        if (stripos($html, '<head>') !== false) {
            $html = str_ireplace('<head>', '<head>'.$script, $html);
        } else {
            $html = $script.$html;
        }

        // Survey creatives already use onclick on their answers, so the body handler is only added to creatives without one.
        if (stripos($html, 'onclick') === false && stripos($html, '<body') !== false) {
            $html = preg_replace('/<body([^>]*)>/i', '<body$1 onclick="handleClick()">', $html, 1);
        }

        return $html;
    }

    public function isInjected(string $html): bool
    {
        return str_contains($html, self::HANDLER);
    }
}
