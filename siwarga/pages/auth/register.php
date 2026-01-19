<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - SIWarga</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-left">
            <div class="auth-header">
                <h1>SIWarga</h1>
                <h3>Registration Now</h3>
                <p>Create your account to join the community</p>
            </div>

            <form action="../../process/auth_register.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Your full name" required>
                </div>
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <button type="submit" class="btn-primary">Registration</button>
            </form>

            <p style="margin-top: 20px; font-size: 14px;">
                Have an account? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Sign in</a>
            </p>
        </div>
        <div class="auth-right"></div>
    </div>
</body>
</html>