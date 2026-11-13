<?php

namespace App\Livewire;

use App\Models\Inzerat;
use App\Models\Predmet;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class VypisInzeratu extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $hledat = '';

    /** @var array<int, string> */
    #[Url]
    public array $predmety = [];

    /** @var array<int, string> */
    #[Url]
    public array $stavy = [];

    #[Url(as: 'od', except: '')]
    public string $cenaOd = '';

    #[Url(as: 'do', except: '')]
    public string $cenaDo = '';

    #[Url(except: 'vse')]
    public string $zverejneno = 'vse';

    #[Url(except: 'nejnovejsi')]
    public string $razeni = 'nejnovejsi';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function zrusitFiltry(): void
    {
        $this->reset('hledat', 'predmety', 'stavy', 'cenaOd', 'cenaDo', 'zverejneno');
        $this->resetPage();
    }

    public function odebratPredmet(string $kod): void
    {
        $this->predmety = array_values(array_diff($this->predmety, [$kod]));
        $this->resetPage();
    }

    public function odebratStav(string $stav): void
    {
        $this->stavy = array_values(array_diff($this->stavy, [$stav]));
        $this->resetPage();
    }

    #[Computed]
    public function jeFiltrovano(): bool
    {
        return $this->hledat !== ''
            || $this->predmety !== []
            || $this->stavy !== []
            || $this->cenaOd !== ''
            || $this->cenaDo !== ''
            || $this->zverejneno !== 'vse';
    }

    /**
     * @return Collection<int, Predmet>
     */
    #[Computed]
    public function nabidkaPredmetu(): Collection
    {
        $verejneInzeraty = Inzerat::query()->verejne()->select('inzeraty.id');

        return Predmet::query()
            ->whereHas('inzeraty', fn (Builder $inzerat) => $inzerat->whereIn('inzeraty.id', $verejneInzeraty))
            ->withCount(['inzeraty' => fn (Builder $inzerat) => $inzerat->whereIn('inzeraty.id', $verejneInzeraty)])
            ->orderBy('kod_predmetu')
            ->get();
    }

    public function render(): View
    {
        $hledat = trim($this->hledat);

        $zverejnenoOd = match ($this->zverejneno) {
            'dnes' => now()->startOfDay(),
            'tyden' => now()->subWeek(),
            'mesic' => now()->subMonth(),
            default => null,
        };

        $inzeraty = Inzerat::query()
            ->verejne()
            ->with(['user', 'obalka'])
            ->when($hledat !== '', fn ($query) => $query->where('nazev', 'like', "%{$hledat}%"))
            ->when($this->predmety !== [], fn ($query) => $query->whereHas('predmety', fn ($predmet) => $predmet->whereIn('kod_predmetu', $this->predmety)))
            ->when($this->stavy !== [], fn ($query) => $query->whereIn('stav_ucebnice', $this->stavy))
            ->when(is_numeric($this->cenaOd), fn ($query) => $query->where('cena', '>=', (float) $this->cenaOd))
            ->when(is_numeric($this->cenaDo), fn ($query) => $query->where('cena', '<=', (float) $this->cenaDo))
            ->when($zverejnenoOd !== null, fn ($query) => $query->where('created_at', '>=', $zverejnenoOd))
            ->when($this->razeni === 'nejlevnejsi', fn ($query) => $query->orderBy('cena'))
            ->when($this->razeni === 'nejdrazsi', fn ($query) => $query->orderByDesc('cena'))
            ->latest()
            ->orderByDesc('id')
            ->paginate(24);

        return view('livewire.vypis-inzeratu', [
            'inzeraty' => $inzeraty,
        ]);
    }
}
