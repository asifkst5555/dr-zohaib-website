<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = ['from_path', 'to_path', 'status_code', 'hits', 'last_hit_at'];

    protected function casts(): array
    {
        return ['last_hit_at' => 'datetime'];
    }

    public static function normalize(string $path): string
    {
        $path = parse_url($path, PHP_URL_PATH) ?: '/';

        return '/'.trim($path, '/');
    }

    /**
     * Record a permanent redirect. Keeps redirects flat (no chains) and prevents loops.
     */
    public static function record(string $from, string $to, int $status = 301): ?self
    {
        $from = static::normalize($from);
        $to = static::normalize($to);
        if ($from === $to) {
            return null;
        }

        // The new destination must not itself redirect anywhere (prevents loops).
        static::where('from_path', $to)->delete();
        // Anything that pointed at the old path now points straight to the new one (prevents chains).
        static::where('to_path', $from)->update(['to_path' => $to]);

        return static::updateOrCreate(['from_path' => $from], ['to_path' => $to, 'status_code' => $status]);
    }
}
