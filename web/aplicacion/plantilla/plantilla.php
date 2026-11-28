<?php

session_start(); //inicia la sesion

$aclArray = new ACLArray();
$acceso = new Acceso();

if (isset($_POST["login"])) {
    header("location: ../acceso/login.php");
}
if (isset($_POST["logout"])) {
    $acceso->quitarRegistroUsuario();
}

function paginaError($mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("PRACTICA");
    finCabecera();
    inicioCuerpo("ERROR", []);
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";

    finCuerpo();
}

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">

        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
        Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width; initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}

function inicioCuerpo($cabecera, array $ubicacion)
{
    global $acceso;

?>

    <body>
        <div id="documento">

            <header>
                <h1 id="titulo"><a href="../../index.php"><img src="../../imagenes/home.png"></a> <?php echo $cabecera; ?></h1>
            </header>

            <div id="barraLogin">
                <h3>Sesión iniciada: <?php
                                        if ($acceso->hayUsuario() === true)
                                            echo $_SESSION["acceso"]["nick"];
                                        else
                                            echo "No"; ?></h3>
                <form action="" method="post">
                <input type="submit" name="login" value="Iniciar sesión">
                <input type="submit" name="logout" value="Cerrar sesión">
                </form>
            </div>

            <div id="barraMenu">
                <ul>
                    <li><a href="../../index.php">Inicio</a></li>
                    <li><a href="../principal/index.php">Página principal</a></li>
                </ul>

            </div>

            <div id="barraUbicacion">
                <?php

                foreach ($ubicacion as $elemento) {

                    echo "&nbsp;&nbsp;>&nbsp;&nbsp;";
                    if (isset($elemento["ENLACE"]))
                        echo "<a href='{$elemento["ENLACE"]}' >";

                    echo $elemento["TEXTO"];
                    if (isset($elemento["ENLACE"]))
                        echo "</a>";
                }

                ?>
            </div>

        <?php
    }

    function finCuerpo()
    {
        ?>
            <br />
            <br />
        </div>
        <footer>
            <hr width="90%" />
            <div>
                &copy; Copyright by Alexandre López
            </div>
        </footer>
        </div>
    </body>

    </html>
<?php
    }
