<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Article;
use App\Models\User;
use PDOException;

final class ArticlesController extends Controller
{
    public function index(): void
    {
        try {
            $articles = Article::findByType('news');
            $authors = [];
            foreach ($articles as $article) {
                $author = User::findById((int) $article->user_id);
                $authors[(int) $article->id] = $author?->nickname ?? 'Неизвестный автор';
            }
        } catch (PDOException) {
            View::render('errors/db', [
                'title' => 'Ошибка базы данных',
                'navActive' => 'news',
                'bodyClass' => 'page-inner',
            ]);

            return;
        }

        View::render('articles/index', [
            'title' => 'Новости',
            'articles' => $articles,
            'authors' => $authors,
            'navActive' => 'news',
            'bodyClass' => 'page-inner',
        ]);
    }

    public function show(string $id): void
    {
        $articleId = (int) $id;
        if ($articleId < 1) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Страница не найдена', 'bodyClass' => 'page-inner']);

            return;
        }

        try {
            $article = Article::findById($articleId);
        } catch (PDOException) {
            View::render('errors/db', [
                'title' => 'Ошибка базы данных',
                'navActive' => 'news',
                'bodyClass' => 'page-inner',
            ]);

            return;
        }

        if ($article === null || $article->type !== 'news') {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Страница не найдена', 'bodyClass' => 'page-inner']);

            return;
        }

        $author = User::findById((int) $article->user_id);
        $authorNickname = $author?->nickname ?? 'Неизвестный автор';

        View::render('articles/show', [
            'title' => (string) $article->title,
            'article' => $article,
            'authorNickname' => $authorNickname,
            'navActive' => 'news',
            'bodyClass' => 'page-inner',
        ]);
    }
}
