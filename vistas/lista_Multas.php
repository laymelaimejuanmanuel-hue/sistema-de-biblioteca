<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multas | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = "multas"; require __DIR__ . "/menu.php"; ?>

<div class="container py-5">

    <div class="encabezado">
        <img src="vistas/img/multas.jpg" alt="Multas" class="encabezado-img">
        <div>
            <h1>Gestión de Multas</h1>
            <p class="mb-0">Controla las multas por retrasos o daños.</p>
        </div>
    </div>

    <?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger">
        No se puede eliminar este registro porque está siendo usado en otra tabla.
        Primero elimina o cambia los registros que dependen de él.
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">

        <h4 class="subtitulo-lista">Lista de multas</h4>

        <a href="index.php?modulo=multas&accion=registrar" class="btn-nuevo">
            + Registrar multa
        </a>

    </div>

    <div class="panel">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Monto</th>
                        <th>Motivo</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>ID del préstamo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($multas as $f): ?>

                    <tr>
                        <td><?php echo $f["ID"]; ?></td>
                        <td><?php echo number_format($f["MONTO"], 2); ?></td>
                        <td><?php echo $f["MOTIVO"]; ?></td>
                        <td><?php echo $f["FECHA"]; ?></td>
                        <td><span class="estado estado-<?php echo strtolower($f["ESTADO"]); ?>"><?php echo $f["ESTADO"]; ?></span></td>
                        <td><?php echo $f["ID_PRESTAMO"]; ?></td>

                        <td>
                            <a href="index.php?modulo=multas&accion=editar&id=<?php echo $f["ID"]; ?>"
                               class="btn-editar">
                                Editar
                            </a>

                            <a href="index.php?modulo=multas&accion=eliminar&id=<?php echo $f["ID"]; ?>"
                               class="btn-eliminar">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    <?php if (count($multas) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No hay multas registrados.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="mb-0">
            Total de multas:
            <span class="contador"><?php echo count($multas); ?></span>
        </p>

    </div>

</div>

</body>
</html>
