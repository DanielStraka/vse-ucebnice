<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
