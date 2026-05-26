<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION["usuario"]["rol"] != "estudiante") {

    header("Location: ../auth/login.php");
    exit;
}

$usuario = $_SESSION["usuario"];

$jsonInscripciones = file_get_contents("../data/inscripciones.json");

$inscripciones = json_decode($jsonInscripciones, true) ?? [];

$jsonMaterias = file_get_contents("../data/materias.json");

$materias = json_decode($jsonMaterias, true) ?? [];

$jsonHistorial = file_get_contents("../data/historial.json");

$historial = json_decode($jsonHistorial, true) ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idInscripcion = $_POST["id_inscripcion"] ?? null;

    foreach ($inscripciones as $key => $ins) {

        if (
            $ins["id_inscripcion"] == $idInscripcion &&
            $ins["ru"] == $usuario["usuario"]
        ) {

            foreach ($materias as &$m) {

                if ($m["id"] == $ins["id_materia"]) {

                    $m["cupos_disponibles"]++;
                }
            }

            unset($m);

            $nuevoHistorial = [

                "usuario" => $usuario["usuario"],

                "accion" =>
                    "Retiro de materia " .
                    $ins["materia"],

                "fecha" => date("Y-m-d H:i:s")
            ];

            $historial[] = $nuevoHistorial;

            unset($inscripciones[$key]);

            file_put_contents(
                "../data/inscripciones.json",
                json_encode(
                    array_values($inscripciones),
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

            $success = "Materia retirada correctamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Retiro de Materias</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">

    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-danger text-white">

            <h4>
                Retiro de Materias
            </h4>

        </div>

        <div class="card-body">

            <?php if(isset($success)) { ?>

                <div class="alert alert-success">

                    <?php echo $success; ?>

                </div>

            <?php } ?>

            <table class="table table-bordered table-hover table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>Sigla</th>
                        <th>Materia</th>
                        <th>Paralelo</th>
                        <th>Fecha Inscripción</th>
                        <th>Acción</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $tieneMaterias = false;
                    ?>

                    <?php foreach($inscripciones as $ins) { ?>

                        <?php
                        if ($ins["ru"] == $usuario["usuario"]) {

                            $tieneMaterias = true;
                        ?>

                            <tr>

                                <td>
                                    <?php echo $ins["sigla"]; ?>
                                </td>

                                <td>
                                    <?php echo $ins["materia"]; ?>
                                </td>

                                <td>
                                    <?php echo $ins["paralelo"]; ?>
                                </td>

                                <td>
                                    <?php echo $ins["fecha"]; ?>
                                </td>

                                <td>

                                    <form method="POST">

                                        <input
                                            type="hidden"
                                            name="id_inscripcion"
                                            value="<?php echo $ins["id_inscripcion"]; ?>"
                                        >

                                        <button
                                            class="btn btn-danger"
                                        >
                                            Retirar
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } ?>

                    <?php if(!$tieneMaterias) { ?>

                        <tr>

                            <td colspan="5" class="text-center">

                                No tienes materias inscritas.

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
<?php include("../includes/footer.php"); ?>
</html>