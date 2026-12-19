<?php

namespace App\Support;

use Illuminate\Support\Str;

class SeoDefaults
{
    public const TITLE_LIMIT = 60;

    public const DESCRIPTION_LIMIT = 160;

    public static function metaTitle(?string $title): string
    {
        $title = self::collapseWhitespace($title);

        if ($title === '') {
            return '';
        }

        if (Str::contains(Str::lower($title), 'alenkosa')) {
            return Str::limit($title, self::TITLE_LIMIT, '', preserveWords: true);
        }

        $suffix = ' | Alenkosa';

        if (Str::length($title.$suffix) <= self::TITLE_LIMIT) {
            return $title.$suffix;
        }

        return Str::limit($title, self::TITLE_LIMIT, '', preserveWords: true);
    }

    public static function metaDescription(?string $summary, ?string $body = null): string
    {
        $summary = self::collapseWhitespace($summary);
        $body = self::plainText($body);

        if ($summary !== '' && $body !== '' && Str::startsWith(Str::lower($body), Str::lower($summary))) {
            $summary = '';
        }

        $text = trim($summary.' '.$body);

        if ($text === '') {
            return '';
        }

        return Str::limit($text, self::DESCRIPTION_LIMIT, '', preserveWords: true);
    }

    public static function fill(?string $current, string $fallback): string
    {
        return trim((string) $current) !== '' ? (string) $current : $fallback;
    }

    private static function plainText(?string $markdown): string
    {
        $text = (string) $markdown;
        $text = preg_replace('/```.*?```/s', ' ', $text) ?? '';
        $text = preg_replace('/!\[([^\]]*)\]\([^)]*\)/', '$1', $text) ?? '';
        $text = preg_replace('/\[([^\]]+)\]\([^)]*\)/', '$1', $text) ?? '';
        $text = preg_replace('/^\s{0,3}(#{1,6}|[-*+]|\d+\.)\s+/m', '', $text) ?? '';
        $text = preg_replace('/[`*_~>#]/', '', $text) ?? '';
        $text = strip_tags($text);

        return self::collapseWhitespace($text);
    }

    private static function collapseWhitespace(?string $value): string
    {
        $value = preg_replace('/\s+/u', ' ', (string) $value) ?? '';

        return trim($value);
    }
}
