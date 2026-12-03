<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = "libros"; require __DIR__ . "/menu.php"; ?>

<div class="container py-5">

    <div class="encabezado">
        <img src="vistas/img/libros.jpg" alt="Libros" class="encabezado-img">
        <div>
            <h1>Gestión de Libros</h1>
            <p class="mb-0">El catálogo de libros con su stock disponible.</p>
        </div>
    </div>

    <?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger">
        No se puede eliminar este registro porque está siendo usado en otra tabla.
        Primero elimina o cambia los registros que dependen de él.
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">

        <h4 class="subtitulo-lista">Lista de libros</h4>

        <a href="index.php?modulo=libros&accion=registrar" class="btn-nuevo">
            + Registrar libro
        </a>

    </div>

    <div class="panel">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Stock</th>
                        <th>ID del autor</th>
                        <th>ID de la categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($libros as $f): ?>

                    <tr>
                        <td><?php echo $f["ID"]; ?></td>
                        <td><?php echo $f["TITULO"]; ?></td>
                        <td><?php echo $f["STOCK"]; ?></td>
                        <td><?php echo $f["ID_AUTOR"]; ?></td>
                        <td><?php echo $f["ID_CATEGORIA"]; ?></td>

                        <td>
                            <a href="index.php?modulo=libros&accion=editar&id=<?php echo $f["ID"]; ?>"
                               class="btn-editar">
                                Editar
                            </a>

                            <a href="index.php?modulo=libros&accion=eliminar&id=<?php echo $f["ID"]; ?>"
                               class="btn-eliminar">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    <?php if (count($libros) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No hay libros registrados.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="mb-0">
            Total de libros:
            <span class="contador"><?php echo count($libros); ?></span>
        </p>

    </div>

</div>

</body>
</html>
