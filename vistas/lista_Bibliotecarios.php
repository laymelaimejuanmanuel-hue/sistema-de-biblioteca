<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliotecarios | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = "bibliotecarios"; require __DIR__ . "/menu.php"; ?>

<div class="container py-5">

    <div class="encabezado">
        <img src="vistas/img/bibliotecarios.jpg" alt="Bibliotecarios" class="encabezado-img">
        <div>
            <h1>Gestión de Bibliotecarios</h1>
            <p class="mb-0">Administra al personal que atiende la biblioteca.</p>
        </div>
    </div>

    <?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger">
        No se puede eliminar este registro porque está siendo usado en otra tabla.
        Primero elimina o cambia los registros que dependen de él.
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">

        <h4 class="subtitulo-lista">Lista de bibliotecarios</h4>

        <a href="index.php?modulo=bibliotecarios&accion=registrar" class="btn-nuevo">
            + Registrar bibliotecario
        </a>

    </div>

    <div class="panel">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Turno</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($bibliotecarios as $f): ?>

                    <tr>
                        <td><?php echo $f["ID"]; ?></td>
                        <td><?php echo $f["NOMBRE"]; ?></td>
                        <td><?php echo $f["APELLIDO"]; ?></td>
                        <td><?php echo $f["DNI"]; ?></td>
                        <td><?php echo $f["TELEFONO"]; ?></td>
                        <td><?php echo $f["TURNO"]; ?></td>

                        <td>
                            <a href="index.php?modulo=bibliotecarios&accion=editar&id=<?php echo $f["ID"]; ?>"
                               class="btn-editar">
                                Editar
                            </a>

                            <a href="index.php?modulo=bibliotecarios&accion=eliminar&id=<?php echo $f["ID"]; ?>"
                               class="btn-eliminar">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    <?php if (count($bibliotecarios) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No hay bibliotecarios registrados.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="mb-0">
            Total de bibliotecarios:
            <span class="contador"><?php echo count($bibliotecarios); ?></span>
        </p>

    </div>

</div>

</body>
</html>
