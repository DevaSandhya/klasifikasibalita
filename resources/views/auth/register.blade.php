<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Gizi Balita</title>

    @vite('resources/css/app.css')
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Register</h2>
        <p>Buat akun baru</p>

        <form method="POST" action="/register">
            @csrf

            <div class="input-group">
                <label>Nama</label>
                <input type="text" name="name" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="email">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="input-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-auth">Register</button>
        </form>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="/login">Login</a></p>
        </div>
    </div>
</div>

</body>
</html>