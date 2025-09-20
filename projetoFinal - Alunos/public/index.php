<?php
require_once __DIR__ . '/../app/routes/Router.php';//arrumar a navegação das telas
require_once __DIR__ . '/../app/controller/Contato.php';
require_once __DIR__ . '/../app/controller/Compromisso.php';

$router = new Router();
$controller = new ContatoController();
$controllerCompromisso = new CompromissoController();

$router->get('/', fn() => header('Location: /contatos'));
$router->get('/contatos', fn() => $controller->index());
$router->get('/contatos/create', fn() => $controller->create());
$router->post('/contatos', fn() => $controller->store());
$router->get('/contatos/{id}', fn($params) => $controller->show($params));
$router->get('/contatos/{id}/edit', fn($params) => $controller->edit($params));
$router->post('/contatos/{id}/update', fn($params) => $controller->update($params));
$router->post('/contatos/{id}/delete', fn($params) => $controller->destroy($params));

$router->get('/', fn() => header('Location: /compromisso'));
$router->get('/compromisso', fn() => $controllerCompromisso->index());
$router->get('/compromisso/create', fn() => $controllerCompromisso->create());
$router->post('/compromisso', fn() => $controllerCompromisso->store());
$router->get('/compromisso/{id}', fn($params) => $controllerCompromisso->show($params));
$router->get('/compromisso/{id}/edit', fn($params) => $controllerCompromisso->edit($params));
$router->post('/compromisso/{id}/update', fn($params) => $controllerCompromisso->update($params));
$router->post('/compromisso/{id}/delete', fn($params) => $controllerCompromisso->destroy($params));
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
