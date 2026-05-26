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

$json = file_get_contents("../data/certificados.json");

$certificados = json_decode($json, true) ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tipo = $_POST["tipo"] ?? null;

    $nuevo = [

        "id_certificado" => uniqid("CERT-"),

        "ru" => $usuario["usuario"],

        "nombre" => $usuario["nombre"],

        "tipo" => $tipo,

        "estado" => "Generado",

        "fecha" => date("Y-m-d H:i:s")
    ];

    $certificados[] = $nuevo;

    file_put_contents(
        "../data/certificados.json",
        json_encode(
            $certificados,
            JSON_PRETTY_PRINT
        )
    );

    $success = "Solicitud enviada correctamente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Certificados</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">

    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-info text-white">

            <h4>
                Solicitud de Certificados
            </h4>

        </div>

        <div class="card-body">

            <?php if(isset($success)) { ?>

                <div class="alert alert-success">

                    <?php echo $success; ?>

                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-3">

                    <label>
                        Tipo de Certificado
                    </label>

                    <select
                        name="tipo"
                        class="form-control"
                        required
                    >

                        <option value="">
                            Seleccione
                        </option>

                        <option>
                            Certificado de Notas
                        </option>

                        <option>
                            Certificado de Estudios
                        </option>

                        <option>
                            Certificado de Inscripción
                        </option>

                    </select>

                </div>

                <button class="btn btn-info text-white">

                    Solicitar Certificado

                </button>

            </form>

            <hr>

            <h5>
                Mis Solicitudes
            </h5>

            <table class="table table-bordered table-hover table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Fecha</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $tiene = false;
                    ?>

                    <?php foreach($certificados as $c) { ?>

                        <?php
                        if ($c["ru"] == $usuario["usuario"]) {

                            $tiene = true;
                        ?>

                            <tr>

                                <td>
                                    <?php echo $c["id_certificado"]; ?>
                                </td>

                                <td>
                                    <?php echo $c["tipo"]; ?>
                                </td>

                                <td>
                                    <span class="badge bg-success">Generado</span>
                                </td>

                                <td>
                                    <?php echo $c["fecha"]; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } ?>

                    <?php if(!$tiene) { ?>

                        <tr>

                            <td colspan="4" class="text-center">

                                No existen solicitudes registradas.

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