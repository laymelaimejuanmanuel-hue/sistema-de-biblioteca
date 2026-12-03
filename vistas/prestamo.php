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

<?php $activo = "prestamos"; require __DIR__ . "/menu.php"; ?>

<div class="container contenedor-form">

    <div class="mb-4">
        <h2 class="titulo-pagina"><?php echo $titulo; ?></h2>
        <p class="subtitulo-pagina">Completa los datos del préstamo</p>
    </div>

    <form method="POST" class="formulario">

        <div class="mb-3">
            <label class="form-label">Fecha de préstamo</label>
            <input type="date" name="fecha_prestamo" class="form-control"
                   value="<?php echo $fecha_prestamo; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha límite</label>
            <input type="date" name="fecha_limite" class="form-control"
                   value="<?php echo $fecha_limite; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de devolución (opcional)</label>
            <input type="date" name="fecha_devolucion" class="form-control"
                   value="<?php echo $fecha_devolucion; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="">-- Elegir --</option>
                <option value="Prestado" <?php if ($estado == "Prestado") echo "selected"; ?>>Prestado</option>
                <option value="Devuelto" <?php if ($estado == "Devuelto") echo "selected"; ?>>Devuelto</option>
                <option value="Retrasado" <?php if ($estado == "Retrasado") echo "selected"; ?>>Retrasado</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">ID del lector</label>
            <input type="number" min="1" name="id_lector" class="form-control"
                   value="<?php echo $id_lector; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ID del libro</label>
            <input type="number" min="1" name="id_libro" class="form-control"
                   value="<?php echo $id_libro; ?>" required>
        </div>

        <div class="mb-4">
            <label class="form-label">ID del bibliotecario</label>
            <input type="number" min="1" name="id_bibliotecario" class="form-control"
                   value="<?php echo $id_bibliotecario; ?>" required>
        </div>

        <button class="btn <?php echo $colorBoton; ?> w-100">
            <?php echo $textoBoton; ?>
        </button>

        <a href="index.php?modulo=prestamos" class="btn btn-volver w-100 mt-2">
            Cancelar
        </a>

    </form>

</div>

</body>
</html>
