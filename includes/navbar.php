<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

    <div class="container">

        <a class="navbar-brand" href="#">

            Sistema UMSA

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
        >

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="menu"
        >

            <ul class="navbar-nav me-auto">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="../estudiante/dashboard.php"
                    >
                        Inicio
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="../estudiante/inscripcion.php"
                    >
                        Inscripción
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="../estudiante/retiro.php"
                    >
                        Retiro
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="../estudiante/certificados.php"
                    >
                        Certificados
                    </a>

                </li>

            </ul>

            <span class="text-white me-3">

                <?php
                echo $_SESSION["usuario"]["nombre"];
                ?>

            </span>

            <a
                href="../auth/logout.php"
                class="btn btn-danger"
            >
                Salir
            </a>

        </div>

    </div>

</nav>