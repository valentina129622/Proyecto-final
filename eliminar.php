<?php
require_once "clases/Usuario.php";
Usuario::eliminar($_GET['id']);
header("Location: listar.php");