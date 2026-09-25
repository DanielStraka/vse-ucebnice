<x-layouts::app :title="__('Administrace předmětů')">
    <div class="p-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <flux:heading size="xl">Administrace předmětů</flux:heading>
            <div class="flex flex-wrap items-center gap-2">
                <flux:button variant="primary" icon="plus" :href="route('admin.predmety.create')" wire:navigate>
                    Přidat předměty
                </flux:button>
                <form method="POST" action="{{ route('admin.predmety.smazat-nepouzite') }}" onsubmit="return confirm('Opravdu smazat všechny předměty bez inzerátů (celkem {{ $pocetNepouzitych }})? Tuto akci nelze vrátit.')">
                @csrf
                @method('DELETE')
                <flux:button type="submit" variant="danger" icon="trash" :disabled="$pocetNepouzitych === 0">
                    Smazat nepoužité ({{ $pocetNepouzitych }})
                </flux:button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-lg bg-lime-100 px-4 py-3 text-sm text-lime-800 dark:bg-lime-900/40 dark:text-lime-300">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800 dark:bg-red-900/40 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.predmety.index') }}" class="mb-6 flex items-center gap-2">
            <flux:input type="text" name="search" value="{{ $search }}" icon="magnifying-glass" placeholder="Hledat podle kódu nebo názvu…" class="max-w-sm" />
            <flux:button type="submit">Hledat</flux:button>
            @if ($search)
                <flux:button variant="ghost" :href="route('admin.predmety.index')" wire:navigate>Vymazat</flux:button>
            @endif
        </form>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Kód předmětu</flux:table.column>
                <flux:table.column>Název předmětu</flux:table.column>
                <flux:table.column>Počet inzerátů</flux:table.column>
                <flux:table.column>Akce</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($predmety as $predmet)
                    <flux:table.row>
                        <flux:table.cell>{{ $predmet->kod_predmetu }}</flux:table.cell>
                        <flux:table.cell>{{ $predmet->nazev_predmetu }}</flux:table.cell>
                        <flux:table.cell>{{ $predmet->inzeraty_count }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($predmet->inzeraty_count === 0)
                                <form method="POST" action="{{ route('admin.predmety.destroy', $predmet) }}" onsubmit="return confirm('Opravdu smazat tento předmět?')">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button type="submit" variant="danger" size="sm">Smazat</flux:button>
                                </form>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4">Žádné předměty.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts::app>
