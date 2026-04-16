<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
    define('APP', 'http://localhost/web2/Trabalho/sistema');

    include 'system/Model.php';
    include 'controller/ArquivoController.php';
    include 'controller/CategoriaController.php';
    include 'controller/UsuarioController.php';
    include 'model/Categoria.php';
    include 'model/Arquivo.php';
    include  'model/Usuario.php';
    // usuario/listar
    $url = $_GET['url'];
    $parametros = explode("/", $url);
    // 0 - usuario (nome do controlador)
    // 1 - listar (acao desejada)

    $nomeControlador = ucfirst($parametros[0]).'Controller';

    $acao = $parametros[1];

    // crio o controlador (UsuarioController)
    $controller = new $nomeControlador();
    
    // usuarioController->listar();
    if (count($parametros) == 2) {
        $controller->$acao();
    } else {
        // usuarioController->editar(10)
        $id = $parametros[2];
        $controller->$acao($id);
    }
?> 