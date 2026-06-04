<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\ArticlesController;
use App\Controllers\AuthController;
use App\Controllers\ConfigsController;
use App\Controllers\HomeController;
use App\Controllers\OptimizerController;

return [
    'GET' => [
        '/' => [HomeController::class, 'index'],
        '/hello/{name}' => [HomeController::class, 'hello'],
        '/bye/{name}' => [HomeController::class, 'bye'],
        '/news' => [ArticlesController::class, 'index'],
        '/news/{id}' => [ArticlesController::class, 'show'],
        '/optimizer' => [OptimizerController::class, 'form'],
        '/configs' => [ConfigsController::class, 'index'],
        '/configs/create' => [ConfigsController::class, 'createForm'],
        '/configs/edit' => [ConfigsController::class, 'editForm'],
        '/configs/edit/{id}' => [ConfigsController::class, 'editForm'],
        '/configs/delete' => [ConfigsController::class, 'deleteForm'],
        '/admin' => [AdminController::class, 'dashboard'],
        '/admin/articles' => [AdminController::class, 'articles'],
        '/admin/articles/create' => [AdminController::class, 'createArticleForm'],
        '/admin/articles/edit/{id}' => [AdminController::class, 'editArticleForm'],
        '/register' => [AuthController::class, 'registerForm'],
        '/login' => [AuthController::class, 'loginForm'],
        '/logout' => [AuthController::class, 'logout'],
        '/account' => [AccountController::class, 'index'],
    ],
    'POST' => [
        '/register' => [AuthController::class, 'registerSubmit'],
        '/login' => [AuthController::class, 'loginSubmit'],
        '/optimizer' => [OptimizerController::class, 'calculate'],
        '/configs/create' => [ConfigsController::class, 'createSubmit'],
        '/configs/edit/{id}' => [ConfigsController::class, 'editSubmit'],
        '/configs/delete/{id}' => [ConfigsController::class, 'deleteSubmit'],
        '/admin/articles/create' => [AdminController::class, 'createArticleSubmit'],
        '/admin/articles/edit/{id}' => [AdminController::class, 'editArticleSubmit'],
        '/admin/articles/delete/{id}' => [AdminController::class, 'deleteArticle'],
        '/account/password' => [AccountController::class, 'changePassword'],
        '/account/auto-renew' => [AccountController::class, 'toggleAutoRenew'],
        '/account/device-bind' => [AccountController::class, 'bindDevice'],
        '/account/device-reset' => [AccountController::class, 'resetDevice'],
    ],
];
