<?php

session_start();

require_once "classes/User.php";

$user = new User();

$message = "";

if(isset($_POST['login']))
{
    $result = $user->login(
        $_POST['email'],
        $_POST['password']
    );

    if($result)
    {
        $_SESSION['user_id'] = $result['id'];
        $_SESSION['username'] = $result['username'];

        header("Location: index.php");
        exit();
    }
    else
    {
        $message = "Pogrešan email ili lozinka!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h2>Prijava korisnika</h2>
</div>

<div class="card-body">

<?php if($message): ?>

<div class="alert alert-danger">
<?= $message ?>
</div>

<?php endif; ?>

<form method="POST">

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
name="login"
class="btn btn-primary">

Prijavi se

</button>

</form>

</div>

</div>

</div>

</body>
</html>