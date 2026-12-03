<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lectores | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = "lectores"; require __DIR__ . "/menu.php"; ?>

<div class="container py-5">

    <div class="encabezado">
        <img src="vistas/img/lectores.jpg" alt="Lectores" class="encabezado-img">
        <div>
            <h1>Gestión de Lectores</h1>
            <p class="mb-0">Datos de las personas que piden libros prestados.</p>
        </div>
    </div>

    <?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger">
        No se puede eliminar este registro porque está siendo usado en otra tabla.
        Primero elimina o cambia los registros que dependen de él.
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">

        <h4 class="subtitulo-lista">Lista de lectores</h4>

        <a href="index.php?modulo=lectores&accion=registrar" class="btn-nuevo">
            + Registrar lector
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
                        <th>Dirección</th>
                        <th>Correo electrónico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($lectores as $f): ?>

                    <tr>
                        <td><?php echo $f["ID"]; ?></td>
                        <td><?php echo $f["NOMBRE"]; ?></td>
                        <td><?php echo $f["APELLIDO"]; ?></td>
                        <td><?php echo $f["DNI"]; ?></td>
                        <td><?php echo $f["TELEFONO"]; ?></td>
                        <td><?php echo $f["DIRECCION"]; ?></td>
                        <td><?php echo $f["CORREO"]; ?></td>

                        <td>
                            <a href="index.php?modulo=lectores&accion=editar&id=<?php echo $f["ID"]; ?>"
                               class="btn-editar">
                                Editar
                            </a>

                            <a href="index.php?modulo=lectores&accion=eliminar&id=<?php echo $f["ID"]; ?>"
                               class="btn-eliminar">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    <?php if (count($lectores) == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No hay lectores registrados.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="mb-0">
            Total de lectores:
            <span class="contador"><?php echo count($lectores); ?></span>
        </p>

    </div>

</div>

</body>
</html>
