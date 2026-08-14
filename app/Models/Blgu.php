<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blgu extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lgu_id',
        'code',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function lgu(): BelongsTo
    {
        return $this->belongsTo(Lgu::class);
    }
}