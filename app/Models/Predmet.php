<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Predmet extends Model
{
    protected $table = 'predmety';

    protected $fillable = [
        'kod_predmetu',
        'nazev_predmetu',
    ];

    /**
     * @return BelongsToMany<Inzerat, $this>
     */
    public function inzeraty(): BelongsToMany
    {
        return $this->belongsToMany(Inzerat::class, 'inzerat_predmet')->withTimestamps();
    }
}
