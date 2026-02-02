<?php include __DIR__ . '/layout/header.php'; ?>

<div class="container mt-5 text-center flex-grow-1">

    <h2>Inicio de Sesión</h2>
    <form action="/index.php?accion=procesarLogin" method="POST" class="mx-auto" style="max-width: 450px;">

        <div class="mb-3">
            <label for="username" class="form-label">Usuario</label>
            <input type="text" class="form-control"  name="Usuario" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Clave</label>
            <input type="password" class="form-control"  name="Clave" required>
        </div>
        
        <!-- Agregar el codigo para mostrar el mensaje, se valida con $error==1 -->

        <div class="mb-3 d-grid">
            <button type="submit" class="btn btn-success">Ingresar</button>
        </div>

        <div class="mb-3 d-grid">
            <a class="btn btn-outline-primary" href="index.php?accion=inicio">Regresar Al inicio</a>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
                <div class="alert alert-danger text-center p-2">
                    Usuario o clave incorrectos.
                </div>
        <?php endif; ?>
        
    </form>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>