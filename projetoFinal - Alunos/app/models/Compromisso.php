<?php

namespace models;
use Database;
use PDO;

require_once __DIR__ . '/../config/conexao.php';

class Compromisso
{
    public ?int $id;
    public string $titulo;
    public string $descricao;
    public string $data_compromisso;
    public string $local_compromisso;
    private static $pdo;

    public function __construct(?int $id, string $titulo, string $descricao, string $data_compromisso, string $local_compromisso)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descricao = $descricao;
        $this->data_compromisso = $data_compromisso;
        $this->local_compromisso = $local_compromisso;
    }

    public static function selecionarTodos(){
        try{
            $pdo = Database::getConnection();
            $stmt = $pdo->query('SELECT id, titulo, descricao, data_compromisso, local_compromisso FROM compromisso
        ORDER BY id DESC');
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $compromissos = [];
            foreach ($dados as $d){
                $compromisso = new Compromisso($d['id'],$d['titulo'],$d['descricao'],$d['data_compromisso'], $d['local_compromisso']);
                $compromissos[] = $compromisso;
            }
        }catch (\PDOException $e){
            die('Erro ao selecionar todos'. $e->getMessage());
        }

        return $compromissos;
    }

    public static function selecionaUm(?int $id){
        try{
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("SELECT id, titulo, descricao, data_compromisso, local_compromisso FROM compromisso
        WHERE id = :id");
            $stmt->bindParam(':id',$id);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result ? new Compromisso((int)$result['id'],
                $result['titulo'],$result['descricao'],$result['data_compromisso'],$result['local_compromisso']) : null;
        }catch (\PDOException $e){
            die('Erro ao selecionar compromisso'. $e->getMessage());
        }
    }

    public function salvar(): bool{
        try{
            $pdo = Database::getConnection();
            if($this->id === null){
                $stmt = $pdo->prepare('INSERT INTO compromisso (titulo, descricao, data_compromisso, local_compromisso) VALUES (
                             :titulo,:descricao,:data_compromisso,:local_compromisso)');
                $stmt->bindParam('titulo', $this->titulo);
                $stmt->bindParam('descricao', $this->descricao);
                $stmt->bindParam('data_compromisso', $this->data_compromisso);
                $stmt->bindParam('local_compromisso', $this->local_compromisso);
                if($stmt->execute()){
                    $this->id = (int) $pdo->lastInsertId();
                    return true;
                }
            }else{
                $stmt = $pdo->prepare('UPDATE compromisso SET titulo = ?, descricao = ?, 
                data_compromisso = ?, local_compromisso = ? WHERE id = ?' );
                return $stmt->execute([$this->titulo, $this->descricao, $this->data_compromisso, $this->local_compromisso, $this->id]);
            }
        }catch (\PDOException $e){
            die('Erro ao executar a operação'. $e->getMessage());
        }
    }

    public static function deletar(int $id): bool{
        try{
            $pdo = Database::getConnection();
         $stmt = $pdo->prepare('DELETE FROM compromisso WHERE id = ?');
         return $stmt->execute([$id]);
        }catch (\PDOException $e){
            die('Erro ao executar a operação'. $e->getMessage());
        }
         
    }
}