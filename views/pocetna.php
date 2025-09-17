<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platforma za Online Kurseve</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">EduPlatform</a>
            <div class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['korisnik_id'])): ?>
                    <span class="navbar-text me-3">Prijavljeni ste kao: <strong><?php echo $_SESSION['email']; ?></strong></span>
                    <a class="btn btn-outline-light btn-sm" href="index.php?stranica=auth&akcija=odjava">Odjavi se</a>
                <?php else: ?>
                    <a class="nav-link" href="index.php?stranica=auth&akcija=prijava">Prijavi se</a>
                    <a class="nav-link" href="index.php?stranica=auth&akcija=registracija">Registruj se</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <h1 class="display-4 mb-4">Dobrodošli na Platformu!</h1>
                <p class="lead">Ovo je početna stranica naše aplikacije za online kurseve.</p>
                <p class="text-success">Uspešno smo postavili MVC strukturu!</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>




    <div class="container mt-5">
    <h2 class="text-center mb-4">Naši Kursevi</h2>
    <div class="row">
        <?php foreach ($kursevi as $kurs): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="<?php echo $kurs['slika_url']; ?>" class="card-img-top" alt="<?php echo $kurs['naslov']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $kurs['naslov']; ?></h5>
                    <p class="card-text"><?php echo $kurs['opis']; ?></p>
                    <p class="text-primary fw-bold">Cena: <?php echo number_format($kurs['cena'], 2); ?> RSD</p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>