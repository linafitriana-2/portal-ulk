<?php

namespace App\Support;

class Text
{
    /**
     * @return array<int, string>
     */
    public static function lines(?string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $value) ?: [];

        return array_values(array_filter(
            array_map('trim', $lines),
            fn (string $line): bool => $line !== ''
        ));
    }

    /**
     * Parse lines formatted as "Label | Value".
     *
     * @return array<int, array{label: string, value: string}>
     */
    public static function pairs(?string $value): array
    {
        $pairs = [];

        foreach (self::lines($value) as $line) {
            $parts = array_map('trim', explode('|', $line, 2));

            if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
                $pairs[] = ['label' => $parts[0], 'value' => $parts[1]];
            }
        }

        return $pairs;
    }

    /**
     * @param  array<int, array{label?: string, value?: string}>  $pairs
     */
    public static function formatPairs(?array $pairs): string
    {
        return collect($pairs ?? [])
            ->filter(fn ($pair): bool => is_array($pair) && isset($pair['label'], $pair['value']))
            ->map(fn (array $pair): string => $pair['label'].' | '.$pair['value'])
            ->implode("\n");
    }
}
