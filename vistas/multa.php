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

<?php $activo = "multas"; require __DIR__ . "/menu.php"; ?>

<div class="container contenedor-form">

    <div class="mb-4">
        <h2 class="titulo-pagina"><?php echo $titulo; ?></h2>
        <p class="subtitulo-pagina">Completa los datos del multa</p>
    </div>

    <form method="POST" class="formulario">

        <div class="mb-3">
            <label class="form-label">Monto</label>
            <input type="number" step="0.01" min="0" name="monto" class="form-control"
                   value="<?php echo $monto; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Motivo</label>
            <input type="text" name="motivo" class="form-control"
                   value="<?php echo $motivo; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control"
                   value="<?php echo $fecha; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="">-- Elegir --</option>
                <option value="Pendiente" <?php if ($estado == "Pendiente") echo "selected"; ?>>Pendiente</option>
                <option value="Pagada" <?php if ($estado == "Pagada") echo "selected"; ?>>Pagada</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">ID del préstamo</label>
            <input type="number" min="1" name="id_prestamo" class="form-control"
                   value="<?php echo $id_prestamo; ?>" required>
        </div>

        <button class="btn <?php echo $colorBoton; ?> w-100">
            <?php echo $textoBoton; ?>
        </button>

        <a href="index.php?modulo=multas" class="btn btn-volver w-100 mt-2">
            Cancelar
        </a>

    </form>

</div>

</body>
</html>
