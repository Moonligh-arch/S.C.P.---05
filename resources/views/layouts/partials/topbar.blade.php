<div class="glass-topbar">
    {{-- Brand Kiri --}}
    <a class="glass-brand" href="{{ url('/') }}">
        <i class="bi bi-phone"></i> SCP-05
    </a>

    {{-- Pill Navigation Tengah: Katalog | Produk | Merek | Tentang --}}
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
    </nav>

    {{-- Tombol Kanan: Admin / Masuk --}}
    <div class="d-flex align-items-center gap-2">
        @auth
            @if(auth()->user()->role === 'admin')
                <div class="dropdown">
                    <button class="glass-action-pill dropdown-toggle"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear"></i> Admin
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end p-1">
                        <li><a class="dropdown-item" href="{{ route('admin.produk.index') }}">Kelola Produk</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.merek.index') }}">Kelola Merek</a></li>
                    </ul>
                </div>
            @else
                <span class="glass-action-pill">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                </span>
            @endif
        @else
            <a href="{{ route('login') }}" class="glass-action-pill">
                Masuk
            </a>
        @endauth
    </div>
</div>
