@extends('layouts.layout')
@section('judul', $daftar ? 'Buat akun' : 'Masuk')
@section('isi')
<main class="rc-akun">
    <div class="rc-kartu">
        <div class="rc-sampul">
            @include('layouts.merek')
            <div class="rc-cerita">
                <span class="rc-lokasi">
                    <svg width="19" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                        <circle cx="12" cy="10" r="2.8"/>
                    </svg>
                    Yogyakarta
                </span>
                <p class="rc-slogan">Sewa mobil untuk <span>perjalananmu.</span></p>
                <p>Pilih mobil sesuai jadwal, jumlah penumpang, dan anggaranmu.</p>
            </div>
        </div>

        <section class="rc-form">
            <div>
                <h1>{{ $daftar ? 'Buat akun' : 'Selamat datang' }}</h1>
                <p>{{ $daftar ? 'Daftar sebagai pelanggan RentCar.' : 'Masuk dengan akun RentCar kamu.' }}</p>
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $pesan)
                            <div>{{ $pesan }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="post" action="{{ route($daftar ? 'daftar.kirim' : 'login.kirim') }}">
                    @csrf
                    @if ($daftar)
                        <div>
                            <label for="name">Nama lengkap</label>
                            <input class="form-control" id="name" name="name" value="{{ old('name') }}"
                                placeholder="Nama lengkap kamu" autocomplete="name" maxlength="100" required>
                        </div>
                    @endif
                    <div>
                        <label for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email"
                            placeholder="nama@contoh.com" autocomplete="email" maxlength="255"
                            value="{{ old('email') }}" required>
                    </div>
                    @include('auth.sandi', ['id' => 'password', 'label' => 'Kata sandi'])
                    @if ($daftar)
                        @include('auth.sandi', ['id' => 'password_confirmation', 'label' => 'Ulangi kata sandi'])
                    @endif
                    <button class="btn btn-primary rc-kirim" type="submit">
                        {{ $daftar ? 'Buat akun' : 'Masuk' }} <span aria-hidden="true">→</span>
                    </button>
                </form>
                <div class="rc-pindah">
                    @if ($daftar)
                        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                    @else
                        Belum punya akun? <a href="{{ route('daftar') }}">Daftar di sini</a>
                    @endif
                </div>
            </div>
        </section>
    </div>
</main>
@endsection
