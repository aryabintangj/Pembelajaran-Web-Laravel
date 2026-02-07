<!DOCTYPE html>
<html>
<head>
    <title>Portfolio Arya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Arya Portfolio</a>
    </div>
</nav>

<div class="container mt-5">

    <!-- Hero / Home -->
    <div class="text-center mb-5">
        <h1>Halo, Saya Arya</h1>
        <p class="lead">Web Developer | Laravel | Flutter | Forex Trader</p>
    </div>

    <!-- About -->
    <section class="mb-5">
        <h2>Tentang Saya</h2>
        <p>
            Saya adalah seorang developer yang sedang belajar pengembangan web menggunakan Laravel
            dan pengembangan aplikasi mobile menggunakan Flutter. Saya juga memiliki minat dalam
            trading forex khususnya XAUUSD.
        </p>
    </section>

    <!-- Projects -->
    <section class="mb-5">
        <h2>Project Saya</h2>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Aplikasi Kasir Java</h5>
                <p class="card-text">Aplikasi desktop dengan fitur absensi RFID dan manajemen transaksi.</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Aplikasi Management Kos</h5>
                <p class="card-text">Aplikasi Android & Laravel untuk pengelolaan data penghuni dan pembayaran.</p>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="mb-5">
        <h2>Kontak</h2>
        <p>Email: aryabintangig2@email.com</p>
        <p>WhatsApp: 087760465163</p>
    </section>

</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3">
    © {{ date('Y') }} Arya Portfolio
</footer>

</body>
</html>
