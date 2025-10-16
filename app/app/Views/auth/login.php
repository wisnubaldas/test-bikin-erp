<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Belekok ERP</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
            padding: 32px;
        }

        .login-card h1 {
            margin: 0 0 8px;
            font-size: 26px;
            text-align: center;
            color: #1f2937;
        }

        .login-card p {
            text-align: center;
            color: #6b7280;
            margin-bottom: 24px;
        }

        button {
            width: 100%;
            padding: 12px 16px;
        }
    </style>
</head>
<body>
<div class="login-card">
    <h1>Belekok ERP</h1>
    <p>Silakan masuk untuk mulai bekerja</p>

    <?= view('partials/flash_messages') ?>

    <form action="<?= base_url('login') ?>" method="post" onsubmit="return handleLoginSubmit(event)">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= old('username', 'admin') ?>" required autocomplete="username">
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="Admin@123" required autocomplete="current-password">
            </div>
            <div>
                <button type="submit" class="button">Masuk</button>
            </div>
        </div>
    </form>
</div>
<script>
    async function handleLoginSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const submitButton = form.querySelector('button[type="submit"]');
        const defaultText = submitButton.textContent;

        submitButton.disabled = true;
        submitButton.textContent = 'Memproses...';

        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        submitButton.disabled = false;
        submitButton.textContent = defaultText;

        const data = await response.json().catch(() => null);
        console.log(data)
        if (response.ok && data) {
            window.location.href = data.redirect || '<?= base_url('dashboard') ?>';
            return false;
        }

        alert((data && data.message) || 'Login gagal, periksa kembali akun anda.');
        return false;
    }
</script>
</body>
</html>
