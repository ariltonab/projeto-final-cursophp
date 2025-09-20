<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title><?php htmlspecialchars($title ?? 'Editar');?></title>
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
    <h1 class="mb-4">Editar o Compromisso <?php echo $compromisso->id ?></h1>
    <form method="post" action="/compromisso/<?php echo $compromisso->id ?>/update" class="row g-3">
        <div class="col-md-6">
            <label for="titulo" class="form-label">Titulo</label>
            <input type="titulo" name="titulo" id="titulo" class="form-control" value="<?php echo $compromisso->titulo?>">
        </div>
        <div class="col-md-6">
            <label for="descricao" class="form-label">Descricao</label>
            <input type="descricao" name="descricao" id="descricao" class="form-control" value="<?php echo $compromisso->descricao?>">
        </div>
        <div class="col-md-6">
            <label for="data_compromisso" class="form-label">Data do Compromisso</label>
            <input type="text" name="data_compromisso" id="data_compromisso" class="form-control" value="<?php echo $compromisso->data_compromisso?>">
        </div>
            <div class="col-md-6">
            <label for="local_compromisso" class="form-label">Local do Compromisso</label>
            <input type="text" name="local_compromisso" id="local_compromisso" class="form-control" value="<?php echo $compromisso->local_compromisso?>">
        </div>
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Atualizar</button>
            <a href="/contatos" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>

</body>
</html>
