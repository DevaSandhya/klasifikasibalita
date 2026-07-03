@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<h1 class="page-title">
    Dashboard Admin
</h1>

<div class="welcome-card">

    <h2>
        Selamat Datang,
        {{ Auth::user()->name }}
    </h2>

    <p>
        Sistem Klasifikasi Status Gizi Balita
    </p>

</div>


<div class="stats">

    <div class="stat-card">

        <h3>Total Data Balita</h3>

        <h1>
            {{ $totalBalita }}
        </h1>

        <p>Total seluruh data balita</p>

    </div>

</div>


<div class="welcome-card">

    <h2>
        Grafik Data Balita Per Tahun
    </h2>

    <br>

    <canvas id="chartBalita"></canvas>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('chartBalita');

new Chart(ctx, {

    type:'bar',

    data:{

        labels:[
            @foreach($dataPerTahun as $data)

            '{{ $data->tahun }}',

            @endforeach
        ],

        datasets:[{

            label:'Jumlah Data',

            data:[

                @foreach($dataPerTahun as $data)

                {{ $data->total }},

                @endforeach

            ],

            borderWidth:1

        }]
    },

    options:{

        responsive:true,

        scales:{
            y:{
                beginAtZero:true
            }
        }

    }

});

</script>

@endsection