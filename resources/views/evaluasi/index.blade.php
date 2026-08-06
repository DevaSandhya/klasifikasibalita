@extends('layouts.admin')

@section('title','Evaluasi Model')

@section('content')

<h2>Evaluasi Model Naive Bayes</h2>

<div class="card-page">

    <table border="1" width="100%" cellpadding="10">

        <tr>
            <th>Jumlah Data Training</th>
            <td>{{ $dataTraining->count() }}</td>
        </tr>

        <tr>
            <th>Jumlah Data Testing</th>
            <td>{{ $dataTesting->count() }}</td>
        </tr>

        <tr>
            <th>Prediksi Benar</th>
            <td>{{ $benar }}</td>
        </tr>

        <tr>
            <th>Prediksi Salah</th>
            <td>{{ $salah }}</td>
        </tr>

        <tr>
            <th>Akurasi</th>
            <td>{{ $akurasi }} %</td>
        </tr>

        <tr>
            <th>Error Rate</th>
            <td>{{ $errorRate }} %</td>
        </tr>

    </table>

</div>

<br>

<div class="card-page">

    <h3>Hasil Evaluasi</h3>

    <table border="1" width="100%" cellpadding="8">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Balita</th>
                <th>Aktual</th>
                <th>Prediksi</th>
                <th>Hasil</th>
            </tr>
        </thead>

        <tbody>

        @forelse($hasilEvaluasi as $index => $data)

            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $data['nama'] }}</td>
                <td>{{ $data['aktual'] }}</td>
                <td>{{ $data['prediksi'] }}</td>
                <td>
                    @if($data['status'] == 'Benar')
                        <span style="color:green;font-weight:bold;">
                            {{ $data['status'] }}
                        </span>
                    @else
                        <span style="color:red;font-weight:bold;">
                            {{ $data['status'] }}
                        </span>
                    @endif
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="5" align="center">
                    Tidak ada data.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection