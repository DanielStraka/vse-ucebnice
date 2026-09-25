<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800">
<flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
    <flux:sidebar.header>
        <x-app-logo :sidebar="true" href="{{ route('home') }}" wire:navigate />
        <flux:sidebar.collapse class="lg:hidden" />
    </flux:sidebar.header>

    <flux:sidebar.nav>
        <flux:sidebar.group :heading="__('Platform')" class="grid">
            <flux:button variant="primary" icon="plus" :href="route('inzeraty.create')" wire:navigate class="my-2 w-full">
                {{ __('Vytvořit inzerát') }}
            </flux:button>

            <flux:sidebar.item icon="home" :href="route('home')" :current="request()->routeIs('home')" wire:navigate>
                {{ __('Hlavní stránka') }}
            </flux:sidebar.item>

            <flux:sidebar.item icon="book-open" :href="route('moje-ucebnice.index')" :current="request()->routeIs('moje-ucebnice.*')" wire:navigate>
                {{ __('Moje inzeráty') }}
            </flux:sidebar.item>
        </flux:sidebar.group>

        @auth
            @if (auth()->user()->role === 'administrator')
                <flux:sidebar.group :heading="__('Administrace')" class="grid">
                    <flux:sidebar.item icon="users" :href="route('admin.uzivatele.index')" :current="request()->routeIs('admin.uzivatele.index')" wire:navigate>
                        {{ __('Uživatelé') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="tag" :href="route('admin.inzeraty.index')" :current="request()->routeIs('admin.inzeraty.index')" wire:navigate>
                        {{ __('Inzeráty') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="academic-cap" :href="route('admin.predmety.index')" :current="request()->routeIs('admin.predmety.index')" wire:navigate>
                        {{ __('Předměty') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            @endif
        @endauth
    </flux:sidebar.nav>

    <flux:spacer />

    <flux:sidebar.nav>
        <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
            {{ __('Repository') }}
        </flux:sidebar.item>

        <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
            {{ __('Documentation') }}
        </flux:sidebar.item>
    </flux:sidebar.nav>

    @auth
        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
    @else
        <div class="hidden lg:flex items-center gap-2 p-4">
            <flux:button :href="route('login')" wire:navigate class="w-full">{{ __('Log in') }}</flux:button>
            <flux:button :href="route('register')" variant="primary" wire:navigate class="w-full">{{ __('Sign up') }}</flux:button>
        </div>
    @endauth
</flux:sidebar>

<!-- Mobile User Menu -->
<flux:header class="lg:hidden">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <flux:spacer />

    @auth
        <flux:dropdown position="top" align="end">
            <flux:profile
                :initials="auth()->user()->initials()"
                icon-trailing="chevron-down"
            />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar
                                :name="auth()->user()->name"
                                :initials="auth()->user()->initials()"
                            />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item
                        as="button"
                        type="submit"
                        icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer"
                        data-test="logout-button"
                    >
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    @else
        <flux:button :href="route('login')" size="sm" wire:navigate>{{ __('Log in') }}</flux:button>
    @endauth
</flux:header>

{{ $slot }}

@persist('toast')
<flux:toast.group>
    <flux:toast />
</flux:toast.group>
@endpersist

@fluxScripts
</body>
</html>
