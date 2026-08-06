@extends('layouts.app')

@section('content')

<div class="card-page">

    <h2>Tentang Sistem</h2>

    <br>

    <div class="info-box">
        <strong>Sistem Klasifikasi Status Gizi Balita</strong>
    </div>

    <br>

    <p>
        Sistem ini merupakan aplikasi berbasis web yang dikembangkan untuk membantu
        proses klasifikasi status gizi balita menggunakan metode
        <strong>Naive Bayes</strong>. Sistem memanfaatkan data balita berupa umur,
        berat badan, dan tinggi badan untuk menghasilkan klasifikasi status gizi
        secara otomatis.
    </p>

    <br>

    <h3>Tujuan Sistem</h3>

    <ul>
        <li>Membantu petugas kesehatan dalam melakukan klasifikasi status gizi balita.</li>
        <li>Mempercepat proses pengolahan data balita.</li>
        <li>Mengurangi kesalahan perhitungan secara manual.</li>
        <li>Menyajikan hasil klasifikasi yang mudah dipahami.</li>
    </ul>

    <br>

    <h3>Metode yang Digunakan</h3>

    <p>
        Sistem ini menggunakan metode <strong>Naive Bayes</strong>, yaitu salah satu
        metode klasifikasi berbasis probabilitas yang menghitung peluang setiap kelas
        berdasarkan data latih yang tersedia. Dalam penelitian ini, atribut yang
        digunakan meliputi:
    </p>

    <ul>
        <li>Umur Balita</li>
        <li>Berat Badan</li>
        <li>Tinggi Badan</li>
    </ul>

    <br>

    <h3>Fitur Sistem</h3>

    <ul>
        <li>Dashboard informasi pengguna</li>
        <li>Pengujian data balita</li>
        <li>Klasifikasi status gizi balita</li>
        <li>Riwayat hasil klasifikasi</li>
        <li>Export hasil klasifikasi ke PDF</li>
    </ul>

    <br>

    <h3>Studi Kasus</h3>

    <p>
        Desa Tunjungtirto
    </p>

    <br>

    <h3>Teknologi</h3>

    <table class="table">
        <tr>
            <td width="220"><strong>Framework</strong></td>
            <td>Laravel 13</td>
        </tr>

        <tr>
            <td><strong>Bahasa Pemrograman</strong></td>
            <td>PHP 8</td>
        </tr>

        <tr>
            <td><strong>Database</strong></td>
            <td>MySQL</td>
        </tr>

        <tr>
            <td><strong>Metode</strong></td>
            <td>Naive Bayes</td>
        </tr>
    </table>

    <br>

    <h3>Pengembang</h3>

    <p>
        <strong>I Putu Deva Sandhya Pratama</strong><br>
        Program Studi Teknik Informatika<br>
        Institut Teknologi Nasional Malang
    </p>

</div>

@endsection