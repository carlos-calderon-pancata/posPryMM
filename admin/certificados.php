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

$json = file_get_contents("../data/certificados.json");

$certificados = json_decode($json, true) ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"] ?? null;

    foreach ($certificados as &$c) {

        if ($c["id_certificado"] == $id) {

            $c["estado"] = "Aprobado";
        }
    }

    unset($c);

    file_put_contents(
        "../data/certificados.json",
        json_encode(
            $certificados,
            JSON_PRETTY_PRINT
        )
    );

    $success = "Certificado aprobado.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Administrar Certificados</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-primary text-white">

            <h4>
                Gestión de Certificados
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

                        <th>ID</th>
                        <th>RU</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Acción</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($certificados as $c) { ?>

                        <tr>

                            <td>
                                <?php echo $c["id_certificado"]; ?>
                            </td>

                            <td>
                                <?php echo $c["ru"]; ?>
                            </td>

                            <td>
                                <?php echo $c["nombre"]; ?>
                            </td>

                            <td>
                                <?php echo $c["tipo"]; ?>
                            </td>

                            <td>
                                <?php echo $c["estado"]; ?>
                            </td>

                            <td>

                                <?php if($c["estado"] == "Pendiente") { ?>

                                    <form method="POST">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo $c["id_certificado"]; ?>"
                                        >

                                        <button
                                            class="btn btn-success"
                                        >
                                            Aprobar
                                        </button>

                                    </form>

                                <?php } else { ?>

                                    <button
                                        class="btn btn-secondary"
                                        disabled
                                    >
                                        Finalizado
                                    </button>

                                <?php } ?>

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