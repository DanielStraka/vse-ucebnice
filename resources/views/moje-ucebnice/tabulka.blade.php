@if ($inzeraty->isEmpty())
    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $prazdnyText }}</p>
@else
    <flux:table class="table-fixed">
    <flux:table.columns>
        <flux:table.column class="w-24">Fotka</flux:table.column>
        <flux:table.column>Název</flux:table.column>
        <flux:table.column class="w-28">Cena</flux:table.column>
        <flux:table.column class="w-28">Stav</flux:table.column>
        <flux:table.column class="w-96">Akce</flux:table.column>
    </flux:table.columns>

    <flux:table.rows>
        @foreach ($inzeraty as $inzerat)
            <flux:table.row>
                <flux:table.cell>
                    <img
                        src="{{ $inzerat->obalka ? $inzerat->obalka->url : asset('images/placeholder-ucebnice.svg') }}"
                        alt="{{ $inzerat->nazev }}"
                        class="size-16 rounded-lg object-cover"
                        onerror="this.onerror = null; this.src = '{{ asset('images/placeholder-ucebnice.svg') }}'"
                    >
                </flux:table.cell>
                <flux:table.cell class="truncate">
                    <a href="{{ route('inzeraty.show', $inzerat) }}" wire:navigate class="font-medium hover:underline">{{ $inzerat->nazev }}</a>
                </flux:table.cell>
                <flux:table.cell>{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</flux:table.cell>
                <flux:table.cell>
                    <flux:badge :color="$inzerat->stav_inzeratu === 'aktivni' ? 'lime' : 'zinc'" size="sm">
                        {{ $inzerat->stav_inzeratu === 'aktivni' ? 'Aktivní' : 'Prodané' }}
                    </flux:badge>
                </flux:table.cell>
                <flux:table.cell>
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:button size="sm" variant="ghost" :href="route('inzeraty.edit', $inzerat)" wire:navigate>Upravit</flux:button>

                        <form method="POST" action="{{ route('moje-ucebnice.stav', $inzerat) }}">
                            @csrf
                            @method('PATCH')
                            <flux:button type="submit" size="sm">
                                {{ $inzerat->stav_inzeratu === 'aktivni' ? 'Označit jako prodané' : 'Označit jako aktivní' }}
                            </flux:button>
                        </form>
                        <form method="POST" action="{{ route('inzeraty.destroy', $inzerat) }}" onsubmit="return confirm('Opravdu smazat tento inzerát? Tuto akci nelze vrátit.')">
                            @csrf
                            @method('DELETE')
                            <flux:button size="sm" type="submit" variant="danger">Smazat</flux:button>
                        </form>
                    </div>
                </flux:table.cell>
            </flux:table.row>
        @endforeach
    </flux:table.rows>
</flux:table>
@endif
