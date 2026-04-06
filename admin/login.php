<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
        }

        .login-card {
            border-radius: 15px;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card login-card shadow-lg p-4" style="width: 370px;">

        <div class="text-center mb-3">
            <i class="bi bi-shield-lock-fill text-primary" style="font-size: 40px;"></i>
            <h4 class="mt-2">Login Admin</h4>
            <small class="text-muted">Silakan masuk ke dashboard</small>
        </div>

        <!-- 🔥 ALERT ERROR -->
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center">
                Email atau password salah!
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <!-- SHOW PASSWORD -->
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" onclick="togglePassword()">
                <label class="form-check-label">Tampilkan Password</label>
            </div>

            <!-- BUTTON -->
            <button class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

        </form>

        <!-- LINK KEMBALI -->
        <div class="text-center mt-3">
            <a href="../index.php" class="text-decoration-none">← Kembali ke Beranda</a>
        </div>

    </div>

</div>

<!-- 🔥 SCRIPT DI BAWAH (BIAR RAPI) -->
<script>
function togglePassword() {
    const pass = document.querySelector('input[name="password"]');
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>