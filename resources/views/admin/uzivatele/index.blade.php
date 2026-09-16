<x-layouts::app :title="__('Administrace uživatelů')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Administrace uživatelů</flux:heading>

        <form method="GET" action="{{ route('admin.uzivatele.index') }}" class="mb-6 flex items-center gap-2">
            <flux:input type="text" name="search" value="{{ $search }}" icon="magnifying-glass" placeholder="Hledat podle jména nebo e-mailu…" class="max-w-sm" />
            <flux:button type="submit">Hledat</flux:button>
            @if ($search)
                <flux:button variant="ghost" :href="route('admin.uzivatele.index')" wire:navigate>Vymazat</flux:button>
            @endif
        </form>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Jméno</flux:table.column>
                <flux:table.column>E-mail</flux:table.column>
                <flux:table.column>Role</flux:table.column>
                <flux:table.column>Stav účtu</flux:table.column>
                <flux:table.column>Akce</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($uzivatele as $uzivatel)
                    <flux:table.row>
                        <flux:table.cell>{{ $uzivatel->name }}</flux:table.cell>
                        <flux:table.cell>{{ $uzivatel->email }}</flux:table.cell>
                        <flux:table.cell>{{ $uzivatel->role }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$uzivatel->stav_uctu === 'aktivni' ? 'lime' : 'red'" size="sm">
                                {{ $uzivatel->stav_uctu === 'aktivni' ? 'Aktivní' : 'Zablokovaný' }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($uzivatel->stav_uctu === 'aktivni')
                                <flux:button variant="danger" size="sm">Zablokovat</flux:button>
                            @else
                                <flux:button variant="filled" size="sm">Odblokovat</flux:button>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5">Žádní uživatelé.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts::app>
