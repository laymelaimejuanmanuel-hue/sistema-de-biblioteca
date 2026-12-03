<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca | Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="vistas/estilo.css" rel="stylesheet">
</head>

<body>

<?php $activo = ""; require __DIR__ . "/menu.php"; ?>

<header class="portada">
    <div class="container text-center">
        <div class="portada-sub">Sistema de gestión</div>
        <h1 class="portada-titulo">Bienvenido a la Biblioteca</h1>
        <p class="portada-texto">
            Administra los libros, los autores, los lectores y los préstamos
            desde un solo lugar.
        </p>
    </div>
</header>

<main class="container modulos">

    <div class="row g-4 justify-content-center">

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #7a2e3b;">

                    <img src="vistas/img/autores.jpg" alt="Autores" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Autores</h3>

                        <p>Registra a los escritores de los libros del catálogo.</p>

                        <a href="index.php?modulo=autores" class="btn-modulo">
                            Ir a autores →
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #2f5d50;">

                    <img src="vistas/img/bibliotecarios.jpg" alt="Bibliotecarios" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Bibliotecarios</h3>

                        <p>Administra al personal que atiende la biblioteca.</p>

                        <a href="index.php?modulo=bibliotecarios" class="btn-modulo">
                            Ir a bibliotecarios →
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #b98b3e;">

                    <img src="vistas/img/categorias.jpg" alt="Categorías" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Categorías</h3>

                        <p>Organiza los libros por género o tema.</p>

                        <a href="index.php?modulo=categorias" class="btn-modulo">
                            Ir a categorías →
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #3d5a80;">

                    <img src="vistas/img/lectores.jpg" alt="Lectores" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Lectores</h3>

                        <p>Datos de las personas que piden libros prestados.</p>

                        <a href="index.php?modulo=lectores" class="btn-modulo">
                            Ir a lectores →
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #8a5a44;">

                    <img src="vistas/img/libros.jpg" alt="Libros" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Libros</h3>

                        <p>El catálogo de libros con su stock disponible.</p>

                        <a href="index.php?modulo=libros" class="btn-modulo">
                            Ir a libros →
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #a63d40;">

                    <img src="vistas/img/multas.jpg" alt="Multas" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Multas</h3>

                        <p>Controla las multas por retrasos o daños.</p>

                        <a href="index.php?modulo=multas" class="btn-modulo">
                            Ir a multas →
                        </a>

                    </div>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="tarjeta" style="--acento: #5b4b8a;">

                    <img src="vistas/img/prestamos.jpg" alt="Préstamos" class="tarjeta-img">

                    <div class="tarjeta-cuerpo">

                        <h3>Préstamos</h3>

                        <p>Registra qué libro se presta, a quién y hasta cuándo.</p>

                        <a href="index.php?modulo=prestamos" class="btn-modulo">
                            Ir a préstamos →
                        </a>

                    </div>

                </div>
            </div>

    </div>

    <footer class="pie">
        © 2026 Biblioteca | Sistema de Gestión Bibliotecaria
    </footer>

</main>

</body>
</html>
