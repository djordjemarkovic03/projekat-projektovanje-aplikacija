<?php

require_once "classes/Product.php";

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$product = new Product();

$products = $product->read();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Proizvodi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once "navbar.php"; ?>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h2>Lista proizvoda</h2>
        </div>

        <a href="add_product.php" class="btn btn-primary">
    Dodaj novi proizvod
</a>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                   <tr>
                    <th>ID</th>
                    <th>Naziv</th>
                    <th>Opis</th>
                    <th>Kategorija</th>
                    <th>Akcije</th>
                </tr>
                </thead>

                <tbody>

                <?php foreach($products as $row): ?>

                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['description']; ?></td>
                        <td><?= $row['category']; ?></td>
                        <td>
                        <a href="edit_product.php?id=<?= $row['id']; ?>"
                            class="btn btn-warning btn-sm">
                            Izmeni
                        </a>

                        <a href="delete_product.php?id=<?= $row['id']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Da li ste sigurni?')">
                        Obriši
                        </a>
                    </td>
                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>