<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Helpdesk System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background:#264b6d;
    color: white;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero {
    text-align: center;
    padding: 30px;
}

.hero h1 {
    font-weight: bold;
}

.hero p {
    opacity: 0.9;
}

/* ANIMASI */
.lottie-box {
    width: 300px;
    margin: 0 auto;
}

.btn-group-custom {
    margin-top: 20px;
}

.btn-custom {
    background: #FFDD57;
    color: black;
    border: none;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-custom:hover {
    background: #FFC107;
    transform: translateY(-3px);
}

.card-info {
    margin-top: 25px;
    background: rgba(255,255,255,0.15);
    padding: 18px;
    border-radius: 16px;
    backdrop-filter: blur(10px);
}

@media(max-width:768px){
    .lottie-box{
        width: 200px;
    }

    .hero{
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="hero">

    <!-- ANIMASI HELPDESK -->
    <div class="lottie-box">
        <lottie-player
            src="https://assets10.lottiefiles.com/packages/lf20_jcikwtux.json"
            background="transparent"
            speed="1"
            loop
            autoplay>
        </lottie-player>
    </div>

    <h1>Helpdesk System</h1>
    <p>Sistem pengaduan & manajemen tiket secara online</p>

    <div class="btn-group-custom">
        <a href="/login" class="btn btn-custom me-2">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
        <a href="/register" class="btn btn-custom">
            <i class="bi bi-person-plus"></i> Register
        </a>
    </div>

    <div class="card-info">
        <p class="mb-0">
            Laporkan masalah Anda, kami akan membantu menyelesaikannya.
            Tracking status laporan realtime & mudah digunakan.
        </p>
    </div>
</div>

<!-- LOTTIE SCRIPT -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

</body>
</html>