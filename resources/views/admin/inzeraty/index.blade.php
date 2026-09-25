<x-layouts::app :title="__('Administrace inzerátů')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Administrace inzerátů</flux:heading>
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-lime-100 px-4 py-3 text-sm text-lime-800 dark:bg-lime-900/40 dark:text-lime-300">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.inzeraty.index') }}" class="mb-6 flex items-center gap-2">
            <flux:input type="text" name="search" value="{{ $search }}" icon="magnifying-glass" placeholder="Hledat podle názvu inzerátu…" class="max-w-sm" />
            <flux:button type="submit">Hledat</flux:button>
            @if ($search)
                <flux:button variant="ghost" :href="route('admin.inzeraty.index')" wire:navigate>Vymazat</flux:button>
            @endif
        </form>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Název</flux:table.column>
                <flux:table.column>Majitel</flux:table.column>
                <flux:table.column>Cena</flux:table.column>
                <flux:table.column>Stav učebnice</flux:table.column>
                <flux:table.column>Stav inzerátu</flux:table.column>
                <flux:table.column>Vytvořeno</flux:table.column>
                <flux:table.column>Akce</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($inzeraty as $inzerat)
                    <flux:table.row>
                        <flux:table.cell>{{ $inzerat->nazev }}</flux:table.cell>
                        <flux:table.cell>{{ $inzerat->user->name }}</flux:table.cell>
                        <flux:table.cell>{{ number_format($inzerat->cena, 0, ',', ' ') }} Kč</flux:table.cell>
                        <flux:table.cell>{{ $inzerat->stav_ucebnice ?? '—' }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$inzerat->stav_inzeratu === 'aktivni' ? 'lime' : 'zinc'" size="sm">
                                {{ $inzerat->stav_inzeratu }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $inzerat->created_at->format('d.m.Y') }}</flux:table.cell>
                        <flux:table.cell>
                            <form method="POST" action="{{ route('inzeraty.destroy', $inzerat) }}" onsubmit="return confirm('Opravdu smazat tento inzerát? Tuto akci nelze vrátit.')">
                                @csrf
                                @method('DELETE')
                                <flux:button type="submit" size="sm" variant="danger">Smazat</flux:button>
                            </form>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="7">Žádné inzeráty.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts::app>
