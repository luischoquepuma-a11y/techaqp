@php
    $cartCount = auth()->check() && !Auth::user()->isAdmin()
        ? \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity')
        : 0;
    $initials = auth()->check()
        ? collect(explode(' ', Auth::user()->name))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('')
        : 'TA';
@endphp

<nav x-data="{ open: false }" class="aqp-nav">
    <div class="aqp-container">
        <div class="aqp-nav-inner">
            <a href="{{ auth()->check() ? route('gallery.index') : route('login') }}" class="aqp-brand">
                <span class="aqp-brand-mark">
                    <img src="{{ asset('images/logo-tech-aqp.png') }}" alt="" aria-hidden="true">
                </span>
                <span>Tech AQP</span>
            </a>

            <div class="aqp-nav-links">
                <x-nav-link :href="route('gallery.index')" :active="request()->routeIs('gallery.*')">
                    <x-icon name="shop" class="w-4 h-4" />
                    {{ __('Tienda') }}
                </x-nav-link>

                @auth
                    @if(!Auth::user()->isAdmin())
                        <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                            <x-icon name="cart" class="w-4 h-4" />
                            {{ __('Carrito') }}
                            @if($cartCount > 0)
                                <span class="aqp-nav-badge">{{ $cartCount }}</span>
                            @endif
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->isAdmin())
                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                            <x-icon name="box" class="w-4 h-4" />
                            {{ __('Productos') }}
                        </x-nav-link>

                        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                            <x-icon name="category" class="w-4 h-4" />
                            {{ __('Categorías') }}
                        </x-nav-link>

                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            <x-icon name="users" class="w-4 h-4" />
                            {{ __('Usuarios') }}
                        </x-nav-link>
                    @endif
                @endauth
            </div>

            <div class="aqp-nav-actions">
                @auth
                    @if(!Auth::user()->isAdmin())
                        <a href="{{ route('cart.index') }}" class="aqp-icon-button" aria-label="Abrir carrito">
                            <x-icon name="cart" class="w-[1.1rem] h-[1.1rem]" />
                            @if($cartCount > 0)
                                <span class="absolute -top-1.5 -right-1.5 aqp-nav-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="aqp-user-trigger" type="button">
                                <span class="aqp-avatar">{{ $initials }}</span>
                                <span>
                                    <span class="aqp-user-name">{{ Auth::user()->name }}</span>
                                    <span class="aqp-user-role">{{ Auth::user()->isAdmin() ? 'Administrador' : 'Cliente' }}</span>
                                </span>
                                <x-icon name="chevron-down" class="w-4 h-4 text-slate-400" />
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <div class="text-xs font-extrabold text-slate-800">{{ Auth::user()->name }}</div>
                                <div class="mt-1 text-[.65rem] text-slate-500 truncate">{{ Auth::user()->email }}</div>
                            </div>
                            <x-dropdown-link :href="route('profile.edit')">
                                <x-icon name="user" class="w-4 h-4" />
                                {{ __('Mi perfil') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <x-icon name="logout" class="w-4 h-4" />
                                    {{ __('Cerrar sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <button class="aqp-icon-button aqp-mobile-toggle"
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Abrir menú">
                <x-icon name="menu" class="w-5 h-5" x-show="!open" />
                <x-icon name="close" class="w-5 h-5" x-show="open" x-cloak />
            </button>
        </div>

        <div class="aqp-mobile-menu" x-show="open" x-transition x-cloak>
            <x-responsive-nav-link :href="route('gallery.index')" :active="request()->routeIs('gallery.*')">
                <span class="flex items-center gap-2"><x-icon name="shop" class="w-4 h-4" />Tienda</span>
            </x-responsive-nav-link>

            @auth
                @if(!Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                        <span class="flex items-center gap-2"><x-icon name="cart" class="w-4 h-4" />Carrito</span>
                        @if($cartCount > 0)<span class="aqp-nav-badge">{{ $cartCount }}</span>@endif
                    </x-responsive-nav-link>
                @endif

                @if(Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        <span class="flex items-center gap-2"><x-icon name="box" class="w-4 h-4" />Productos</span>
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                        <span class="flex items-center gap-2"><x-icon name="category" class="w-4 h-4" />Categorías</span>
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        <span class="flex items-center gap-2"><x-icon name="users" class="w-4 h-4" />Usuarios</span>
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    <span class="flex items-center gap-2"><x-icon name="user" class="w-4 h-4" />Mi perfil</span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       class="aqp-mobile-link"
                       onclick="event.preventDefault(); this.closest('form').submit();">
                        <span class="flex items-center gap-2"><x-icon name="logout" class="w-4 h-4" />Cerrar sesión</span>
                    </a>
                </form>
            @endauth
        </div>
    </div>
</nav>
