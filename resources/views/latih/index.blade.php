@extends('layouts.admin')

@section('title', 'Data Latih')

@section('content')

<h2>Data Latih</h2>

{{-- =========================
    CARD 1
========================= --}}
<div class="card-page">

    <p>Dataset dan perhitungan probabilitas Naive Bayes.</p>

    <form action="{{ route('dataset.bagi') }}" method="POST" style="margin-bottom:15px;">
        @csrf

        <button type="submit" class="btn-blue">
            Bagi Dataset 80 : 20
        </button>
    </form>

    <form method="GET" action="{{ url('/data-latih') }}" class="inline-form">

        <input
            type="text"
            name="search"
            placeholder="Cari kategori..."
            value="{{ request('search') }}">

        <button type="submit" class="btn-green">
            Cari
        </button>

        <a href="{{ url('/data-latih') }}" class="btn-blue">
            Reset
        </a>

    </form>

</div>

@if($dataLatih->count())

{{-- =========================
    CARD 2
========================= --}}
<div class="card-page">

    <h3>Data Latih</h3>

    <div class="pagination-wrapper">

        <div class="pagination-info">
            Showing {{ $dataLatih->firstItem() }}
            to {{ $dataLatih->lastItem() }}
            of {{ $dataLatih->total() }} results
        </div>

        {{ $dataLatih->links() }}

    </div>

    <div class="table-container">

        <table class="table-admin">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Tanggal Lahir</th>
                    <th>Kategori Umur</th>
                    <th>BB</th>
                    <th>Kategori BB</th>
                    <th>TB</th>
                    <th>Kategori TB</th>
                    <th>Status Gizi</th>

                </tr>

            </thead>

            <tbody>

            @foreach($dataLatih as $data)

                @php

                    $tanggalAcuan = \Carbon\Carbon::create(
                        $data->tahun,
                        12,
                        31
                    );

                    $umur = \Carbon\Carbon::parse(
                        $data->tanggal_lahir
                    )->diffInMonths($tanggalAcuan);

                    if($umur <= 12){
                        $kategori_umur = 'Bayi';
                    }
                    elseif($umur <= 36){
                        $kategori_umur = 'Balita Awal';
                    }
                    else{
                        $kategori_umur = 'Balita Lanjut';
                    }

                    if($data->berat_badan < 10){
                        $kategori_bb = 'BB Kurang';
                    }
                    elseif($data->berat_badan <= 15){
                        $kategori_bb = 'BB Sedang';
                    }
                    else{
                        $kategori_bb = 'BB Lebih';
                    }

                    if($data->tinggi_badan < 80){
                        $kategori_tb = 'Pendek';
                    }
                    elseif($data->tinggi_badan <= 100){
                        $kategori_tb = 'Normal';
                    }
                    else{
                        $kategori_tb = 'Tinggi';
                    }

                @endphp

                <tr>

                    <td>
                        {{ ($dataLatih->currentPage()-1) * $dataLatih->perPage() + $loop->iteration }}
                    </td>

                    <td>{{ $data->nama }}</td>

                    <td>{{ $data->tanggal_lahir }}</td>

                    <td>{{ $kategori_umur }}</td>

                    <td>{{ $data->berat_badan }}</td>

                    <td>{{ $kategori_bb }}</td>

                    <td>{{ $data->tinggi_badan }}</td>

                    <td>{{ $kategori_tb }}</td>

                    <td>{{ $data->status_gizi }}</td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endif

@endsection