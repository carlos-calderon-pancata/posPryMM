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

    $usuarioSeleccionado = $_POST["usuario"];

    foreach ($usuarios as &$u) {

        if ($u["usuario"] == $usuarioSeleccionado) {

            $u["turno"]["rezagado"] = true;
        }
    }

    unset($u);

    file_put_contents(
        "../data/usuarios.json",
        json_encode(
            $usuarios,
            JSON_PRETTY_PRINT
        )
    );

    $success = "Estudiante habilitado como rezagado.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Rezagados</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow-lg rounded-4">

        <div class="card-header bg-warning">

            <h4>
                Gestión de Rezagados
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

                        <th>RU</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Acción</th>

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

                                    <?php if(
                                        isset($u["turno"]["rezagado"]) &&
                                        $u["turno"]["rezagado"]
                                    ) { ?>

                                        <span class="badge bg-success">

                                            Habilitado

                                        </span>

                                    <?php } else { ?>

                                        <span class="badge bg-danger">

                                            No habilitado

                                        </span>

                                    <?php } ?>

                                </td>

                                <td>

                                    <form method="POST">

                                        <input
                                            type="hidden"
                                            name="usuario"
                                            value="<?php echo $u["usuario"]; ?>"
                                        >

                                        <button
                                            class="btn btn-warning"
                                        >
                                            Habilitar Rezagado
                                        </button>

                                    </form>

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