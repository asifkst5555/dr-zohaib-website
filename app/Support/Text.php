<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Text
{
    /** Escape a heading and wrap the highlighted part in <em> (copper italic). */
    public static function emphasize(?string $text, ?string $em = null): HtmlString
    {
        $safe = e((string) $text);
        if ($em && Str::contains((string) $text, $em)) {
            $safeEm = e($em);
            $pos = strrpos($safe, $safeEm);
            $safe = substr_replace($safe, '<em>'.$safeEm.'</em>', $pos, strlen($safeEm));
        }

        return new HtmlString($safe);
    }

    /** "one item per line" textarea → array of non-empty trimmed lines. */
    public static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $text)), fn ($l) => $l !== ''));
    }

    /** "A | B | C" lines → arrays of trimmed parts. */
    public static function rows(?string $text): array
    {
        return array_map(fn ($l) => array_map('trim', explode('|', $l)), self::lines($text));
    }

    /** List of {title,text} arrays → editable "Title | Text" textarea value, and back. */
    public static function pairsToText(?array $pairs): string
    {
        return collect($pairs ?? [])->map(fn ($p) => trim(($p['title'] ?? '').' | '.($p['text'] ?? ''), ' |'))->implode("\n");
    }

    public static function textToPairs(?string $text): ?array
    {
        $rows = array_map(fn ($r) => ['title' => $r[0], 'text' => $r[1] ?? ''], self::rows($text));

        return $rows ?: null;
    }

    public static function textToList(?string $text): ?array
    {
        return self::lines($text) ?: null;
    }

    public static function whatsappUrl(?string $number, string $message): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $number);

        return $digits ? 'https://wa.me/'.$digits.'?text='.rawurlencode($message) : null;
    }

    public static function telHref(?string $number): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $number);
    }
}
