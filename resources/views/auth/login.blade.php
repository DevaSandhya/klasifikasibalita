<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Gizi Balita</title>

    @vite('resources/css/app.css')
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Login</h2>
        <p>Masuk ke sistem</p>

        <form method="POST" action="/login">
            @csrf

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="email">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-auth">Login</button>
        </form>

        <div class="auth-footer">
            <p>Belum punya akun? <a href="/register">Daftar</a></p>
        </div>
    </div>
</div>

</body>
</html>