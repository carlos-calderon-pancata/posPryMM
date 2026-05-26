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

$jsonUsuarios = file_get_contents("../data/usuarios.json");
$usuarios = json_decode($jsonUsuarios, true) ?? [];

$jsonInscripciones = file_get_contents("../data/inscripciones.json");
$inscripciones = json_decode($jsonInscripciones, true) ?? [];

$jsonMaterias = file_get_contents("../data/materias.json");
$materias = json_decode($jsonMaterias, true) ?? [];

$jsonCertificados = file_get_contents("../data/certificados.json");
$certificados = json_decode($jsonCertificados, true) ?? [];

$totalEstudiantes = 0;

foreach ($usuarios as $u) {

    if ($u["rol"] == "estudiante") {

        $totalEstudiantes++;
    }
}

$totalInscripciones = count($inscripciones);

$totalCertificados = count($certificados);

$materiasPopulares = [];

foreach ($inscripciones as $i) {

    $nombre = $i["materia"];

    if (!isset($materiasPopulares[$nombre])) {

        $materiasPopulares[$nombre] = 0;
    }

    $materiasPopulares[$nombre]++;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Reportes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">
        Reportes y Estadísticas
    </h2>

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow border-primary mb-4">

                <div class="card-body">

                    <h5>
                        Estudiantes
                    </h5>

                    <h2>
                        <?php echo $totalEstudiantes; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-success mb-4">

                <div class="card-body">

                    <h5>
                        Inscripciones
                    </h5>

                    <h2>
                        <?php echo $totalInscripciones; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-info mb-4">

                <div class="card-body">

                    <h5>
                        Certificados
                    </h5>

                    <h2>
                        <?php echo $totalCertificados; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-dark text-white">

            <h4>
                Materias Más Solicitadas
            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>Materia</th>
                        <th>Total Inscripciones</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($materiasPopulares)) { ?>

                        <tr>

                            <td colspan="2" class="text-center">

                                No existen registros.

                            </td>

                        </tr>

                    <?php } ?>

                    <?php foreach($materiasPopulares as $materia => $cantidad) { ?>

                        <tr>

                            <td>
                                <?php echo $materia; ?>
                            </td>

                            <td>
                                <?php echo $cantidad; ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<?php include("../includes/footer.php"); ?>
</body>

</html>