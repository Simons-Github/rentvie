@props(['compact' => false])

<header {{ $attributes->merge(['class' => 'sticky top-0 z-30 border-b border-border bg-white/95 backdrop-blur']) }} x-data="{ open: false }">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
        <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-pine">{{ __('nav.brand') }}</a>

        @if (! $compact)
            <nav class="hidden items-center gap-6 text-sm font-medium md:flex" aria-label="{{ __('nav.primary') }}">
                <a href="{{ route('home') }}" @class(['text-pine' => request()->routeIs('home'), 'text-foreground hover:text-pine' => ! request()->routeIs('home')])>{{ __('nav.rooms') }}</a>
                <a href="{{ route('community.index') }}" @class(['text-pine' => request()->routeIs('community.*'), 'text-foreground hover:text-pine' => ! request()->routeIs('community.*')])>{{ __('nav.community') }}</a>
                @auth
                    <a href="{{ route('dashboard') }}" @class(['text-pine' => request()->routeIs('dashboard'), 'text-foreground hover:text-pine' => ! request()->routeIs('dashboard')])>{{ __('nav.my_applications') }}</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ url('/admin') }}" class="text-foreground hover:text-pine">{{ __('nav.admin') }}</a>
                    @endif
                @endauth
            </nav>

            <div class="hidden items-center gap-4 md:flex">
                <x-locale-switcher />
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex min-h-11 items-center gap-1 text-sm font-medium text-foreground hover:text-pine">
                                {{ Auth::user()->name }}
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('nav.profile') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('nav.log_out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-foreground hover:text-pine">{{ __('nav.log_in') }}</a>
                    @if (\App\Support\PortfolioDemo::registrationEnabled())
                        <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-full bg-pine px-4 text-sm font-semibold text-white hover:bg-pine-dark">{{ __('nav.create_account') }}</a>
                    @endif
                @endauth
            </div>

            <button
                type="button"
                class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full text-foreground md:hidden"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
            >
                <span class="sr-only">{{ __('nav.menu') }}</span>
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-cloak x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @else
            <x-locale-switcher />
        @endif
    </div>

    @if (! $compact)
        <div id="mobile-nav" x-cloak x-show="open" class="border-t border-border bg-white px-4 py-4 md:hidden">
            <nav class="flex flex-col gap-1 text-base font-medium" aria-label="{{ __('nav.primary') }}">
                <a href="{{ route('home') }}" class="flex min-h-11 items-center">{{ __('nav.rooms') }}</a>
                <a href="{{ route('community.index') }}" class="flex min-h-11 items-center">{{ __('nav.community') }}</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center">{{ __('nav.my_applications') }}</a>
                    <a href="{{ route('profile.edit') }}" class="flex min-h-11 items-center">{{ __('nav.profile') }}</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ url('/admin') }}" class="flex min-h-11 items-center">{{ __('nav.admin') }}</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex min-h-11 items-center">{{ __('nav.log_out') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex min-h-11 items-center">{{ __('nav.log_in') }}</a>
                    @if (\App\Support\PortfolioDemo::registrationEnabled())
                        <a href="{{ route('register') }}" class="mt-2 inline-flex min-h-11 items-center justify-center rounded-full bg-pine px-4 font-semibold text-white">{{ __('nav.create_account') }}</a>
                    @endif
                @endauth
                <div class="pt-3">
                    <x-locale-switcher />
                </div>
            </nav>
        </div>
    @endif
</header>
