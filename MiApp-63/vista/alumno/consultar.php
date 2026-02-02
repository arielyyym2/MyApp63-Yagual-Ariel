<?php
require_once __DIR__ . '/../../controlador/AlumnoControlador.php';
// Paginación
$registrosPorPagina = 8;
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($paginaActual - 1) * $registrosPorPagina;

// Obtener todos los alumnos
$todos = AlumnoControlador::obtenerTodos();
$totalAlumnos = count($todos);

// Cortar el array para esta página
$alumnos = array_slice($todos, $inicio, $registrosPorPagina);

// Calcular número total de páginas
$totalPaginas = ceil($totalAlumnos / $registrosPorPagina);

include __DIR__ . '/../layout/header.php';
?>

<div class="container mt-4">
   
    <div class="d-flex justify-content-between align-items-center mb-4">
       
        <a href="index.php?accion=menu" class="btn btn-secondary mb-3">← Volver al Menú</a>
    </div>

    <h3>Listado de Alumnos</h3>
    <table class="table table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha Nacimiento</th>
                <th>accion</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alumnos as $a): ?>
                <tr>
                    <td><?= $a['Id'] ?></td>
                    <td><?= $a['Cedula'] ?></td>
                    <td><?= $a['Nombre'] ?></td>
                    <td><?= $a['Apellido'] ?></td>
                    <td><?= $a['Correo'] ?></td>
                    <td><?= $a['Telefono'] ?></td>
                    <td><?= $a['FechaNacimiento'] ?></td>
                    <td> <a href="index.php?accion=editarAlumno&id=<?= $a['Id'] ?>" class="btn btn-sm btn-warning">Editar</a> </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <nav>
    <ul class="pagination justify-content-center">
        <?php if ($paginaActual > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?accion=consultarAlumnos&pagina=<?= $paginaActual - 1 ?>">Anterior</a>
            </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <li class="page-item <?= ($i == $paginaActual) ? 'active' : '' ?>">
                <a class="page-link" href="?accion=consultarAlumnos&pagina=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($paginaActual < $totalPaginas): ?>
            <li class="page-item">
                <a class="page-link" href="?accion=consultarAlumnos&pagina=<?= $paginaActual + 1 ?>">Siguiente</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
