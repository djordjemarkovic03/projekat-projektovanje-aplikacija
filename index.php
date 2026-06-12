<?php

session_start();

?>

<!DOCTYPE html>
<html>
<head>

<title>Početna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php require_once "navbar.php"; ?>

<div class="container mt-5">

<h1>Sistem za upravljanje recenzijama proizvoda</h1>

<p>
Aplikacija omogućava upravljanje proizvodima,
registraciju korisnika, ostavljanje recenzija,
ocenjivanje proizvoda i lajkovanje recenzija.
</p>

<?php if(isset($_SESSION['username'])): ?>

<div class="alert alert-success">

Dobrodošao:

<a href="logout.php" class="btn btn-danger mt-3">
    Logout
</a>
<strong>
<?= $_SESSION['username']; ?>
</strong>

</div>

<?php else: ?>

<div class="alert alert-danger">

Niste prijavljeni.

</div>

<?php endif; ?>

</div>

</body>
</html>