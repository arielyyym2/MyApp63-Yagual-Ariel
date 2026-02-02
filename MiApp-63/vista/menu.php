<?php include __DIR__ . '/layout/header.php'; ?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0">Menu Principal</h2>
        <a class="btn btn-outline-primary" href="index.php?accion=logout">Cerrar Sesion</a>
    </div>
    <p class="mb-4">
        Bienvenido,
        <strong>
            <?= isset($_SESSION['Usuario']) ? strtoupper($_SESSION['Usuario']) : 'Usuario' ?>
        </strong>
    </p>
    <div class="row">

        <div class="col-12 col-md-8 mx-auto mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Alumnos</h5>
                    <p class="card-text">Gestión de estudiantes.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="../index.php?accion=registrarAlumno" class="btn btn-outline-primary btn-sm">Registrar</a>
                        <a href="../index.php?accion=consultarAlumnos" class="btn btn-outline-secondary btn-sm">Consultar</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-8 mx-auto mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Docentes</h5>
                    <p class="card-text">Gestión de profesores.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="../index.php?accion=registrarDocente" class="btn btn-outline-primary btn-sm">Registrar</a>
                        <a href="../index.php?accion=consultarDocentes" class="btn btn-outline-secondary btn-sm">Consultar</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-8 mx-auto mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Cursos</h5>
                    <p class="card-text">Gestión de materias o asignaturas.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="../index.php?accion=registrarMaterias" class="btn btn-outline-primary btn-sm">Registrar</a>
                        <a href="../index.php?accion=consultarMaterias" class="btn btn-outline-secondary btn-sm">Consultar</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>