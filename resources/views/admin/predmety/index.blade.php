<x-layouts::app :title="__('Administrace předmětů')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Administrace předmětů</flux:heading>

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
