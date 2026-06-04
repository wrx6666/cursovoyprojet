<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\Config;
use PDOException;

final class ConfigsController extends Controller
{
    public function index(): void
    {
        $sort = Config::normalizeSort((string) ($_GET['sort'] ?? 'created'));
        $page = max(1, (int) ($_GET['page'] ?? 1));

        try {
            $total = Config::countAll();
            $pages = max(1, (int) ceil($total / Config::perPage()));
            $page = min($page, $pages);
            $configs = Config::paginated($sort, $page);
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $configs = [];
            $total = 0;
            $pages = 1;
        }

        View::render('configs/index', array_merge($this->baseViewData(), [
            'title' => 'Пресеты RustTweaker',
            'navActive' => 'configs',
            'configs' => $configs,
            'sort' => $sort,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ]));
    }

    public function createForm(): void
    {
        $this->requireAdmin();

        View::render('configs/form', array_merge($this->baseViewData(), [
            'title' => 'Добавление пресета',
            'navActive' => 'configs',
            'mode' => 'create',
            'preset' => null,
            'errors' => [],
            'old' => [],
        ]));
    }

    public function createSubmit(): void
    {
        $this->requireAdmin();

        $old = $this->formData();
        $errors = $this->validate($old);

        if ($errors !== []) {
            View::render('configs/form', array_merge($this->baseViewData(), [
                'title' => 'Добавление пресета',
                'navActive' => 'configs',
                'mode' => 'create',
                'preset' => null,
                'errors' => $errors,
                'old' => $old,
            ]));

            return;
        }

        try {
            Config::createFromForm($old);
            Auth::setFlash('success', 'Пресет добавлен.');
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
        }

        $this->redirect('/configs/create');
    }

    public function editForm(string $id = ''): void
    {
        $this->requireAdmin();

        try {
            $preset = $this->selectedConfig((int) $id);
            $configs = Config::allForPicker();
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $preset = null;
            $configs = [];
        }

        View::render('configs/form', array_merge($this->baseViewData(), [
            'title' => 'Редактирование пресета',
            'navActive' => 'configs',
            'mode' => 'edit',
            'preset' => $preset,
            'configs' => $configs,
            'errors' => [],
            'old' => $preset?->toArray() ?? [],
        ]));
    }

    public function editSubmit(string $id): void
    {
        $this->requireAdmin();

        $preset = Config::findById((int) $id);
        if ($preset === null) {
            Auth::setFlash('error', 'Пресет не найден.');
            $this->redirect('/configs/edit');
        }

        $old = $this->formData();
        $errors = $this->validate($old);

        if ($errors !== []) {
            View::render('configs/form', array_merge($this->baseViewData(), [
                'title' => 'Редактирование пресета',
                'navActive' => 'configs',
                'mode' => 'edit',
                'preset' => $preset,
                'configs' => Config::allForPicker(),
                'errors' => $errors,
                'old' => $old,
            ]));

            return;
        }

        try {
            $preset->updateFromForm($old);
            Auth::setFlash('success', 'Пресет обновлен.');
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
        }

        $this->redirect('/configs/edit/' . (int) $preset->id);
    }

    public function deleteForm(): void
    {
        $this->requireAdmin();

        try {
            $configs = Config::allForPicker();
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $configs = [];
        }

        View::render('configs/delete', array_merge($this->baseViewData(), [
            'title' => 'Удаление пресета',
            'navActive' => 'configs',
            'configs' => $configs,
        ]));
    }

    public function deleteSubmit(string $id): void
    {
        $this->requireAdmin();

        $config = Config::findById((int) $id);
        if ($config === null) {
            Auth::setFlash('error', 'Пресет не найден.');
            $this->redirect('/configs/delete');
        }

        $name = (string) $config->name;

        try {
            $config->delete();
            Auth::setFlash('success', 'Пресет "' . $name . '" удален.');
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
        }

        $this->redirect('/configs/delete');
    }

    private function selectedConfig(int $id): ?Config
    {
        if ($id > 0) {
            return Config::findById($id);
        }

        $configs = Config::allForPicker();

        return $configs[0] ?? null;
    }

    /** @return array<string, string> */
    private function formData(): array
    {
        return [
            'name' => (string) ($_POST['name'] ?? ''),
            'category' => (string) ($_POST['category'] ?? ''),
            'target_fps' => (string) ($_POST['target_fps'] ?? ''),
            'resolution' => (string) ($_POST['resolution'] ?? ''),
            'graphics_quality' => (string) ($_POST['graphics_quality'] ?? ''),
            'launch_options' => (string) ($_POST['launch_options'] ?? ''),
            'description' => (string) ($_POST['description'] ?? ''),
        ];
    }

    /** @param array<string, string> $data @return array<string, string> */
    private function validate(array $data): array
    {
        $errors = [];

        if (trim($data['name'] ?? '') === '') {
            $errors['name'] = 'Введите название пресета.';
        }
        if (trim($data['category'] ?? '') === '') {
            $errors['category'] = 'Выберите категорию.';
        }
        $fps = (int) ($data['target_fps'] ?? 0);
        if ($fps < 30 || $fps > 360) {
            $errors['target_fps'] = 'FPS должен быть от 30 до 360.';
        }
        if (trim($data['resolution'] ?? '') === '') {
            $errors['resolution'] = 'Укажите разрешение.';
        }
        if (trim($data['graphics_quality'] ?? '') === '') {
            $errors['graphics_quality'] = 'Выберите качество графики.';
        }

        return $errors;
    }
}
