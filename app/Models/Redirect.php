<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = ['from_path', 'to_path', 'status_code', 'hits'];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'hits' => 'integer',
        ];
    }

    public static function record(string $from, string $to, int $statusCode = 301): void
    {
        $from = '/'.ltrim($from, '/');
        $to = '/'.ltrim($to, '/');

        if ($from === $to) {
            return;
        }

        static::updateOrCreate(
            ['from_path' => $from],
            ['to_path' => $to, 'status_code' => $statusCode],
        );
    }
}
