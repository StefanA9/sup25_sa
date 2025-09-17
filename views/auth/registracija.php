<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
</head>
<body>
    <h2>Registracija</h2>
    <form method="POST" action="index.php?stranica=auth&akcija=registracija">
        Ime: <input type="text" name="ime" required><br>
        Prezime: <input type="text" name="prezime" required><br>
        Email: <input type="email" name="email" required><br>
        Lozinka: <input type="password" name="lozinka" required><br>
        <button type="submit">Registruj se</button>
    </form>
</body>
</html>