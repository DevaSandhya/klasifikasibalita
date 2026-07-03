@extends('layouts.app')

@section('title', 'Klasifikasi Naive Bayes')

@section('content')

<h2>Klasifikasi Naive Bayes</h2>

<div class="card-page">

    {{-- HASIL KLASIFIKASI --}}
    @if(isset($hasil))

    <h3>Hasil Klasifikasi</h3>

    <table border="1" width="100%" cellpadding="10">

        <tr>
            <th>Umur</th>
            <th>Kategori Umur</th>
            <th>BB</th>
            <th>Kategori BB</th>
            <th>TB</th>
            <th>Kategori TB</th>
            <th>Hasil</th>
        </tr>

        @foreach($hasil as $data)

        <tr>

            <td>{{ $data->umur_input }} bulan</td>
            <td>{{ $data->kategori_umur }}</td>

            <td>{{ $data->bb_input }} kg</td>
            <td>{{ $data->kategori_bb }}</td>

            <td>{{ $data->tb_input }} cm</td>
            <td>{{ $data->kategori_tb }}</td>

            <td>
                <strong>{{ $data->status_gizi }}</strong>
            </td>

        </tr>

        @endforeach

    </table>

    <p>
        Balita diklasifikasikan sebagai
        <strong>{{ $data->status_gizi }}</strong>
        berdasarkan hasil perhitungan metode Naive Bayes.
    </p>

    @endif


    {{-- TABEL PROBABILITAS --}}
    @if(isset($probabilitas))

    <h3>Probabilitas Naive Bayes</h3>

    <table border="1" width="100%" cellpadding="10">

        <tr>
            <th>Status Gizi</th>
            <th>Nilai Probabilitas</th>
        </tr>

        @foreach($probabilitas as $kelas => $nilai)

        <tr>
            <td>{{ $kelas }}</td>
            <td>{{ number_format($nilai,6) }}</td>
        </tr>

        @endforeach

    </table>

    @endif


    {{-- ANALISIS HASIL --}}
    @if(isset($hasil))

    @php
        $analisis = $hasil[0];
    @endphp

    <div class="card-page" style="margin-top:20px">

        <h3>Analisis Hasil</h3>

        <p>

        @if($analisis->status_gizi == 'Gizi Baik')

            Berdasarkan hasil perhitungan metode
            <strong>Naive Bayes</strong>,
            balita diklasifikasikan sebagai
            <strong>Gizi Baik</strong>.
            Kondisi ini menunjukkan bahwa berat badan dan tinggi badan
            balita berada pada kategori yang sesuai dengan umur sehingga
            kondisi tersebut perlu dipertahankan melalui pola makan yang
            seimbang dan pemantauan pertumbuhan secara rutin.

        @elseif($analisis->status_gizi == 'Gizi Kurang')

            Berdasarkan hasil perhitungan metode
            <strong>Naive Bayes</strong>,
            balita diklasifikasikan sebagai
            <strong>Gizi Kurang</strong>.
            Kondisi ini menunjukkan bahwa berat badan atau tinggi badan
            balita masih berada di bawah kondisi yang diharapkan sehingga
            diperlukan perhatian terhadap asupan nutrisi dan pemantauan
            pertumbuhan secara berkala.

        @elseif($analisis->status_gizi == 'Gizi Buruk')

            Berdasarkan hasil perhitungan metode
            <strong>Naive Bayes</strong>,
            balita diklasifikasikan sebagai
            <strong>Gizi Buruk</strong>.
            Kondisi ini menunjukkan adanya indikasi kekurangan gizi yang
            memerlukan perhatian lebih lanjut melalui pemantauan kondisi
            kesehatan dan pemenuhan kebutuhan nutrisi balita.

        @elseif($analisis->status_gizi == 'Gizi Lebih')

            Berdasarkan hasil perhitungan metode
            <strong>Naive Bayes</strong>,
            balita diklasifikasikan sebagai
            <strong>Gizi Lebih</strong>.
            Kondisi ini menunjukkan bahwa berat badan balita melebihi kondisi
            yang diharapkan berdasarkan pertumbuhan normal sehingga perlu
            dilakukan pengaturan pola makan dan pemantauan pertumbuhan
            secara rutin.

        @endif

        </p>

    </div>

    @endif

    {{-- TOMBOL PDF --}}
    <div class="export-container">

        <a href="{{ route('hasil.pdf') }}"
           class="btn-red">

           Export PDF

        </a>

    </div>

</div>

@if(isset($debug))

<table class="table table-bordered">

<thead>

<tr>

<th>Status</th>

<th>Prior</th>

<th>Jumlah Kelas</th>

<th>Count Umur</th>

<th>Count BB</th>

<th>Count TB</th>

<th>Likelihood Umur</th>

<th>Likelihood BB</th>

<th>Likelihood TB</th>

<th>Posterior</th>

</tr>

</thead>

<tbody>

@foreach($debug as $kelas=>$d)

<tr>

<td>{{ $kelas }}</td>

<td>{{ $d['prior'] }}</td>

<td>{{ $d['jumlahKelas'] }}</td>

<td>{{ $d['countUmur'] }}</td>

<td>{{ $d['countBB'] }}</td>

<td>{{ $d['countTB'] }}</td>

<td>{{ $d['likelihoodUmur'] }}</td>

<td>{{ $d['likelihoodBB'] }}</td>

<td>{{ $d['likelihoodTB'] }}</td>

<td>{{ $d['posterior'] }}</td>

</tr>

@endforeach

</tbody>

</table>

@endif

@endsection