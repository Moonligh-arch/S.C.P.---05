<div class="glass-topbar">
    {{-- Brand Kiri --}}
    <a class="glass-brand" href="{{ url('/') }}">
        <i class="bi bi-phone"></i> SCP-05
    </a>

    {{-- Pill Navigation Tengah --}}
    <nav class="glass-nav-pill" aria-label="Navigasi Utama">
        <a href="{{ route('katalog.index') }}"
           class="{{ request()->routeIs('katalog.index') ? 'active' : '' }}">
            Katalog
        </a>
        <a href="{{ route('katalog.index') }}#daftar-produk">
            Produk
        </a>
        <a href="{{ route('katalog.index') }}#filter-merek">
            Merek
        </a>
        <a href="{{ route('katalog.index') }}#tentang-kami">
            Tentang
        </a>

        @auth
            @if(auth()->user()->role === 'admin')
                <div class="dropdown d-inline-block">
                    <button class="dropdown-toggle {{ request()->is('admin/produk*') || request()->is('admin/merek*') || request()->is('admin/spesifikasi*') || request()->is('admin/varian*') ? 'active' : '' }}"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Admin Katalog
                    </button>
                    <ul class="dropdown-menu p-1">
                        <li><a class="dropdown-item" href="{{ route('admin.produk.index') }}">Produk</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.merek.index') }}">Merek</a></li>
                    </ul>
                </div>

                @if(Route::has('admin.metode-pengiriman.index'))
                    <div class="dropdown d-inline-block">
                        <button class="dropdown-toggle {{ request()->is('admin/pengiriman*') || request()->is('admin/metode-pengiriman*') ? 'active' : '' }}"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Pengiriman
                        </button>
                        <ul class="dropdown-menu p-1">
                            <li><a class="dropdown-item" href="{{ route('admin.metode-pengiriman.index') }}">Kelola Pengiriman</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.pengiriman.index') }}">Status Pengiriman</a></li>
                        </ul>
                    </div>
                @endif

                @if(Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}"
                       class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        Pesanan
                    </a>
                @endif
            @elseif(method_exists(auth()->user(), 'isKurir') && auth()->user()->isKurir() && Route::has('kurir.pengiriman.index'))
                <a href="{{ route('kurir.pengiriman.index') }}"
                   class="{{ request()->routeIs('kurir.pengiriman.*') ? 'active' : '' }}">
                    Pengiriman
                </a>
            @endif
        @endauth
    </nav>

    {{-- Tombol Kanan: Akun / Masuk / Daftar --}}
    <div class="d-flex align-items-center gap-2">
        @guest
            <a href="{{ route('login') }}" class="glass-action-pill">
                Masuk
            </a>
            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="btn-sky-pill py-1 px-3" style="font-size:.86rem;">
                    Daftar
                </a>
            @endif
        @else
            <div class="dropdown">
                <button class="glass-action-pill dropdown-toggle"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end p-1">
                    @if(Route::has('profil.index'))
                        <li><a class="dropdown-item" href="{{ route('profil.index') }}"><i class="bi bi-person"></i> Profil</a></li>
                    @endif
                    @if(method_exists(auth()->user(), 'isPembeli') && auth()->user()->isPembeli())
                        @if(Route::has('transaksi.index'))
                            <li><a class="dropdown-item" href="{{ route('transaksi.index') }}"><i class="bi bi-bag-check"></i> Transaksi</a></li>
                        @endif
                        @if(Route::has('pengiriman.status.index'))
                            <li><a class="dropdown-item" href="{{ route('pengiriman.status.index') }}"><i class="bi bi-truck"></i> Status Pengiriman</a></li>
                        @endif
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endguest
    </div>
</div>
