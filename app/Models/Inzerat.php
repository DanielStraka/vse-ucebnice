<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Inzerat extends Model
{
    public const STAVY_UCEBNICE = [
        'nova' => 'Nová',
        'jako nova' => 'Jako nová',
        'pouzita' => 'Použitá',
        'opotrebovana' => 'Opotřebovaná',
    ];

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

    /**
     * @return HasOne<Fotografie, $this>
     */
    public function obalka(): HasOne
    {
        return $this->hasOne(Fotografie::class)->ofMany('poradi', 'min');
    }

    /**
     * @return Attribute<string, never>
     */
    protected function stavUcebniceLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => self::STAVY_UCEBNICE[$this->stav_ucebnice ?? ''] ?? 'Stav neuveden',
        );
    }

    /**
     * @param  Builder<Inzerat>  $query
     */
    public function scopeVerejne(Builder $query): void
    {
        $query->where('stav_inzeratu', 'aktivni')
            ->whereHas('user', fn ($uzivatel) => $uzivatel->where('stav_uctu', 'aktivni'));
    }
}
