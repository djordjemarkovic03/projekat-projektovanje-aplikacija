<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

require_once "classes/Product.php";

$product = new Product();

$id = $_GET['id'];

$row = $product->getById($id);

if(isset($_POST['update_product']))
{
    $data = [
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'category' => $_POST['category']
    ];

    $product->update($id, $data);

    header("Location: products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Izmena proizvoda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h2>Izmena proizvoda</h2>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Naziv proizvoda</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="<?= $row['name']; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Opis</label>

                    <textarea
                        name="description"
                        class="form-control"><?= $row['description']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Kategorija</label>

                    <input
                        type="text"
                        name="category"
                        class="form-control"
                        value="<?= $row['category']; ?>">
                </div>

                <button
                    type="submit"
                    name="update_product"
                    class="btn btn-success">
                    Sačuvaj izmene
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>