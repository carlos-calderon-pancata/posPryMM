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

$json = file_get_contents("../data/usuarios.json");

$usuarios = json_decode($json, true) ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $horaBase = 8;

    foreach ($usuarios as &$u) {

        if ($u["rol"] == "estudiante") {

            $horaInicio = str_pad($horaBase, 2, "0", STR_PAD_LEFT) . ":00";

            $horaFin = str_pad($horaBase + 1, 2, "0", STR_PAD_LEFT) . ":00";

            $u["turno"] = [

                "fecha" => date("Y-m-d"),

                "hora_inicio" => $horaInicio,

                "hora_fin" => $horaFin,

                "rezagado" => false
            ];

            $horaBase++;
        }
    }

    unset($u);

    shuffle($usuarios);

    file_put_contents(
        "../data/usuarios.json",
        json_encode(
            $usuarios,
            JSON_PRETTY_PRINT
        )
    );

    $success = "Turnos generados correctamente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Horarios</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h4>
                Generación de Turnos
            </h4>

        </div>

        <div class="card-body">

            <?php if(isset($success)) { ?>

                <div class="alert alert-success">

                    <?php echo $success; ?>

                </div>

            <?php } ?>

            <form method="POST">

                <button class="btn btn-primary">

                    Generar Horarios Aleatorios

                </button>

            </form>

            <hr>

            <table class="table table-bordered table-hover table-striped">

                <thead>

                    <tr>

                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Inicio</th>
                        <th>Fin</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($usuarios as $u) { ?>

                        <?php if($u["rol"] == "estudiante") { ?>

                            <tr>

                                <td>
                                    <?php echo $u["usuario"]; ?>
                                </td>

                                <td>
                                    <?php echo $u["nombre"]; ?>
                                </td>

                                <td>
                                    <?php echo $u["turno"]["fecha"] ?? "-"; ?>
                                </td>

                                <td>
                                    <?php echo $u["turno"]["hora_inicio"] ?? "-"; ?>
                                </td>

                                <td>
                                    <?php echo $u["turno"]["hora_fin"] ?? "-"; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<?php include("../includes/footer.php"); ?>

</body>

</html>