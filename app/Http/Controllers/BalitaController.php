<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class BalitaController extends Controller {
        // =========================
        // DATA BALITA
        // =========================
            public function index(Request $request) {
                $tahun = $request->tahun;

                $balitas = Balita::when($tahun, function ($query) use ($tahun) {

                    return $query->where('tahun', $tahun);

                })
                ->paginate(100)
                ->withQueryString();

                return view('balita.index', compact('balitas'));
            }

        // =========================
        // FORM TAMBAH DATA
        // =========================
        public function create(Request $request) {
            $tahun = $request->tahun;

            return view('balita.create', compact('tahun'));
        }

        // =========================
        // SIMPAN DATA
        // =========================
        public function store(Request $request) {
            $request->validate([
                'nama'            => 'required',
                'tanggal_lahir'   => 'required|date',
                'berat_badan'     => 'required|numeric',
                'tinggi_badan'    => 'required|numeric',
                'jenis_kelamin'   => 'required',
                'status_gizi'     => 'required',
                'tahun'           => 'required'
            ]);

            Balita::create($request->all());

            return redirect()->route('balita.index', [
                'tahun' => $request->tahun
            ])->with('success', 'Data berhasil ditambahkan');
        }

        // =========================
        // IMPORT CSV
        // =========================
        public function import(Request $request) {
            $request->validate([
                'file' => 'required|mimes:csv,txt',
                'tahun' => 'required'
            ]);

            $tahun = $request->tahun;

            $path = $request->file('file')->getRealPath();

            $file = fopen($path, 'r');

            // skip header
            fgetcsv($file);

            while (($row = fgetcsv($file,1000,",")) !== false) {
                if(count($row) < 6){
                    continue;
                }

                // STATUS GIZI
                $status = strtolower(trim($row[5]));

                $mapping = [
                    'gizi baik' => 'Baik',
                    'gizi kurang' => 'Kurang',
                    'gizi buruk' => 'Buruk',
                    'gizi lebih' => 'Lebih'
                ];

                $status = $mapping[$status] ?? 'Baik';

                // TANGGAL
                $tanggal = strtotime(trim($row[1]));

                if($tanggal == false){
                    continue;
                }

                $tanggal = date('Y-m-d',$tanggal);

                Balita::create([
                    'nama'=>trim($row[0]),
                    'tanggal_lahir'=>$tanggal,
                    'berat_badan'=>(float)$row[2],
                    'tinggi_badan'=>(float)$row[3],
                    'jenis_kelamin'=>trim($row[4]),
                    'status_gizi'=>$status,
                    'tahun'=>$tahun
                ]);
            }

            fclose($file);

            return redirect()
            ->route('balita.index',['tahun'=>$tahun])
            ->with('success','Data berhasil diimport');
        }

        // =========================
        // FORM EDIT
        // =========================
        public function edit($id) {
            $balita = Balita::findOrFail($id);

            return view(
                'balita.edit',
                compact('balita')
            );
        }

        // =========================
        // UPDATE DATA
        // =========================
        public function update(Request $request, $id) {
            $request->validate([

                'nama' => 'required',

                'tanggal_lahir' =>
                'required|date',

                'berat_badan' =>
                'required|numeric',

                'tinggi_badan' =>
                'required|numeric',

                'jenis_kelamin' =>
                'required',

                'status_gizi' =>
                'required',

                'tahun' =>
                'required'

            ]);

            $balita =

                Balita::findOrFail($id);

            $balita->update([

                'nama' =>
                $request->nama,

                'tanggal_lahir' =>
                $request->tanggal_lahir,

                'berat_badan' =>
                $request->berat_badan,

                'tinggi_badan' =>
                $request->tinggi_badan,

                'jenis_kelamin' =>
                $request->jenis_kelamin,

                'status_gizi' =>
                $request->status_gizi,

                'tahun' =>
                $request->tahun

            ]);

            return redirect()
                ->route(
                    'balita.index',
                    [
                        'tahun'=>$request->tahun
                    ]
                )
                ->with(
                    'success',
                    'Data berhasil diupdate'
                );
        }

        // =========================
        // HAPUS DATA
        // =========================
        public function destroy($id) {
            $balita =

                Balita::findOrFail($id);

            $balita->delete();

            return redirect()
                ->back()
                ->with(
                    'success',
                    'Data berhasil dihapus'
                );
        }

        // =========================
        // DATA LATIH
        // =========================
        public function dataLatih(Request $request) {
            // Ambil semua data
            $dataLatih = Balita::all();

            // Jika ada pencarian
            if ($request->filled('search')) {

                $search = strtolower(trim($request->search));

                $dataLatih = $dataLatih->filter(function ($data) use ($search) {

                    // =====================
                    // KATEGORI UMUR
                    // =====================
                    $tanggalAcuan = Carbon::create(
                        $data->tahun,
                        12,
                        31
                    );

                    $umur = Carbon::parse($data->tanggal_lahir)
                        ->diffInMonths($tanggalAcuan);

                    if ($umur <= 12) {
                        $kategoriUmur = 'bayi';
                    } elseif ($umur <= 36) {
                        $kategoriUmur = 'balita awal';
                    } else {
                        $kategoriUmur = 'balita lanjut';
                    }

                    // =====================
                    // KATEGORI BB
                    // =====================
                    if ($data->berat_badan < 10) {
                        $kategoriBB = 'bb kurang';
                    } elseif ($data->berat_badan <= 15) {
                        $kategoriBB = 'bb sedang';
                    } else {
                        $kategoriBB = 'bb lebih';
                    }

                    // =====================
                    // KATEGORI TB
                    // =====================
                    if ($data->tinggi_badan < 80) {
                        $kategoriTB = 'pendek';
                    } elseif ($data->tinggi_badan <= 100) {
                        $kategoriTB = 'normal';
                    } else {
                        $kategoriTB = 'tinggi';
                    }

                    return
                        str_contains(strtolower($data->nama), $search) ||
                        str_contains($kategoriUmur, $search) ||
                        str_contains($kategoriBB, $search) ||
                        str_contains($kategoriTB, $search) ||
                        str_contains(strtolower($data->status_gizi), $search);
                });

                // Reset index collection
                $dataLatih = $dataLatih->values();
            }

            // Pagination manual
            $currentPage = $request->get('page', 1);
            $perPage = 100;

            $items = $dataLatih
                ->slice(($currentPage - 1) * $perPage, $perPage)
                ->values();

            $dataLatih = new \Illuminate\Pagination\LengthAwarePaginator(
                $items,
                $dataLatih->count(),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query()
                ]
            );

            return view('latih.index', compact('dataLatih'));
        }

    // =========================
    // DATA UJI
    // =========================
    public function dataUji() {
        return view('uji.index');
    }

    // =========================
    // HALAMAN KLASIFIKASI
    // =========================
    public function klasifikasi() {
        return view('klasifikasi.index');
    }

    // =========================
    // PROSES NAIVE BAYES
    // =========================
    public function prosesKlasifikasi(Request $request) {
            $request->validate([
                'umur' => 'required|numeric|min:0|max:60',
                'bb' => 'required|numeric|min:1|max:30',
                'tb' => 'required|numeric|min:30|max:150'
            ]);
                    
        // =========================
        // INPUT DARI DATA UJI
        // =========================

        // UMUR (bulan)
        if ($request->umur <= 12) {
            $k_umur = 'Bayi';
        } elseif ($request->umur <= 36) {
            $k_umur = 'Balita Awal';
        } else {
            $k_umur = 'Balita Lanjut';
        }

        // BERAT BADAN (kg)
        if ($request->bb < 10) {
            $k_bb = 'BB Kurang';
        } elseif ($request->bb <= 15) {
            $k_bb = 'BB Sedang';
        } else {
            $k_bb = 'BB Lebih';
        }

        // TINGGI BADAN (cm)
        if ($request->tb < 80) {
            $k_tb = 'Pendek';
        } elseif ($request->tb <= 100) {
            $k_tb = 'Normal';
        } else {
            $k_tb = 'Tinggi';
        }

        // =========================
        // DATA LATIH
        // =========================
        $dataLatih = Balita::all();

        $total = $dataLatih->count();

        if ($total == 0) {
            return back()->with('error', 'Data latih kosong.');
        }

        // =========================
        // KELAS
        // =========================
        $kelas = ['Baik', 'Kurang', 'Buruk', 'Lebih'];

        // =========================
        // PRIOR
        // =========================
        $prior = [];

        foreach ($kelas as $k) {
            $prior[$k] =
                $dataLatih->where('status_gizi', $k)->count() / $total;
        }

        // =========================
        // PROBABILITAS
        // =========================
        $prob = [];
        $debug = [];

        foreach ($kelas as $k) {
            $dataKelas =
                $dataLatih->where('status_gizi', $k);
                $jumlahKelas = $dataKelas->count();
                    if ($jumlahKelas == 0) {
                        $prob[$k] = 0;
                        continue;
                    }

                    // =========================
                    // UMUR
                    // =========================
                    $countUmur = $dataKelas->filter(function ($item) use ($k_umur) {
                        $tahunData = $item->tahun;

                        $tanggalAcuan = Carbon::create(
                            $tahunData,
                            12,
                            31
                        );

                        $umur = Carbon::parse(
                            $item->tanggal_lahir
                        )->diffInMonths($tanggalAcuan);

                        if ($umur <= 12) {
                            $kat = 'Bayi';
                        } elseif ($umur <= 36) {
                            $kat = 'Balita Awal';
                        } else {
                            $kat = 'Balita Lanjut';
                        }

                        return $kat == $k_umur;

                    })->count();

                    // =========================
                    // BERAT BADAN
                    // =========================
                    $countBB = $dataKelas->filter(function ($item) use ($k_bb) {

                        if ($item->berat_badan < 10) {
                            $kat = 'BB Kurang';
                        } elseif ($item->berat_badan <= 15) {
                            $kat = 'BB Sedang';
                        } else {
                            $kat = 'BB Lebih';
                        }

                        return $kat == $k_bb;

                    })->count();

                    // =========================
                    // TINGGI BADAN
                    // =========================
                    $countTB = $dataKelas->filter(function ($item) use ($k_tb) {

                        if ($item->tinggi_badan < 80) {
                            $kat = 'Pendek';
                        } elseif ($item->tinggi_badan <= 100) {
                            $kat = 'Normal';
                        } else {
                            $kat = 'Tinggi';
                        }

                        return $kat == $k_tb;

                    })->count();

                    // =========================
                    // LAPLACE SMOOTHING
                    // =========================
                    $jumlahKategoriUmur = 3;
                    $jumlahKategoriBB = 3;
                    $jumlahKategoriTB = 3;

                    $likelihoodUmur = ($countUmur + 1) / ($jumlahKelas + $jumlahKategoriUmur);
                    $likelihoodBB = ($countBB + 1) / ($jumlahKelas + $jumlahKategoriBB);
                    $likelihoodTB = ($countTB + 1) / ($jumlahKelas + $jumlahKategoriTB);

                    // =========================
                    // POSTERIOR
                    // =========================
                    $posterior =
                    $prior[$k] *
                    $likelihoodUmur *
                    $likelihoodBB *
                    $likelihoodTB;

                    $prob[$k] = $posterior;

                    $debug[$k] = [
                        'prior' => $prior[$k],
                        'jumlahKelas' => $jumlahKelas,
                        'countUmur' => $countUmur,
                        'countBB' => $countBB,
                        'countTB' => $countTB,
                        'likelihoodUmur' => $likelihoodUmur,
                        'likelihoodBB' => $likelihoodBB,
                        'likelihoodTB' => $likelihoodTB,
                        'posterior' => $posterior,
                    ];                                    
        }

        // =========================
        // HASIL AKHIR
        // =========================       
        $hasilAkhir = array_keys($prob, max($prob))[0];
        $hasil = [(object)[
            'umur_input' => $request->umur,
            'bb_input' => $request->bb,
            'tb_input' => $request->tb,

            'kategori_umur' => $k_umur,
            'kategori_bb' => $k_bb,
            'kategori_tb' => $k_tb,

            'status_gizi' => 'Gizi '.$hasilAkhir
        ]];

        $probabilitas = $prob;

        /* simpan ke session */
        session([
            'hasil' => $hasil,
            'probabilitas' => $probabilitas
        ]);

        return view('klasifikasi.index', compact(
            'hasil',
            'probabilitas',
            'debug'
        ));
    }

    public function exportPdf() {
        $hasil = session('hasil', []);
        $probabilitas = session('probabilitas', []);

        if(empty($hasil)){
            return redirect()->back()->with(
                'error',
                'Silakan lakukan klasifikasi terlebih dahulu'
            );
        }

        $pdf = Pdf::loadView(
            'hasil.pdf',compact(
                'hasil',
                'probabilitas'
            )
        );

        return $pdf->download(
            'hasil_klasifikasi.pdf'
        );
    }

    public function hapusTahun(Request $request) {
        Balita::where('tahun', $request->tahun) ->delete();

        return redirect()->back()->with(
            'success',
            'Data tahun '.$request->tahun.' berhasil dihapus'
        );
    }
}