<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = "libros"; require __DIR__ . "/menu.php"; ?>

<div class="container contenedor-form">

    <div class="mb-4">
        <h2 class="titulo-pagina"><?php echo $titulo; ?></h2>
        <p class="subtitulo-pagina">Completa los datos del libro</p>
    </div>

    <form method="POST" class="formulario">

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control"
                   value="<?php echo $titulo; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" min="0" name="stock" class="form-control"
                   value="<?php echo $stock; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ID del autor</label>
            <input type="number" min="1" name="id_autor" class="form-control"
                   value="<?php echo $id_autor; ?>" required>
        </div>

        <div class="mb-4">
            <label class="form-label">ID de la categoría</label>
            <input type="number" min="1" name="id_categoria" class="form-control"
                   value="<?php echo $id_categoria; ?>" required>
        </div>

        <button class="btn <?php echo $colorBoton; ?> w-100">
            <?php echo $textoBoton; ?>
        </button>

        <a href="index.php?modulo=libros" class="btn btn-volver w-100 mt-2">
            Cancelar
        </a>

    </form>

</div>

</body>
</html>
