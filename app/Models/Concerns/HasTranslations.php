<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function t(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute($field);

        if (is_array($value)) {
            return $value[$locale] ?? $value['id'] ?? null;
        }

        return $value;
    }

    public function translatedArray(string $field, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute($field);

        if (! is_array($value)) {
            return [];
        }

        if (array_key_exists($locale, $value)) {
            return (array) $value[$locale];
        }

        return (array) ($value['id'] ?? $value);
    }
}
