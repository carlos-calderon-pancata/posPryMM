<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    if ($_SESSION["usuario"]["rol"] != "estudiante") {

        header("Location: ../auth/login.php");
        exit;
    }
    header("Location: ../auth/login.php");
    exit;
}

$usuario = $_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">

    <div class="card shadow-lg rounded-4">

        <div class="card-body">

            <h2>
                Bienvenido
                <?php echo $usuario["nombre"]; ?>
            </h2>

            <hr>

            <p>
                Sistema de Trámites Académicos UMSA
            </p>

            <div class="row mt-4">

                <div class="col-md-4">

                    <div class="card border-primary mb-3">

                        <div class="card-body">

                            <h5>Inscripción</h5>

                            <p>
                                Realizar inscripción de materias.
                            </p>

                            <a
                                href="inscripcion.php"
                                class="btn btn-primary"
                            >
                                Ingresar
                            </a>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                <div class="card border-danger mb-3">

                    <div class="card-body">

                        <h5>
                            Retiro de Materias
                        </h5>

                        <p>
                            Retirar materias inscritas.
                        </p>

                        <a
                            href="retiro.php"
                            class="btn btn-danger"
                        >
                            Ingresar
                        </a>

                    </div>

                </div>

            </div>

            </div>

        </div>

    </div>

</div>

</body>
<?php include("../includes/footer.php"); ?>
</html>