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

date_default_timezone_set("America/La_Paz");

$fechaActual = date("Y-m-d");
$horaActual = date("H:i");

$turno = $usuario["turno"] ?? null;

$accesoPermitido = false;

if ($turno) {

    if ($turno["rezagado"] == true) {

        $accesoPermitido = true;

    } else {

        if (
            $fechaActual == $turno["fecha"] &&
            $horaActual >= $turno["hora_inicio"] &&
            $horaActual <= $turno["hora_fin"]
        ) {

            $accesoPermitido = true;
        }
    }
}

$jsonMaterias = file_get_contents("../data/materias.json");
$materias = json_decode($jsonMaterias, true) ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idMateria = $_POST["materia"] ?? null;

    $jsonInscripciones = file_get_contents("../data/inscripciones.json");
    $inscripciones = json_decode($jsonInscripciones, true) ?? [];

    $jsonHistorial = file_get_contents("../data/historial.json");
    $historial = json_decode($jsonHistorial, true) ?? [];

    foreach ($materias as &$m) {

        if ($m["id"] == $idMateria) {

            if ($m["cupos_disponibles"] <= 0) {

                $error = "El paralelo ya no tiene cupos.";

            } else {

                $yaInscrito = false;

                foreach ($inscripciones as $ins) {

                    if (
                        $ins["ru"] == $usuario["usuario"] &&
                        $ins["id_materia"] == $idMateria
                    ) {

                        $yaInscrito = true;
                    }
                }

                if ($yaInscrito) {

                    $error = "Ya estás inscrito en esta materia.";

                } else {

                    $nuevaInscripcion = [

                        "id_inscripcion" => uniqid("INS-"),

                        "ru" => $usuario["usuario"],

                        "nombre" => $usuario["nombre"],

                        "id_materia" => $m["id"],

                        "sigla" => $m["sigla"],

                        "materia" => $m["materia"],

                        "paralelo" => $m["paralelo"],

                        "fecha" => date("Y-m-d H:i:s")

                    ];

                    $inscripciones[] = $nuevaInscripcion;

                    $m["cupos_disponibles"]--;

                    $nuevoHistorial = [

                        "usuario" => $usuario["usuario"],

                        "accion" =>
                            "Inscripción en " .
                            $m["materia"],

                        "fecha" => date("Y-m-d H:i:s")
                    ];

                    $historial[] = $nuevoHistorial;

                    file_put_contents(
                        "../data/inscripciones.json",
                        json_encode(
                            $inscripciones,
                            JSON_PRETTY_PRINT
                        )
                    );

                    file_put_contents(
                        "../data/materias.json",
                        json_encode(
                            $materias,
                            JSON_PRETTY_PRINT
                        )
                    );

                    file_put_contents(
                        "../data/historial.json",
                        json_encode(
                            $historial,
                            JSON_PRETTY_PRINT
                        )
                    );

                    $success = "Inscripción realizada correctamente.";
                }
            }
        }
    }
    unset($m);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Inscripción</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4>
                Inscripción de Materias
            </h4>

        </div>

        <div class="card-body">

            <?php if(!$accesoPermitido) { ?>

    <div class="alert alert-danger">

        Tu horario de inscripción no está habilitado.

        <hr>

        <strong>Fecha:</strong>
        <?php echo $turno["fecha"]; ?>

        <br>

        <strong>Horario:</strong>
        <?php echo $turno["hora_inicio"]; ?>
        -
        <?php echo $turno["hora_fin"]; ?>

    </div>

<?php } ?>

            <?php if(isset($error)) { ?>

                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>

            <?php } ?>

            <?php if(isset($success)) { ?>

                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>

            <?php } ?>

            <table class="table table-bordered table-hover table-striped">

                <thead>

                    <tr>

                        <th>Sigla</th>
                        <th>Materia</th>
                        <th>Paralelo</th>
                        <th>Docente</th>
                        <th>Horario</th>
                        <th>Cupos</th>
                        <th>Acción</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if($accesoPermitido) { ?>
                    <?php foreach($materias as $m) { ?>

                        <tr>

                            <td>
                                <?php echo $m["sigla"]; ?>
                            </td>

                            <td>
                                <?php echo $m["materia"]; ?>
                            </td>

                            <td>
                                <?php echo $m["paralelo"]; ?>
                            </td>

                            <td>
                                <?php echo $m["docente"]; ?>
                            </td>

                            <td>
                                <?php echo $m["horario"]; ?>
                            </td>

                            <td>
                                <?php echo $m["cupos_disponibles"]; ?>
                            </td>

                            <td>

                                <?php if($m["cupos_disponibles"] > 0) { ?>

                                    <form method="POST">

                                        <input
                                            type="hidden"
                                            name="materia"
                                            value="<?php echo $m["id"]; ?>"
                                        >

                                        <button
                                            class="btn btn-success"
                                        >
                                            Inscribirse
                                        </button>

                                    </form>

                                <?php } else { ?>

                                    <button
                                        class="btn btn-danger"
                                        disabled
                                    >
                                        Lleno
                                    </button>

                                <?php } ?>

                            </td>

                        </tr>

                    <?php } ?>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
<?php include("../includes/footer.php"); ?>
</html>