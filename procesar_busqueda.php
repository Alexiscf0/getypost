<?php
if (isset($_GET['termino_busqueda'])){
    $termino = "Ningun término introducido";
    $_GET=$termino;
    $termino = htmlspecialchars($termino);
    echo "Has buscado [termino busqueda]";
}