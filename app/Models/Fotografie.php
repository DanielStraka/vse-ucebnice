<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Fotografie extends Model
{
    protected $table = 'fotografie';

    protected $fillable = [
        'inzerat_id',
        'cesta_k_souboru',
        'poradi',
    ];

    /**
     * @return BelongsTo<Inzerat, $this>
     */
    public function inzerat(): BelongsTo
    {
        return $this->belongsTo(Inzerat::class);
    }

    /**
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn () => Storage::url($this->cesta_k_souboru),
        );
    }
}
