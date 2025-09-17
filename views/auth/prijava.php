<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Prijava</title>
</head>
<body>
    <h2>Prijava</h2>
    <form method="POST" action="index.php?stranica=auth&akcija=prijava">
        Email: <input type="email" name="email" required><br>
        Lozinka: <input type="password" name="lozinka" required><br>
        <button type="submit">Prijavi se</button>
    </form>
</body>
</html>