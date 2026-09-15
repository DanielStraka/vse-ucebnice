<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inzerat extends Model
{
    protected $table = 'inzeraty';

    protected $fillable = [
        'user_id',
        'nazev',
        'popis',
        'cena',
        'stav_ucebnice',
        'stav_inzeratu',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Fotografie, $this>
     */
    public function fotografie(): HasMany
    {
        return $this->hasMany(Fotografie::class);
    }

    /**
     * @return BelongsToMany<Predmet, $this>
     */
    public function predmety(): BelongsToMany
    {
        return $this->belongsToMany(Predmet::class, 'inzerat_predmet')->withTimestamps();
    }
}
