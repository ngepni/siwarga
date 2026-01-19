<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIWarga</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        
        <div class="auth-left">
            <div class="auth-header">
                <h1 style="color: #0d6efd; font-weight: bold;">SIWarga</h1> 
                <h3 style="margin-top: 10px;">Welcome back!</h3>
                <p style="color: #6c757d;">Enter your Credentials to access your account</p>
            </div>

            <form action="../../process/auth_login.php" method="POST">
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group" style="margin-top: 15px;">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn-primary" style="margin-top: 25px;">Login</button>
            </form>

            <p style="margin-top: 20px; font-size: 14px; text-align: center;">
                Don't have an account? <a href="register.php" style="color: #0d6efd; font-weight: 600;">Registration</a>
            </p>
        </div>

        <div class="auth-right"></div>
        
    </div>
</body>
</html>