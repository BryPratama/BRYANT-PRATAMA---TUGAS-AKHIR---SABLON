<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pratama Jaya Print</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e9ecef;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .logo-login {
            max-width: 150px;
            margin-bottom: 20px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }
        .btn-hapus {
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <img src="{{ asset('img/LOGO.png') }}" alt="Logo" class="logo-login">
        
        <h4 class="mb-4 fw-bold text-secondary">PRATAMA JAYA PRINT</h4>
        
        <form action="{{ url('/login') }}" method="POST" id="formLogin">
            @csrf
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show text-start p-2 small" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    <strong>Gagal!</strong> {{ $errors->first() }}
                    <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="form-floating mb-3 text-start">
                <input type="text" class="form-control" id="username" name="username" 
                       placeholder="Masukan Username" required value="{{ old('username') }}">
                <label for="username">Username</label>
            </div>

            <div class="form-floating mb-4 text-start">
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Masukan Password" required>
                <label for="password">Password</label>
            </div>

            <div class="row">
                <div class="col-6 pe-1">
                    <button type="submit" class="btn btn-primary btn-login">
                        LOGIN
                    </button>
                </div>
                
                <div class="col-6 ps-1">
                    <button type="button" onclick="hapusIsian()" class="btn btn-danger btn-hapus">
                        HAPUS
                    </button>
                </div>
            </div>

            <div class="mt-4 text-muted small">
                &copy; 2025 Sistem Informasi Sablon
            </div>
        </form>
    </div>

    <script>
        function hapusIsian() {
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
            document.getElementById('username').focus();
        }
    </script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>