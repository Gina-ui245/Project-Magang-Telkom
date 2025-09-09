<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Evidence Karyawan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
    /* Impor Font Raleway dari Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap');

    /* Gaya Umum untuk Body */
    body {
        margin: 0;
        font-family: 'Raleway', sans-serif;
        /* Menggunakan font Raleway */
        background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
        url("{{ asset('gedung-telkom.jpg') }}");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    /* Container Utama Form Login (Efek Glassmorphism) */
    .login-container {
        width: 800px;
        height: 500px;
        display: flex;
        border-radius: 20px;
        overflow: hidden;

        background: rgba(255, 255, 255, 0.15);
        /* Latar semi-transparan */
        backdrop-filter: blur(10px);
        /* Efek blur utama */
        -webkit-backdrop-filter: blur(10px);
        /* Untuk browser Safari */
        border: 1px solid rgba(255, 255, 255, 0.2);
        /* Border tipis untuk efek kaca */
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    }

    /* Kolom Kiri (Informasi Sistem) */
    .login-info {
        flex: 1;
        background-color: #A30000;
        /* Merah gelap yang tidak terlalu tajam */
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px;
        text-align: center;
    }

    .login-info h1 {
        font-size: 2.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
    }

    /* Kolom Kanan (Form Login) */
    .login-form-container {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 2rem;
        color: #000000;
        /* Warna teks hitam */
    }

    /* Grup Input Form */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #000000;
        /* Warna teks label abu-abu gelap */
    }

    /* Input Fields (Username, Password) */
    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid rgba(0, 0, 0, 0.2);
        /* Border hitam transparan */
        background: rgba(255, 255, 255, 0.5);
        /* Latar input putih semi-transparan */
        border-radius: 10px;
        font-size: 1rem;
        color: #000000;
        /* Warna teks saat mengetik: hitam */
        box-sizing: border-box;
    }

    .form-group input::placeholder {
        color: black;
        /* Warna placeholder abu-abu gelap */
    }

    .form-group input:focus {
        outline: none;
        border-color: #A30000;
        /* Warna border saat fokus: merah gelap Telkom */
    }

    /* Tombol Login */
    .btn-login {
        width: 100%;
        padding: 15px;
        border: none;
        background-color: #E60000;
        /* Merah terang Telkom */
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 10px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 10px;
    }

    .btn-login:hover {
        background-color: #c00;
    }

    /* Opsi Form (Remember Me, Forgot Password) */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        font-size: 0.9rem;
        color: #000000;
        /* Warna teks abu-abu gelap */
    }

    /* Checkbox Remember Me */
    .remember-me {
        display: flex;
        align-items: center;
    }

    .remember-me input[type="checkbox"] {
        /* Targetkan hanya input type checkbox */
        margin-right: 5px;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        width: 18px;
        height: 18px;
        border: 1px solid #999;
        border-radius: 3px;
        background-color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        vertical-align: middle;
        /* Reset padding untuk checkbox */
        padding: 0;
        min-width: unset;
    }

    .remember-me input[type="checkbox"]:checked {
        background-color: #E60000;
        border-color: #E60000;
    }

    .remember-me input[type="checkbox"]:checked::before {
        content: '\2713';
        /* Simbol centang */
        display: block;
        color: white;
        font-size: 14px;
        text-align: center;
        line-height: 16px;
    }

    /* Link Forgot Password dan Register */
    .forgot-password,
    .register-link a {
        color: #E60000;
        /* Merah terang Telkom */
        text-decoration: none;
        font-weight: 600;
    }

    .forgot-password:hover,
    .register-link a:hover {
        text-decoration: underline;
    }

    /* Link Register */
    .register-link {
        text-align: center;
        margin-top: 20px;
        color: black;
        /* Warna teks abu-abu gelap */
        font-size: 0.9rem;
    }

    /* CSS untuk Ikon Input Field */
    .icon-input {
        position: relative;
    }

    .icon-input i {
        position: absolute;
        left: 15px;
        /* Posisi ikon dari kiri */
        top: 65%;
        /* Posisi vertikal, disesuaikan agar di tengah input */
        transform: translateY(-50%);
        color: black;
        /* Warna ikon abu-abu */
        font-size: 1.1rem;
        pointer-events: none;
        /* Agar ikon tidak menghalangi interaksi input */
    }

    .icon-input input {
        padding-left: 45px;
        /* Tambah padding kiri agar teks tidak menimpa ikon */
    }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-info">
            <h1>Sistem Evidence Karyawan</h1>
            <p>Digitalisasi proses bukti kerja untuk efisiensi dan transparansi.</p>
        </div>

        <div class="login-form-container">
            <h2>Login</h2>
            <form action="{{ url('/login-process') }}" method="POST">
                @csrf
                <div class="form-group icon-input">
                    <label for="username">Username</label>
                    <i class="fas fa-user"></i> <input type="text" id="username" name="username"
                        placeholder="Masukkan username Anda" required>
                </div>
                <div class="form-group icon-input">
                    <label for="password">Password</label>
                    <i class="fas fa-lock"></i> <input type="password" id="password" name="password"
                        placeholder="Masukkan password Anda" required>
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <div class="register-link">
                <p>Don't have an account? <a href="#">Register</a></p>
            </div>
        </div>
    </div>

</body>

</html>
