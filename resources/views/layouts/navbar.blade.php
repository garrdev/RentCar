<nav class="rc-nav" aria-label="Navigasi akun">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route($admin ? 'admin' : 'pelanggan') }}">@include('layouts.merek')</a>
        <span class="rc-peran">{{ $admin ? 'Admin' : 'Pelanggan' }}</span>
        <span class="rc-nama ms-auto text-truncate">{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('keluar') }}">
            @csrf
            <button class="btn btn-outline-primary" type="submit">Keluar</button>
        </form>
    </div>
</nav>
