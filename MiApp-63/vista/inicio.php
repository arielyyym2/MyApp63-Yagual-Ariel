<?php include __DIR__ . '/layout/header.php'; ?>

<style>
    .img-carrusel {
        max-height: 400px;
        object-fit: contain;
    }
</style>

<div class="container my-5 flex-grow-1">
    <div class="text-center">
        <h2>Bienvenido al Sistema de Gestión Académica</h2>
        <p class="lead">Gestion de alumnos, docentes y curso de foma eficiente y centralizada.</p>
    </div>

    <!-- De tarea poner Carrusel  -->
    <div id="infoCarrusel" class="carousel slide" data-bs-ride="carousel" style="max-width: 700px; margin: auto;">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="../assets/img/academico2.jpg" class="d-block w-100 rounded img-carrusel" alt="Gestión de Alumnos">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h5>Gestión de Alumnos</h5>
                    <p>Registra, consulta y organiza la información de los estudiantes.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="../assets/img/academico3.avif" class="d-block w-100 rounded img-carrusel" alt="Gestión de Docentes">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h5>Control Docente</h5>
                    <p>Administra asignaciones y seguimiento de los profesores.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="../assets/img/academico5.avif" class="d-block w-100 rounded img-carrusel" alt="Reportes del Sistema">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h5>Reportes y Estadísticas</h5>
                    <p>Consulta indicadores clave para la toma de decisiones académicas.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="../assets/img/academico6.avif" class="d-block w-100 rounded img-carrusel" alt="Listado de Alumnos">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h5>Listado de Alumnos</h5>
                    <p>Consulta lista de alummnos ingresados al sistema.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="../assets/img/academico7.avif" class="d-block w-100 rounded img-carrusel" alt="Listado de Docentes">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h5>Listado de Docentes</h5>
                    <p>Consulta lista de docentes ingresados al sistema.</p>
                </div>
            </div>

        </div>

        <!-- Controles -->
        <button class="carousel-control-prev" type="button" data-bs-target="#infoCarrusel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#infoCarrusel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
        </button>


        <!-- boton que llama al login -->        
        <div class="text-center mt-4">
            <a href="../vista/login.php" class="btn btn-primary btn-lg">Iniciar Sesión</a>  
        </div>


    </div>


</div>




<?php include __DIR__ . '/layout/footer.php'; ?>