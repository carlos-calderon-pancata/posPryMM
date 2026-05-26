<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION["usuario"]["rol"] != "administrador") {

    header("Location: ../auth/login.php");
    exit;
}

$usuario = $_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Administrador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <span class="navbar-brand">
            Panel Administrativo
        </span>

        <a
            href="../auth/logout.php"
            class="btn btn-danger"
        >
            Cerrar Sesión
        </a>

    </div>

</nav>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow border-primary mb-4">

                <div class="card-body">

                    <h5>
                        Horarios
                    </h5>

                    <p>
                        Generar turnos de inscripción.
                    </p>

                    <a
                        href="horarios.php"
                        class="btn btn-primary"
                    >
                        Gestionar
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-success mb-4">

                <div class="card-body">

                    <h5>
                        Inscripciones
                    </h5>

                    <p>
                        Ver registros académicos.
                    </p>

                    <a
                        href="inscripciones.php"
                        class="btn btn-success"
                    >
                        Ver
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-warning mb-4">

                <div class="card-body">

                    <h5>
                        Cupos
                    </h5>

                    <p>
                        Administrar paralelos.
                    </p>

                    <a
                        href="cupos.php"
                        class="btn btn-warning"
                    >
                        Gestionar
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-danger mb-4">

                <div class="card-body">

                    <h5>
                        Rezagados
                    </h5>

                    <p>
                        Habilitar estudiantes rezagados.
                    </p>

                    <a
                        href="rezagados.php"
                        class="btn btn-danger"
                    >
                        Gestionar
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-secondary mb-4">

                <div class="card-body">

                    <h5>
                        Reportes
                    </h5>

                    <p>
                        Estadísticas del sistema.
                    </p>

                    <a
                        href="reportes.php"
                        class="btn btn-secondary"
                    >
                        Ver Reportes
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
<?php include("../includes/footer.php"); ?>
</body>

</html>