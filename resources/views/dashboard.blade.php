@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h2>Dashboard</h2>

<br>

<div class="stats">

    <div class="stat-card">
        <h4>Data Balita</h4>
        <p>{{ $totalBalita }}</p>
    </div>

    <div class="stat-card">
        <h4>Data Latih</h4>
        <p>{{ $totalLatih }}</p>
    </div>

</div>

<br>

<div class="chart-grid">

    <div class="chart-card">
        <h3>Distribusi Data Balita</h3>

        <div class="custom-legend">

            <div class="legend-item">
                <span class="legend-color umur"></span>
                <span>Kategori Umur</span>
            </div>

            <div class="legend-item">
                <span class="legend-color bb"></span>
                <span>Kategori Berat Badan</span>
            </div>

            <div class="legend-item">
                <span class="legend-color tb"></span>
                <span>Kategori Tinggi Badan</span>
            </div>

        </div>

        <canvas id="gabunganChart"></canvas>
        <canvas id="gabunganChart"></canvas>
    </div>

    <div class="chart-card">
        <h3>Status Gizi</h3>
        <canvas id="giziChart"></canvas>
    </div>

</div>
<br>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

    // GRAFIK DISTRIBUSI DATA BALITA
new Chart(
    document.getElementById('gabunganChart'),
    {
        type: 'bar',
        data: {
            labels: [
                'Bayi',
                'Balita Awal',
                'Balita Lanjut',

                'BB Kurang',
                'BB Sedang',
                'BB Lebih',

                'Pendek',
                'Normal',
                'Tinggi'
            ],

            datasets: [{
                label: 'Jumlah Balita',

                data: [
                    {{ $bayi }},
                    {{ $balitaAwal }},
                    {{ $balitaLanjut }},

                    {{ $bbKurang }},
                    {{ $bbSedang }},
                    {{ $bbLebih }},

                    {{ $tbPendek }},
                    {{ $tbNormal }},
                    {{ $tbTinggi }}
                ],

                backgroundColor: [

                    /* ==========================
                       KATEGORI UMUR (KUNING)
                    ========================== */
                    '#F1C40F',
                    '#F1C40F',
                    '#F1C40F',

                    /* ==========================
                       KATEGORI BERAT BADAN (BIRU)
                    ========================== */
                    '#3498DB',
                    '#3498DB',
                    '#3498DB',

                    /* ==========================
                       KATEGORI TINGGI BADAN (UNGU)
                    ========================== */
                    '#9B59B6',
                    '#9B59B6',
                    '#9B59B6'

                ],

                borderColor: [

                    /* UMUR */
                    '#D4AC0D',
                    '#D4AC0D',
                    '#D4AC0D',

                    /* BERAT BADAN */
                    '#2980B9',
                    '#2980B9',
                    '#2980B9',

                    /* TINGGI BADAN */
                    '#8E44AD',
                    '#8E44AD',
                    '#8E44AD'

                ],

                borderWidth: 1,
                borderRadius: 5
            }]
        },

        options: {
            responsive: true,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    }
);
    // PIE STATUS GIZI
    new Chart(
        document.getElementById('giziChart'), {
        type:'pie',
            data:{
                labels:[
                'Buruk',
                'Kurang',
                'Baik',
                'Lebih'
                ],

                datasets:[{
                    data:[
                    {{ $buruk }},
                    {{ $kurang }},
                    {{ $baik }},
                    {{ $lebih }}
                    ],

                    backgroundColor:[
                    '#e74c3c',
                    '#f39c12',
                    '#2ecc71',
                    '#3498db'
                    ]
                }]
            }
        }
    );
</script>

@endsection