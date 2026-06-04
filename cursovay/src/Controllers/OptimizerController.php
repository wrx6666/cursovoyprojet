<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

final class OptimizerController extends Controller
{
    public function form(): void
    {
        View::render('optimizer/index', array_merge($this->baseViewData(), [
            'title' => 'Оптимизатор RustTweaker',
            'navActive' => 'optimizer',
            'old' => $this->defaults(),
            'errors' => [],
            'result' => null,
        ]));
    }

    public function calculate(): void
    {
        $old = $this->formData();
        $errors = $this->validate($old);
        $result = $errors === [] ? $this->recommend($old) : null;

        View::render('optimizer/index', array_merge($this->baseViewData(), [
            'title' => 'Оптимизатор RustTweaker',
            'navActive' => 'optimizer',
            'old' => $old,
            'errors' => $errors,
            'result' => $result,
        ]));
    }

    /** @return array<string, string> */
    private function defaults(): array
    {
        return [
            'ram' => '16',
            'cpu' => 'mid',
            'gpu' => 'mid',
            'resolution' => '1920x1080',
            'target_fps' => '100',
            'priority' => 'balanced',
        ];
    }

    /** @return array<string, string> */
    private function formData(): array
    {
        return [
            'ram' => (string) ($_POST['ram'] ?? ''),
            'cpu' => (string) ($_POST['cpu'] ?? ''),
            'gpu' => (string) ($_POST['gpu'] ?? ''),
            'resolution' => (string) ($_POST['resolution'] ?? ''),
            'target_fps' => (string) ($_POST['target_fps'] ?? ''),
            'priority' => (string) ($_POST['priority'] ?? ''),
        ];
    }

    /** @param array<string, string> $data @return array<string, string> */
    private function validate(array $data): array
    {
        $errors = [];
        $ram = (int) ($data['ram'] ?? 0);
        $fps = (int) ($data['target_fps'] ?? 0);

        if ($ram < 4 || $ram > 128) {
            $errors['ram'] = 'ОЗУ должно быть от 4 до 128 ГБ.';
        }
        if (!in_array($data['cpu'] ?? '', ['low', 'mid', 'high'], true)) {
            $errors['cpu'] = 'Выберите уровень процессора.';
        }
        if (!in_array($data['gpu'] ?? '', ['low', 'mid', 'high'], true)) {
            $errors['gpu'] = 'Выберите уровень видеокарты.';
        }
        if (!in_array($data['resolution'] ?? '', ['1280x720', '1600x900', '1920x1080', '2560x1440'], true)) {
            $errors['resolution'] = 'Выберите разрешение из списка.';
        }
        if ($fps < 30 || $fps > 240) {
            $errors['target_fps'] = 'Целевой FPS должен быть от 30 до 240.';
        }
        if (!in_array($data['priority'] ?? '', ['fps', 'balanced', 'graphics'], true)) {
            $errors['priority'] = 'Выберите приоритет оптимизации.';
        }

        return $errors;
    }

    /** @param array<string, string> $data @return array<string, mixed> */
    private function recommend(array $data): array
    {
        $ram = (int) $data['ram'];
        $targetFps = (int) $data['target_fps'];
        $score = $this->score($data);
        $priority = $data['priority'];

        $quality = match (true) {
            $score >= 85 && $priority === 'graphics' => 'High',
            $score >= 70 && $priority !== 'fps' => 'Medium',
            $score >= 55 && $priority === 'balanced' => 'Medium',
            default => 'Low',
        };

        $renderScale = match (true) {
            $priority === 'graphics' && $score >= 80 => '100%',
            $score >= 65 => '90%',
            $score >= 45 => '80%',
            default => '70%',
        };

        $fpsLimit = min($targetFps, match (true) {
            $score >= 85 => 180,
            $score >= 65 => 144,
            $score >= 45 => 100,
            default => 75,
        });

        $category = match ($priority) {
            'fps' => 'FPS',
            'graphics' => 'Graphics',
            default => 'Balanced',
        };

        $launchOptions = [
            '-high',
            '-gc.buffer ' . ($ram >= 16 ? '4096' : '2048'),
            '-maxMem=' . max(4096, min($ram * 1024, 24576)),
        ];

        if ($priority === 'fps') {
            $launchOptions[] = '-nolog';
            $launchOptions[] = '-malloc=system';
        }

        return [
            'name' => $category . ' ' . $data['resolution'] . ' / ' . $fpsLimit . ' FPS',
            'category' => $category,
            'score' => $score,
            'quality' => $quality,
            'renderScale' => $renderScale,
            'fpsLimit' => $fpsLimit,
            'launchOptions' => implode(' ', $launchOptions),
            'recommendations' => $this->recommendations($data, $score, $quality),
        ];
    }

    /** @param array<string, string> $data */
    private function score(array $data): int
    {
        $cpu = ['low' => 15, 'mid' => 25, 'high' => 35][$data['cpu']] ?? 0;
        $gpu = ['low' => 15, 'mid' => 30, 'high' => 40][$data['gpu']] ?? 0;
        $ram = min(20, (int) $data['ram']);
        $resolutionPenalty = ['1280x720' => 0, '1600x900' => 5, '1920x1080' => 10, '2560x1440' => 20][$data['resolution']] ?? 10;
        $fpsPenalty = max(0, ((int) $data['target_fps'] - 60) / 10);

        return max(10, min(100, (int) round($cpu + $gpu + $ram - $resolutionPenalty - $fpsPenalty)));
    }

    /** @param array<string, string> $data @return list<string> */
    private function recommendations(array $data, int $score, string $quality): array
    {
        $items = [];

        $items[] = 'Качество графики: ' . $quality . ', чтобы сохранить стабильность в выбранном разрешении.';
        $items[] = $score < 55
            ? 'Снизьте дальность прорисовки и тени: система ближе к минимальному комфортному уровню.'
            : 'Можно оставить среднюю дальность прорисовки и текстуры без сильной просадки FPS.';
        $items[] = (int) $data['ram'] < 16
            ? 'Для Rust желательно 16 ГБ ОЗУ: сейчас стоит использовать более легкий пресет.'
            : 'ОЗУ достаточно для увеличенного буфера сборщика мусора и стабильной загрузки мира.';

        return $items;
    }
}
