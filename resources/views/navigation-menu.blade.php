<nav x-data="{ open: false }" class="hidden md:flex fixed inset-y-0 left-0 bg-white border-r border-neutral-200 w-64 flex flex-col z-10">
    <div class="px-6 py-4 border-b border-neutral-200">
        <a href="{{ route('dashboard') }}" class="flex items-center">
            <x-application-mark class="text-2xl" />
        </a>
    </div>

    <div class="px-4 py-4 flex-1 overflow-y-auto">
        <div class="space-y-1">
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="{{ route('productos.index') }}" :active="request()->routeIs('productos.*')">
                {{ __('Productos') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="{{ route('movimientos.index') }}" :active="request()->routeIs('movimientos.*')">
                {{ __('Movimientos') }}
            </x-responsive-nav-link>
            <div class="pt-1">
                <div class="text-xs px-3 py-2 font-semibold text-neutral-500">{{ __('Reportes') }}</div>
                <div class="space-y-1">
                    <x-responsive-nav-link href="{{ route('reportes.existencias') }}" :active="request()->routeIs('reportes.existencias')">
                        {{ __('Existencias') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('reportes.movimientos') }}" :active="request()->routeIs('reportes.movimientos')">
                        {{ __('Movimientos') }}
                    </x-responsive-nav-link>
                </div>
            </div>
            <x-responsive-nav-link href="{{ route('alertas.bajo-stock') }}" :active="request()->routeIs('alertas.*')">
                <span class="relative">
                    {{ __('Alertas') }}
                    @php
                        $productosBajoStock = \App\Models\Producto::where('activo', true)->whereRaw('stock_actual <= stock_minimo')->count();
                    @endphp
                    @if($productosBajoStock > 0)
                        <span class="absolute -top-1 -right-1 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-danger-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-danger-500"></span>
                        </span>
                    @endif
                </span>
            </x-responsive-nav-link>
            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                    {{ __('API Tokens') }}
                </x-responsive-nav-link>
            @endif
        </div>
    </div>

    <div class="px-4 py-4 border-t border-neutral-200">
        <div class="flex items-center gap-3">
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <img class="size-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
            @endif
            <div class="text-sm font-medium text-neutral-700">
                {{ Auth::user()->name }}
            </div>
        </div>
        <div class="mt-3 space-y-1">
            <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                {{ __('Profile') }}
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}" x-data>
                @csrf
                <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
