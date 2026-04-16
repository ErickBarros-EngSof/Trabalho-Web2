<?php
  class ArquivoController {

     public function listar() {

        $arquivo = new Arquivo(); // conecta com o model

        $dados = $arquivo->getAll(); // usa método herdado

         include "view/listar_arquivo.php"; // chama sua tela bonita

    }

    public function novo() {
    $dados = array();
    $dados['id'] = 0;
    $dados['nome'] = "";
    $dados['tipo'] = "";
    $dados['arquivo'] = "";

    include "view/formulario_arquivo.php";
}

public function salvar() {

    $dados = array();
    $dados['id'] = $_POST['id'];
    $dados['nome'] = $_POST['nome'];
    $dados['tipo'] = $_POST['tipo'];
    $dados['arquivo'] = $_POST['arquivo'];

    $arquivo = new Arquivo();

    if ($dados['id'] == 0) {
        $arquivo->insert($dados);
    } else {
        $arquivo->update($dados);
    }

    header('location: '.APP.'/arquivo/listar');
}

function editar($id) {
        $arquivo = new Arquivo();
        $dados = $arquivo->getById($id);
        include "view/formulario_arquivo.php";              
    }

    function excluir($id) {
        $arquivo = new Arquivo();
        $arquivo->delete($id);
        header('location: '.APP.'/arquivo/listar'); 
    }
 }
?>