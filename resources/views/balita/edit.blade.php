@extends('layouts.admin')

@section('title','Edit Data Balita')

@section('content')

<h1 class="page-title">

Edit Data Balita

</h1>

<div class="welcome-card">

<form action="{{ route('balita.update',$balita->id) }}"
method="POST">

@csrf
@method('PUT')


<div class="form-grid">

    <!-- Nama -->

    <div class="form-group">

        <label>Nama Balita</label>

        <input
            type="text"
            name="nama"
            value="{{ $balita->nama }}"
            required>

    </div>


    <!-- Tanggal -->

    <div class="form-group">

        <label>Tanggal Lahir</label>

        <input
            type="date"
            name="tanggal_lahir"
            value="{{ $balita->tanggal_lahir }}"
            required>

    </div>


    <!-- Berat -->

    <div class="form-group">

        <label>Berat Badan</label>

        <input
            type="number"
            step="0.1"
            name="berat_badan"
            value="{{ $balita->berat_badan }}"
            required>

    </div>


    <!-- Tinggi -->

    <div class="form-group">

        <label>Tinggi Badan</label>

        <input
            type="number"
            step="0.1"
            name="tinggi_badan"
            value="{{ $balita->tinggi_badan }}"
            required>

    </div>


    <!-- Jenis Kelamin -->

    <div class="form-group">

        <label>Jenis Kelamin</label>

        <select name="jenis_kelamin">

            <option value="L"
            {{ $balita->jenis_kelamin=='L' ? 'selected':'' }}>

            Laki-Laki

            </option>

            <option value="P"
            {{ $balita->jenis_kelamin=='P' ? 'selected':'' }}>

            Perempuan

            </option>

        </select>

    </div>


    <!-- Status -->

    <div class="form-group">

        <label>Status Gizi</label>

        <select name="status_gizi">

            <option value="Baik"
            {{ $balita->status_gizi=='Baik' ? 'selected':'' }}>

            Baik

            </option>


            <option value="Kurang"
            {{ $balita->status_gizi=='Kurang' ? 'selected':'' }}>

            Kurang

            </option>


            <option value="Buruk"
            {{ $balita->status_gizi=='Buruk' ? 'selected':'' }}>

            Buruk

            </option>


            <option value="Lebih"
            {{ $balita->status_gizi=='Lebih' ? 'selected':'' }}>

            Lebih

            </option>

        </select>

    </div>


    <!-- Tahun -->

    <div class="form-group">

        <label>Tahun Data</label>

        <select name="tahun">

            @for($i=2023;$i<=2030;$i++)

            <option value="{{ $i }}"
            {{ $balita->tahun==$i ? 'selected':'' }}>

            {{ $i }}

            </option>

            @endfor

        </select>

    </div>


</div>


<div class="button-group">

<button
type="submit"
class="btn-green">

Update Data

</button>


<a href="{{ route('balita.index') }}"
class="btn-cancel">

Kembali

</a>

</div>


</form>

</div>

@endsection