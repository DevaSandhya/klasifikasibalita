@extends('layouts.admin')

@section('title', 'Data Balita')

@section('content')

<h1 class="page-title">
    Data Balita
</h1>

<div class="welcome-card">

<p class="description">
Halaman ini digunakan untuk mengelola data balita.
</p>

<div class="form-container">

<!-- PILIH TAHUN -->
<form method="GET"
      action="{{ route('balita.index') }}"
      class="inline-form">

<label>Pilih Tahun</label>

<select name="tahun" required>

<option value="">
-- Pilih Tahun --
</option>

@for($i=2023;$i<=2025;$i++)

<option value="{{ $i }}"
{{ request('tahun')==$i ? 'selected':'' }}>

{{ $i }}

</option>

@endfor

</select>

<button
type="submit"
class="btn-green">

Set Tahun

</button>

</form>


<!-- IMPORT -->

<form action="{{ route('balita.import') }}"
method="POST"
enctype="multipart/form-data"
class="inline-form">

@csrf

@if(request('tahun'))

<input
type="hidden"
name="tahun"
value="{{ request('tahun') }}">

<input
type="file"
name="file"
required>

<button
type="submit"
class="btn-green">

Import CSV

</button>

@else

<p style="color:red">

Pilih tahun terlebih dahulu

</p>

@endif

</form>


    <!-- TAMBAH MANUAL -->

    <div class="action-buttons">

    <a href="{{ route('balita.create') }}"
    class="btn-blue">

    + Tambah Data

    </a>

    @if(request('tahun'))

    <form action="{{ route('balita.hapusTahun') }}"
      method="POST">

    @csrf

        <input type="hidden"
            name="tahun"
            value="{{ request('tahun') }}">

        <button type="submit"
                class="btn-delete"
                onclick="return confirm(
                'Hapus semua data tahun {{ request('tahun') }} ?'
                )">

            Hapus Data {{ request('tahun') }}

        </button>

    </form>

    @endif

    </div>


</div>

</div>



@if(session('success'))

<div class="success-message">

{{ session('success') }}

</div>

@endif



@if(request('tahun'))

<div class="info-box">

Tahun

<strong>

{{ request('tahun') }}

</strong>

memiliki

<strong>

{{ $balitas->total() }}

</strong>

data balita

</div>

@endif




<div class="welcome-card">

<h3>

Data Balita
({{ request('tahun') ?? 'Semua' }})

</h3>


<div class="table-container">

<div class="table-container">

<div class="pagination-wrapper">

<div class="pagination-info">
Showing {{ $balitas->firstItem() }}
to {{ $balitas->lastItem() }}
of {{ $balitas->total() }} results
</div>

{{ $balitas->links() }}

</div>

<table class="table-admin">

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Tanggal Lahir</th>
<th>Berat</th>
<th>Tinggi</th>
<th>Jenis Kelamin</th>
<th>Status Gizi</th>
<th>Aksi</th>

</tr>

</thead>


<tbody>

@forelse($balitas as $index=>$data)

<tr>

<td>

{{ $balitas->firstItem()+$index }}

</td>

<td>

{{ $data->nama }}

</td>

<td>

{{ $data->tanggal_lahir }}

</td>

<td>

{{ $data->berat_badan }}

</td>

<td>

{{ $data->tinggi_badan }}

</td>

<td>

{{ $data->jenis_kelamin }}

</td>

<td>

{{ $data->status_gizi }}

</td>


<td class="action-column">

<a href="{{ route('balita.edit',$data->id) }}"
class="btn-edit">

Edit

</a>

<form
action="{{ route('balita.destroy',$data->id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus data?')"
class="btn-delete">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8"
style="text-align:center">

Belum ada data

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection