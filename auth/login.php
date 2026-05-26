<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $json = file_get_contents("../data/usuarios.json");
    $usuarios = json_decode($json, true);

    foreach ($usuarios as $user) {

        if (
            $user["usuario"] == $usuario &&
            $user["password"] == $password
        ) {

            $_SESSION["usuario"] = $user;

            if ($user["rol"] == "administrador") {

                header("Location: ../admin/dashboard.php");

            } else {

                header("Location: ../estudiante/dashboard.php");
            }

            exit;
        }
    }

    $error = "Credenciales incorrectas";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-4">

            <div class="card shadow-lg rounded-4">

                <div class="card-header text-center">
                    <h3>Iniciar Sesión</h3>
                </div>

                <div class="card-body">

                    <?php if(isset($error)) { ?>

                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label>Usuario</label>

                            <input
                                type="text"
                                name="usuario"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label>Contraseña</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >

                        </div>

                        <button class="btn btn-primary w-100">
                            Ingresar
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
<?php include("../includes/footer.php"); ?>
</html>