<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

require_once "classes/Review.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$review = new Review();

$products = $review->getProducts();

$message = "";

if(isset($_POST['add_review']))
{
    $data = [
        'user_id' => $_SESSION['user_id'],
        'product_id' => $_POST['product_id'],
        'rating' => $_POST['rating'],
        'comment' => $_POST['comment']
    ];

    if($review->create($data))
    {
        $message = "Recenzija uspešno dodata!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dodaj recenziju</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php require_once "navbar.php"; ?>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h2>Dodavanje recenzije</h2>
</div>

<div class="card-body">

<?php if($message): ?>

<div class="alert alert-success">
<?= $message ?>
</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>Proizvod</label>

<select name="product_id" class="form-control">

<?php foreach($products as $product): ?>

<option value="<?= $product['id']; ?>">

<?= $product['name']; ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">

<label>Ocena</label>

<select name="rating" class="form-control">

<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>

</select>

</div>

<div class="mb-3">

<label>Komentar</label>

<textarea
name="comment"
class="form-control"
rows="4"></textarea>

</div>

<button
type="submit"
name="add_review"
class="btn btn-primary">

Dodaj recenziju

</button>

</form>

</div>

</div>

</div>

</body>
</html>