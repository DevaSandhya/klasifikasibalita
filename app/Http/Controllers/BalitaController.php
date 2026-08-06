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
        public function edit(int $id) {
            $balita = Balita::findOrFail($id);

            return view(
                'balita.edit',
                compact('balita')
            );
        }

        // =========================
        // UPDATE DATA
        // =========================
        public function update(Request $request, int $id) {
            $request->validate([
                'nama' => 'required',
                'tanggal_lahir' => 'required|date',
                'berat_badan' => 'required|numeric',
                'tinggi_badan' => 'required|numeric',
                'jenis_kelamin' => 'required',
                'status_gizi' => 'required',
                'tahun' => 'required'
            ]);

            $balita = Balita::findOrFail($id);

            $balita->update([
                'nama' => $request->nama,
                'tanggal_lahir' => $request->tanggal_lahir,
                'berat_badan' => $request->berat_badan,
                'tinggi_badan' => $request->tinggi_badan,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_gizi' => $request->status_gizi,
                'tahun' => $request->tahun
            ]);

            return redirect()
                ->route('balita.index', [
                    'tahun' => $request->tahun
                ])
                ->with('success', 'Data berhasil diupdate');
        }

        // =========================
        // HAPUS DATA
        // =========================
        public function destroy(int $id)
        {
            $balita = Balita::findOrFail($id);

            $balita->delete();

            return redirect()
                ->back()
                ->with('success', 'Data berhasil dihapus');
        }

        // =========================
        // DATA LATIH
        // =========================
        public function dataLatih(Request $request) {
            // Ambil hanya data training
            $dataLatih = Balita::where('dataset', 'training')->get();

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
    public function dataUji(Request $request) {
        $dataUji = Balita::where('dataset', 'testing')->paginate(100);

        return view('uji.index', compact('dataUji'));
    }

    public function evaluasiModel() {
        set_time_limit(300);
        $dataTraining = Balita::where('dataset', 'training')->get();
        $dataTesting = Balita::where('dataset', 'testing')->get();

        $hasilEvaluasi = [];

        $benar = 0;
        $salah = 0;

        foreach ($dataTesting as $testing) {

            // Hitung umur (bulan)
            $tanggalAcuan = Carbon::create($testing->tahun, 12, 31);

            $umur = Carbon::parse($testing->tanggal_lahir)
                ->diffInMonths($tanggalAcuan);
                
            // Prediksi menggunakan Naive Bayes
            $hasilPrediksi = $this->hitungNaiveBayes(
                $umur,
                $testing->berat_badan,
                $testing->tinggi_badan,
                $dataTraining
            );

            $prediksi = $hasilPrediksi['hasil'];
            $aktual = $testing->status_gizi;

            if ($prediksi == $aktual) {
                $benar++;
                $status = 'Benar';
            } else {
                $salah++;
                $status = 'Salah';
            }

            $hasilEvaluasi[] = [
                'nama' => $testing->nama,
                'aktual' => $aktual,
                'prediksi' => $prediksi,
                'status' => $status,
            ];
        }

        // ==========================
        // HITUNG AKURASI
        // ==========================
        $totalTesting = $dataTesting->count();

        $akurasi = $totalTesting > 0
            ? round(($benar / $totalTesting) * 100, 2)
            : 0;

        $errorRate = $totalTesting > 0
            ? round(($salah / $totalTesting) * 100, 2)
            : 0;

        return view('evaluasi.index', compact(
            'dataTraining',
            'dataTesting',
            'hasilEvaluasi',
            'benar',
            'salah',
            'akurasi',
            'errorRate'
        ));
    }

    // =========================
    // HALAMAN KLASIFIKASI
    // =========================
    public function klasifikasi() {
        return view('klasifikasi.index');
    }

    private function kategoriUmur($umur) {
        if ($umur <= 12) {
            return 'Bayi';
        } elseif ($umur <= 36) {
            return 'Balita Awal';
        }

        return 'Balita Lanjut';
    }

    private function kategoriBB($bb) {
        if ($bb < 10) {
            return 'BB Kurang';
        } elseif ($bb <= 15) {
            return 'BB Sedang';
        }

        return 'BB Lebih';
    }

    private function kategoriTB($tb) {
        if ($tb < 80) {
            return 'Pendek';
        } elseif ($tb <= 100) {
            return 'Normal';
        }

        return 'Tinggi';
    }

    private function hitungNaiveBayes($umur, $bb, $tb, $dataLatih) {
        // Kategori input
        $k_umur = $this->kategoriUmur($umur);
        $k_bb = $this->kategoriBB($bb);
        $k_tb = $this->kategoriTB($tb);

        $total = $dataLatih->count();

        if ($total == 0) {
            return null;
        }

        $kelas = ['Baik', 'Kurang', 'Buruk', 'Lebih'];

        $prior = [];
        $prob = [];
        $debug = [];

        foreach ($kelas as $k) {

            $dataKelas = $dataLatih->where('status_gizi', $k)->values();

            $kategoriUmurData = [];
            $kategoriBBData = [];
            $kategoriTBData = [];

            foreach ($dataKelas as $item) {

                $tanggalAcuan = Carbon::create($item->tahun, 12, 31);

                $umurData = (int) Carbon::parse($item->tanggal_lahir)
                    ->diffInMonths($tanggalAcuan);

                $kategoriUmurData[] = $this->kategoriUmur($umurData);
                $kategoriBBData[] = $this->kategoriBB($item->berat_badan);
                $kategoriTBData[] = $this->kategoriTB($item->tinggi_badan);
            }

            $jumlahKelas = $dataKelas->count();

            $prior[$k] = $jumlahKelas / $total;

            if ($jumlahKelas == 0) {
                $prob[$k] = 0;
                continue;
            }

            // =====================
            // UMUR
            // =====================
            $countUmur = collect($kategoriUmurData)
            ->filter(function ($v) use ($k_umur) {
                return $v == $k_umur;
            })
            ->count();

            // =====================
            // BERAT BADAN
            // =====================
            $countBB = collect($kategoriBBData)
            ->filter(function ($v) use ($k_bb) {
                return $v == $k_bb;
            })
            ->count();

            // =====================
            // TINGGI BADAN
            // =====================
            $countTB = collect($kategoriTBData)
            ->filter(function ($v) use ($k_tb) {
                return $v == $k_tb;
            })
            ->count();

            // =====================
            // LAPLACE SMOOTHING
            // =====================
            $likelihoodUmur = ($countUmur + 1) / ($jumlahKelas + 3);
            $likelihoodBB = ($countBB + 1) / ($jumlahKelas + 3);
            $likelihoodTB = ($countTB + 1) / ($jumlahKelas + 3);

            // =====================
            // POSTERIOR
            // =====================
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

        $hasilAkhir = array_keys($prob, max($prob))[0];

        return [
            'hasil' => $hasilAkhir,
            'probabilitas' => $prob,
            'debug' => $debug
        ];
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
        $k_umur = $this->kategoriUmur($request->umur);

        // BERAT BADAN (kg)
        $k_bb = $this->kategoriBB($request->bb);

        // TINGGI BADAN (cm)
        $k_tb = $this->kategoriTB($request->tb);

        // =========================
        // DATA LATIH
        $dataLatih = Balita::where('dataset', 'training')->get();

        $hasilPerhitungan = $this->hitungNaiveBayes(
            $request->umur,
            $request->bb,
            $request->tb,
            $dataLatih
        );

        if (!$hasilPerhitungan) {
            return back()->with('error', 'Data latih kosong.');
        }

        $prob = $hasilPerhitungan['probabilitas'];
        $debug = $hasilPerhitungan['debug'];
        $hasilAkhir = $hasilPerhitungan['hasil'];
        
        // =========================
        // HASIL AKHIR
        // =========================       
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

    public function bagiDataset() {
        // Reset semua dataset
        Balita::query()->update([
            'dataset' => null
        ]);

        // Ambil semua data secara acak
        $data = Balita::inRandomOrder()->get();

        // Hitung jumlah training (80%)
        $jumlahTraining = floor($data->count() * 0.8);

        // Simpan sebagai training
        foreach ($data->take($jumlahTraining) as $balita) {
            $balita->update([
                'dataset' => 'training'
            ]);
        }

        // Simpan sebagai testing
        foreach ($data->skip($jumlahTraining) as $balita) {
            $balita->update([
                'dataset' => 'testing'
            ]);
        }

        return back()->with('success', 'Pembagian dataset berhasil.');
    }
}