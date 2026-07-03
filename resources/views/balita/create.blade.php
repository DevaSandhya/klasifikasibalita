@extends('layouts.admin')

@section('title','Tambah Data Balita')

@section('content')

<h1 class="page-title">

Tambah Data Balita

</h1>

<div class="welcome-card">

<form action="{{ route('balita.store') }}"
method="POST">

@csrf


<div class="form-grid">

    <!-- Nama -->
    <div class="form-group">

        <label>Nama Balita</label>

        <input type="text"
               name="nama"
               placeholder="Masukkan nama"
               required>

    </div>


    <!-- Tanggal -->
    <div class="form-group">

        <label>Tanggal Lahir</label>

        <input type="date"
               name="tanggal_lahir"
               required>

    </div>


    <!-- Berat -->
    <div class="form-group">

        <label>Berat Badan (kg)</label>

        <input type="number"
               step="0.1"
               name="berat_badan"
               placeholder="Contoh: 12.5"
               required>

    </div>


    <!-- Tinggi -->
    <div class="form-group">

        <label>Tinggi Badan (cm)</label>

        <input type="number"
               step="0.1"
               name="tinggi_badan"
               placeholder="Contoh: 85"
               required>

    </div>


    <!-- Jenis Kelamin -->
    <div class="form-group">

        <label>Jenis Kelamin</label>

        <select name="jenis_kelamin">

            <option value="L">

                Laki-laki

            </option>

            <option value="P">

                Perempuan

            </option>

        </select>

    </div>


    <!-- Status -->
    <div class="form-group">

        <label>Status Gizi</label>

        <select name="status_gizi">

            <option value="Baik">

                Baik

            </option>

            <option value="Kurang">

                Kurang

            </option>

            <option value="Buruk">

                Buruk

            </option>

            <option value="Lebih">

                Lebih

            </option>

        </select>

    </div>


    <!-- Tahun -->
    <div class="form-group">

        <label>Tahun Data</label>

        <select name="tahun">

        @for($i=2023;$i<=2025;$i++)

            <option value="{{$i}}">

                {{$i}}

            </option>

        @endfor

        </select>

    </div>

</div>


<div class="button-group">

<button type="submit" class="btn-green">

Simpan Data

</button>


<a href="{{ route('balita.index') }}"
class="btn-cancel">

Kembali

</a>

</div>

</form>

</div>

@endsection