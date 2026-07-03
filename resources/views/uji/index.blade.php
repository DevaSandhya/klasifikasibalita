@extends('layouts.app')

@section('title', 'Data Uji')

@section('content')

<h2>Data Uji</h2>

<div class="card-page">

    <p>Masukkan data balita.</p>

    <form action="/klasifikasi/proses" method="POST" id="formUji">
        @csrf

        <div class="form-group">
            <label>Umur (bulan)</label>
            <span>:</span>
            <input type="number"
                name="umur"
                id="umur"
                min="0"
                max="60"
                required>

            <small>Maksimal 60 bulan</small>
        </div>

        <div class="form-group">
            <label>Berat Badan (kg)</label>
            <span>:</span>
            <input type="number"
                name="bb"
                id="bb"
                step="0.1"
                min="1"
                max="30"
                required>

            <small>Maksimal 30 kg</small>
        </div>

        <div class="form-group">
            <label>Tinggi Badan (cm)</label>
            <span>:</span>
            <input type="number"
                name="tb"
                id="tb"
                step="0.1"
                min="30"
                max="150"
                required>

            <small>Maksimal 150 cm</small>
        </div>

        <button type="submit" class="btn-action">
            Proses Klasifikasi
        </button>

    </form>

</div>

<script>

document.getElementById('formUji')
.addEventListener('submit', function(e){

    let umur = parseFloat(
        document.getElementById('umur').value
    );

    let bb = parseFloat(
        document.getElementById('bb').value
    );

    let tb = parseFloat(
        document.getElementById('tb').value
    );

    if(umur > 60){
        alert('Umur tidak boleh lebih dari 60 bulan');
        e.preventDefault();
        return;
    }

    if(bb > 30){
        alert('Berat badan balita tidak boleh lebih dari 30 kg');
        e.preventDefault();
        return;
    }

    if(tb > 150){
        alert('Tinggi badan balita tidak boleh lebih dari 150 cm');
        e.preventDefault();
        return;
    }

});

</script>

@endsection