<?php

session_start();

require_once "classes/Review.php";
require_once "classes/Like.php";

$review = new Review();
$like = new Like();

$reviews = $review->getAllReviews();

?>

<!DOCTYPE html>
<html>
<head>

<title>Recenzije</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php require_once "navbar.php"; ?>

<div class="container mt-5">

<h2 class="mb-4">Sve recenzije</h2>

<table class="table table-bordered table-striped">

<thead>

<tr>
    <th>Korisnik</th>
    <th>Proizvod</th>
    <th>Ocena</th>
    <th>Komentar</th>
    <th>Datum</th>
    <th>Lajkovi</th>
</tr>

</thead>

<tbody>

<?php foreach($reviews as $row): ?>

<tr>

<td><?= $row['username']; ?></td>

<td><?= $row['product_name']; ?></td>

<td><?= $row['rating']; ?>/5</td>

<td><?= $row['comment']; ?></td>

<td><?= $row['created_at']; ?></td>

<td>

<?php
$totalLikes = $like->countLikes($row['id']);
?>

<a
href="like_review.php?id=<?= $row['id']; ?>"
class="btn btn-primary btn-sm">

👍 <?= $totalLikes ?>

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</body>
</html>