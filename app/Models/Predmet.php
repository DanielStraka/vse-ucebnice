<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /**
     * Předměty, ke kterým existuje aspoň jeden veřejný inzerát, i s počtem inzerátů.
     *
     * @param  Builder<Predmet>  $query
     */
    public function scopeNabizene(Builder $query): void
    {
        $verejneInzeraty = Inzerat::query()->verejne()->select('inzeraty.id');

        $query
            ->whereHas('inzeraty', fn (Builder $inzerat) => $inzerat->whereIn('inzeraty.id', $verejneInzeraty))
            ->withCount(['inzeraty' => fn (Builder $inzerat) => $inzerat->whereIn('inzeraty.id', $verejneInzeraty)])
            ->orderBy('kod_predmetu');
    }
}
