<?php
  class UsuarioController {
    function arquivar() {
       $model = new Usuario();
       $usuarios = $model->getAll(); 
       include "view/listagem_usuario.php";
    }

    function novo() {
        $dados = array();
        $dados['id'] = 0;
        $dados['nome']  = "";
        $dados['email'] = "";
        $dados['telefone'] = "";
        $dados['arquivo'] = "PDF";
        include "view/formulario_usuario.php";    
    }

    function salvar() {
        $dados = array();
        $dados['id'] = $_POST['id'];
        $dados['nome'] = $_POST['nome'];
        $dados['email'] = $_POST['email'];
        $dados['telefone'] = $_POST['telefone'];
        $dados['arquivo'] = $_POST['arquivo'];

        $model = new Usuario();
        if ($dados['id'] == 0) {
          $model->insert($dados);
        } else {
          $model->update($dados);
        }
        // header location funciona como redirecionador
        header('location: arquivar');
      

    }

    function editar($id) {
        $model = new Usuario();
        $dados = $model->getById($id);
        include "view/formulario_usuario.php";              
    }

    function excluir($id) {
        $model = new Usuario();
        $model->delete($id);
        header('location: '.APP.'/usuario/arquivar'); 
    }
  }
?>