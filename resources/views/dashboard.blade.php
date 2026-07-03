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

    // GABUNGAN
    new Chart(
        document.getElementById('gabunganChart'), {
            type:'bar',
            data:{
                labels:[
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

                datasets:[{
                    label:'Jumlah Balita',
                    data:[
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

                    backgroundColor:[
                    /* UMUR */
                    '#0984E3', // biru
                    '#0984E3', // biru
                    '#0984E3', // biru

                    /* BB */
                    '#0984E3', // biru
                    '#0984E3', // biru
                    '#0984E3', // biru

                    /* TB */
                    '#0984E3', // biru
                    '#0984E3', // biru
                    '#0984E3', // biru
                    ]
                }]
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