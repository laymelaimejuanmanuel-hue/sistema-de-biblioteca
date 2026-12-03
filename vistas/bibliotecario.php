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

<?php $activo = "bibliotecarios"; require __DIR__ . "/menu.php"; ?>

<div class="container contenedor-form">

    <div class="mb-4">
        <h2 class="titulo-pagina"><?php echo $titulo; ?></h2>
        <p class="subtitulo-pagina">Completa los datos del bibliotecario</p>
    </div>

    <form method="POST" class="formulario">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control"
                   value="<?php echo $nombre; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control"
                   value="<?php echo $apellido; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">DNI</label>
            <input type="text" maxlength="8" name="dni" class="form-control"
                   value="<?php echo $dni; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" maxlength="9" name="telefono" class="form-control"
                   value="<?php echo $telefono; ?>" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Turno</label>
            <select name="turno" class="form-select" required>
                <option value="">-- Elegir --</option>
                <option value="Mañana" <?php if ($turno == "Mañana") echo "selected"; ?>>Mañana</option>
                <option value="Tarde" <?php if ($turno == "Tarde") echo "selected"; ?>>Tarde</option>
                <option value="Noche" <?php if ($turno == "Noche") echo "selected"; ?>>Noche</option>
            </select>
        </div>

        <button class="btn <?php echo $colorBoton; ?> w-100">
            <?php echo $textoBoton; ?>
        </button>

        <a href="index.php?modulo=bibliotecarios" class="btn btn-volver w-100 mt-2">
            Cancelar
        </a>

    </form>

</div>

</body>
</html>
