<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800">
<flux:header container class="border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
    <flux:sidebar.toggle class="me-2 lg:hidden" icon="bars-2" inset="left" />

    <x-app-logo href="{{ route('home') }}" wire:navigate />

    <flux:navbar class="-mb-px ms-4 max-lg:hidden">
        <flux:navbar.item :href="route('inzeraty.index')" wire:navigate>Inzeráty</flux:navbar.item>
        <flux:navbar.item :href="route('home').'#jak-to-funguje'">Jak to funguje</flux:navbar.item>
        <flux:navbar.item :href="route('o-nas')" wire:navigate>O nás</flux:navbar.item>
    </flux:navbar>

    <flux:spacer />

    <div class="flex items-center gap-2">
        @guest
            <flux:button :href="route('login')" variant="ghost" wire:navigate>{{ __('Log in') }}</flux:button>
            <flux:button :href="route('register')" wire:navigate class="max-sm:hidden">{{ __('Sign up') }}</flux:button>
        @endguest

        <flux:button :href="route('inzeraty.create')" variant="primary" icon="plus" wire:navigate class="max-sm:hidden">
            Vytvořit inzerát
        </flux:button>

        @auth
            <flux:dropdown position="bottom" align="end">
                <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

                <flux:menu>
                    <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                        <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />
                        <div class="grid flex-1 text-start text-sm leading-tight">
                            <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                            <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                        </div>
                    </div>

                    <flux:menu.separator />

                    <flux:menu.item :href="route('moje-ucebnice.index')" icon="book-open" wire:navigate>
                        {{ __('Moje inzeráty') }}
                    </flux:menu.item>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer" data-test="logout-button">
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        @endauth
    </div>
</flux:header>


<flux:sidebar collapsible="mobile" sticky class="border-e border-zinc-200 bg-zinc-50 lg:hidden dark:border-zinc-700 dark:bg-zinc-900">
    <flux:sidebar.header>
        <x-app-logo :sidebar="true" href="{{ route('home') }}" wire:navigate />
        <flux:sidebar.collapse class="lg:hidden" />
    </flux:sidebar.header>

    <flux:sidebar.nav>
        <flux:button variant="primary" icon="plus" :href="route('inzeraty.create')" wire:navigate class="my-2 w-full">
            Vytvořit inzerát
        </flux:button>
        <flux:sidebar.item icon="squares-2x2" :href="route('inzeraty.index')" wire:navigate>Inzeráty</flux:sidebar.item>
        <flux:sidebar.item icon="question-mark-circle" :href="route('home').'#jak-to-funguje'">Jak to funguje</flux:sidebar.item>
        <flux:sidebar.item icon="information-circle" :href="route('o-nas')" wire:navigate>O nás</flux:sidebar.item>
    </flux:sidebar.nav>

    <flux:spacer />

    @guest
        <div class="flex flex-col gap-2">
            <flux:button :href="route('login')" wire:navigate class="w-full">{{ __('Log in') }}</flux:button>
            <flux:button :href="route('register')" variant="primary" wire:navigate class="w-full">{{ __('Sign up') }}</flux:button>
        </div>
    @endguest
</flux:sidebar>

<flux:main class="p-0!">
    {{ $slot }}
</flux:main>

<x-paticka container />

@persist('toast')
<flux:toast.group>
    <flux:toast />
</flux:toast.group>
@endpersist

@fluxScripts
</body>
</html>
