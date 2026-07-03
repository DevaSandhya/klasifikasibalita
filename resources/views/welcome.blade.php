<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sistem Gizi Balita</title>

    @vite('resources/css/app.css')

</head>

<body>

<section class="hero">

    <div class="hero-text">

        <span class="hero-tag">
            Sistem Kesehatan Balita
        </span>

        <h1>
            Klasifikasi Status Gizi Balita
        </h1>

        <p>
            Membantu tenaga kesehatan dan orang tua
            dalam melakukan klasifikasi status gizi
            balita menggunakan metode Naive Bayes
            secara cepat dan akurat.
        </p>

        <div class="buttons">

            <a href="/login"
               class="btn btn-login">
                Login

            </a>

            <a href="/register"
               class="btn btn-register">
                Register

            </a>

        </div>

    </div>

    <div class="hero-image">
        <img src="https://cdn-icons-png.flaticon.com/512/4320/4320371.png"
             alt="balita">

    </div>

</section>
<!-- FITUR -->
<section class="features">
    <h2>Fitur Utama</h2>

        <p class="feature-subtitle">
            Sistem membantu proses klasifikasi status gizi balita secara lebih cepat dan efisien
        </p>

        <div class="feature-box">

        <div class="card">

            <div class="feature-icon">⚡</div>

                <h3>Analisis Cepat</h3>

                    <p>
                        Proses klasifikasi dapat dilakukan dalam hitungan detik.
                    </p>

        </div>

            <div class="card">

                <div class="feature-icon">📊</div>

            <h3>Akurat</h3>
                <p>
                    Menggunakan metode Naive Bayes untuk mendukung hasil klasifikasi.
                </p>

            </div>

        <div class="card">

            <div class="feature-icon">💻</div>

            <h3>Mudah Digunakan</h3>

            <p>
                Tampilan sederhana sehingga mudah dipahami pengguna.
            </p>

        </div>

    </div>

</section>

<footer class="footer">
    © {{ date('Y') }}
    Sistem Klasifikasi Status Gizi Balita

</footer>

</body>
</html>