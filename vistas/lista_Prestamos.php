<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamos | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = "prestamos"; require __DIR__ . "/menu.php"; ?>

<div class="container py-5">

    <div class="encabezado">
        <img src="vistas/img/prestamos.jpg" alt="Préstamos" class="encabezado-img">
        <div>
            <h1>Gestión de Préstamos</h1>
            <p class="mb-0">Registra qué libro se presta, a quién y hasta cuándo.</p>
        </div>
    </div>

    <?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger">
        No se puede eliminar este registro porque está siendo usado en otra tabla.
        Primero elimina o cambia los registros que dependen de él.
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">

        <h4 class="subtitulo-lista">Lista de préstamos</h4>

        <a href="index.php?modulo=prestamos&accion=registrar" class="btn-nuevo">
            + Registrar préstamo
        </a>

    </div>

    <div class="panel">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha de préstamo</th>
                        <th>Fecha límite</th>
                        <th>Fecha de devolución</th>
                        <th>Estado</th>
                        <th>ID del lector</th>
                        <th>ID del libro</th>
                        <th>ID del bibliotecario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($prestamos as $f): ?>

                    <tr>
                        <td><?php echo $f["ID"]; ?></td>
                        <td><?php echo $f["FECHA_PRESTAMO"]; ?></td>
                        <td><?php echo $f["FECHA_LIMITE"]; ?></td>
                        <td><?php echo $f["FECHA_DEVOLUCION"] ?? "—"; ?></td>
                        <td><span class="estado estado-<?php echo strtolower($f["ESTADO"]); ?>"><?php echo $f["ESTADO"]; ?></span></td>
                        <td><?php echo $f["ID_LECTOR"]; ?></td>
                        <td><?php echo $f["ID_LIBRO"]; ?></td>
                        <td><?php echo $f["ID_BIBLIOTECARIO"]; ?></td>

                        <td>
                            <a href="index.php?modulo=prestamos&accion=editar&id=<?php echo $f["ID"]; ?>"
                               class="btn-editar">
                                Editar
                            </a>

                            <a href="index.php?modulo=prestamos&accion=eliminar&id=<?php echo $f["ID"]; ?>"
                               class="btn-eliminar">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    <?php if (count($prestamos) == 0): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            No hay préstamos registrados.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="mb-0">
            Total de préstamos:
            <span class="contador"><?php echo count($prestamos); ?></span>
        </p>

    </div>

</div>

</body>
</html>
