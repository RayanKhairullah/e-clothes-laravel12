<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800">
<flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 lg:dark:bg-zinc-900/50">
    <flux:sidebar.toggle class="lg:hidden" icon="x-mark"/>

    <a href="{{ route('home') }}" class="mr-5 flex items-center space-x-2">
        <x-app-logo class="size-8"></x-app-logo>
    </a>

    <div>
        <flux:button href="{{ route('home') }}" icon="arrow-left" size="sm" variant="ghost">
            {{ __('global.go_to_frontend') }}
        </flux:button>
    </div>

    <flux:navlist variant="outline">
        <flux:navlist.group heading="Platform" class="grid">
            <flux:navlist.item icon="home" :href="route('admin.index')" :current="request()->routeIs('admin.index')">Dashboard</flux:navlist.item>
            @can('view orders')
                <flux:navlist.item icon="chart-bar" :href="route('admin.reports.index')" :current="request()->routeIs('admin.reports.*')">Sales Reports</flux:navlist.item>
            @endcan
            @can('access pos')
                <flux:navlist.item icon="computer-desktop" :href="route('cashier.pos')" :current="request()->routeIs('cashier.pos')">
                    POS (Cashier)
                </flux:navlist.item>
            @endcan
        </flux:navlist.group>
        
        <flux:navlist.group heading="E-Commerce" class="grid">
            @can('view products')
                <flux:navlist.item icon="shopping-bag" :href="route('admin.products.index')" :current="request()->routeIs('admin.products.index')">
                    Products
                </flux:navlist.item>
            @endcan

            @can('view categories')
                <flux:navlist.item icon="tag" :href="route('admin.categories.index')" :current="request()->routeIs('admin.categories.index')">
                    Categories
                </flux:navlist.item>
            @endcan
            
            @can('create products')
                <flux:navlist.item icon="plus-circle" :href="route('admin.products.create')" :current="request()->routeIs('admin.products.create')">
                    Add Product
                </flux:navlist.item>
            @endcan

            @can('view users')
                <flux:navlist.item icon="users" :href="route('admin.customers.index')" :current="request()->routeIs('admin.customers.*')">
                    Customers
                </flux:navlist.item>
            @endcan
        </flux:navlist.group>
        
        <flux:navlist.group heading="Users" class="grid">
            @can('view users')
                <flux:navlist.item icon="user" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.*')">
                    {{ __('users.title') }}
                </flux:navlist.item>
            @endcan
            @can('view roles')
                <flux:navlist.item icon="shield-user" :href="route('admin.roles.index')" :current="request()->routeIs('admin.roles.*')">
                    {{ __('roles.title') }}
                </flux:navlist.item>
            @endcan
            @can('view permissions')
                <flux:navlist.item icon="shield-check" :href="route('admin.permissions.index')" :current="request()->routeIs('admin.permissions.*')">
                    {{ __('permissions.title') }}
                </flux:navlist.item>
            @endcan
        </flux:navlist.group>
    </flux:navlist>

    <flux:spacer/>

    @if (Session::has('admin_user_id'))
        <div class="py-2 flex items-center justify-center bg-zinc-100 dark:bg-zinc-600 dark:text-white mb-6 rounded">
            <form id="stop-impersonating" class="flex flex-col items-center gap-3" action="{{ route('impersonate.destroy') }}"
                  method="POST">
                @csrf
                @method('DELETE')
                <p class="text-xs">
                    {{ __('users.you_are_impersonating') }}:
                    <strong>{{ auth()->user()->name }}</strong>
                </p>
                <flux:button type="submit" size="sm" variant="danger" form="stop-impersonating" class="!w-full !flex !flex-row">
                    <div>
                        {{ __('users.stop_impersonating') }}
                    </div>
                </flux:button>
            </form>
        </div>
    @endif

    <flux:navlist variant="outline">
        <flux:navlist.item onclick="toggleTheme()" class="cursor-pointer">
            <div class="flex items-center gap-2">
                <svg id="sidebar-theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
                <svg id="sidebar-theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
                <span id="theme-text">Toggle Theme</span>
            </div>
        </flux:navlist.item>
    </flux:navlist>

    <flux:spacer/>

    @auth
        <!-- Desktop User Menu -->
        <flux:dropdown position="bottom" align="start">
            <flux:profile
                :name="auth()->user()->name"
                :initials="auth()->user()->initials()"
                icon-trailing="chevrons-up-down"
            />

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator/>

                <flux:menu.radio.group>
                    <flux:menu.item href="/settings/profile" icon="cog">{{ __('global.settings') }}</flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator/>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('global.log_out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    @endauth
</flux:sidebar>

<!-- Mobile User Menu -->
<flux:header class="lg:hidden">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left"/>

    <flux:spacer/>

    @auth
        <flux:dropdown position="top" align="end">
            <flux:profile
                :initials="auth()->user()->initials()"
                icon-trailing="chevron-down"
            />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator/>

                <flux:menu.radio.group>
                    <flux:menu.item href="/settings/profile" icon="cog">
                        {{ __('global.settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator/>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('global.log_out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    @endauth
</flux:header>

{{ $slot }}

<script>
    // Theme toggle functionality
    function toggleTheme() {
        const currentAppearance = localStorage.getItem('flux.appearance') || 'light';
        const newAppearance = currentAppearance === 'dark' ? 'light' : 'dark';
        
        localStorage.setItem('flux.appearance', newAppearance);
        
        if (typeof applyTheme === 'function') {
            applyTheme();
        } else {
            if (newAppearance === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
        
        updateThemeIcon();
    }

    function updateThemeIcon() {
        const appearance = localStorage.getItem('flux.appearance') || 'light';
        const darkIcon = document.getElementById('sidebar-theme-toggle-dark-icon');
        const lightIcon = document.getElementById('sidebar-theme-toggle-light-icon');
        const themeText = document.getElementById('theme-text');
        
        if (appearance === 'dark') {
            darkIcon?.classList.remove('hidden');
            lightIcon?.classList.add('hidden');
            if (themeText) themeText.textContent = 'Light Mode';
        } else {
            darkIcon?.classList.add('hidden');
            lightIcon?.classList.remove('hidden');
            if (themeText) themeText.textContent = 'Dark Mode';
        }
    }

    // Initial icon sync
    updateThemeIcon();
    document.addEventListener('livewire:navigated', updateThemeIcon);
</script>

@fluxScripts
<x-livewire-alert::scripts />
<x-livewire-alert::flash />

</body>
</html>
