<?php

require_once "classes/User.php";

$user = new User();

$message = "";

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($user->register($username, $email, $password))
    {
        $message = "Registracija uspešna!";
    }
    else
    {
        $message = "Greška prilikom registracije!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registracija</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h2>Registracija korisnika</h2>
        </div>

        <div class="card-body">

            <?php if($message): ?>
                <div class="alert alert-info">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Korisničko ime</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label>Lozinka</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>
                </div>

                <button
                    type="submit"
                    name="register"
                    class="btn btn-success">
                    Registruj se
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>