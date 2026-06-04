<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $view, array $data = [], string $layout = 'layout'): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $data['app'] = $config;
        $data['defaultTitle'] = $config['default_title'] ?? 'RustTweaker';
        $data['title'] = $data['title'] ?? $data['defaultTitle'];

        extract($data, EXTR_SKIP);

        ob_start();
        require dirname(__DIR__, 2) . '/views/' . $view . '.php';
        $content = ob_get_clean() ?: '';

        require dirname(__DIR__, 2) . '/views/' . $layout . '.php';
    }
}
