<?php

use App\Http\Controllers\AuthController;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/cek-tampilan', 'cek');
Route::redirect('/', '/login');

foreach (['login', 'daftar'] as $halaman) {
    Route::get('/'.$halaman, function (Request $request) use ($halaman) {
        if ($user = $request->user()) {
            return redirect($user->role === 'admin' ? '/admin' : '/pelanggan');
        }

        return view('auth.akun', ['daftar' => $halaman === 'daftar']);
    })->name($halaman);
}

Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'masuk'])
        ->middleware('throttle:10,1')->name('login.kirim');
    Route::post('/daftar', [AuthController::class, 'daftar'])
        ->middleware('throttle:10,1')->name('daftar.kirim');
});

Route::middleware('auth')->group(function () {
    Route::get('/pelanggan', function (Request $request) {
        abort_unless($request->user()->role === 'customer', 403);

        return view('pages.panel', [
            'admin' => false,
            'mobil' => Car::where('is_active', true)->orderBy('daily_rate')->get(),
        ]);
    })->name('pelanggan');

    Route::get('/admin', function (Request $request) {
        abort_unless($request->user()->role === 'admin', 403);

        return view('pages.panel', [
            'admin' => true,
            'mobil' => Car::orderBy('code')->get(),
        ]);
    })->name('admin');

    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
});
