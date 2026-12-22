<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->get('/posts/get-request-json', 'PostsController@getRequestJson');
$router->get('/posts/post-request-json', 'PostsController@postRequestJson');
$router->get('/posts/get-request-xml', 'PostsController@getRequestXml');
$router->get('/posts/post-request-xml', 'PostsController@postRequestXml');