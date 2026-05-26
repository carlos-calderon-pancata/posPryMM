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

$json = file_get_contents("../data/inscripciones.json");

$inscripciones = json_decode($json, true) ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Inscripciones</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>
                Inscripciones Registradas
            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover table-striped table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>RU</th>
                        <th>Nombre</th>
                        <th>Sigla</th>
                        <th>Materia</th>
                        <th>Paralelo</th>
                        <th>Fecha</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($inscripciones)) { ?>

                        <tr>

                            <td colspan="7" class="text-center">

                                No existen inscripciones registradas.

                            </td>

                        </tr>

                    <?php } ?>

                    <?php foreach($inscripciones as $i) { ?>

                        <tr>

                            <td>
                                <?php echo $i["id_inscripcion"]; ?>
                            </td>

                            <td>
                                <?php echo $i["ru"]; ?>
                            </td>

                            <td>
                                <?php echo $i["nombre"]; ?>
                            </td>

                            <td>
                                <?php echo $i["sigla"]; ?>
                            </td>

                            <td>
                                <?php echo $i["materia"]; ?>
                            </td>

                            <td>
                                <?php echo $i["paralelo"]; ?>
                            </td>

                            <td>
                                <?php echo $i["fecha"]; ?>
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