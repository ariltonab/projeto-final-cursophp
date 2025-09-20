<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title><?php htmlspecialchars($title ?? 'Novo');?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
                background-color: #f8f9fa;
            }
            h1 {
                color: #0d6efd;
            }
            .btn-primary {
                background-color: #0d6efd;
            }
            .btn-outline-primary {
                border-color: #0d6efd;
                color: #0d6efd;
            }
            .btn-outline-primary:hover {
                background-color: #0d6efd;
                color: white;
            }
    </style>
</head>
<body class="container py-4">
    <h1 class="mb-4">Novo Compromisso</h1>
    <form method="post" action="/compromisso" class="row g-3">
        <div class="col-md-6">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" value="<?php htmlspecialchars($old['titulo'] ?? '')?>">
        </div>
        <div class="col-md-6">
            <label for="descricao" class="form-label">Descrição</label>
            <input type="descricao" name="descricao" id="descricao" class="form-control" value="<?php htmlspecialchars($old['descricao'] ?? '')?>">
        </div>
        <div class="col-md-6">
            <label for="data_compromisso" class="form-label">Data do Compromisso</label>
            <input type="text" name="data_compromisso" id="data_compromisso" class="form-control" value="<?php htmlspecialchars($old['data_compromisso'] ?? '')?>">
        </div>
        <div class="col-md-6">
            <label for="local_compromisso" class="form-label">Local do Compromisso</label>
            <input type="text" name="local_compromisso" id="local_compromisso" class="form-control" value="<?php htmlspecialchars($old['local_compromisso'] ?? '')?>">
        </div>
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="/compromisso" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
    </body>
</html>
