<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #264b6d;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 18px;
            width: 100%;
            max-width: 400px;
            color: white;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
            animation: fadeZoom 0.8s cubic-bezier(.68,-0.55,.27,1.55);
            transition: 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        @keyframes fadeZoom {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.25);
            border: none;
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.85);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: white;
            color: black;
            box-shadow: 0 0 10px rgba(255, 221, 87, 0.6);
        }

        /* supaya option terlihat jelas */
        .form-control option {
            color: black;
        }

        /* tambahan supaya select tidak belang */
        select.form-control {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        select.form-control:focus {
            background: white;
            color: black;
            box-shadow: 0 0 10px rgba(255, 221, 87, 0.6);
        }

        select.form-control:valid {
            background: white;
            color: black;
        }

        .btn-login {
            background-color: #FFDD57;
            border: none;
            color: black;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #FFC107;
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .text-link {
            color: #FFDD57;
            text-decoration: none;
            transition: 0.3s;
        }

        .text-link:hover {
            color: #FFC107;
            text-decoration: underline;
        }

        .toggle-password {
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="login-card text-center">

    <h2 class="mb-4 fw-bold">Register</h2>

    <form method="POST" action="/register">
        @csrf

        <div class="input-group mb-3">
            <span class="input-group-text">
                <i class="fas fa-user"></i>
            </span>
            <input type="text" class="form-control" name="name" placeholder="Nama" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text">
                <i class="fas fa-envelope"></i>
            </span>
            <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text">
                <i class="fas fa-building"></i>
            </span>
            <select class="form-control" name="department_id" required>
                <option value="" disabled selected>-- Pilih Department --</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text">
                <i class="fas fa-sitemap"></i>
            </span>
            <select class="form-control" name="division_id" required>
                <option value="" disabled selected>-- Pilih Division --</option>
                @foreach($divisions as $division)
                    <option value="{{ $division->id }}">
                        {{ $division->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text">
                <i class="fas fa-lock"></i>
            </span>
            <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
            <span class="input-group-text toggle-password" onclick="togglePassword()">
                <i class="fas fa-eye" id="eyeIcon"></i>
            </span>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Register
        </button>
    </form>

    <div class="mt-3">
        <a href="/login" class="text-link">Already have an account? Login</a>
    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        password.type = "password";
        eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>