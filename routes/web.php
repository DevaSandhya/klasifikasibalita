<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\AdminController; 


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================
// HALAMAN AWAL
// =========================
Route::get('/', function () {
    return view('welcome');
});

// =========================
// GUEST (BELUM LOGIN)
// =========================
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register');

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// =========================
// AUTH (SUDAH LOGIN)
// =========================
Route::middleware('auth')->group(function () {

    // DASHBOARDRoute::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::get('/admin/dashboard', [AdminController::class,'index']);

Route::get('/dashboard', function () {

    $totalBalita = \App\Models\Balita::count();
    $totalLatih = \App\Models\Balita::count();

    $baik = \App\Models\Balita::where('status_gizi','Baik')->count();
    $kurang = \App\Models\Balita::where('status_gizi','Kurang')->count();
    $buruk = \App\Models\Balita::where('status_gizi','Buruk')->count();
    $lebih = \App\Models\Balita::where('status_gizi','Lebih')->count();

    $balitas = \App\Models\Balita::all();

    // UMUR
    $bayi = 0;
    $balitaAwal = 0;
    $balitaLanjut = 0;

    foreach($balitas as $b){
        // ambil tahun dari data
        $tahunData = $b->tahun;

        // gunakan akhir tahun sebagai acuan
        $tanggalAcuan = \Carbon\Carbon::create(
            $tahunData,
            12,
            31
        );

        // hitung umur berdasarkan tahun data
        $umur = \Carbon\Carbon::parse(
            $b->tanggal_lahir
        )->diffInMonths($tanggalAcuan);

        if($umur <=12){
            $bayi++;
        }
        elseif($umur<=36){
            $balitaAwal++;
        }
        else{
            $balitaLanjut++;
        }
    }

    // BB
    $bbKurang = $balitas->where('berat_badan','<',10)->count();

    $bbSedang = $balitas
        ->whereBetween('berat_badan',[10,15])
        ->count();

    $bbLebih = $balitas
        ->where('berat_badan','>',15)
        ->count();

    // TB
    $tbPendek = $balitas
        ->where('tinggi_badan','<',80)
        ->count();

    $tbNormal = $balitas
        ->whereBetween('tinggi_badan',[80,100])
        ->count();

    $tbTinggi = $balitas
        ->where('tinggi_badan','>',100)
        ->count();


    return view(
        'dashboard',
        compact(
            'totalBalita',
            'totalLatih',

            'baik',
            'kurang',
            'buruk',
            'lebih',

            'bayi',
            'balitaAwal',
            'balitaLanjut',

            'bbKurang',
            'bbSedang',
            'bbLebih',

            'tbPendek',
            'tbNormal',
            'tbTinggi'
        )
    );
});

    // =========================
    // DATA BALITA
    // =========================

    // HAPUS DATA TAHUN
    Route::post(
        '/balita/hapus-tahun',
        [BalitaController::class,'hapusTahun']
    )->name('balita.hapusTahun');

    Route::resource('balita', BalitaController::class);

// IMPORT CSV
Route::post(
    '/balita/import',
    [BalitaController::class,'import']
)->name('balita.import');

    // =========================
    // DATA LATIH
    // =========================
    Route::get('/data-latih', [BalitaController::class, 'dataLatih']);

    // =========================
    // DATA UJI (FORM INPUT)
    // =========================
    Route::get('/data-uji', [BalitaController::class, 'dataUji']);

    // =========================
    // KLASIFIKASI
    // =========================
    Route::get('/klasifikasi', [BalitaController::class, 'klasifikasi']);
    Route::post('/klasifikasi/proses', [BalitaController::class, 'prosesKlasifikasi']);

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/hasil/pdf',
    [BalitaController::class,'exportPdf'])
    ->name('hasil.pdf');
});

Route::get('/about', function () {
    return view('about');
})->middleware('auth');

Route::post('/dataset/bagi', [BalitaController::class, 'bagiDataset'])
    ->name('dataset.bagi');

    Route::get(
    '/evaluasi-model',
    [BalitaController::class, 'evaluasiModel']
)->name('evaluasi.model');

use App\Models\Balita;

Route::get('/training-csv', function () {

    $data = Balita::where('dataset', 'training')
        ->select(
            'nama',
            'tanggal_lahir',
            'berat_badan',
            'tinggi_badan',
            'jenis_kelamin',
            'status_gizi',
            'tahun'
        )
        ->get();

    $csv = "nama,tanggal_lahir,berat_badan,tinggi_badan,jenis_kelamin,status_gizi,tahun\n";

    foreach ($data as $d) {
        $csv .= "\"{$d->nama}\",{$d->tanggal_lahir},{$d->berat_badan},{$d->tinggi_badan},{$d->jenis_kelamin},{$d->status_gizi},{$d->tahun}\n";
    }

    return response($csv)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename=training.csv');
});