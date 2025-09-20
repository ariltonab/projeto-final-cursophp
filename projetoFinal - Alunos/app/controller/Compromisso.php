<?php

use models\Compromisso;
require_once __DIR__ . '/../models/Compromisso.php';

class CompromissoController{
    private $compromisso; //alterei aqui também

    public function __construct(){
        $this->compromisso = new Compromisso(1,'titulo','descricao', 'data_compromisso','local_compromisso');
    }

    public function index(): void{
        $compromisso = Compromisso::selecionarTodos();
        $this->render('compromisso/index', ['compromisso' => $compromisso, 'title' => 'Lista de compromisso']); //tem que alterar nesses?
    }

    public function create(): void{
        $this->render('compromisso/create', ['title' => 'Novo compromisso']);
    }

    public function store(): void{
        $compromisso = new Compromisso(null, $_POST['titulo'] ?? '', $_POST['descricao'] ?? '', $_POST['data_compromisso'] ?? '', $_POST['local_compromisso'] ?? '');//variável post envia dados da web para o método
        $compromisso->salvar();
        header('Location: /compromisso');//redirecionando
    }

    public function edit(array $params): void{
         $id = (int)($params['id'] ?? 0);
        $compromisso = Compromisso::selecionaUm($id);
        if(!$compromisso){
            http_response_code(404);
            echo 'Compromisso não encontrado';
            return;//encerra o método aqui
        }
        $this->render('compromisso/edit', ['compromisso' => $compromisso, 'title'=> 'Editar compromisso']);
    }


    public function update(array $params): void{
        $id = (int)($params['id'] ?? 0);
        $compromisso = Compromisso::selecionaUm($id);
        if(!$compromisso){
            http_response_code(404);
            echo 'Compromisso não encontrado';
            return;//encerra o método aqui
        }
        $compromisso->titulo = $_POST['titulo'];
        $compromisso->descricao = $_POST['descricao'];
        $compromisso->data_compromisso = $_POST['data_compromisso'];
        $compromisso->local_compromisso = $_POST['local_compromisso'];
        $compromisso->salvar();
        header('Location: /compromisso');//redirecionando
    }

    public function destroy(array $params): void{
        $id = (int)($params['id'] ?? 0);
        $compromisso = Compromisso::deletar($id);
        header('Location: /compromisso');
    }

    public function render(string $view, array $data = []): void{
        extract($data);
        require __DIR__ . "/../view/$view.php";
    }
}