<?php if (!isset($activo)) { $activo = ""; } ?>
<nav class="barra">
    <div class="container barra-interna">

        <a href="index.php" class="marca"><img src="vistas/img/logo.svg" alt="" class="logo"> Biblioteca</a>

        <div class="enlaces">
            <a href="index.php?modulo=autores" class="<?php if ($activo == "autores") echo "activo"; ?>">Autores</a>
            <a href="index.php?modulo=bibliotecarios" class="<?php if ($activo == "bibliotecarios") echo "activo"; ?>">Bibliotecarios</a>
            <a href="index.php?modulo=categorias" class="<?php if ($activo == "categorias") echo "activo"; ?>">Categorías</a>
            <a href="index.php?modulo=lectores" class="<?php if ($activo == "lectores") echo "activo"; ?>">Lectores</a>
            <a href="index.php?modulo=libros" class="<?php if ($activo == "libros") echo "activo"; ?>">Libros</a>
            <a href="index.php?modulo=multas" class="<?php if ($activo == "multas") echo "activo"; ?>">Multas</a>
            <a href="index.php?modulo=prestamos" class="<?php if ($activo == "prestamos") echo "activo"; ?>">Préstamos</a>
        </div>

    </div>
</nav>
