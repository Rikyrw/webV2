<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin • GreenPoint</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/lucide-static@0.469.0/font/lucide.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-container { background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); width: 100%; max-width: 480px; overflow: hidden; }
        .login-header { background: #059669; padding: 28px; text-align: center; color: white; }
        .login-header h1 { font-size: 24px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; justify-content: center; gap: 12px; }
        .login-header p { opacity: 0.95; font-size: 13px; }
        .login-form { padding: 34px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 15px; transition: border-color 0.15s; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #059669; }
        .btn-login { width: 100%; padding: 12px; background: #059669; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-login:hover { background: #047857; }
        .alert { padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .select-wrapper { position: relative; width: 100%; }
        .select-wrapper::after { content: '⌄'; position: absolute; right: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #6b7280; font-size: 16px; }
        .password-group { position: relative; }
        .toggle-pass { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="brand">
                <h2 style="color: white; margin:0; font-weight:700;">GreenPoint Admin</h2>
            </div>
            <h1><i class="lucide-lock"></i> Admin Login</h1>
            <p>Masuk untuk mengelola sistem bank sampah</p>
        </div>
        <div class="login-form">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="form-group">
                    <label for="email"><i class="lucide-mail"></i> Email</label>
                    <input type="email" id="email" name="email" required value="{{ old('email') }}" autofocus>
                </div>

                <div class="form-group">
                    <label for="password"><i class="lucide-key"></i> Password</label>
                    <div class="password-group">
                        <input type="password" id="password" name="password" required>
                        <button type="button" id="togglePassword" class="toggle-pass">👁️</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="role"><i class="lucide-shield"></i> Login Sebagai</label>
                    <div class="select-wrapper">
                        <select id="role" name="role" required>
                            <option value="admin" {{ old('role', 'admin') === 'admin' ? 'selected' : '' }}>Admin Sistem</option>
                            <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="lucide-log-in"></i> Masuk ke Dashboard
                </button>
            </form>
        </div>
    </div>

    <script>
        // Auto-focus handled by HTML, show/hide password
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
        });

        // Auto-select role based on email content
        document.getElementById('email').addEventListener('blur', function() {
            const email = this.value.toLowerCase();
            const roleSelect = document.getElementById('role');
            if (email.includes('superadmin')) roleSelect.value = 'superadmin';
            else if (email.includes('admin')) roleSelect.value = 'admin';
        });
    </script>
</body>
</html>
