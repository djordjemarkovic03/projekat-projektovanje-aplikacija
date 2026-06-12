<?php

require_once "classes/Product.php";

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$product = new Product();

if(isset($_POST['add_product']))
{
    $data = [
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'category' => $_POST['category'],
        'image' => ''
    ];

    if($product->create($data))
    {
       header("Location: products.php");
exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dodaj proizvod</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once "navbar.php"; ?>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h2>Dodavanje proizvoda</h2>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Naziv proizvoda</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Opis</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Kategorija</label>
                    <input type="text" name="category" class="form-control">
                </div>

                <button type="submit"
                        name="add_product"
                        class="btn btn-success">
                    Dodaj proizvod
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>