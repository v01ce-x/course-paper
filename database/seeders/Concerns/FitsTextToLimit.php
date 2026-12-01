<?php

namespace Database\Seeders\Concerns;

trait FitsTextToLimit
{
    /**
     * Обрезает строку до лимита колонки по границе последнего законченного предложения или слова.
     */
    protected function fitToLimit(string $text, int $limit = 255): string
    {
        if (mb_strlen($text, 'UTF-8') <= $limit) {
            return $text;
        }

        $slice = mb_substr($text, 0, $limit, 'UTF-8');
        $lastDot = mb_strrpos($slice, '.', 0, 'UTF-8');
        $lastExcl = mb_strrpos($slice, '!', 0, 'UTF-8');
        $lastQuest = mb_strrpos($slice, '?', 0, 'UTF-8');

        $sentenceEnd = max(
            $lastDot === false ? -1 : $lastDot,
            $lastExcl === false ? -1 : $lastExcl,
            $lastQuest === false ? -1 : $lastQuest
        );

        if ($sentenceEnd >= (int) ($limit * 0.8)) {
            return mb_substr($slice, 0, $sentenceEnd + 1, 'UTF-8');
        }

        $trimmed = mb_substr($text, 0, $limit - 1, 'UTF-8');
        $lastSpace = mb_strrpos($trimmed, ' ', 0, 'UTF-8');

        if ($lastSpace !== false && $lastSpace > 0) {
            $trimmed = mb_substr($trimmed, 0, $lastSpace, 'UTF-8');
        }

        return rtrim($trimmed, " ,;:-") . '…';
    }
}
