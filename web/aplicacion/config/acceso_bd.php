<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra=[
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "página principal", "ENLACE" => "index.php"],
    ["TEXTO" => "acceso base datos", "ENLACE" => "acceso_bd.php"]
];

//controlador
mysqli_report(MYSQLI_REPORT_OFF);

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");

$bd=mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);
if($bd->connect_errno){
    paginaError("no se ha podido conectar a la base de datos");
    exit;
}
$bd->set_charset("utf8");

$consulta=mysqli_query($bd, "SELECT * from usuarios");
$filas=[];
while($fila = mysqli_fetch_assoc($consulta)){
    $filas[]=$fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("otra página", $barra);
cuerpo($filas); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f){

    ?> 
        <br><br>
        <table>
            <thead>
                <tr>
                    <th>nick</th>
                    <th>nombre</th>
                    <th>nif</th>
                    <th>direccion</th>
                    <th>poblacion</th>
                    <th>provincia</th>
                    <th>CP</th>
                    <th>fecha nacimiento</th>
                    <th>borrado</th>
                    <th>foto</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($f as $fila){
                    echo "<tr>";
                    echo "<td>{$fila["nick"]}";
                    echo "<td>{$fila["nombre"]}";
                    echo "<td>{$fila["nif"]}";
                    echo "<td>{$fila["direccion"]}";
                    echo "<td>{$fila["poblacion"]}";
                    echo "<td>{$fila["provincia"]}";
                    echo "<td>{$fila["CP"]}";
                    echo "<td>{$fila["fecha_nacimento"]}";
                    echo "<td>{$fila["borrado"]}";
                    echo "<td>{$fila["foto"]}";
                    echo "</tr>".PHP_EOL;
                }
                ?>
            </tbody>
        </table>
    <?php

}
