<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\Article;
use App\Models\Config;
use App\Models\User;
use PDOException;

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireAdmin();

        try {
            $stats = [
                'users' => User::countAll(),
                'articles' => Article::countAll(),
                'configs' => Config::countAll(),
            ];
            $users = User::allLatest();
            $articles = Article::allLatest();
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $stats = ['users' => 0, 'articles' => 0, 'configs' => 0];
            $users = [];
            $articles = [];
        }

        View::render('admin/dashboard', array_merge($this->baseViewData(), [
            'title' => 'Админ-панель',
            'navActive' => 'admin',
            'stats' => $stats,
            'users' => $users,
            'articles' => $articles,
        ]));
    }

    public function articles(): void
    {
        $this->requireAdmin();

        View::render('admin/articles', array_merge($this->baseViewData(), [
            'title' => 'Управление статьями',
            'navActive' => 'admin',
            'articles' => Article::allLatest(),
        ]));
    }

    public function createArticleForm(): void
    {
        $this->requireAdmin();

        View::render('admin/article_form', array_merge($this->baseViewData(), [
            'title' => 'Добавление статьи',
            'navActive' => 'admin',
            'mode' => 'create',
            'article' => null,
            'old' => ['type' => 'news'],
            'errors' => [],
        ]));
    }

    public function createArticleSubmit(): void
    {
        $this->requireAdmin();

        $old = $this->articleData();
        $errors = $this->validateArticle($old);

        if ($errors !== []) {
            View::render('admin/article_form', array_merge($this->baseViewData(), [
                'title' => 'Добавление статьи',
                'navActive' => 'admin',
                'mode' => 'create',
                'article' => null,
                'old' => $old,
                'errors' => $errors,
            ]));

            return;
        }

        try {
            Article::createFromForm($old, Auth::id() ?? 1);
            Auth::setFlash('success', 'Статья добавлена.');
            $this->redirect('/admin/articles');
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $this->redirect('/admin/articles/create');
        }
    }

    public function editArticleForm(string $id): void
    {
        $this->requireAdmin();

        $article = Article::findById((int) $id);
        if ($article === null) {
            Auth::setFlash('error', 'Статья не найдена.');
            $this->redirect('/admin/articles');
        }

        View::render('admin/article_form', array_merge($this->baseViewData(), [
            'title' => 'Редактирование статьи',
            'navActive' => 'admin',
            'mode' => 'edit',
            'article' => $article,
            'old' => $article->toArray(),
            'errors' => [],
        ]));
    }

    public function editArticleSubmit(string $id): void
    {
        $this->requireAdmin();

        $article = Article::findById((int) $id);
        if ($article === null) {
            Auth::setFlash('error', 'Статья не найдена.');
            $this->redirect('/admin/articles');
        }

        $old = $this->articleData();
        $errors = $this->validateArticle($old);

        if ($errors !== []) {
            View::render('admin/article_form', array_merge($this->baseViewData(), [
                'title' => 'Редактирование статьи',
                'navActive' => 'admin',
                'mode' => 'edit',
                'article' => $article,
                'old' => $old,
                'errors' => $errors,
            ]));

            return;
        }

        try {
            $article->updateFromForm($old);
            Auth::setFlash('success', 'Статья обновлена.');
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
        }

        $this->redirect('/admin/articles');
    }

    public function deleteArticle(string $id): void
    {
        $this->requireAdmin();

        $article = Article::findById((int) $id);
        if ($article === null) {
            Auth::setFlash('error', 'Статья не найдена.');
            $this->redirect('/admin/articles');
        }

        try {
            $article->delete();
            Auth::setFlash('success', 'Статья удалена.');
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
        }

        $this->redirect('/admin/articles');
    }

    /** @return array<string, string> */
    private function articleData(): array
    {
        return [
            'type' => (string) ($_POST['type'] ?? 'news'),
            'title' => (string) ($_POST['title'] ?? ''),
            'slug' => (string) ($_POST['slug'] ?? ''),
            'excerpt' => (string) ($_POST['excerpt'] ?? ''),
            'content' => (string) ($_POST['content'] ?? ''),
        ];
    }

    /** @param array<string, string> $data @return array<string, string> */
    private function validateArticle(array $data): array
    {
        $errors = [];

        if (trim($data['title'] ?? '') === '') {
            $errors['title'] = 'Введите заголовок.';
        }
        if (trim($data['excerpt'] ?? '') === '') {
            $errors['excerpt'] = 'Введите краткое описание.';
        }
        if (trim($data['content'] ?? '') === '') {
            $errors['content'] = 'Введите текст статьи.';
        }

        return $errors;
    }
}
