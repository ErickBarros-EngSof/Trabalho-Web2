<?php
class CategoriaController {

    public function categorizando() {

        $categoria = new Categoria();
        $categorias = $categoria->getAll();

        require_once __DIR__ . '/../view/listar_categoria.php';
    }

    public function novo() {
        $dados = array();
        $dados['id'] = 0;
        $dados['nome'] = "";
        $dados['data'] = "";

        require_once __DIR__ . '/../view/formulario_categoria.php';
    }

    public function salvar() {

        $dados = array();
        $dados['id'] = $_POST['id'];
        $dados['nome'] = $_POST['nome'];
        $dados['data'] = $_POST['data'];

        $cadastro = new Categoria();

        if ($dados['id'] == 0) {
            $cadastro->insert($dados);
        } else {
            $cadastro->update($dados);
        }

        header('location: '.APP.'/categoria/categorizando');
    }

    function editar($id) {
        $model = new Categoria();
        $dados = $model->getById($id);
        include "view/formulario_categoria.php";              
    }

    function excluir($id) {
        $model = new Categoria();
        $model->delete($id);
        header('location: '.APP.'/categoria/categorizando'); 
    }
}
?>