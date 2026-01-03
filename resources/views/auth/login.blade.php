<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f5f2;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(111, 78, 55, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .btn-login {
            background: #6f4e37;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
        }

        .form-control {
            background: #f8f5f2;
            border: none;
            padding: 12px;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h3 class="text-center mb-4 fw-bold" style="color: #6f4e37">Kafe Login</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-login fw-bold">MASUK</button>
        </form>
    </div>
</body>

</html>