<x-layouts::app :title="__('Přidat předměty')">
    <div class="mx-auto max-w-3xl p-6">
        <a href="{{ route('admin.predmety.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white">
            <flux:icon name="arrow-left" class="size-4" />
            Zpět na předměty
        </a>

        <flux:heading size="xl" class="mb-2 mt-4">Přidat předměty</flux:heading>
        <flux:text class="mb-6">
            Zkopíruj seznam předmětů z InSISu a vlož ho sem, každý předmět je na samostatném řádku.
            Funguje i ruční zápis, například 4IT101 Podniková informatika.
            Když předmět se stejným kódem už existuje, aktualizuje se jen jeho název.
        </flux:text>

        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800 dark:bg-red-900/40 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.predmety.store') }}" class="space-y-4">
            @csrf

            <div class="flex flex-col gap-2">
                <flux:label for="predmety">Předměty</flux:label>
                <flux:textarea id="predmety" name="predmety" rows="15" required class="font-mono" placeholder="4IT101 Podniková informatika">{{ old('predmety') }}</flux:textarea>
                <x-chyba-pole pole="predmety" />
            </div>

            <div class="flex justify-end gap-2">
                <flux:button variant="ghost" :href="route('admin.predmety.index')" wire:navigate>Zrušit</flux:button>
                <flux:button type="submit" variant="primary" icon="plus">Přidat předměty</flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
