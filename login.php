<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HanapBuhay Admin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1e3a8a; /* HanapBuhay Blue */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .btn-login {
            background-color: #facc15; /* HanapBuhay Yellow */
            color: #1e3a8a;
            font-weight: bold;
            border: none;
        }
        .btn-login:hover {
            background-color: #eab308;
            color: #1e3a8a;
        }
        .form-label {
            font-weight: 600;
            color: #374151;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">Hanap<span class="text-warning">Buhay</span></h2>
            <p class="text-muted">Admin Portal Access</p>
        </div>

        <form action="admin_dashboard.php">
            <div class="mb-3">
                <label for="username" class="form-label text-start d-block">Username</label>
                <input type="text" class="form-control p-3" id="username" placeholder="Enter username" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-start d-block">Password</label>
                <input type="password" class="form-control p-3" id="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-login w-100 p-3 shadow-sm rounded-3">
                Login to Dashboard
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="#" class="text-decoration-none small text-muted">Forgot password?</a>
        </div>
    </div>

</body>
</html>