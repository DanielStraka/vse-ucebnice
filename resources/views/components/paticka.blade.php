<flux:footer {{ $attributes->class('border-t border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900') }}>
    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1.5fr]">
        <div class="space-y-3">
            <x-app-logo href="{{ route('home') }}" wire:navigate />
            <flux:text class="max-w-xs">
                Bazar použitých učebnic pro studenty Vysoké školy ekonomické v Praze.
            </flux:text>
        </div>

        <nav aria-label="Odkazy v patičce" class="flex flex-col items-start gap-2 text-sm">
            <flux:heading level="2">Odkazy</flux:heading>
            <flux:link variant="subtle" :href="route('inzeraty.index')" wire:navigate>Inzeráty</flux:link>
            <flux:link variant="subtle" :href="route('inzeraty.create')" wire:navigate>Vytvořit inzerát</flux:link>
            <flux:link variant="subtle" :href="route('o-nas')" wire:navigate>O nás</flux:link>
        </nav>

        <div class="flex flex-col items-start gap-2 text-sm">
            <flux:heading level="2">Kontakt</flux:heading>
            <flux:text>Máte nápad na zlepšení nebo jste narazili na chybu? Napište mi.</flux:text>
            <flux:link :href="'mailto:'.config('app.contact_email')" :accent="false">
                {{ config('app.contact_email') }}
            </flux:link>
        </div>
    </div>

    <flux:separator class="my-8" />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <flux:text class="max-w-3xl">
            © {{ now()->year }} Daniel Straka. {{ config('app.name') }} je studentský projekt vytvořený v rámci bakalářské práce na Fakultě informatiky a statistiky VŠE. Nejde o oficiální službu Vysoké školy ekonomické v Praze.
        </flux:text>

        <div class="flex flex-wrap gap-4 text-sm">
            <flux:link variant="subtle" :href="route('ochrana-udaju')" wire:navigate>Ochrana osobních údajů</flux:link>
            <flux:link variant="subtle" :href="route('ochrana-udaju').'#cookies'">Cookies</flux:link>
        </div>
    </div>
</flux:footer>
