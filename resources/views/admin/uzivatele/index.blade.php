<x-layouts::app :title="__('Administrace uživatelů')">
    <div class="p-6">
        <flux:heading size="xl" class="mb-6">Administrace uživatelů</flux:heading>

        @if (session('status'))
            <div class="mb-6 rounded-lg bg-lime-100 px-4 py-3 text-sm text-lime-800 dark:bg-lime-900/40 dark:text-lime-300">
                {{ session('status') }}
            </div>
        @endif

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
                        <flux:table.cell>
                            @if ($uzivatel->jeAdministrator())
                                <flux:badge color="blue" size="sm">Administrátor</flux:badge>
                            @else
                                Uživatel
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge :color="$uzivatel->jeZablokovany() ? 'red' : 'lime'" size="sm">
                                {{ $uzivatel->jeZablokovany() ? 'Zablokovaný' : 'Aktivní' }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($uzivatel->is(auth()->user()))
                                    <flux:text class="text-sm">To jsi ty</flux:text>
                                @endif

                                @can('zablokovat', $uzivatel)
                                    <form method="POST" action="{{ route('admin.uzivatele.stav', $uzivatel) }}" onsubmit="return confirm('{{ $uzivatel->jeZablokovany() ? 'Opravdu odblokovat tohoto uživatele?' : 'Opravdu zablokovat tohoto uživatele? Nebude se moci přihlásit a jeho inzeráty se skryjí.' }}')">
                                        @csrf
                                        @method('PATCH')
                                        <flux:button type="submit" size="sm" :variant="$uzivatel->jeZablokovany() ? 'filled' : 'danger'">
                                            {{ $uzivatel->jeZablokovany() ? 'Odblokovat' : 'Zablokovat' }}
                                        </flux:button>
                                    </form>
                                @endcan

                                @can('zmenitRoli', $uzivatel)
                                    <form method="POST" action="{{ route('admin.uzivatele.role', $uzivatel) }}" onsubmit="return confirm('{{ $uzivatel->jeAdministrator() ? 'Opravdu odebrat tomuto uživateli roli administrátora?' : 'Opravdu udělat tohoto uživatele administrátorem?' }}')">
                                        @csrf
                                        @method('PATCH')
                                        <flux:button type="submit" size="sm" variant="ghost">
                                            {{ $uzivatel->jeAdministrator() ? 'Odebrat administrátora' : 'Udělat administrátorem' }}
                                        </flux:button>
                                    </form>
                                @endcan
                            </div>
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
