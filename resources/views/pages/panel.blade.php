@extends('layouts.layout')
@section('judul', $admin ? 'Armada mobil' : 'Katalog mobil')
@section('isi')
@include('layouts.navbar')
<main class="container rc-panel">
    <h1>{{ $admin ? 'Armada mobil' : 'Katalog mobil di Yogyakarta' }}</h1>
    <p>{{ $admin ? 'Status operasional setiap unit.' : 'Durasi sewa 1–30 hari. Ketersediaan bergantung pada jadwal.' }}</p>
    <ul class="list-unstyled">
        @forelse ($mobil as $unit)
            <li class="rc-unit">
                <div>
                    <h2>{{ $unit->model }} <small>{{ $unit->code }}</small></h2>
                    <span>{{ $unit->seats }} kursi · {{ $unit->transmission === 'A' ? 'Otomatis' : 'Manual' }}</span>
                </div>
                @if ($admin)
                    <span>{{ $unit->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                @endif
                <div class="rc-tarif"><strong>Rp{{ number_format($unit->daily_rate, 0, ',', '.') }}</strong> / hari</div>
            </li>
        @empty
            <li class="rc-unit">Belum ada mobil yang bisa ditampilkan.</li>
        @endforelse
    </ul>
</main>
@endsection
