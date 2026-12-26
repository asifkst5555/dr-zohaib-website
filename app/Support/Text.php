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

    /**
     * Treatment groups ↔ textarea. A line starting with # opens a group: "# Title | icon | Text";
     * the lines below it are its treatments: "Title | Text | link | icon".
     */
    public static function textToGroups(?string $text): ?array
    {
        $groups = [];
        foreach (self::rows($text) as $row) {
            if (str_starts_with($row[0], '#')) {
                $groups[] = ['title' => trim($row[0], '# '), 'icon' => $row[1] ?? '', 'text' => $row[2] ?? '', 'items' => []];
            } elseif ($groups) {
                $groups[array_key_last($groups)]['items'][] = ['title' => $row[0], 'text' => $row[1] ?? '', 'link' => $row[2] ?? '', 'icon' => $row[3] ?? ''];
            }
        }

        return $groups ?: null;
    }

    public static function groupsToText(?array $groups): string
    {
        return collect($groups ?? [])->map(fn ($g) => collect(['# '.$g['title'].' | '.$g['icon'].' | '.$g['text']])
            ->concat(array_map(fn ($i) => implode(' | ', [$i['title'], $i['text'], $i['link'], $i['icon']]), $g['items']))->implode("\n"))->implode("\n");
    }

    /**
     * Split a list into parts. An item starting with # ("# Shoulder") names the part that follows it.
     * A list without names comes back as one part with an empty name.
     */
    public static function parts(?array $items): array
    {
        $parts = [];
        $name = '';
        foreach ($items ?? [] as $item) {
            $title = is_array($item) ? $item['title'] : $item;
            if (str_starts_with($title, '#')) {
                $name = trim($title, '# ');
            } else {
                $parts[$name][] = $item;
            }
        }

        return $parts;
    }

    public static function textToList(?string $text): ?array
    {
        return self::lines($text) ?: null;
    }

    /** wa.me needs the country code: 0300 1234567 and 0092 300 1234567 both become 923001234567. */
    public static function whatsappUrl(?string $number, string $message): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $number);
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '92'.substr($digits, 1);
        }

        return $digits ? 'https://wa.me/'.$digits.'?text='.rawurlencode($message) : null;
    }

    public static function telHref(?string $number): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $number);
    }
}
