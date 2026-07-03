<!DOCTYPE html>
<html>

<head>
    <title>Hasil Klasifikasi Naive Bayes</title>

<style>

body{
    font-family: Arial, sans-serif;
    font-size:12px;
}

h2{
    text-align:center;
    margin-bottom:30px;
}

h3{
    margin-top:20px;
    margin-bottom:10px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:20px;
}

table, th, td{
    border:1px solid black;
}

th{
    background:#f2f2f2;
}

th,td{
    padding:8px;
    text-align:center;
}

.analisis{
    border:1px solid black;
    padding:10px;
    text-align:justify;
    line-height:1.8;
}

</style>

</head>

<body>

<h2>Hasil Klasifikasi Naive Bayes</h2>


{{-- HASIL KLASIFIKASI --}}
<h3>Hasil Klasifikasi</h3>

<table>

<tr>
    <th>Umur</th>
    <th>Kategori Umur</th>
    <th>BB</th>
    <th>Kategori BB</th>
    <th>TB</th>
    <th>Kategori TB</th>
    <th>Hasil</th>
</tr>

@if(!empty($hasil))

@foreach($hasil as $data)

<tr>
    <td>{{ $data['umur_input'] }} bulan</td>
    <td>{{ $data['kategori_umur'] }}</td>
    <td>{{ $data['bb_input'] }} kg</td>
    <td>{{ $data['kategori_bb'] }}</td>
    <td>{{ $data['tb_input'] }} cm</td>
    <td>{{ $data['kategori_tb'] }}</td>
    <td>
        <strong>{{ $data['status_gizi'] }}</strong>
    </td>
</tr>

@endforeach

@endif

</table>


{{-- PROBABILITAS --}}
@if(!empty($probabilitas))

<h3>Probabilitas Naive Bayes</h3>

<table>

<tr>
    <th>Status Gizi</th>
    <th>Nilai Probabilitas</th>
</tr>

@foreach($probabilitas as $kelas=>$nilai)

<tr>
    <td>{{ $kelas }}</td>
    <td>{{ number_format($nilai,6) }}</td>
</tr>

@endforeach

</table>

@endif


{{-- ANALISIS HASIL --}}
@if(!empty($hasil))

@php
$analisis = $hasil[0];
@endphp

<h3>Analisis Hasil</h3>

<div class="analisis">

@if($analisis['status_gizi']=='Gizi Baik')

Berdasarkan hasil perhitungan metode
<b>Naive Bayes</b>, balita diklasifikasikan
sebagai <b>Gizi Baik</b>.
Kondisi ini menunjukkan bahwa berat badan dan
tinggi badan balita berada pada kategori yang
sesuai dengan umur sehingga kondisi tersebut
perlu dipertahankan melalui pola makan yang
seimbang dan pemantauan pertumbuhan secara rutin.

@elseif($analisis['status_gizi']=='Gizi Kurang')

Berdasarkan hasil perhitungan metode
<b>Naive Bayes</b>, balita diklasifikasikan
sebagai <b>Gizi Kurang</b>.
Kondisi ini menunjukkan bahwa berat badan atau
tinggi badan balita masih berada di bawah kondisi
yang diharapkan sehingga diperlukan perhatian
terhadap asupan nutrisi dan pemantauan
pertumbuhan secara berkala.

@elseif($analisis['status_gizi']=='Gizi Buruk')

Berdasarkan hasil perhitungan metode
<b>Naive Bayes</b>, balita diklasifikasikan
sebagai <b>Gizi Buruk</b>.
Kondisi ini menunjukkan adanya indikasi
kekurangan gizi yang memerlukan perhatian
lebih lanjut terhadap kondisi kesehatan dan
pemenuhan kebutuhan nutrisi balita.

@elseif($analisis['status_gizi']=='Gizi Lebih')

Berdasarkan hasil perhitungan metode
<b>Naive Bayes</b>, balita diklasifikasikan
sebagai <b>Gizi Lebih</b>.
Kondisi ini menunjukkan bahwa berat badan
balita melebihi kondisi yang diharapkan sehingga
perlu dilakukan pengaturan pola makan dan
pemantauan pertumbuhan secara rutin.

@endif

</div>

@endif

</body>
</html>