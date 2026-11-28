<div class="admin-sidebar-heading">Menu Utama</div>
<nav class="nav flex-column mb-2">
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
    </a>
</nav>

<div class="admin-sidebar-heading">Manajemen Data</div>
<nav class="nav flex-column mb-2">
    <a class="nav-link {{ request()->routeIs('admin.lokasi.*') ? 'active' : '' }}" href="{{ route('admin.lokasi.index') }}">
        <i class="bi bi-geo-alt-fill"></i> <span>Data Lokasi</span>
    </a>
    @if (auth()->user()->isAdmin())
        <a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
            <i class="bi bi-tags-fill"></i> <span>Kategori Lokasi</span>
        </a>
    @endif
    <a class="nav-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}" href="{{ route('admin.fasilitas.index') }}">
        <i class="bi bi-building-check"></i> <span>Data Fasilitas</span>
    </a>
    <a class="nav-link {{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}" href="{{ route('admin.umkm.index') }}">
        <i class="bi bi-shop"></i> <span>{{ auth()->user()->isAdmin() ? 'Data UMKM' : 'Informasi UMKM' }}</span>
    </a>
    @if (auth()->user()->isAdmin())
        <a class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}" href="{{ route('admin.berita.index') }}">
            <i class="bi bi-newspaper"></i> <span>Data Berita</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.profil-wisata.*') ? 'active' : '' }}" href="{{ route('admin.profil-wisata.edit') }}">
            <i class="bi bi-journal-richtext"></i> <span>Profil Wisata</span>
        </a>
    @endif
</nav>

<div class="admin-sidebar-heading">Sistem</div>
<nav class="nav flex-column">
    @if (auth()->user()->isAdmin())
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people-fill"></i> <span>Manajemen Pengguna</span>
        </a>
    @endif
    <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
        <i class="bi bi-person-circle"></i> <span>Profil Saya</span>
    </a>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
            <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
        </button>
    </form>
</nav>
