<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../config/acceso_bd.php");

$barra=[
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "página principal", "ENLACE" => "../principal/index.php"],
    ["TEXTO" => "usuarios", "ENLACE" => "index.php"]
];

//controlador
$consulta=mysqli_query($bd, "SELECT * from usuarios");
$filas=[];
while($fila = mysqli_fetch_assoc($consulta)){
    $filas[]=$fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("Relacion 9", $barra);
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
                    echo "<td>{$fila["nick"]}</td>";
                    echo "<td>{$fila["nombre"]}</td>";
                    echo "<td>{$fila["nif"]}</td>";
                    echo "<td>{$fila["direccion"]}</td>";
                    echo "<td>{$fila["poblacion"]}</td>";
                    echo "<td>{$fila["provincia"]}</td>";
                    echo "<td>{$fila["CP"]}</td>";
                    echo "<td>".$fila["fecha_nacimiento"]."</td>";
                    echo "<td>{$fila["borrado"]}</td>";
                    echo "<td>{$fila["foto"]}</td>";
                    echo "</tr>".PHP_EOL;
                }
                ?>
            </tbody>
        </table>
    <?php

}
