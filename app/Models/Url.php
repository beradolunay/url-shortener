<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Url extends Model
{
    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
        'clicks',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateShortCode(): string
    {
        do {
            $code = strtoupper(Str::random(4) . '-' . Str::random(4));
        } while (self::where('short_code', $code)->exists());

        return $code;
    }
}
